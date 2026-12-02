#!/usr/bin/env php
<?php declare(strict_types=1);

/**
 * AMPHP v3 HTTP Client demo — runnable CLI script.
 *
 * Usage:
 *   php scripts/http-client-demo.php
 *   php scripts/http-client-demo.php https://httpbin.org/get
 *
 * Demonstrates:
 *   - Simple GET request
 *   - Parallel requests with timeout
 *   - ConnectionLimitingPool
 *
 * Requires:
 *   composer require revolt/event-loop amphp/amp amphp/http-client
 */

require __DIR__ . '/../vendor/autoload.php';

use Amp\Future;
use Amp\Http\Client\Connection\ConnectionLimitingPool;
use Amp\Http\Client\HttpClientBuilder;
use Amp\Http\Client\Request as HttpRequest;
use Amp\TimeoutCancellation;
use function Amp\async;

// ── Single GET ─────────────────────────────────────────────────────────────────

$url    = $argv[1] ?? 'https://httpbin.org/get';
$client = HttpClientBuilder::buildDefault();

echo "GET $url\n";

$response = $client->request(new HttpRequest($url), new TimeoutCancellation(10.0));
$body     = $response->getBody()->buffer();

echo "Status : " . $response->getStatus() . "\n";
echo "Length : " . strlen($body) . " bytes\n";

// ── Parallel GET ───────────────────────────────────────────────────────────────

$urls = [
    'https://httpbin.org/status/200',
    'https://httpbin.org/status/201',
    'https://httpbin.org/status/202',
];

echo "\nParallel requests:\n";

$futures = array_map(
    fn(string $u) => async(function () use ($client, $u): array {
        $r = $client->request(new HttpRequest($u), new TimeoutCancellation(10.0));
        $r->getBody()->buffer(); // must consume body
        return ['url' => $u, 'status' => $r->getStatus()];
    }),
    $urls,
);

$results = Future\await($futures);

foreach ($results as $result) {
    printf("  %s → %d\n", $result['url'], $result['status']);
}

// ── Connection-limited pool ────────────────────────────────────────────────────

echo "\nWith ConnectionLimitingPool (max 1 connection per host):\n";

$pooledClient = (new HttpClientBuilder())
    ->usingPool(ConnectionLimitingPool::byAuthority(1))
    ->build();

$start   = microtime(true);
$futures = array_map(
    fn(string $u) => async(function () use ($pooledClient, $u): int {
        $r = $pooledClient->request(new HttpRequest($u), new TimeoutCancellation(10.0));
        $r->getBody()->buffer();
        return $r->getStatus();
    }),
    $urls,
);

$statuses = Future\await($futures);
$elapsed  = round((microtime(true) - $start) * 1000);

printf("  Statuses: [%s] in %dms\n", implode(', ', $statuses), $elapsed);
