---
name: opencck
description: >
  Создание и поддержка PHP-проектов на базе opencck/server — async-first фреймворка
  поверх AMPHP v3 и Revolt Event Loop с DDD-архитектурой. Используй этот навык
  ВСЕГДА, когда задача связана с: созданием нового PHP-проекта на opencck, написанием
  контроллера/сервиса/сущности/репозитория/стратегии/модуля, настройкой роутинга
  (HTTP/WebSocket/SSE), работой с Cycle ORM и миграциями, написанием async-кода
  на AMPHP, настройкой Docker для PHP async-сервера, отладкой event loop ошибок,
  рефакторингом под DDD, написанием тестов (AsyncTestCase), созданием Prometheus
  экспортёра или любого другого компонента в архитектуре OpenCCK. Также используй
  при упоминании opencck/server, Revolt EventLoop в контексте PHP, amphp/http-server
  с DDD. Используй навык amphp совместно при написании async-кода.
---

# OpenCCK Skill

OpenCCK — async PHP framework поверх AMPHP v3 + Revolt Event Loop с архитектурой Domain-Driven Design.

## Какой файл читать (выбери по задаче)

| Задача | Читай |
|--------|-------|
| **Новый проект с нуля** | [references/new-project-template.md](references/new-project-template.md), затем [docs/10-new-project-template.md](docs/10-new-project-template.md) |
| **Новый контроллер** | [references/controllers.md](references/controllers.md), пример: [examples/app-controller/](examples/app-controller/) |
| **Admin-контроллер с авторизацией** | [references/admin-controllers.md](references/admin-controllers.md), [references/sessions.md](references/sessions.md) |
| **Новая Entity** | [references/domain-entity.md](references/domain-entity.md), [references/cycle-orm-entities.md](references/cycle-orm-entities.md) |
| **Новый сервис** | [references/service.md](references/service.md) |
| **Новый модуль** | [references/app-module-system.md](references/app-module-system.md), [references/new-module-checklist.md](references/new-module-checklist.md) |
| **Роутинг** | [references/server-router.md](references/server-router.md), примеры: [examples/routing/](examples/routing/) |
| **WebSocket / SSE** | [references/channels.md](references/channels.md), [references/handlers.md](references/handlers.md) |
| **Работа с БД** | [references/drift-dbal-integration.md](references/drift-dbal-integration.md), [references/db-query.md](references/db-query.md) |
| **Миграции** | [references/migration-task.md](references/migration-task.md) |
| **Тесты** | [references/async-testing.md](references/async-testing.md), [references/testing.md](references/testing.md) |
| **Docker** | [references/docker.md](references/docker.md), шаблоны: [templates/](templates/) |
| **Понять архитектуру** | [docs/01-philosophy.md](docs/01-philosophy.md), [references/ddd-layers.md](references/ddd-layers.md) |
| **События** | [references/events.md](references/events.md), [references/event-driven-architecture.md](references/event-driven-architecture.md) |
| **Стратегии** | [references/strategy.md](references/strategy.md), примеры: [examples/domain-strategy/](examples/domain-strategy/) |
| **Prometheus** | [references/prometheus-exporter.md](references/prometheus-exporter.md) |
| **Сессии (HTTP + WS)** | [references/sessions.md](references/sessions.md) |

## Архитектура (всегда в контексте)

### DDD-слои

```
src/
├── Domain/          # Чистая бизнес-логика, без зависимостей от фреймворка
│   ├── Entity/      # readonly свойства, Cycle ORM аннотации, implements EntityInterface
│   ├── Factory/     # static create(array|object): Entity
│   ├── Repository/  # CRUD через drift-dbal (async) или React\Promise
│   ├── Strategy/    # extends AbstractStrategy, подписка на события
│   └── Channel/     # pub/sub WebSocket broadcast
├── App/             # Сценарии использования
│   ├── Controller/  # extends AbstractController (Request, Mapper, Session, headers)
│   │   └── Admin/   # проверка сессии + роли в конструкторе
│   ├── Service/     # Singleton через getInstance(), бизнес-логика
│   └── Event/       # extends AbstractEvent (readonly DTO)
└── Infrastructure/
    ├── API/         # App.php, Server.php, RouterFactory, Handler/, Middleware/
    ├── Mapper/      # JsonRPCMapper, DefaultMapper
    ├── Storage/     # Singleton + EventLoop::repeat для автосохранения
    ├── Module/      # implements AppModuleInterface (start/stop)
    └── Task/        # implements Amp\Parallel\Worker\Task (worker-процесс)
```

Зависимости только вниз: Infrastructure → App → Domain. Никогда наоборот.

### Точка входа (index.php)

