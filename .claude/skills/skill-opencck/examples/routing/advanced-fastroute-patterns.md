# Роутинг: продвинутые паттерны FastRoute

OpenCCK использует `nikic/fast-route` через `amphp/http-server-router`. Все возможности FastRoute доступны.

## Параметры маршрутов

```php
// Простой параметр: {name}
$router->addRoute('GET', '/api/{controller}', $handler);
// /api/user → ['controller' => 'user']

// Несколько параметров
$router->addRoute('GET', '/api/{namespace}/{controller}', $handler);
// /api/admin/order → ['namespace' => 'admin', 'controller' => 'order']

// Три уровня
$router->addRoute('GET', '/api/{namespace}/{controller}/{method}', $handler);
// /api/admin/order/read → ['namespace' => 'admin', 'controller' => 'order', 'method' => 'read']
```

## Regex-ограничения

```php
// Только цифры
$router->addRoute('GET', '/user/{id:\d+}', $handler);
// /user/42 → OK, /user/abc → 404

// Буквы и цифры
$router->addRoute('GET', '/category/{slug:[a-z0-9\-]+}', $handler);

// Ограничение длины
$router->addRoute('GET', '/code/{code:[A-Z]{3}}', $handler);
// /code/USD → OK, /code/LONG → 404
```

## Опциональные сегменты

```php
// Опциональный trailing slash
$router->addRoute('GET', '/ws',  $wsHandler);
$router->addRoute('GET', '/ws/', $wsHandler);

// Опциональный суффикс через два маршрута
$router->addRoute('GET', '/api/{controller}',          $httpHandler);
$router->addRoute('GET', '/api/{controller}/{method}', $httpHandler);
```

## HTTP-методы

```php
// Один маршрут, разные методы
$router->addRoute('GET',    '/api/{controller}', $httpHandler->getHandler());
$router->addRoute('POST',   '/api/{controller}', $httpHandler->getHandler());
$router->addRoute('PUT',    '/api/{controller}', $httpHandler->getHandler());
$router->addRoute('DELETE', '/api/{controller}', $httpHandler->getHandler());
$router->addRoute('PATCH',  '/api/{controller}', $httpHandler->getHandler());
```

## Middleware на отдельных маршрутах

```php
use Amp\Http\Server\Middleware;

$authMiddleware = new AuthorizationMiddleware();

// Auth только для /metrics и /admin/*
$router->addRoute('GET', '/metrics',
    Middleware\stackMiddleware($metricsHandler, $authMiddleware)
);
$router->addRoute('POST', '/api/admin/upload',
    Middleware\stackMiddleware($uploadHandler, $authMiddleware)
);

// Публичные маршруты — без middleware
$router->addRoute('GET', '/api/{controller}', $httpHandler->getHandler());
```

## Fallback (catch-all)

```php
use Amp\Http\Server\StaticContent\DocumentRoot;

// Всё, что не совпало — отдать как статику
$publicDir = PATH_ROOT . '/' . (getEnv('HTTP_DOCUMENT_ROOT') ?? 'public');
$router->setFallback(new DocumentRoot($httpServer, $errorHandler, $publicDir));
```

## ClosureRequestHandler для простых маршрутов

```php
use Amp\Http\Server\RequestHandler\ClosureRequestHandler;

// Простой health-check без контроллера
$router->addRoute('GET', '/', new ClosureRequestHandler(
    fn(Request $req) => new Response(
        status: 200,
        headers: ['Content-Type' => 'application/json'],
        body: json_encode(['status' => 'ok'])
    )
));

// Редирект
use function Amp\Http\Server\redirectTo;
$router->addRoute('GET', '/old-path', new ClosureRequestHandler(
    fn(Request $req) => redirectTo('/new-path')
));
```

## Доступ к параметрам маршрута

```php
// Внутри ClosureRequestHandler или контроллера:
$args = $request->getAttribute(Router::class);
// $args — ассоциативный массив параметров: ['controller' => 'user', 'method' => 'read']

$controller = $args['controller'] ?? 'main';
$method     = $args['method'] ?? 'default';
$namespace  = $args['namespace'] ?? null;
```

## Полный пример с разными типами обработчиков

```php
final class RouterFactory implements RouterFactoryInterface {
    public function create(
        HttpServer $httpServer, MapperInterface $mapper,
        SessionFactory $sessionFactory, ErrorHandler $errorHandler,
        LoggerInterface $logger
    ): Router {
        $router = new Router($httpServer, $logger, $errorHandler);

        $httpHandler = HTTPHandler::getInstance($logger, $mapper, $sessionFactory);
        $wsHandler = WebsocketHandler::getInstance($httpServer, $logger, $mapper, $sessionFactory);
        $eventsHandler = EventsHandler::getInstance($logger, $sessionFactory);
        $auth = new AuthorizationMiddleware();

        // 1. WebSocket
        $router->addRoute('GET', '/ws', $wsHandler->getHandler());

        // 2. SSE
        $router->addRoute('GET', '/events', $eventsHandler->getHandler());

        // 3. Prometheus (Basic Auth)
        $router->addRoute('GET', '/metrics',
            Middleware\stackMiddleware($httpHandler->getHandler('metrics'), $auth));

        // 4. File upload (Basic Auth)
        $router->addRoute('POST', '/api/admin/upload',
            Middleware\stackMiddleware($httpHandler->getUploadHandler(), $auth));

        // 5. Конкретный контроллер привязан к конкретному URL
        $router->addRoute('GET', '/api/health', $httpHandler->getControllerHandler('main'));

        // 6. Динамические маршруты (от специфичных к общим)
        $router->addRoute('GET',  '/api/{namespace}/{controller}/{method}', $httpHandler->getHandler());
        $router->addRoute('POST', '/api/{namespace}/{controller}/{method}', $httpHandler->getHandler());
        $router->addRoute('GET',  '/api/{namespace}/{controller}',          $httpHandler->getHandler());
        $router->addRoute('POST', '/api/{namespace}/{controller}',          $httpHandler->getHandler());
        $router->addRoute('GET',  '/api/{controller}',                     $httpHandler->getHandler());
        $router->addRoute('POST', '/api/{controller}',                     $httpHandler->getHandler());

        // 7. Статика (SPA)
        $router->setFallback(new DocumentRoot($httpServer, $errorHandler, PATH_ROOT . '/public'));

        return $router;
    }
}
```

Смотри: [references/server-router.md](../../references/server-router.md), [examples/infrastructure-router/RouterFactory.php](../infrastructure-router/RouterFactory.php)
