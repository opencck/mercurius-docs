# Асинхронное тестирование

## Зависимости

```json
{
    "require-dev": {
        "phpunit/phpunit": "^9.5|^10.0",
        "amphp/phpunit-util": "^3.0"
    }
}
```

## AsyncTestCase

Все тесты для async-кода наследуют `Amp\PHPUnit\AsyncTestCase`:

```php
<?php
declare(strict_types=1);

namespace OpenCCK\Test;

use Amp\PHPUnit\AsyncTestCase;

class ServiceTest extends AsyncTestCase {
    public function testAsyncOperation(): void {
        // Тест выполняется внутри Revolt Event Loop
        // Можно использовать delay(), async(), Future и т.д.
        $result = UserService::getInstance()->getById(1);
        $this->assertNotNull($result);
    }
}
```

## Тестирование сервисов

```php
class UserServiceTest extends AsyncTestCase {
    private UserService $service;

    protected function setUp(): void {
        parent::setUp();
        $this->service = UserService::getInstance();
    }

    public function testGetById(): void {
        $user = $this->service->getById(1);
        $this->assertInstanceOf(User::class, $user);
        $this->assertEquals(1, $user->getId());
    }

    public function testGetAll(): void {
        $users = $this->service->getAll();
        $this->assertIsArray($users);
        $this->assertContainsOnlyInstancesOf(User::class, $users);
    }
}
```

## Тестирование с HTTP-клиентом

```php
use Amp\Http\Client\HttpClient;
use Amp\Http\Client\HttpClientBuilder;
use Amp\Http\Client\Request;

class APITest extends AsyncTestCase {
    private HttpClient $client;

    protected function setUp(): void {
        parent::setUp();
        $this->client = HttpClientBuilder::buildDefault();
    }

    public function testHealthCheck(): void {
        $request = new Request('http://localhost:8080/');
        $response = $this->client->request($request);

        $this->assertEquals(200, $response->getStatus());

        $body = json_decode($response->getBody()->buffer(), true);
        $this->assertEquals('ok', $body['status']);
    }

    public function testApiEndpoint(): void {
        $request = new Request('http://localhost:8080/api/main', 'POST');
        $request->setHeader('Content-Type', 'application/json');
        $request->setBody(json_encode([
            'method' => 'default',
            'params' => []
        ]));

        $response = $this->client->request($request);
        $this->assertEquals(200, $response->getStatus());
    }
}
```

## Тестирование с таймаутом

```php
use Amp\TimeoutCancellation;

class TimeoutTest extends AsyncTestCase {
    public function testWithTimeout(): void {
        $this->setTimeout(5); // Тест должен завершиться за 5 секунд

        $result = someAsyncOperation();
        $this->assertNotNull($result);
    }
}
```

## Тестирование Repository (drift-dbal)

```php
class UserRepositoryTest extends AsyncTestCase {
    private UserRepository $repository;

    protected function setUp(): void {
        parent::setUp();
        $this->repository = new UserRepository();
    }

    public function testGet(): void {
        $users = $this->repository->get(['role' => 'admin']);
        $this->assertIsArray($users);
    }

    public function testSave(): void {
        $user = UserFactory::create([
            'username' => 'test_user',
            'email' => 'test@example.com',
        ]);
        $result = $this->repository->save($user);
        $this->assertNotNull($result);
    }
}
```

## @runInSeparateProcess

Тесты, которые инициализируют App или Server (singleton-ы), должны запускаться в отдельном процессе:

```php
/**
 * @runInSeparateProcess
 */
class AppTest extends AsyncTestCase {
    public function testAppInitialization(): void {
        define('PATH_ROOT', dirname(__DIR__));
        $app = App::getInstance();
        $this->assertNotNull(App::getLogger());
        $this->assertNotNull($app->getDispatcher());
    }
}
```

## Структура тестов

```
test/
├── Domain/
│   ├── Entity/
│   │   └── UserTest.php
│   └── Factory/
│       └── UserFactoryTest.php
├── App/
│   └── Service/
│       └── UserServiceTest.php
├── Infrastructure/
│   └── API/
│       └── APITest.php
└── bootstrap.php
```

## phpunit.xml

```xml
<?xml version="1.0" encoding="utf-8"?>
<phpunit bootstrap="vendor/autoload.php" colors="true">
    <testsuites>
        <testsuite name="Tests">
            <directory>test</directory>
        </testsuite>
    </testsuites>
</phpunit>
```

Смотри: [references/testing.md](testing.md), [templates/phpunit.xml](../templates/phpunit.xml)
