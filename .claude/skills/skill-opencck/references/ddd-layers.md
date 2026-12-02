# DDD-слои в OpenCCK

## Полное дерево каталогов

```
project/
├── index.php                        ← Точка входа
├── composer.json
├── Dockerfile
├── docker-compose.yml
├── .env.example
│
├── src/
│   ├── functions.php                ← getEnv(), dbg(), parseBytes()
│   │
│   ├── Domain/
│   │   ├── Entity/
│   │   │   └── User.php            ← readonly свойства, Cycle ORM аннотации
│   │   ├── Factory/
│   │   │   └── UserFactory.php     ← static create() или implements FactoryInterface
│   │   ├── Repository/
│   │   │   └── UserRepository.php  ← extends AbstractRepository
│   │   ├── Strategy/               ← алгоритмы (CandleStrategy, SMAStrategy)
│   │   │   └── AbstractStrategy.php
│   │   └── Channel/                ← pub/sub (только если нужен WS broadcast)
│   │       └── ChatChannel.php
│   │
│   ├── App/
│   │   ├── Controller/
│   │   │   ├── AbstractController.php  ← обычно наследуется из opencck/server
│   │   │   └── MainController.php
│   │   ├── Service/
│   │   │   └── UserService.php     ← Singleton, бизнес-логика
│   │   ├── Event/
│   │   │   └── UserCreatedEvent.php ← extends AbstractEvent
│   │   ├── Helper/
│   │   │   └── Helper.php
│   │   └── Response/               ← DTO для ответов (если нужно)
│   │
│   └── Infrastructure/
│       ├── API/
│       │   ├── App.php             ← обычно из opencck/server
│       │   ├── Server.php          ← implements AppModuleInterface
│       │   ├── RouterFactory.php
│       │   ├── Handler/
│       │   │   ├── HTTPHandler.php
│       │   │   ├── HTTPErrorHandler.php
│       │   │   └── WebsocketHandler.php
│       │   └── Middleware/
│       │       └── AuthorizationMiddleware.php
│       ├── Mapper/
│       │   ├── JsonRPCMapper.php
│       │   └── DefaultMapper.php
│       ├── Storage/
│       │   └── MainStorage.php     ← Singleton, EventLoop::repeat для сохранения
│       └── Task/
│           └── MailTask.php        ← implements TaskInterface (amphp/parallel)
│
├── test/
│   ├── AsyncTest.php               ← base class extends AsyncTestCase
│   └── Service/UserServiceTest.php
│
├── config/                         ← JSON конфиги сервиса
├── storage/                        ← файлы хранилищ (*.json)
├── public/                         ← статические файлы
└── packages/                       ← локальные пакеты (Path repositories)
    └── vendor-name/package-name/
```

## Что куда класть

### Domain/Entity
- Бизнес-объекты с `readonly` свойствами
- Cycle ORM аннотации (`#[Entity]`, `#[Column]`)
- Методы `toArray()`, `toObject()`, `getPrimaryKey()`
- Валидация в сеттерах или конструкторе
- **Не знает про HTTP, БД-драйвер, фреймворк**

### Domain/Factory
- Один метод `create(array $data): EntityInterface`
- Использует `Input` для фильтрации данных
- Безопасные defaults для всех полей
- Может принимать массив или stdClass

### Domain/Repository
- Наследует `AbstractRepository`
- Константа `TABLE = 'table_name'`
- CRUD: `get()`, `getAll()`, `save()`, `update()`, `delete()`
- Дополнительные методы: `getByEmail()`, `getActive()` и т.д.

### Domain/Strategy
- Взаимозаменяемые алгоритмы
- `extends AbstractStrategy`
- Подписываются на события через EventDispatcher

### App/Controller
- Принимает `Request`, возвращает `Response`
- `extends AbstractController` с методом `getBody(): string`
- Использует Services для бизнес-логики
- **Не работает с БД напрямую**

### App/Service
- Singleton (`static getInstance()`)
- Оркестрирует Domain-объекты
- Один сервис — одна зона ответственности
- Зависит от Repository, EventDispatcher

### Infrastructure/API/Server
- Конфигурирует AMPHP SocketHttpServer
- Connection limiting (Semaphore)
- Настраивает Router, Middleware, ErrorHandler
- `implements AppModuleInterface`

### Infrastructure/Storage
- Singleton с JSON-файлом или Redis
- `EventLoop::repeat(N, fn() => $this->save())`
- Методы: `get(key)`, `set(key, value)`, `has(key)`
