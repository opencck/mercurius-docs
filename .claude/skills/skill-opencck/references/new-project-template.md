# Шаблон нового проекта на OpenCCK

## Минимальный composer.json

```json
{
    "name": "myorg/myproject",
    "description": "My OpenCCK project",
    "version": "1.0.0",
    "license": "MIT",
    "require": {
        "opencck/server": "v1.1.1",
        "vlucas/phpdotenv": "^5.5"
    },
    "require-dev": {
        "phpunit/phpunit": "^9",
        "amphp/phpunit-util": "^3",
        "amphp/http-client": "v5.0.1"
    },
    "autoload": {
        "files": ["src/functions.php"],
        "psr-4": {
            "OpenCCK\\": ["src/"]
        }
    },
    "autoload-dev": {
        "psr-4": {
            "OpenCCK\\Test\\": ["test/"]
        }
    }
}
```

## Минимальный index.php

```php
<?php
declare(strict_types=1);

use OpenCCK\Infrastructure\API\App;
use OpenCCK\Infrastructure\API\Server;

require_once __DIR__ . '/vendor/autoload.php';

define('PATH_ROOT', __DIR__);

App::getInstance()
    ->addHandler(fn(App $app) => Server::getInstance())
    ->start();
```

## src/functions.php

```php
<?php
declare(strict_types=1);

namespace OpenCCK;

function getEnv(string $key): ?string {
    if (!isset($_ENV[$key])) return null;
    if (preg_match('/^"(.*)"$/i', $_ENV[$key], $matches)) {
        return $matches[1];
    }
    return $_ENV[$key];
}

function dbg(mixed $mixed, bool $exit = true): void {
    echo php_sapi_name() === 'cli'
        ? print_r($mixed, true) . "\n"
        : '<pre>' . htmlspecialchars(print_r($mixed, true)) . '</pre>';
    if ($exit) exit();
}
```

## src/Infrastructure/API/Server.php

```php
<?php
declare(strict_types=1);

namespace OpenCCK\Infrastructure\API;

use Amp\Http\Server\DefaultErrorHandler;
use Amp\Http\Server\Driver\ConnectionLimitingClientFactory;
use Amp\Http\Server\Driver\ConnectionLimitingServerSocketFactory;
use Amp\Http\Server\Driver\SocketClientFactory;
use Amp\Http\Server\Router;
use Amp\Http\Server\SocketHttpServer;
use Amp\Socket;
use Amp\Sync\LocalSemaphore;
use OpenCCK\Infrastructure\API\Handler\HTTPErrorHandler;
use OpenCCK\Infrastructure\API\Handler\HTTPHandler;
use function OpenCCK\getEnv;

final class Server implements AppModuleInterface {
    private static Server $_instance;

    private function __construct() {}

    public static function getInstance(): self {
        return self::$_instance ??= new self();
    }

    public function start(): void {
        $logger = App::getLogger();

        $serverSocketFactory = new ConnectionLimitingServerSocketFactory(
            new LocalSemaphore((int) (getEnv('SYS_CONNECTION_LIMIT') ?: 1000))
        );
        $clientFactory = new ConnectionLimitingClientFactory(
            new SocketClientFactory($logger),
            $logger,
            (int) (getEnv('SYS_CONNECTION_LIMIT_PER_IP') ?: 10)
        );

        $httpServer = new SocketHttpServer($logger, $serverSocketFactory, $clientFactory);
        $errorHandler = new HTTPErrorHandler();
        $router = new Router($httpServer, $logger, $errorHandler);

        // Маршруты
        $httpHandler = HTTPHandler::getInstance($logger);
        $router->addRoute('GET', '/', $httpHandler->getHandler('main'));
        $router->addRoute('GET', '/api/{controller}', $httpHandler->getHandler());
        $router->addRoute('POST', '/api/{controller}', $httpHandler->getHandler());

        $httpServer->expose(new Socket\InternetAddress(
            getEnv('HTTP_HOST') ?: '0.0.0.0',
            (int) (getEnv('HTTP_PORT') ?: 8080)
        ));
        $httpServer->start($router, $errorHandler);

        $logger?->info('Server started on ' . (getEnv('HTTP_HOST') ?: '0.0.0.0') . ':' . (getEnv('HTTP_PORT') ?: 8080));
    }

    public function stop(): void {}
}
```

## src/App/Controller/MainController.php

```php
<?php
declare(strict_types=1);

namespace OpenCCK\App\Controller;

use Amp\Http\Server\Request;
use Amp\Http\HttpStatus;

final class MainController extends AbstractController {
    public function __construct(Request $request, array $headers = []) {
        parent::__construct($request, $headers);
    }

    public function getBody(): string {
        return json_encode([
            'status' => 'ok',
            'message' => 'OpenCCK Server running',
            'timestamp' => time(),
        ], JSON_THROW_ON_ERROR | JSON_UNESCAPED_UNICODE);
    }
}
```

## .env.example

```bash
HTTP_HOST=0.0.0.0
HTTP_PORT=8080
HTTP_DOCUMENT_ROOT=public
SYS_TIMEZONE=Europe/Moscow
SYS_MEMORY_LIMIT=1024M
SYS_CONNECTION_LIMIT=1000
SYS_CONNECTION_LIMIT_PER_IP=10
SYS_SECRET=change_me
DEBUG=false
AMP_DEBUG=false
```

## Dockerfile

```dockerfile
FROM php:8.1-cli

RUN apt-get update && apt-get install -y libev-dev git unzip \
    && rm -rf /var/lib/apt/lists/*

RUN docker-php-ext-install pcntl sockets
RUN pecl install ev && docker-php-ext-enable ev

COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

RUN echo "opcache.jit_buffer_size=256M" >> /usr/local/etc/php/php.ini \
    && echo "opcache.jit=1255" >> /usr/local/etc/php/php.ini \
    && echo "memory_limit=1024M" >> /usr/local/etc/php/php.ini

WORKDIR /app
COPY composer.json ./
RUN composer install --no-dev --optimize-autoloader
COPY . .

EXPOSE 8080
CMD ["php", "index.php"]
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

## Структура папок — создать вручную

```bash
mkdir -p src/Domain/Entity
mkdir -p src/Domain/Factory
mkdir -p src/Domain/Repository
mkdir -p src/App/Controller
mkdir -p src/App/Service
mkdir -p src/App/Event
mkdir -p src/Infrastructure/API/Handler
mkdir -p src/Infrastructure/API/Middleware
mkdir -p src/Infrastructure/Mapper
mkdir -p src/Infrastructure/Storage
mkdir -p src/Infrastructure/Task
mkdir -p test
mkdir -p public
mkdir -p storage
mkdir -p config
```

## Запуск

```bash
composer install
cp .env.example .env
php index.php
# или
docker-compose up -d
```
