<?php
declare(strict_types=1);

namespace OpenCCK\Infrastructure\API\Middleware;

use Amp\Http\HttpStatus;
use Amp\Http\Server\Middleware;
use Amp\Http\Server\Request;
use Amp\Http\Server\RequestHandler;
use Amp\Http\Server\Response;
use function OpenCCK\getEnv;

/**
 * HTTP Basic Auth middleware.
 *
 * Паттерны:
 * - implements Amp\Http\Server\Middleware
 * - Credentials из env переменных
 * - WWW-Authenticate header для браузерного диалога
 * - Подключается через Middleware\stackMiddleware()
 */
final class AuthorizationMiddleware implements Middleware {
    public function handleRequest(Request $request, RequestHandler $requestHandler): Response {
        $authHeader = $request->getHeader('Authorization');

        if (!$authHeader || !str_starts_with($authHeader, 'Basic ')) {
            return $this->getUnauthorizedResponse();
        }

        $decoded = base64_decode(substr($authHeader, 6));
        $parts = explode(':', $decoded, 2);
        if (count($parts) !== 2) {
            return $this->getUnauthorizedResponse();
        }

        [$login, $password] = $parts;
        $expectedLogin = getEnv('SYS_AUTH_LOGIN') ?? '';
        $expectedPassword = getEnv('SYS_AUTH_PASSWORD') ?? '';

        if (!hash_equals($expectedLogin, $login) || !hash_equals($expectedPassword, $password)) {
            return $this->getUnauthorizedResponse();
        }

        return $requestHandler->handleRequest($request);
    }

    private function getUnauthorizedResponse(): Response {
        return new Response(
            status: HttpStatus::UNAUTHORIZED,
            headers: [
                'content-type' => 'application/json; charset=utf-8',
                'WWW-Authenticate' => 'Basic realm="OpenCCK", charset="UTF-8"',
            ],
            body: json_encode(
                ['message' => 'Unauthorized', 'code' => HttpStatus::UNAUTHORIZED],
                JSON_THROW_ON_ERROR
            )
        );
    }
}

// Подключение в RouterFactory:
// use Amp\Http\Server\Middleware;
// $protectedHandler = Middleware\stackMiddleware($handler->getHandler(), new AuthorizationMiddleware());
// $router->addRoute('GET', '/metrics', $protectedHandler);
