# Singleton паттерн в OpenCCK

## Назначение

Singleton обеспечивает единственный экземпляр класса в пределах event loop. Используется для:

- **App** — центральный bootstrap
- **Server** — HTTP-сервер
- **Service** — бизнес-сервисы (UserService, FileUploadService)
- **Storage** — хранилища с периодическим сохранением
- **Module** — модули приложения
- **Channel** — WebSocket pub/sub каналы

## Базовая реализация

```php
final class App {
    private static App $_instance;

    private function __construct() {
        // Инициализация
    }

    public static function getInstance(): self {
        return self::$_instance ??= new self();
    }
}
```

## Singleton для Service

```php
// ServiceInterface — пустой маркерный интерфейс, AbstractService НЕ существует в core.
// Каждый сервис реализует Singleton самостоятельно:
final class UserService implements ServiceInterface {
    private static self $_instance;

    private function __construct() {
        // Инициализация: создание Repository, подписка на события и т.д.
    }

    public static function getInstance(): self {
        return self::$_instance ??= new self();
    }
}
```

## Singleton для Module (AbstractAppModule)

```php
abstract class AbstractAppModule implements AppModuleInterface {
    private static array $_instances = [];

    public static function getInstance(...$args): static {
        return static::$_instances[static::class] ??= new static(...$args);
    }

    public function start(): void {}
    public function stop(): void {}
}
```

## Singleton для Channel

```php
abstract class AbstractChannel implements ChannelInterface {
    protected static self $_instance;

    public static function getInstance(
        WebsocketGateway $gateway = new WebsocketClientGateway(),
        MapperInterface $mapper = new JsonRPCMapper()
    ): self {
        return self::$_instance ??= new static($gateway, $mapper);
    }
}
```

## Singleton для Storage с автосохранением

```php
final class MainStorage extends AbstractStorage {
    private static self $_instance;

    public static function getInstance(): self {
        if (!isset(self::$_instance)) {
            self::$_instance = new self();
            // Автосохранение каждые 60 секунд
            EventLoop::repeat(60, fn() => self::$_instance->save());
        }
        return self::$_instance;
    }
}
```

## Singleton для Server с параметрами

```php
final class Server extends AbstractAppModule {
    private static self $_instance;

    public static function getInstance(
        ?SocketHttpServer $httpServer = null,
        ?MapperInterface $mapper = null,
        ?RouterFactoryInterface $routerFactory = null,
        ?SessionFactory $sessionFactory = null,
        ?ErrorHandler $errorHandler = null,
        ?BindContext $bindContext = null,
        ?LoggerInterface $logger = null
    ): self {
        return self::$_instance ??= new self(
            $httpServer, $mapper, $routerFactory, $sessionFactory,
            $errorHandler, $bindContext, $logger
        );
    }
}
```

## Правила

1. **`??=`** — null-coalescing assignment, создаёт экземпляр только при первом вызове
2. **`static::class`** — ключ для массива `$_instances`, чтобы каждый подкласс имел свой экземпляр
3. **`private function __construct()`** — запрещает создание извне
4. **Параметры конструктора** — передаются только при первом вызове, последующие вызовы возвращают существующий экземпляр
5. **Не используй clone** — Singleton не должен клонироваться

## Доступ к синглтонам

```php
// В любом месте кода:
$logger = App::getLogger();
$dispatcher = App::getInstance()->getDispatcher();
$user = UserService::getInstance()->getById($id);
$storage = MainStorage::getInstance();
```
