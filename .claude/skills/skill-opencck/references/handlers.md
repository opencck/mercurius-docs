# Handlers в OpenCCK

## HandlerInterface

```php
interface HandlerInterface {
    public function getHandler(): RequestHandler;
}
```

## Handler (abstract) — разрешение контроллера по имени

```php
abstract class Handler implements HandlerInterface {
    // Простой вариант (без Mapper)
    protected function getController(string $name, Request $request, array $headers = []): AbstractController {
        $className = '\\OpenCCK\\App\\Controller\\' . ucfirst($name) . 'Controller';
        if (!class_exists($className)) {
            throw new \Exception('Controller not found: ' . $name, HttpStatus::NOT_FOUND);
        }
        return new $className($request, $headers);
    }

    // Полный вариант (с Mapper + Session — из opencck/core)
    protected function getController(
        string $name,
        Request $request,
        MapperInterface $mapper,
        Session $session,
        ?array $headers = null
    ): AbstractController {
        $className = '\\OpenCCK\\App\\Controller\\' . ucfirst($name) . 'Controller';
        if (!class_exists($className)) {
            throw new \Exception('Controller not found: ' . $name, HttpStatus::NOT_FOUND);
        }
        return new $className($request, $mapper, $session, $headers);
    }
}
```

## HTTPHandler — основной HTTP обработчик

### Простой вариант (без Mapper — для экспортёров, мониторинга)

```php
final class HTTPHandler extends Handler {
    public function getHandler(string $controllerName = 'main'): RequestHandler {
        return new ClosureRequestHandler(function (Request $request) use ($controllerName): Response {
            try {
                $routeArgs = $request->getAttribute(Router::class) ?? [];
                $name = $routeArgs['controller'] ?? $controllerName;
                $namespace = isset($routeArgs['namespace']) ? ucfirst($routeArgs['namespace']) : null;

                $controller = $namespace
                    ? $this->getControllerWithNamespace($namespace, $name, $request)
                    : $this->getController($name, $request);

                return ($controller)();
            } catch (\Throwable $e) {
                $status = (int) $e->getCode() ?: HttpStatus::INTERNAL_SERVER_ERROR;
                return new Response(
                    status: $status,
                    headers: ['content-type' => 'application/json; charset=utf-8'],
                    body: json_encode([
                        'message' => $e->getMessage(),
                        'code' => $status,
                    ], JSON_THROW_ON_ERROR)
                );
            }
        });
    }
}
```

### Полный вариант (с Mapper + Session — для проектов с JsonRPC)

```php
final class HTTPHandler extends Handler implements HTTPHandlerInterface {
    public static function getInstance(
        LoggerInterface $logger,
        MapperInterface $mapper,
        SessionFactory $sessionFactory,
        ?array $headers = null
    ): HTTPHandler { /* singleton */ }

    public function getHandler(string $controllerName = null): RequestHandler {
        // Оборачивает в SessionMiddleware
        // Создаёт контроллер: new $className($request, $mapper, $session, $headers)
        // Вызывает $controller->getResponse()
        // Ловит Exception и форматирует через Mapper
    }

    public function getUploadHandler(): RequestHandler {
        // Аналогично, но с FormParser для multipart
    }

    // Для конкретного контроллера (без route args)
    public function getControllerHandler(string $controllerName): RequestHandler {
        // Фиксированный контроллер без чтения route args
    }
}
```

## HTTPErrorHandler — ошибки фреймворка

```php
final class HTTPErrorHandler implements ErrorHandler {
    public function handleError(int $status, ?string $reason, ?Request $request): Response {
        return new Response(
            status: $status,
            headers: ['content-type' => 'application/json; charset=utf-8'],
            body: json_encode([
                'message' => $reason ?? HttpStatus::getReason($status),
                'code' => $status,
            ], JSON_THROW_ON_ERROR)
        );
    }
}
```

## WebsocketHandler — WebSocket соединения

```php
final class WebsocketHandler {
    private Websocket $requestHandler;
    public WebsocketClientGateway $gateway;

    public function __construct(private MapperInterface $mapper) {
        $this->gateway = new WebsocketClientGateway();
    }

    public function getHandler(): RequestHandler {
        $server = Server::getInstance();
        $logger = App::getLogger();

        $handler = new Websocket(
            $server->getHttpServer(),
            $logger,
            new AllowOriginAcceptor([
                'http://localhost:3000',
                'http://localhost:8080',
            ]),
            $this->createClientHandler()
        );

        // С session middleware
        return Middleware\stackMiddleware(
            $handler,
            new SessionMiddleware($server->getSessionFactory())
        );
    }

    private function createClientHandler(): WebsocketClientHandler {
        return new class($this->gateway, $this->mapper) implements WebsocketClientHandler {
            public function __construct(
                private WebsocketClientGateway $gateway,
                private MapperInterface $mapper,
            ) {}

            public function handleClient(
                WebsocketClient $client,
                Request $request,
                Response $response
            ): void {
                $this->gateway->addClient($client);

                // Session-based auth
                $session = $request->getAttribute(Session::class);
                $userId = $session?->get('user_id');
                if (!$userId) {
                    $client->close(code: WebsocketCloseCode::NORMAL_CLOSE, reason: 'Unauthorized');
                    return;
                }

                // Подписка на доменные события для broadcast
                $dispatcher = App::getInstance()->getDispatcher();
                $listener = function (ChatSaveEvent $event) use ($client) {
                    $client->send(json_encode($event->getChat()->toObject(), JSON_THROW_ON_ERROR));
                };
                $dispatcher->addEventListener(ChatSaveEvent::class, $listener);

                // Обработка входящих сообщений
                while ($message = $client->receive()) {
                    $data = json_decode($message->read(), false, 512, JSON_THROW_ON_ERROR);
                    // JSON-RPC обработка
                    $response = $this->processMessage($data, $request);
                    $client->send(json_encode($response, JSON_THROW_ON_ERROR));
                }

                // Cleanup при отключении
                $dispatcher->removeEventListener(ChatSaveEvent::class, $listener);
            }

            private function processMessage(object $data, Request $request): array {
                // Выполнить метод контроллера
                return ['jsonrpc' => '2.0', 'result' => null, 'id' => $data->id ?? null];
            }
        };
    }
}
```

## WebsocketClientGateway — управление клиентами

```php
final class WebsocketClientGateway {
    private array $clients = [];
    private array $senders = [];

    public function addClient(WebsocketClient $client): void {
        $id = spl_object_id($client);
        $this->clients[$id] = $client;
        $client->onClose(function () use ($id) {
            unset($this->clients[$id], $this->senders[$id]);
        });
    }

    public function broadcast(string $data, array $excludeIds = []): void {
        foreach ($this->clients as $id => $client) {
            if (in_array($id, $excludeIds)) continue;
            async(fn() => $client->send($data));
        }
    }

    public function send(string $data, int $clientId): void {
        if (isset($this->clients[$clientId])) {
            async(fn() => $this->clients[$clientId]->send($data));
        }
    }
}
```
