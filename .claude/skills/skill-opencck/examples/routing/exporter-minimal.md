# Роутинг: минимальный (экспортёр / монитор)

Простейший вариант без контроллеров — для Prometheus-экспортёров и мониторов.

```php
<?php
declare(strict_types=1);

namespace OpenCCK\Infrastructure\API;

use Amp\Http\HttpStatus;
use Amp\Http\Server\ErrorHandler;
use Amp\Http\Server\HttpServer;
use Amp\Http\Server\Middleware;
use Amp\Http\Server\RequestHandler\ClosureRequestHandler;
use Amp\Http\Server\Request;
use Amp\Http\Server\Response;
use Amp\Http\Server\Router;
use Amp\Http\Server\Session\SessionFactory;
use OpenCCK\Infrastructure\API\Middleware\AuthorizationMiddleware;
use OpenCCK\Infrastructure\Mapper\MapperInterface;
use OpenCCK\Infrastructure\Storage\MainStorage;
use Psr\Log\LoggerInterface;

/**
 * Минимальный роутинг для экспортёра:
 * - GET /         → health check (JSON)
 * - GET /metrics  → Prometheus метрики (text/plain, Basic Auth)
 *
 * Контроллеры не используются — логика прямо в ClosureRequestHandler.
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

        // Health check — без авторизации
        $router->addRoute('GET', '/', new ClosureRequestHandler(
            function (Request $request): Response {
                return new Response(
                    status: HttpStatus::OK,
                    headers: ['Content-Type' => 'application/json'],
                    body: json_encode([
                        'status' => 'ok',
                        'timestamp' => time(),
                        'version' => '1.0.0',
                    ])
                );
            }
        ));

        // Prometheus метрики — с Basic Auth
        $authMiddleware = new AuthorizationMiddleware();
        $router->addRoute('GET', '/metrics', Middleware\stackMiddleware(
            new ClosureRequestHandler(function (Request $request): Response {
                $storage = MainStorage::getInstance();
                $metrics = $storage->get('metrics') ?? [];

                $body = '';
                foreach ($metrics as $name => $value) {
                    $body .= "# HELP {$name} Auto-generated metric\n";
                    $body .= "# TYPE {$name} gauge\n";
                    $body .= "{$name} {$value}\n";
                }

                return new Response(
                    status: HttpStatus::OK,
                    headers: ['Content-Type' => 'text/plain; version=0.0.4'],
                    body: $body
                );
            }),
            $authMiddleware
        ));

        return $router;
    }
}
```

## AuthorizationMiddleware

```php
/**
 * Basic Auth middleware.
 * Логин/пароль берутся из ENV: SYS_AUTH_LOGIN / SYS_AUTH_PASSWORD.
 *
 * @see examples/infrastructure-middleware/AuthorizationMiddleware.php
 */
final class AuthorizationMiddleware implements Middleware {
    public function handleRequest(Request $request, RequestHandler $requestHandler): Response {
        $header = $request->getHeader('Authorization');
        if (!$header || !str_starts_with($header, 'Basic ')) {
            return new Response(HttpStatus::UNAUTHORIZED, ['WWW-Authenticate' => 'Basic']);
        }

        $decoded = base64_decode(substr($header, 6));
        [$login, $password] = explode(':', $decoded, 2);

        if ($login !== getEnv('SYS_AUTH_LOGIN') || $password !== getEnv('SYS_AUTH_PASSWORD')) {
            return new Response(HttpStatus::FORBIDDEN);
        }

        return $requestHandler->handleRequest($request);
    }
}
```

## Когда использовать

- Prometheus-экспортёры
- Мониторы доступности
- Микросервисы без UI и сложного API
- Health-check эндпоинты
