# Mapper паттерн в OpenCCK

Mapper отвечает за формат запроса/ответа. Позволяет Controller не знать, как именно
данные сериализуются (JSON-RPC, REST, plain JSON и т.д.).

## MapperInterface

```php
interface MapperInterface {
    // Выполнить контроллер и вернуть тело ответа
    public static function map(AbstractController $controller, string $method): string;
    // Подготовить список исполнений (для batch)
    public static function getExecutions(AbstractController $controller, mixed $data, string $defaultMethod): array;
    // Обернуть в конверт успеха
    public static function result(mixed $data): array;
    // Обернуть в конверт ошибки
    public static function error(mixed $data): array;
    // Сериализовать в строку
    public static function mapBody(mixed $data): string;
    // Заголовки по умолчанию
    public static function getDefaultHeaders(): array;
}
```

## JsonRPCMapper — JSON-RPC 2.0

Используется для WebSocket и REST API с batch-запросами.

```php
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

    public static function map(AbstractController $controller, string $method = 'default'): string {
        $request = $controller->getRequest();
        $body = $request->getBody()->buffer();
        $data = !empty($body) ? json_decode($body, false, 512, JSON_THROW_ON_ERROR) : null;

        // Route args как метод
        $routeArgs = $request->getAttribute(Router::class);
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
                        'code' => $e->getCode(),
                    ]), 'id' => $exec['id']];
                }
            }),
            $executions
        );
        Amp\Future\await($futures);

        return static::mapBody(count($results) === 1 ? $results[0] : $results);
    }

    public static function getExecutions(
        AbstractController $controller,
        mixed $data,
        string $defaultMethod
    ): array {
        // Batch: массив запросов
        if (is_array($data)) {
            return array_map(fn($item) => [
                'id' => $item->id ?? null,
                'closure' => fn() => $controller->execute(
                    $item->method ?? $defaultMethod,
                    $item->params ?? []
                ),
            ], $data);
        }

        // Single request
        return [[
            'id' => $data->id ?? null,
            'closure' => fn() => $controller->execute(
                $data->method ?? $defaultMethod,
                $data->params ?? []
            ),
        ]];
    }
}
```

### Формат запроса JSON-RPC

```json
// Single
{"jsonrpc": "2.0", "method": "list", "params": {"page": 1, "limit": 20}, "id": 1}

// Batch
[
  {"jsonrpc": "2.0", "method": "list", "params": {"page": 1}, "id": 1},
  {"jsonrpc": "2.0", "method": "get", "params": {"id": 42}, "id": 2}
]
```

### Формат ответа JSON-RPC

```json
{"jsonrpc": "2.0", "result": [...], "id": 1}
{"jsonrpc": "2.0", "error": {"message": "Not found", "code": 404}, "id": 1}
```

## DefaultMapper — простой JSON

```php
final class DefaultMapper implements MapperInterface {
    public static function getDefaultHeaders(): array {
        return ['content-type' => 'application/json; charset=utf-8'];
    }

    public static function result(mixed $data): array {
        return ['result' => $data, 'success' => true];
    }

    public static function error(mixed $data): array {
        return ['error' => $data, 'success' => false];
    }

    public static function mapBody(mixed $data): string {
        return json_encode($data, JSON_THROW_ON_ERROR | JSON_UNESCAPED_UNICODE);
    }

    public static function map(AbstractController $controller, string $method = 'default'): string {
        try {
            $result = $controller->execute($method);
            return static::mapBody(static::result($result));
        } catch (\Throwable $e) {
            return static::mapBody(static::error([
                'message' => $e->getMessage(),
                'code' => $e->getCode(),
            ]));
        }
    }

    public static function getExecutions(...): array { return []; }
}
```

## RequestMapper — параметры из URL/Form

Для GET-запросов с query params или POST с form-data:

```php
final class RequestMapper implements MapperInterface {
    public static function map(AbstractController $controller, string $method): string {
        $request = $controller->getRequest();
        $params = [];

        // GET query params
        parse_str($request->getUri()->getQuery(), $params);

        // POST form data
        if ($request->getMethod() === 'POST') {
            $body = $request->getBody()->buffer();
            parse_str($body, $postParams);
            $params = array_merge($params, $postParams);
        }

        try {
            $result = $controller->execute($method, $params);
            return static::mapBody(static::result($result));
        } catch (\Throwable $e) {
            return static::mapBody(static::error($e->getMessage()));
        }
    }
    // ...
}
```

## Выбор Mapper в Server/RouterFactory

```php
// В RouterFactory — разные mapper для разных маршрутов
$jsonHandler = new HTTPHandler(new JsonRPCMapper());
$defaultHandler = new HTTPHandler(new DefaultMapper());

$router->addRoute('POST', '/api/{controller}', $jsonHandler->getHandler());
$router->addRoute('GET', '/api/bot/{method}', $defaultHandler->getHandler());
```
