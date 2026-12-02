# Структура проекта

Подробное описание: [references/ddd-layers.md](../references/ddd-layers.md)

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
│   │   ├── Entity/                  ← readonly свойства, Cycle ORM аннотации
│   │   ├── Factory/                 ← static create() / implements FactoryInterface
│   │   ├── Repository/              ← extends AbstractRepository
│   │   ├── Strategy/                ← алгоритмы (extends AbstractStrategy)
│   │   └── Channel/                 ← pub/sub (если нужен WS broadcast)
│   │
│   ├── App/
│   │   ├── Controller/              ← extends AbstractController
│   │   │   └── Admin/               ← административные контроллеры
│   │   ├── Service/                 ← Singleton, бизнес-логика
│   │   ├── Event/                   ← extends AbstractEvent
│   │   └── Helper/                  ← вспомогательные классы
│   │
│   └── Infrastructure/
│       ├── API/
│       │   ├── App.php              ← Bootstrap, Singleton-оркестратор
│       │   ├── Server.php           ← implements AppModuleInterface
│       │   ├── RouterFactory.php    ← маршруты
│       │   ├── Handler/             ← HTTPHandler, WebsocketHandler
│       │   ├── Middleware/          ← AuthorizationMiddleware, SessionMiddleware
│       │   └── Session/             ← SessionMiddleware
│       ├── Mapper/                  ← JsonRPCMapper, DefaultMapper
│       ├── Model/                   ← DB, Query (drift-dbal)
│       ├── Storage/                 ← Singleton + JSON/Redis persistence
│       ├── Module/                  ← Дополнительные AppModuleInterface
│       └── Task/                    ← MailTask, MigrationTask (amphp/parallel)
│
├── test/                            ← AsyncTest + PHPUnit
├── config/                          ← JSON конфиги
├── storage/                         ← runtime JSON state (*.json)
├── public/                          ← статические файлы
└── packages/                        ← локальные пакеты (Path repositories)
    └── opencck/core/
```
