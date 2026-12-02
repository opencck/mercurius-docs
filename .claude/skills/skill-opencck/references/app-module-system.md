# App.php — Модульная система OpenCCK

## App — Singleton-оркестратор

`App` — центральный класс, инициализирует всё окружение и запускает модули.

```php
final class App {
    private static App $_instance;
    private EventDispatcher $dispatcher;
    /** @param array<AppModuleInterface> $modules */
    private array $modules;
    private bool $isEventLoopStarted = false;
    private int $connectionLimit = 1000;
    private int $connectionPerIpLimit = 10;

    private function __construct(private ?Logger $logger = null) {
        // 1. define PATH_ROOT если не определён
        // 2. Загрузить .env через Dotenv::createImmutable(PATH_ROOT)->safeLoad()
        // 3. Установить timezone из SYS_TIMEZONE
        // 4. Настроить DB::setDefaultOptions() из MYSQL_* env
        // 5. Инициализировать Logger (если не передан — из COMPOSE_PROJECT_NAME)
        // 6. Читать SYS_CONNECTION_LIMIT, SYS_CONNECTION_LIMIT_PER_IP
        // 7. Инициализировать EventDispatcher
        // 8. Установить EventLoop::setErrorHandler
    }

    public static function getInstance(?Logger $logger = null): self {
        return self::$_instance ??= new self($logger);
    }

    /**
     * Регистрация модуля через замыкание.
     * Closure принимает App $app и возвращает AppModuleInterface.
     */
    public function addHandler(Closure $handler): self {
        $module = $handler($this);
        $this->modules[$module::class] = $module;
        return $this;
    }

    public function start(): void {
        foreach ($this->getModules() as $module) {
            $module->start();
        }
        if (defined('SIGINT') && defined('SIGTERM')) {
            try {
                $signal = trapSignal([SIGINT, SIGTERM]);
                $this->logger->info(sprintf('Received signal %d, stopping server', $signal));
            } catch (UnsupportedFeatureException $e) {
                $this->logger->error($e->getMessage());
            }
            $this->stop();
        } else {
            if (!$this->isEventLoopStarted) {
                $this->isEventLoopStarted = true;
                EventLoop::run();
            }
        }
    }

    public function stop(): void {
        foreach ($this->modules as $module) {
            $module->stop();
        }
    }

    public function getModule($className) { return $this->modules[$className]; }
    public function getModules(): array { return $this->modules; }
    public static function getLogger(): ?Logger { return self::$_instance->logger; }
    public function getDispatcher(): EventDispatcher { return $this->dispatcher; }
    public function getConnectionLimit(): int { return $this->connectionLimit; }
    public function getConnectionPerIpLimit(): int { return $this->connectionPerIpLimit; }
}
```

**Важно**: В реальном коде ядра (`opencck/core`) метод называется `addHandler()`. Метод `addModule()` НЕ существует в ядре. Метод `addService()` НЕ существует в ядре — сервисы создаются как Singleton через `getInstance()` и доступны напрямую.

## AppModuleInterface

Любой модуль реализует этот интерфейс:

```php
interface AppModuleInterface {
    public function start(): void;
    public function stop(): void;
    public static function getInstance(): AppModuleInterface;
}
```

## AbstractAppStrategyModule — с поддержкой Strategy

В проектах со стратегиями Server наследуется от этого базового класса:

```php
abstract class AbstractAppStrategyModule implements AppModuleInterface {
    protected array $strategies = [];

    public function addStrategy(AbstractStrategy $strategy): self {
        $this->strategies[$strategy::class] = $strategy;
        return $this;
    }

    public function getStrategy(string $class): ?AbstractStrategy {
        return $this->strategies[$class] ?? null;
    }
}
```

## Паттерн: addHandler с Closure

Модуль передаётся как замыкание, чтобы получить доступ к `App $app`:

```php
App::getInstance()
    ->addHandler(fn(App $app) => Server::getInstance(...))
    ->addHandler(fn(App $app) => NotificationModule::getInstance())
    ->addHandler(fn(App $app) => DataProcessingModule::getInstance()
        ->addStrategy(new SMAStrategy())
        ->addStrategy(new ExactStrategy()))
    ->start();
```

## Полный index.php

Реальный bootstrap с SocketHttpServer и всеми параметрами:

```php
use Amp\Http\Server\Driver\ConnectionLimitingClientFactory;
use Amp\Http\Server\Driver\ConnectionLimitingServerSocketFactory;
use Amp\Http\Server\Driver\DefaultHttpDriverFactory;
use Amp\Http\Server\Driver\SocketClientFactory;
use Amp\Http\Server\SocketHttpServer;
use Amp\Socket;
use Amp\Sync\LocalSemaphore;
use OpenCCK\Infrastructure\API\App;
use OpenCCK\Infrastructure\API\Handler\HTTPErrorHandler;
use OpenCCK\Infrastructure\API\RouterFactory;
use OpenCCK\Infrastructure\API\Server;
use OpenCCK\Infrastructure\Mapper\JsonRPCMapper;
use function OpenCCK\parseBytes;

require __DIR__ . '/vendor/autoload.php';

App::getInstance()
    ->addHandler(fn(App $app) => Server::getInstance(
        httpServer: new SocketHttpServer(
            logger:              $app->getLogger(),
            serverSocketFactory: new ConnectionLimitingServerSocketFactory(
                new LocalSemaphore($app->getConnectionLimit())
            ),
            clientFactory: new ConnectionLimitingClientFactory(
                new SocketClientFactory($app->getLogger()),
                $app->getLogger(),
                $app->getConnectionPerIpLimit()
            ),
            httpDriverFactory: new DefaultHttpDriverFactory(
                logger:        $app->getLogger(),
                streamTimeout: 60,
                bodySizeLimit: parseBytes(ini_get('post_max_size'))
            )
        ),
        mapper:        new JsonRPCMapper(),
        routerFactory: new RouterFactory(),
        errorHandler:  new HTTPErrorHandler(),
        bindContext:   (new Socket\BindContext())->withoutTlsContext(),
        logger:        $app->getLogger()
    ))
    ->start();
```

Смотри примеры: [examples/infrastructure-index/](../examples/infrastructure-index/)

## Создание собственного модуля

```php
final class MyModule implements AppModuleInterface {
    private static self $_instance;
    private ?string $timerId = null;

    private function __construct() {}

    public static function getInstance(): self {
        return self::$_instance ??= new self();
    }

    public function start(): void {
        $this->timerId = EventLoop::repeat(60, fn() => $this->tick());
        App::getLogger()?->info('MyModule started');
    }

    public function stop(): void {
        if ($this->timerId !== null) {
            EventLoop::cancel($this->timerId);
        }
        App::getLogger()?->info('MyModule stopped');
    }

    private function tick(): void {
        // периодическая логика
    }
}
```

Смотри примеры: [examples/infrastructure-module/](../examples/infrastructure-module/)

## Инициализация Logger

```php
use Amp\ByteStream\WritableResourceStream;
use Amp\Log\ConsoleFormatter;
use Amp\Log\StreamHandler;
use Monolog\Logger;

$handler = new StreamHandler(new WritableResourceStream(STDOUT));
$handler->setFormatter(new ConsoleFormatter());
$logger = new Logger('app');
$logger->pushHandler($handler);
```

## Обработчик ошибок EventLoop

```php
EventLoop::setErrorHandler(function (\Throwable $e) use ($logger) {
    $logger->error($e->getMessage());
});
```

## Доступ к App из любого места

```php
// В любом сервисе или обработчике:
$logger = App::getLogger();
$dispatcher = App::getInstance()->getDispatcher();
```