```php
require __DIR__ . '/vendor/autoload.php';
define('PATH_ROOT', __DIR__);

App::getInstance()
    ->addHandler(fn(App $app) => Server::getInstance(
        httpServer: new SocketHttpServer(...),
        mapper: new JsonRPCMapper(),
        routerFactory: new RouterFactory(),
        errorHandler: new HTTPErrorHandler(),
        bindContext: (new Socket\BindContext())->withoutTlsContext(),
        logger: $app->getLogger()
    ))
    ->start();
```

Метод `addHandler(Closure)` — основной и единственный для регистрации модулей. Closure принимает `App $app` и возвращает `AppModuleInterface`.

### Контроллер (основной паттерн)

```php
final class UserController extends AbstractController {
    // Конструктор наследуется: (Request, MapperInterface, Session, ?array $headers)
    // execute('methodName', params) → вызывает $this->methodName(Input $params)
    // getResponse() → форматирует через Mapper

    public function read(Input $params): array {
        $page = $params->get('page', 1, Filter::INT);
        return UserService::getInstance()->getList($page);
    }
}
```

### Entity (immutable)

```php
#[Entity(table: 'users')]
final class User implements EntityInterface {
    public function __construct(
        #[Column(type: 'primary')]
        private readonly int $id,
        #[Column(type: 'string')]
        private readonly string $name,
    ) {}
    public function getId(): int { return $this->id; }
    public function toObject(): object { return (object) ['id' => $this->id, 'name' => $this->name]; }
}
```

### Singleton паттерн

```php
final class UserService implements ServiceInterface {
    private static self $_instance;
    public static function getInstance(): self { return self::$_instance ??= new self(); }
}
```

Используется для: App, Server, Service, Storage, Channel. `ServiceInterface` — пустой маркерный интерфейс.

## Ключевые правила

1. **Async-first** — никаких `sleep()`, `file_get_contents()`, `curl_exec()`, `PDO`. Только `amphp/*` и Revolt EventLoop. Подробнее: [references/zero-blocking-principle.md](references/zero-blocking-principle.md)

2. **Immutable Entities** — `readonly` свойства, создание только через Factory. Подробнее: [references/immutable-entities.md](references/immutable-entities.md)

3. **Singleton** — `getInstance()` через `??=`. Подробнее: [references/singleton-pattern.md](references/singleton-pattern.md)

4. **EventLoop::repeat** — для периодических задач (автосохранение Storage, health-check)

5. **Fluent Entry Point** — `App::getInstance()->addHandler(fn(App $app) => ...)->start()`

6. **Mapper** — контроллеры используют `MapperInterface` для форматирования ответов (JsonRPC или Default)

7. **CPU-bound → Worker** — тяжёлые вычисления и миграции выносить в `amphp/parallel` (Task). Подробнее: [references/tasks.md](references/tasks.md)

8. **Сессии** — `Session` из `amphp/http-server-session`, доступна и в HTTP, и в WebSocket. Подробнее: [references/sessions.md](references/sessions.md)

## Полная документация

| Раздел | Файл |
|--------|------|
| Философия | [docs/01-philosophy.md](docs/01-philosophy.md) |
| Структура проекта | [docs/02-project-structure.md](docs/02-project-structure.md) |
| Namespace и PSR-4 | [docs/03-namespaces-psr4.md](docs/03-namespaces-psr4.md) |
| Domain Layer | [docs/04-domain-layer.md](docs/04-domain-layer.md) |
| Application Layer | [docs/05-app-layer.md](docs/05-app-layer.md) |
| Infrastructure Layer | [docs/06-infrastructure-layer.md](docs/06-infrastructure-layer.md) |
| Архитектура сервера | [docs/07-server-architecture.md](docs/07-server-architecture.md) |
| Тестирование | [docs/08-testing.md](docs/08-testing.md) |
| Best Practices | [docs/09-best-practices.md](docs/09-best-practices.md) |
| Шаблон нового проекта | [docs/10-new-project-template.md](docs/10-new-project-template.md) |
| Чек-лист | [docs/11-checklist.md](docs/11-checklist.md) |

## Все references (36 файлов)

<details>
<summary>Полный список references</summary>

