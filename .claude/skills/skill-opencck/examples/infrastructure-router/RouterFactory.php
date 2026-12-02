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
 * Фабрика маршрутов HTTP-сервера.
 *
 * Паттерны:
 * - implements RouterFactoryInterface → create() возвращает настроенный Router
 * - Все маршруты регистрируются в одном месте — единственная точка изменений
 * - Middleware::stackMiddleware() оборачивает конкретные маршруты
 * - DocumentRoot как fallback для /public (SPA, статика, изображения)
 *
 * Порядок addRoute() важен: первый совпавший маршрут выигрывает.
 * Специфичные маршруты (с литеральными сегментами) — раньше параметрических.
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

        // --- WebSocket --------------------------------------------------
        // Один handler обслуживает все WS-соединения через gateway.broadcast()
        $wsHandler = WebsocketHandler::getInstance($httpServer, $logger, $mapper, $sessionFactory);
        $router->addRoute('GET', '/ws',  $wsHandler->getHandler());
        $router->addRoute('GET', '/ws/', $wsHandler->getHandler());

        // --- SSE (Server-Sent Events) -----------------------------------
        // Для клиентов, которым нужен однонаправленный push без WebSocket
        $eventsHandler = EventsHandler::getInstance($logger, $sessionFactory);
        $router->addRoute('GET', '/events',  $eventsHandler->getHandler());
        $router->addRoute('GET', '/events/', $eventsHandler->getHandler());

        // --- HTTP API ---------------------------------------------------
        $httpHandler = HTTPHandler::getInstance($logger, $mapper, $sessionFactory);

        // Защищённые маршруты (Basic Auth через ENV: SYS_AUTH_LOGIN / SYS_AUTH_PASSWORD)
        $authMiddleware = new AuthorizationMiddleware();

        $router->addRoute(
            'GET', '/metrics',
            Middleware\stackMiddleware($httpHandler->getControllerHandler('metrics'), $authMiddleware)
        );
        $router->addRoute(
            'POST', '/api/admin/upload',
            Middleware\stackMiddleware($httpHandler->getUploadHandler(), $authMiddleware)
        );

        // Публичные API-маршруты:
        // /api/{controller}                  → UserController, OrderController, ...
        // /api/{namespace}/{controller}       → Admin\OrderController, ...
        // /api/{namespace}/{controller}/{method} → конкретный метод (для REST-стиля)
        $router->addRoute('GET',  '/api/{controller}',                     $httpHandler->getHandler());
        $router->addRoute('POST', '/api/{controller}',                     $httpHandler->getHandler());
        $router->addRoute('GET',  '/api/{namespace}/{controller}',          $httpHandler->getHandler());
        $router->addRoute('POST', '/api/{namespace}/{controller}',          $httpHandler->getHandler());
        $router->addRoute('GET',  '/api/{namespace}/{controller}/{method}', $httpHandler->getHandler());
        $router->addRoute('POST', '/api/{namespace}/{controller}/{method}', $httpHandler->getHandler());

        // --- Static files fallback -------------------------------------
        // Все запросы, не совпавшие с маршрутами, идут в /public (SPA index.html, картинки, JS)
        $publicDir = PATH_ROOT . '/' . (getEnv('HTTP_DOCUMENT_ROOT') ?? 'public');
        $router->setFallback(new DocumentRoot($httpServer, $errorHandler, $publicDir));

        return $router;
    }
}
