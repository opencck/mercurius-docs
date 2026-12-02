# Роутинг: полный API + WebSocket + SSE

Полный вариант: HTTP API с namespace, WebSocket, SSE, метрики с auth, file upload.

```php
<?php
declare(strict_types=1);

namespace OpenCCK\Infrastructure\API;

use Amp\Http\Server\ErrorHandler;
use Amp\Http\Server\HttpServer;
use Amp\Http\Server\Middleware;
use Amp\Http\Server\Router;
use Amp\Http\Server\Session\SessionFactory;
use Amp\Http\Server\StaticContent\DocumentRoot;
use OpenCCK\Infrastructure\API\Handler\EventsHandler;
use OpenCCK\Infrastructure\API\Handler\HTTPHandler;
use OpenCCK\Infrastructure\API\Handler\WebsocketHandler;
use OpenCCK\Infrastructure\API\Middleware\AuthorizationMiddleware;
use OpenCCK\Infrastructure\Mapper\MapperInterface;
use Psr\Log\LoggerInterface;
use function OpenCCK\getEnv;

/**
 * Полный роутинг:
 * - GET /ws        → WebSocket (JSON-RPC через WS)
 * - GET /events    → SSE (Server-Sent Events)
 * - GET /metrics   → Prometheus метрики (Basic Auth)
 * - POST /api/admin/upload → загрузка файлов (Basic Auth)
 * - GET|POST /api/{controller}
 * - GET|POST /api/{namespace}/{controller}
 * - GET|POST /api/{namespace}/{controller}/{method}
 * - GET /*         → статика из public/
 */
final class RouterFactory implements RouterFactoryInterface {
    public function create(
        HttpServer      $httpServer,
        MapperInterface $mapper,
        SessionFactory  $sessionFactory,
        ErrorHandler    $errorHandler,
        LoggerInterface $logger
    ): Router {
        $router = new Router($httpServer, $logger, $errorHandler);

        // --- WebSocket ---
        $wsHandler = WebsocketHandler::getInstance($httpServer, $logger, $mapper, $sessionFactory);
        $router->addRoute('GET', '/ws',  $wsHandler->getHandler());
        $router->addRoute('GET', '/ws/', $wsHandler->getHandler());

        // --- SSE (Server-Sent Events) ---
        $eventsHandler = EventsHandler::getInstance($logger, $sessionFactory);
        $router->addRoute('GET', '/events',  $eventsHandler->getHandler());
        $router->addRoute('GET', '/events/', $eventsHandler->getHandler());

        // --- HTTP API ---
        $httpHandler = HTTPHandler::getInstance($logger, $mapper, $sessionFactory);
        $authMiddleware = new AuthorizationMiddleware();

        // Защищённые маршруты (Basic Auth из ENV: SYS_AUTH_LOGIN / SYS_AUTH_PASSWORD)
        $router->addRoute(
            'GET', '/metrics',
            Middleware\stackMiddleware($httpHandler->getHandler('metrics'), $authMiddleware)
        );
        $router->addRoute(
            'POST', '/api/admin/upload',
            Middleware\stackMiddleware($httpHandler->getUploadHandler(), $authMiddleware)
        );

        // Публичные API-маршруты
        // /api/{controller}                       → UserController, MainController
        // /api/{namespace}/{controller}            → Admin\OrderController
        // /api/{namespace}/{controller}/{method}   → Admin\OrderController::read()
        $router->addRoute('GET',  '/api/{controller}',                     $httpHandler->getHandler());
        $router->addRoute('POST', '/api/{controller}',                     $httpHandler->getHandler());
        $router->addRoute('GET',  '/api/{namespace}/{controller}',          $httpHandler->getHandler());
        $router->addRoute('POST', '/api/{namespace}/{controller}',          $httpHandler->getHandler());
        $router->addRoute('GET',  '/api/{namespace}/{controller}/{method}', $httpHandler->getHandler());
        $router->addRoute('POST', '/api/{namespace}/{controller}/{method}', $httpHandler->getHandler());

        // --- Static files fallback ---
        $publicDir = PATH_ROOT . '/' . (getEnv('HTTP_DOCUMENT_ROOT') ?? 'public');
        $router->setFallback(new DocumentRoot($httpServer, $errorHandler, $publicDir));

        return $router;
    }
}
```

## Резолвинг контроллеров

| URL | Класс контроллера |
|-----|-------------------|
| `POST /api/main` | `App\Controller\MainController` |
| `POST /api/user` | `App\Controller\UserController` |
| `POST /api/admin/order` | `App\Controller\Admin\OrderController` |
| `GET /api/admin/order/read` | `App\Controller\Admin\OrderController::read()` |

## WebSocket JSON-RPC

```javascript
const ws = new WebSocket('ws://localhost:8080/ws?session=' + sessionId);
ws.send(JSON.stringify([
    { method: 'admin.subscribe', params: { channel: 'chat' }, id: 1 },
    { method: 'admin.users', params: {}, id: 2 }
]));
```

Batch-запрос: массив JSON-RPC → параллельное выполнение → массив ответов.
