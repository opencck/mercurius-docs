#!/usr/bin/env php
<?php declare(strict_types=1);

/**
 * AMPHP v3 Demo Server — runnable CLI script.
 *
 * Usage:
 *   php scripts/server-demo.php
 *   php scripts/server-demo.php --port=9090
 *
 * Listens on http://localhost:8080 (or --port=N) and serves:
 *   GET /             → 200 "AMPHP v3 demo running"
 *   GET /api/status   → JSON status
 *   GET /api/echo?q=  → JSON echo of query param
 *
 * Requires (run from project root with vendor/ installed):
 *   composer require revolt/event-loop amphp/amp
 *   composer require amphp/http-server
 *   composer require amphp/http-server-router
 *   composer require monolog/monolog
 */

require __DIR__ . '/../vendor/autoload.php';

use Amp\Http\HttpStatus;
use Amp\Http\Server\DefaultErrorHandler;
use Amp\Http\Server\Request;
use Amp\Http\Server\RequestHandler;
use Amp\Http\Server\RequestHandler\ClosureRequestHandler;
use Amp\Http\Server\Response;
use Amp\Http\Server\Router;
use Amp\Http\Server\SocketHttpServer;
use Monolog\Handler\StreamHandler;
use Monolog\Logger;
use function Amp\trapSignal;

// ── Parse CLI args ────────────────────────────────────────────────────────────

$options = getopt('', ['port:']);
$port    = (int) ($options['port'] ?? 8080);
$address = "0.0.0.0:$port";

// ── Bootstrap ─────────────────────────────────────────────────────────────────

$logger = new Logger('demo');
$logger->pushHandler(new StreamHandler(STDOUT));

$server       = SocketHttpServer::createForDirectAccess($logger);
$errorHandler = new DefaultErrorHandler();
$router       = new Router($server, $logger, $errorHandler);

// ── Routes ────────────────────────────────────────────────────────────────────

$router->addRoute('GET', '/', new class implements RequestHandler {
    public function handleRequest(Request $request): Response
    {
        return new Response(
            status: HttpStatus::OK,
            headers: ['Content-Type' => 'text/plain'],
            body: "AMPHP v3 demo running. Try /api/status or /api/echo?q=hello\n",
        );
    }
});

$router->addRoute('GET', '/api/status', new class implements RequestHandler {
    public function handleRequest(Request $request): Response
    {
        return new Response(
            status: HttpStatus::OK,
            headers: ['Content-Type' => 'application/json'],
            body: json_encode([
                'status'    => 'ok',
                'php'       => PHP_VERSION,
                'timestamp' => time(),
            ], JSON_THROW_ON_ERROR),
        );
    }
});

$router->addRoute('GET', '/api/echo', new ClosureRequestHandler(
    function (Request $request): Response {
        $q = $request->getQueryParameter('q') ?? '';
        return new Response(
            status: HttpStatus::OK,
            headers: ['Content-Type' => 'application/json'],
            body: json_encode(['echo' => $q, 'upper' => strtoupper($q)], JSON_THROW_ON_ERROR),
        );
    },
));

// ── Start ──────────────────────────────────────────────────────────────────────

$server->expose($address);
$server->start($router, $errorHandler);

$logger->info("Demo server listening on http://$address");
$logger->info('Press Ctrl+C to stop.');

// ── Shutdown ───────────────────────────────────────────────────────────────────

if (extension_loaded('pcntl')) {
    trapSignal([\SIGTERM, \SIGINT]);
    $server->stop();
    $logger->info('Server stopped.');
} else {
    // Windows: runs until the process is killed
    \Revolt\EventLoop::run();
}
