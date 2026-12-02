# Тестирование

Подробное описание: [references/testing.md](../references/testing.md)

## Зависимости

```json
{
    "require-dev": {
        "phpunit/phpunit": "^9",
        "amphp/phpunit-util": "^3",
        "amphp/http-client": "v5.0.1",
        "amphp/websocket-client": "v2.0.0"
    }
}
```

## AsyncTest — базовый класс

```php
abstract class AsyncTest extends AsyncTestCase {
    protected function setUp(): void {
        parent::setUp();
        App::getInstance();
    }
}
```

## Запуск

```bash
vendor/bin/phpunit                           # все тесты
vendor/bin/phpunit --filter testGetRequest   # один тест
vendor/bin/phpunit test/HttpServerTest.php   # один файл
```

## `@runInSeparateProcess`

Нужен для тестов, которые используют Singleton (App, Server), создают sockets, или имеют side effects через EventLoop.

## Типы тестов

1. **HTTP Server** — запуск сервера + HTTP-клиент
2. **WebSocket** — Rfc6455Connector + подключение к ws://
3. **Service** — unit-тесты бизнес-логики
4. **EventDispatcher** — подписка + dispatch + assert
