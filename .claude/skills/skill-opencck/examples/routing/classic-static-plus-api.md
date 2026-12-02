# Роутинг: классический (статика + API)

Самый простой вариант: `/` — статика из `public/`, `/api/` — MainController.

```php
<?php
declare(strict_types=1);

namespace OpenCCK\Infrastructure\API;

use Amp\Http\Server\ErrorHandler;
use Amp\Http\Server\HttpServer;
use Amp\Http\Server\Router;
use Amp\Http\Server\Session\SessionFactory;
use Amp\Http\Server\StaticContent\DocumentRoot;
use OpenCCK\Infrastructure\API\Handler\HTTPHandler;
use OpenCCK\Infrastructure\Mapper\MapperInterface;
use Psr\Log\LoggerInterface;
use function OpenCCK\getEnv;

/**
 * Минимальный роутинг:
 * - GET/POST /api/{controller} → HTTPHandler → MainController::default()
 * - GET /* → статика из public/ (SPA, index.html, CSS, JS)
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

        // HTTP API
        $httpHandler = HTTPHandler::getInstance($logger, $mapper, $sessionFactory);
        $router->addRoute('GET',  '/api/{controller}', $httpHandler->getHandler());
        $router->addRoute('POST', '/api/{controller}', $httpHandler->getHandler());

        // Статика (fallback) — всё, что не /api/*
        $publicDir = PATH_ROOT . '/' . (getEnv('HTTP_DOCUMENT_ROOT') ?? 'public');
        $router->setFallback(new DocumentRoot($httpServer, $errorHandler, $publicDir));

        return $router;
    }
}
```

## Как это работает

1. `POST /api/main` → `MainController::execute('default', $params)` → `MainController::default(Input $params)`
2. `GET /api/user` → `UserController::execute('default', $params)`
3. `GET /favicon.ico` → `DocumentRoot` отдаёт файл из `public/`
4. `GET /` → `DocumentRoot` отдаёт `public/index.html`

## Пример вызова (JsonRPC)

```bash
curl -X POST http://localhost:8080/api/main \
  -H "Content-Type: application/json" \
  -d '{"method": "default", "params": {}}'
```