| Тема | Файл |
|------|------|
| Новый проект | [references/new-project-template.md](references/new-project-template.md) |
| Философия | [references/philosophy.md](references/philosophy.md) |
| DDD слои | [references/ddd-layers.md](references/ddd-layers.md) |
| Namespace / PSR-4 | [references/namespaces-psr4.md](references/namespaces-psr4.md) |
| App + модули | [references/app-module-system.md](references/app-module-system.md) |
| Server + Router | [references/server-router.md](references/server-router.md) |
| Controllers | [references/controllers.md](references/controllers.md) |
| Admin-контроллеры | [references/admin-controllers.md](references/admin-controllers.md) |
| Сессии | [references/sessions.md](references/sessions.md) |
| Mappers | [references/mappers.md](references/mappers.md) |
| Middleware | [references/middleware.md](references/middleware.md) |
| Handlers | [references/handlers.md](references/handlers.md) |
| Domain Entity | [references/domain-entity.md](references/domain-entity.md) |
| Cycle ORM | [references/cycle-orm-entities.md](references/cycle-orm-entities.md) |
| Factory | [references/factory.md](references/factory.md) |
| Repository | [references/repository.md](references/repository.md) |
| Strategy | [references/strategy.md](references/strategy.md) |
| Service | [references/service.md](references/service.md) |
| Events | [references/events.md](references/events.md) |
| Channels | [references/channels.md](references/channels.md) |
| Storage | [references/storage.md](references/storage.md) |
| DB / Query | [references/db-query.md](references/db-query.md) |
| Cache / Redis | [references/cache-redis.md](references/cache-redis.md) |
| Tasks | [references/tasks.md](references/tasks.md) |
| MigrationTask | [references/migration-task.md](references/migration-task.md) |
| drift-dbal | [references/drift-dbal-integration.md](references/drift-dbal-integration.md) |
| Testing | [references/testing.md](references/testing.md) |
| Async testing | [references/async-testing.md](references/async-testing.md) |
| Docker | [references/docker.md](references/docker.md) |
| ENV config | [references/env-config.md](references/env-config.md) |
| Чек-лист модуля | [references/new-module-checklist.md](references/new-module-checklist.md) |
| Prometheus | [references/prometheus-exporter.md](references/prometheus-exporter.md) |
| Singleton | [references/singleton-pattern.md](references/singleton-pattern.md) |
| Zero-blocking | [references/zero-blocking-principle.md](references/zero-blocking-principle.md) |
| Immutable Entities | [references/immutable-entities.md](references/immutable-entities.md) |
| Event-Driven | [references/event-driven-architecture.md](references/event-driven-architecture.md) |

</details>

## Примеры кода (examples/)

| Компонент | Папка | Файлы |
|-----------|-------|-------|
| Domain/Entity | [examples/domain-entity/](examples/domain-entity/) | User.php, Post.php, Comment.php, Tag.php, PostTag.php, Profile.php, Category.php, Site.php |
| Domain/Factory | [examples/domain-factory/](examples/domain-factory/) | UserFactory.php, SiteFactory.php |
| Domain/Repository | [examples/domain-repository/](examples/domain-repository/) | UserRepository.php, PostRepository.php |
| Domain/Strategy | [examples/domain-strategy/](examples/domain-strategy/) | SMAStrategy.php, ExactStrategy.php |
| App/Controller | [examples/app-controller/](examples/app-controller/) | MainController.php, MetricsController.php, AdminController.php |
| App/Service | [examples/app-service/](examples/app-service/) | UserService.php, AbstractRestService.php, GoogleRecaptchaService.php, FileUploadService.php |
| App/Event | [examples/app-event/](examples/app-event/) | ChatSaveEvent.php, CandleEvent.php, SignalEvent.php |
| Infrastructure/App | [examples/infrastructure-app/](examples/infrastructure-app/) | App.php |
| Infrastructure/Server | [examples/infrastructure-server/](examples/infrastructure-server/) | Server.php |
| Infrastructure/Router | [examples/infrastructure-router/](examples/infrastructure-router/) | RouterFactory.php |
| Infrastructure/Module | [examples/infrastructure-module/](examples/infrastructure-module/) | NotificationModule.php, DataProcessingModule.php |
| Infrastructure/Index | [examples/infrastructure-index/](examples/infrastructure-index/) | index-simple.php, index-full.php |
| Infrastructure/Model | [examples/infrastructure-model/](examples/infrastructure-model/) | OrderQuery.php |
| Infrastructure/Cache | [examples/infrastructure-cache/](examples/infrastructure-cache/) | RedisCacheStorage.php |
| Infrastructure/Handler | [examples/infrastructure-handler/](examples/infrastructure-handler/) | HTTPHandler.php |
| Infrastructure/Mapper | [examples/infrastructure-mapper/](examples/infrastructure-mapper/) | JsonRPCMapper.php |
| Infrastructure/Middleware | [examples/infrastructure-middleware/](examples/infrastructure-middleware/) | AuthorizationMiddleware.php |
| Infrastructure/Storage | [examples/infrastructure-storage/](examples/infrastructure-storage/) | MainStorage.php |
| Infrastructure/Task | [examples/infrastructure-task/](examples/infrastructure-task/) | MailTask.php, MigrationTask.php |
| Infrastructure/Channel | [examples/infrastructure-channel/](examples/infrastructure-channel/) | ChatChannel.php |
| Routing (5 вариантов) | [examples/routing/](examples/routing/) | classic-static-plus-api.md, full-api-with-ws-and-events.md, api-controller-method.md, exporter-minimal.md, advanced-fastroute-patterns.md |
