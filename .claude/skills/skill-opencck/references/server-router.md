# Server + Router в OpenCCK

## Server — реализация AppModuleInterface

```php
final class Server implements AppModuleInterface {
    private static Server $_instance;
    private Router $router;

    private function __construct(
        private ?HttpServer $httpServer,
        private ?MapperInterface $mapper,
        private ?RouterFactoryInterface $routerFactory,
        private ?SessionFactory $sessionFactory,
        private ?ErrorHandler $errorHandler,
        private ?Socket\BindContext $bindContext,
        private ?Logger $logger
    ) {
        $this->logger = $logger ?? App::getLogger();

        // Connection limiting
        $serverSocketFactory = new ConnectionLimitingServerSocketFactory(
            new LocalSemaphore(App::getInstance()->getConnectionLimit())
        );
        $clientFactory = new ConnectionLimitingClientFactory(
            new SocketClientFactory($this->logger),
            $this->logger,
            App::getInstance()->getConnectionPerIpLimit()
        );
        $this->httpServer = $httpServer ?? new SocketHttpServer(
            logger: $this->logger,
            serverSocketFactory: $serverSocketFactory,
            clientFactory: $clientFactory,
            httpDriverFactory: new DefaultHttpDriverFactory(
                logger: $this->logger,
                streamTimeout: 120,
                connectionTimeout: 120
            )
        );
        $this->bindContext = $bindContext ?? (new Socket\BindContext())->withoutTlsContext();
        $this->errorHandler = $errorHandler ?? new DefaultErrorHandler();
        $this->mapper = $mapper ?? new JsonRPCMapper();

        // Сессии: Redis (если SESSION_REDIS_HOST задан) или Local
        if (is_null($sessionFactory)) {
            if ($redisHost = getEnv('SESSION_REDIS_HOST')) {
                // Redis session...
            } else {
                $this->sessionFactory = new SessionFactory(new LocalKeyedMutex(), new LocalSessionStorage());
            }
        }

        // Router
        $this->router = ($routerFactory ?: new RouterFactory())->create(
            $this->httpServer, $this->mapper, $this->sessionFactory,
            $this->errorHandler, $this->logger
        );
    }

    public static function getInstance(
        HttpServer $httpServer = null,
        MapperInterface $mapper = null,
        RouterFactoryInterface $routerFactory = null,
        SessionFactory $sessionFactory = null,
        ErrorHandler $errorHandler = null,
        Socket\BindContext $bindContext = null,
        Logger $logger = null
    ): Server {
        return self::$_instance ??= new self(
            $httpServer, $mapper, $routerFactory, $sessionFactory,
            $errorHandler, $bindContext, $logger
        );
    }

    public function start(): void {
        try {
            $this->httpServer->expose(
                new Socket\InternetAddress(
                    getEnv('HTTP_HOST') ?? '0.0.0.0',
                    getEnv('HTTP_PORT') ?? 8080
                ),
                $this->bindContext
            );
            $this->httpServer->start($this->router, $this->errorHandler);
        } catch (Socket\SocketException | CompositeException $e) {
            $this->logger->warning($e->getMessage());
        }
    }

    public function stop(): void {
        $this->httpServer->stop();
    }
}
```

## RouterFactory — настройка маршрутов

```php
class RouterFactory implements RouterFactoryInterface {
    public function create(
        HttpServer $server,
        MapperInterface $mapper,
        SessionFactory $sessionFactory,
        ErrorHandler $errorHandler,
        LoggerInterface $logger
    ): Router {
        $router = new Router($server, $logger, $errorHandler);
        $httpHandler = HTTPHandler::getInstance($logger, $mapper, $sessionFactory);

        // Динамические маршруты по контроллеру
        $router->addRoute('GET', '/api/{controller}', $httpHandler->getHandler());
        $router->addRoute('POST', '/api/{controller}', $httpHandler->getHandler());

        // С namespace (admin/hotels → Admin\HotelsController)
        $router->addRoute('GET', '/api/{namespace}/{controller}', $httpHandler->getHandler());
        $router->addRoute('POST', '/api/{namespace}/{controller}', $httpHandler->getHandler());

        // Upload (multipart)
        $router->addRoute('POST', '/api/admin/upload', $httpHandler->getUploadHandler());

        // WebSocket
        $wsHandler = new WebsocketHandler($mapper);
        $router->addRoute('GET', '/ws', $wsHandler->getHandler());

        // SSE
        $router->addRoute('GET', '/events', new ClosureRequestHandler(
            fn(Request $r) => new Response(
                status: HttpStatus::OK,
                headers: ['content-type' => 'text/event-stream'],
                body: new ReadableIterableStream(self::sseGenerator())
            )
        ));

        // Static files fallback
        $router->setFallback(new DocumentRoot($server, $errorHandler, __DIR__ . '/../../../public'));

        return $router;
    }
}
```

## Middleware в маршрутах

```php
// Добавление Middleware через Middleware::stack()
use Amp\Http\Server\Middleware;

$stackedHandler = Middleware\stackMiddleware(
    $httpHandler->getHandler(),
    new AuthorizationMiddleware()
);
$router->addRoute('GET', '/metrics', $stackedHandler);
```

## Connection Limiting — параметры

```
SYS_CONNECTION_LIMIT=1000         # глобальный лимит соединений
SYS_CONNECTION_LIMIT_PER_IP=10    # лимит на один IP
```

Используется `LocalSemaphore` из `amphp/sync`.

## Static Files

```php
// DocumentRoot автоматически находит index.html
$router->setFallback(
    new DocumentRoot($server, $errorHandler, __DIR__ . '/public')
);
```

## SSE (Server-Sent Events)

```php
private static function sseGenerator(): \Generator {
    for ($i = 0; $i < 100; $i++) {
        Amp\delay(1.0);
        yield "event: update\ndata: " . json_encode(['time' => time()]) . "\n\n";
    }
}
```

## WebSocket

```php
use Amp\Websocket\Server\Websocket;
use Amp\Websocket\Server\AllowOriginAcceptor;

$wsHandler = new Websocket(
    $server,
    $logger,
    new AllowOriginAcceptor(['http://localhost:3000']),
    new MyWebsocketClientHandler()
);
```
