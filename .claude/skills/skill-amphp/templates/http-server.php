<?php declare(strict_types=1);

/**
 * Minimal AMPHP v3 HTTP server template.
 *
 * Packages required:
 *   composer require revolt/event-loop amphp/amp
 *   composer require amphp/http-server
 *   composer require amphp/http-server-router
 *   composer require amphp/http-server-static-content
 *   composer require monolog/monolog
 */

use Amp\Http\HttpStatus;
use Amp\Http\Server\DefaultErrorHandler;
use Amp\Http\Server\Middleware;
use Amp\Http\Server\Request;
use Amp\Http\Server\RequestHandler;
use Amp\Http\Server\RequestHandler\ClosureRequestHandler;
use Amp\Http\Server\Response;
use Amp\Http\Server\Router;
use Amp\Http\Server\SocketHttpServer;
use Amp\Http\Server\StaticContent\DocumentRoot;
use Amp\Http\Server\StaticContent\StaticResource;
use Monolog\Handler\StreamHandler;
use Monolog\Logger;
use function Amp\Http\Server\Middleware\stackMiddleware;
use function Amp\trapSignal;

require __DIR__ . '/vendor/autoload.php';

// ── Logger ────────────────────────────────────────────────────────────────────

$logger = new Logger('server');
$logger->pushHandler(new StreamHandler(STDOUT));

// ── HTTP server ───────────────────────────────────────────────────────────────

$server       = SocketHttpServer::createForDirectAccess($logger);
$errorHandler = new DefaultErrorHandler();

$server->expose('0.0.0.0:8080');

// ── Router ────────────────────────────────────────────────────────────────────

$router = new Router($server, $logger, $errorHandler);

// Static route
$router->addRoute('GET', '/api/status', new class implements RequestHandler {
    public function handleRequest(Request $request): Response
    {
        return new Response(
            status: HttpStatus::OK,
            headers: ['Content-Type' => 'application/json'],
            body: json_encode(['status' => 'ok', 'version' => PHP_VERSION], JSON_THROW_ON_ERROR),
        );
    }
});

// Route with URL parameter (FastRoute syntax: {name:pattern})
$router->addRoute('GET', '/api/users/{id:\d+}', new class implements RequestHandler {
    public function handleRequest(Request $request): Response
    {
        $args = $request->getAttribute(Router::class); // ['id' => '42']
        $id   = (int) $args['id'];

        return new Response(
            status: HttpStatus::OK,
            headers: ['Content-Type' => 'application/json'],
            body: json_encode(['id' => $id], JSON_THROW_ON_ERROR),
        );
    }
});

// Inline closure handler
$router->addRoute('POST', '/api/echo', new ClosureRequestHandler(
    function (Request $request): Response {
        $body = $request->getBody()->buffer();

        return new Response(
            status: HttpStatus::OK,
            headers: ['Content-Type' => 'text/plain'],
            body: $body,
        );
    },
));

// 404 fallback for /api/* routes
$router->addRoute('GET', '/api/{path:.*}', new class implements RequestHandler {
    public function handleRequest(Request $request): Response
    {
        return new Response(
            status: HttpStatus::NOT_FOUND,
            headers: ['Content-Type' => 'application/json'],
            body: json_encode(['error' => 'Not Found'], JSON_THROW_ON_ERROR),
        );
    }
});

// Static files: serve public/ directory; SPA fallback to index.html
$docRoot = new DocumentRoot($server, $errorHandler, __DIR__ . '/public');
$docRoot->setFallback(new StaticResource($server, $errorHandler, __DIR__ . '/public/index.html'));
$router->setFallback($docRoot);

// ── Middleware ─────────────────────────────────────────────────────────────────

$handler = stackMiddleware(
    $router,
    // Logging middleware (outermost — wraps everything)
    new class implements Middleware {
        public function handleRequest(Request $request, RequestHandler $next): Response
        {
            $start    = hrtime(true);
            $response = $next->handleRequest($request);
            $ms       = round((hrtime(true) - $start) / 1e6, 1);
            error_log(sprintf(
                '%s %s → %d (%sms)',
                $request->getMethod(),
                $request->getUri()->getPath(),
                $response->getStatus(),
                $ms,
            ));
            return $response;
        }
    },
);

// ── Start ──────────────────────────────────────────────────────────────────────

$server->start($handler, $errorHandler);
$logger->info('Server listening on http://0.0.0.0:8080');

// ── Graceful shutdown ──────────────────────────────────────────────────────────

// On Windows, pcntl is unavailable — trapSignal() would throw "Undefined constant".
// Fall back to EventLoop::run() which runs until the process is killed (Ctrl+C).
if (extension_loaded('pcntl')) {
    trapSignal([\SIGTERM, \SIGINT]);
    $logger->info('Shutting down...');
    $server->stop();
} else {
    \Revolt\EventLoop::run();
}
