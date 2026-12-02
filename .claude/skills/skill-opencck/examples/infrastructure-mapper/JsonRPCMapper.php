<?php
declare(strict_types=1);

namespace OpenCCK\Infrastructure\Mapper;

use Amp\Http\Server\Router;
use OpenCCK\App\Controller\AbstractController;
use function Amp\async;
use function Amp\Future\await;

/**
 * JSON-RPC 2.0 mapper.
 *
 * Паттерны:
 * - Static методы (не нужен instance)
 * - Поддержка batch-запросов (массив)
 * - Async выполнение всех запросов через async()
 * - Стандартный JSON-RPC конверт {jsonrpc, result/error, id}
 */
final class JsonRPCMapper implements MapperInterface {
    public static function getDefaultHeaders(): array {
        return ['content-type' => 'application/json; charset=utf-8'];
    }

    public static function result(mixed $data): array {
        return ['jsonrpc' => '2.0', 'result' => $data, 'id' => null];
    }

    public static function error(mixed $data): array {
        return ['jsonrpc' => '2.0', 'error' => $data, 'id' => null];
    }

    public static function mapBody(mixed $data): string {
        return json_encode($data, JSON_THROW_ON_ERROR | JSON_UNESCAPED_UNICODE);
    }

    public static function map(
        AbstractController $controller,
        string $method = 'default'
    ): string {
        $request = $controller->getRequest();
        $bodyContent = $request->getBody()->buffer();
        $data = !empty($bodyContent)
            ? json_decode($bodyContent, false, 512, JSON_THROW_ON_ERROR)
            : null;

        // Метод из route args (URL-based routing)
        $routeArgs = $request->getAttribute(Router::class) ?? [];
        $routeMethod = $routeArgs['method'] ?? null;

        $executions = static::getExecutions($controller, $data, $routeMethod ?? $method);

        $results = [];
        $futures = array_map(
            fn($exec) => async(function () use ($exec, &$results) {
                try {
                    $result = ($exec['closure'])();
                    $results[] = [...static::result($result), 'id' => $exec['id']];
                } catch (\Throwable $e) {
                    $results[] = [...static::error([
                        'message' => $e->getMessage(),
                        'code' => $e->getCode() ?: 500,
                    ]), 'id' => $exec['id']];
                }
            }),
            $executions
        );
        await($futures);

        return static::mapBody(count($results) === 1 ? $results[0] : $results);
    }

    public static function getExecutions(
        AbstractController $controller,
        mixed $data,
        string $defaultMethod
    ): array {
        if (is_array($data)) {
            return array_map(fn($item) => [
                'id' => $item->id ?? null,
                'closure' => fn() => $controller->execute($item->method ?? $defaultMethod, $item->params ?? []),
            ], $data);
        }

        return [[
            'id' => $data->id ?? null,
            'closure' => fn() => $controller->execute($data->method ?? $defaultMethod, $data->params ?? []),
        ]];
    }
}
