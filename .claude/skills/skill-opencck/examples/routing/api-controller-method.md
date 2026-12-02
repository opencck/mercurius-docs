# Роутинг: /api/{controller}/{method} (REST-стиль)

Вариант с явным указанием метода в URL (без JsonRPC body).

```php
<?php
declare(strict_types=1);

namespace OpenCCK\Infrastructure\API;

use Amp\Http\Server\ErrorHandler;
use Amp\Http\Server\HttpServer;
use Amp\Http\Server\RequestHandler\ClosureRequestHandler;
use Amp\Http\Server\Response;
use Amp\Http\Server\Router;
use Amp\Http\Server\Session\Session;
use Amp\Http\Server\Session\SessionFactory;
use OpenCCK\Infrastructure\API\Handler\HTTPHandler;
use OpenCCK\Infrastructure\API\Session\SessionMiddleware;
use OpenCCK\Infrastructure\Mapper\MapperInterface;
use Psr\Log\LoggerInterface;
use Amp\Http\Server\Middleware;

/**
 * REST-style роутинг:
 * - GET|POST /api/{controller}/{method}  → Controller::method(Input)
 * - GET|POST /api/{controller}           → Controller::default(Input)
 *
 * Метод определяется из URL, а не из JSON body.
 * Query string или POST body парсятся как параметры.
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

        $httpHandler = HTTPHandler::getInstance($logger, $mapper, $sessionFactory);

        // /api/{controller}/{method} → метод из URL
        $router->addRoute('GET',  '/api/{controller}/{method}', $httpHandler->getHandler());
        $router->addRoute('POST', '/api/{controller}/{method}', $httpHandler->getHandler());

        // /api/{controller} → метод "default"
        $router->addRoute('GET',  '/api/{controller}', $httpHandler->getHandler());
        $router->addRoute('POST', '/api/{controller}', $httpHandler->getHandler());

        return $router;
    }
}
```

## Как HTTPHandler резолвит метод

```php
// Внутри HTTPHandler — получение аргументов из Router:
$args = $request->getAttribute(Router::class);
// $args['controller'] = 'user'
// $args['method']     = 'read'  (или null → 'default')
// $args['namespace']  = null

$controller = $this->getController($args['controller'], $request, $mapper, $session);
$method = $args['method'] ?? 'default';
$result = $controller->execute($method, $params);
```

## Примеры вызовов

```bash
# GET /api/user/read?page=1&limit=20
# → UserController::read(Input(['page' => 1, 'limit' => 20]))

# POST /api/order/create
# Body: {"title": "New Order", "amount": 99.50}
# → OrderController::create(Input(['title' => 'New Order', 'amount' => 99.50]))

# GET /api/main
# → MainController::default(Input([]))
```

## Когда использовать

- Публичные API (GET-запросы с параметрами в query)
- REST-совместимые эндпоинты
- Простые CRUD без батчинга
