<?php declare(strict_types=1);

/**
 * AMPHP v3 WebSocket handler templates.
 *
 * Two patterns:
 *   1. EchoHandler       — receives messages, sends responses (bidirectional)
 *   2. PushOnlyHandler   — server pushes data, drains incoming messages
 *
 * Important: WebsocketClient is from amphp/websocket (Amp\Websocket),
 * NOT from amphp/websocket-server.
 *
 * Packages required:
 *   composer require amphp/websocket-server
 *   composer require amphp/websocket  (pulled in automatically as a dependency)
 */

use Amp\Http\Server\Request;
use Amp\Http\Server\Response;
use Amp\Websocket\Server\AllowOriginAcceptor;
use Amp\Websocket\Server\Websocket;
use Amp\Websocket\Server\WebsocketClientGateway;
use Amp\Websocket\Server\WebsocketClientHandler;
use Amp\Websocket\WebsocketClient;
use function Amp\async;
use function Amp\delay;

// ── Pattern 1: Echo handler (bidirectional) ────────────────────────────────────

final class EchoHandler implements WebsocketClientHandler
{
    public function handleClient(
        WebsocketClient $client,
        Request $request,
        Response $response,
    ): void {
        // receive() returns null when the client disconnects
        while ($message = $client->receive()) {
            $text = $message->buffer();

            // Echo back in uppercase
            $client->sendText(strtoupper($text));
            // For binary: $client->sendBinary($data);
        }
    }
}

// ── Pattern 2: Push-only handler (server → client, drain incoming) ─────────────

final class PushOnlyHandler implements WebsocketClientHandler
{
    public function __construct(
        private readonly float $intervalSec = 1.0,
    ) {}

    public function handleClient(
        WebsocketClient $client,
        Request $request,
        Response $response,
    ): void {
        // Sender fiber: push data to the client on a schedule
        $sender = async(function () use ($client): void {
            while (!$client->isClosed()) {
                $client->sendText(json_encode(
                    ['time' => date('Y-m-d H:i:s'), 'timestamp' => time()],
                    JSON_THROW_ON_ERROR,
                ));
                delay($this->intervalSec);
            }
        });

        // REQUIRED: drain incoming messages to prevent receive buffer deadlock.
        // If you don't consume messages, the client's TCP buffer fills up and
        // the connection hangs.
        while ($client->receive() !== null) {
            // Intentionally ignore all incoming messages
        }

        // Client disconnected — suppress unhandled exception from the sender fiber
        // (it may throw because isClosed() wasn't checked before sendText())
        $sender->ignore();
    }
}

// ── Pattern 3: Broadcast gateway ──────────────────────────────────────────────

$gateway = new WebsocketClientGateway();

$broadcastHandler = new class($gateway) implements WebsocketClientHandler {
    public function __construct(
        private readonly WebsocketClientGateway $gateway,
    ) {}

    public function handleClient(
        WebsocketClient $client,
        Request $request,
        Response $response,
    ): void {
        // addClient() automatically removes the client when it disconnects
        $this->gateway->addClient($client);

        // Broadcast every message from this client to ALL connected clients
        while ($message = $client->receive()) {
            $this->gateway->broadcastText($message->buffer());
        }
    }
};

// Push from anywhere outside a handler:
// $gateway->broadcastText(json_encode(['type' => 'update', 'data' => $payload], JSON_THROW_ON_ERROR));
// $gateway->broadcastBinary($binaryData);

// ── Wire up (inside server bootstrap) ─────────────────────────────────────────

// $websocket = new Websocket(
//     httpServer:    $server,
//     logger:        $logger,
//     acceptor:      new AllowOriginAcceptor(['https://example.com', 'http://localhost:8080']),
//     clientHandler: new PushOnlyHandler(intervalSec: 1.0),
// );
// $router->addRoute('GET', '/ws', $websocket);
