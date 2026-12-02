# Философия и принципы OpenCCK

## Почему Async-First + Revolt + AMPHP

PHP традиционно синхронный — каждый запрос блокирует поток на время I/O. OpenCCK переворачивает это:
- **Один процесс** обслуживает тысячи соединений без thread overhead
- **Revolt Event Loop** — нативный PHP 8.1+ event loop через Fibers
- **AMPHP v3** — экосистема async-библиотек: HTTP, DNS, Redis, MySQL, WebSocket, Process и т.д.
- **Никакого `sleep()`, `curl_exec()`, `file_get_contents()`** внутри event loop

Результат: высокая пропускная способность при малом потреблении памяти.

## Три закона OpenCCK

1. **Zero-blocking** — любой I/O только через async. `file_get_contents` → `Amp\File\read`. `sleep` → `Amp\delay`.
2. **Immutability** — Domain-сущности не меняются снаружи. `readonly` свойства, изменения через фабрики.
3. **Single Responsibility** — каждый класс делает одно. Controller не знает про БД, Entity не знает про HTTP.

## DDD-слои

```
src/
├── Domain/          ← Чистая бизнес-логика. Не знает про HTTP, БД, фреймворк.
│   ├── Entity/      ← Бизнес-сущности (readonly)
│   ├── Factory/     ← Создание сущностей
│   ├── Repository/  ← Интерфейсы доступа к данным
│   ├── Strategy/    ← Алгоритмы (взаимозаменяемые)
│   └── Channel/     ← Pub/sub каналы (если нужно)
│
├── App/             ← Сценарии использования. Оркестрирует Domain.
│   ├── Controller/  ← Принимает HTTP-запросы, возвращает Response
│   ├── Service/     ← Бизнес-сервисы (Singleton)
│   ├── Event/       ← Доменные события
│   └── Helper/      ← Вспомогательные классы
│
└── Infrastructure/  ← Детали реализации: HTTP, БД, кэш, внешние сервисы
    ├── API/         ← App.php, Server.php, Handler/, Middleware/
    ├── Mapper/      ← Форматирование запросов/ответов
    ├── Storage/     ← Persistence (файл, Redis)
    └── Task/        ← Async задачи (amphp/parallel)
```

## Зависимости между слоями

```
Infrastructure → App → Domain
```

- Domain не зависит ни от чего
- App зависит только от Domain
- Infrastructure зависит от App и Domain
- **Никогда наоборот**

## Singleton vs New

| Тип | Паттерн |
|-----|---------|
| App, Server | Singleton — один на весь процесс |
| Services | Singleton — инициализируются один раз |
| Storage | Singleton — персистентны во времени |
| Entities | New — создаются через Factory |
| Controllers | New — создаются на каждый HTTP-запрос |
| Handlers | New/Singleton — зависит от контекста |

## Принцип EventLoop::repeat для Storage

Хранилища не сохраняются при каждом изменении (это блокирует). Вместо этого:

```php
EventLoop::repeat(60, function () {
    file_put_contents($this->path, json_encode($this->data));
});
```

Данные сохраняются периодически в фоне. При старте — загрузка из файла.

## Fluent Entry Point

Единственная точка входа для всех проектов:

```php
App::getInstance()
    ->addHandler(fn(App $app) => Server::getInstance())
    ->addHandler(fn(App $app) => NotificationModule::getInstance())
    ->start();
```

`addHandler(Closure)` принимает Closure, которая получает `App $app` и возвращает `AppModuleInterface`.
`start()` запускает все модули и Revolt EventLoop.
