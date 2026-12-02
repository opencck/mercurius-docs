# Тестирование в OpenCCK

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

## phpunit.xml

```xml
<?xml version="1.0" encoding="utf-8"?>
<phpunit xmlns:xsi="http://www.w3.org/2001/XMLSchema-instance"
         xsi:noNamespaceSchemaLocation="https://schema.phpunit.de/9.5/phpunit.xsd"
         bootstrap="vendor/autoload.php"
         colors="true">
    <testsuites>
        <testsuite name="Tests">
            <directory>test</directory>
        </testsuite>
    </testsuites>
</phpunit>
```

## AsyncTest — базовый класс

```php
<?php
declare(strict_types=1);

namespace OpenCCK\Test;

use Amp\PHPUnit\AsyncTestCase;
use OpenCCK\Infrastructure\API\App;

abstract class AsyncTest extends AsyncTestCase {
    protected function setUp(): void {
        parent::setUp();
        // Инициализировать App перед каждым тестом
        App::getInstance();
    }

    protected function tearDown(): void {
        parent::tearDown();
        // Очистить модули после теста
        // App::reset(); // если реализован
    }
}
```

## Тест HTTP-сервера

```php
<?php
declare(strict_types=1);

namespace OpenCCK\Test;

use Amp\Http\Client\HttpClientBuilder;
use Amp\Http\Client\Request;
use OpenCCK\Infrastructure\API\App;
use OpenCCK\Infrastructure\API\Server;

class HttpServerTest extends AsyncTest {
    private const PORT = 1338;

    protected function setUp(): void {
        parent::setUp();
        App::getInstance()->addHandler(fn($app) => Server::getInstance())->start();
    }

    /** @runInSeparateProcess */
    public function testGetRequest(): void {
        $client = HttpClientBuilder::buildDefault();
        $request = new Request('http://localhost:' . self::PORT . '/');
        $response = $client->request($request);

        $this->assertEquals(200, $response->getStatus());
        $body = $response->getBody()->buffer();
        $this->assertNotEmpty($body);
    }

    /** @runInSeparateProcess */
    public function testMetricsEndpoint(): void {
        $client = HttpClientBuilder::buildDefault();
        $response = $client->request(new Request('http://localhost:' . self::PORT . '/metrics'));

        $this->assertEquals(200, $response->getStatus());
        $body = $response->getBody()->buffer();
        $this->assertStringContainsString('# TYPE', $body);
    }
}
```

## Тест WebSocket-сервера

```php
class WsServerTest extends AsyncTest {
    private const PORT = 1339;

    /** @runInSeparateProcess */
    public function testConnectionWithSending(): void {
        // Запустить сервер с WS
        App::getInstance()
            ->addHandler(fn($app) => Server::getInstance())
            ->start();

        $connector = new Rfc6455Connector(new HttpClientBuilder());
        $connection = $connector->connect('ws://localhost:' . self::PORT . '/ws')->getConnection();

        EventLoop::queue(function () use ($connection) {
            $connection->send('Hello WS');
        });

        $message = $connection->receive();
        $this->assertEquals('Hello WS', $message->read());
        $connection->close();
    }
}
```

## Тест Service

```php
/** @runInSeparateProcess */
class UserServiceTest extends AsyncTest {
    private UserService $service;

    protected function setUp(): void {
        parent::setUp();
        $this->service = UserService::getInstance();
    }

    public function testRegisterNewUser(): void {
        $user = $this->service->register('testuser_' . time(), 'password123');
        $this->assertNotNull($user);
        $this->assertGreaterThan(0, $user->id);
    }

    public function testLoginWithValidCredentials(): void {
        $username = 'testuser_' . time();
        $this->service->register($username, 'password123');
        $user = $this->service->checkLogin($username, 'password123');
        $this->assertEquals($username, $user->username);
    }

    public function testLoginWithInvalidPassword(): void {
        $this->expectException(\Exception::class);
        $this->expectExceptionCode(401);
        $this->service->checkLogin('nonexistent', 'wrong');
    }
}
```

## Тест EventDispatcher

```php
class EventDispatcherTest extends AsyncTest {
    /** @runInSeparateProcess */
    public function testEventDispatch(): void {
        $dispatcher = App::getInstance()->getDispatcher();
        $received = null;

        $dispatcher->addEventListener(CandleEvent::class, function (CandleEvent $event) use (&$received) {
            $received = $event->candle;
        });

        $candle = new CandleEntity('SBER', '1min', /* ... */);
        $dispatcher->dispatch(new CandleEvent($candle));

        $this->assertSame($candle, $received);
    }

    /** @runInSeparateProcess */
    public function testOnceListener(): void {
        $dispatcher = App::getInstance()->getDispatcher();
        $callCount = 0;

        $dispatcher->addEventListener(
            SignalEvent::class,
            function () use (&$callCount) { $callCount++; },
            once: true
        );

        $dispatcher->dispatch(new SignalEvent('SBER', 'cross', 1.0));
        $dispatcher->dispatch(new SignalEvent('SBER', 'cross', 0.0));

        $this->assertEquals(1, $callCount);
    }

    /** @runInSeparateProcess */
    public function testStopPropagation(): void {
        $dispatcher = App::getInstance()->getDispatcher();
        $secondCalled = false;

        $dispatcher->addEventListener(SignalEvent::class, function (SignalEvent $event) {
            $event->stopPropagation();
        });
        $dispatcher->addEventListener(SignalEvent::class, function () use (&$secondCalled) {
            $secondCalled = true;
        });

        $dispatcher->dispatch(new SignalEvent('SBER', 'test', 0.0));
        $this->assertFalse($secondCalled);
    }
}
```

## Запуск тестов

```bash
# Все тесты
vendor/bin/phpunit

# Один тест
vendor/bin/phpunit --filter testGetRequest

# Один файл
vendor/bin/phpunit test/HttpServerTest.php

# С verbose output
vendor/bin/phpunit --verbose
```

## @runInSeparateProcess

Аннотация `@runInSeparateProcess` нужна для тестов, которые:
- Запускают сервер (создают socket)
- Используют Singleton (App, Server, Services)
- Имеют side effects через EventLoop

Без неё тесты в рамках одного процесса мешают друг другу из-за singleton state.
