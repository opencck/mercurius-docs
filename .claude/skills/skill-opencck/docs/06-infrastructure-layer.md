# Infrastructure Layer

Подробные описания:
- [references/app-module-system.md](../references/app-module-system.md)
- [references/server-router.md](../references/server-router.md)
- [references/handlers.md](../references/handlers.md)
- [references/middleware.md](../references/middleware.md)
- [references/mappers.md](../references/mappers.md)
- [references/storage.md](../references/storage.md)
- [references/tasks.md](../references/tasks.md)
- [references/db-query.md](../references/db-query.md)
- [references/cache-redis.md](../references/cache-redis.md)

## API/App.php

- Singleton-оркестратор: `.env`, Logger, EventDispatcher, DB
- `addHandler(Closure)` — регистрация модуля (Closure принимает `App $app`, возвращает `AppModuleInterface`)
- `start()` → modules.start() → trapSignal → stop()

## API/Server.php

- `implements AppModuleInterface`
- Конфигурирует `SocketHttpServer` + `Router` + Middleware
- Connection limiting через `LocalSemaphore`

## API/RouterFactory.php

- `implements RouterFactoryInterface`
- Все маршруты в одном месте
- `DocumentRoot` как fallback для статики

## API/Handler/

- `HTTPHandler` — разрешает контроллер из route args
- `WebsocketHandler` — WebSocket с SessionMiddleware
- `HTTPErrorHandler` — JSON-ответ с кодом ошибки

## Mapper/

- `JsonRPCMapper` — JSON-RPC 2.0 (batch, method/params/id)
- `DefaultMapper` — простой JSON
- `RequestMapper` — параметры из URL/Form

## Storage/

- Singleton + `EventLoop::repeat()` для автосохранения
- Файловое хранилище (JSON) или Redis (`RedisCacheStorage`)

## Task/

- `implements Amp\Parallel\Worker\Task`
- `MailTask`, `MigrationTask`, `ShellTask`
- Выполняются в отдельном worker-процессе через `workerPool()`

## Model/DB

- `DB::setDefaultOptions()` + `DB::getInstance()`
- `Query` — fluent query builder (SELECT/INSERT/UPDATE/DELETE)
- Async через `asyncExecute()` / `asyncFetch()`
