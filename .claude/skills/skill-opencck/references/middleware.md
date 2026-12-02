# Middleware в OpenCCK

## Базовый паттерн (Amp\Http\Server\Middleware)

```php
use Amp\Http\Server\Middleware;
use Amp\Http\Server\Request;
use Amp\Http\Server\RequestHandler;
use Amp\Http\Server\Response;

interface Middleware {
    public function handleRequest(Request $request, RequestHandler $requestHandler): Response;
}
```

## AuthorizationMiddleware — Basic Auth

```php
<?php
declare(strict_types=1);

namespace OpenCCK\Infrastructure\API\Middleware;

use Amp\Http\Server\Middleware;
use Amp\Http\Server\Request;
use Amp\Http\Server\RequestHandler;
use Amp\Http\Server\Response;
use Amp\Http\HttpStatus;

final class AuthorizationMiddleware implements Middleware {
    public function handleRequest(Request $request, RequestHandler $requestHandler): Response {
        $authHeader = $request->getHeader('Authorization');

        if (!$authHeader) {
            return $this->getUnauthorizedResponse();
        }

        // Decode Basic Auth
        $encoded = str_replace('Basic ', '', $authHeader);
        $decoded = base64_decode($encoded);
        [$login, $password] = explode(':', $decoded, 2);

        if ($login !== getEnv('SYS_AUTH_LOGIN') || $password !== getEnv('SYS_AUTH_PASSWORD')) {
            return $this->getUnauthorizedResponse();
        }

        return $requestHandler->handleRequest($request);
    }

    private function getUnauthorizedResponse(): Response {
        return new Response(
            status: HttpStatus::UNAUTHORIZED,
            headers: [
                'content-type' => 'application/json; charset=utf-8',
                'WWW-Authenticate' => 'Basic realm="OpenCCK"',
            ],
            body: json_encode(['message' => 'Unauthorized', 'code' => 401], JSON_THROW_ON_ERROR)
        );
    }
}
```

## SessionMiddleware — управление сессиями

```php
final class SessionMiddleware implements Middleware {
    public function __construct(private SessionFactory $sessionFactory) {}

    public function handleRequest(Request $request, RequestHandler $requestHandler): Response {
        // Получить session ID из cookie или query
        $sessionId = $request->getCookies()['session'] ?? $request->getQueryParameter('session');

        // Создать/загрузить сессию
        $session = $sessionId
            ? $this->sessionFactory->load($sessionId)
            : $this->sessionFactory->create();

        // Сохранить в атрибутах запроса
        $request->setAttribute(Session::class, $session);

        $response = $requestHandler->handleRequest($request);

        // Установить cookie в ответ
        if ($session->getId()) {
            $response = $response->withHeader(
                'Set-Cookie',
                'session=' . $session->getId() . '; SameSite=Lax; Path=/'
            );
        }

        return $response;
    }
}
```

## CORSMiddleware — для API с frontend

```php
final class CORSMiddleware implements Middleware {
    private array $allowedOrigins;

    public function __construct(array $allowedOrigins = ['*']) {
        $this->allowedOrigins = $allowedOrigins;
    }

    public function handleRequest(Request $request, RequestHandler $requestHandler): Response {
        $origin = $request->getHeader('Origin') ?? '';

        // Preflight
        if ($request->getMethod() === 'OPTIONS') {
            return new Response(
                status: HttpStatus::NO_CONTENT,
                headers: $this->getCORSHeaders($origin)
            );
        }

        $response = $requestHandler->handleRequest($request);

        foreach ($this->getCORSHeaders($origin) as $name => $value) {
            $response = $response->withHeader($name, $value);
        }

        return $response;
    }

    private function getCORSHeaders(string $origin): array {
        $allowed = in_array('*', $this->allowedOrigins) || in_array($origin, $this->allowedOrigins)
            ? $origin
            : '';

        return [
            'Access-Control-Allow-Origin' => $allowed ?: '*',
            'Access-Control-Allow-Methods' => 'GET, POST, PUT, DELETE, OPTIONS',
            'Access-Control-Allow-Headers' => 'Content-Type, Authorization',
            'Access-Control-Max-Age' => '86400',
        ];
    }
}
```

## Применение Middleware через stack

```php
use Amp\Http\Server\Middleware;

// В RouterFactory
$handler = new HTTPHandler($mapper);

// Один middleware
$authedHandler = Middleware\stackMiddleware(
    $handler->getHandler(),
    new AuthorizationMiddleware()
);

// Несколько middleware (применяются в порядке добавления)
$fullHandler = Middleware\stackMiddleware(
    $handler->getHandler(),
    new SessionMiddleware($sessionFactory),
    new CORSMiddleware(['http://localhost:3000']),
    new AuthorizationMiddleware()
);

$router->addRoute('GET', '/metrics', $authedHandler);
$router->addRoute('POST', '/api/{controller}', $fullHandler);
```

## Middleware для логирования запросов

```php
final class LoggingMiddleware implements Middleware {
    public function handleRequest(Request $request, RequestHandler $requestHandler): Response {
        $start = microtime(true);
        $logger = App::getLogger();

        $logger?->info(sprintf(
            '%s %s',
            $request->getMethod(),
            $request->getUri()->getPath()
        ));

        $response = $requestHandler->handleRequest($request);

        $duration = round((microtime(true) - $start) * 1000, 2);
        $logger?->info(sprintf(
            '%s %s → %d (%sms)',
            $request->getMethod(),
            $request->getUri()->getPath(),
            $response->getStatus(),
            $duration
        ));

        return $response;
    }
}
```
