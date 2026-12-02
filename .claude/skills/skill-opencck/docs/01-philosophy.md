# Философия и принципы OpenCCK

Подробное описание: [references/philosophy.md](../references/philosophy.md)

## Суть

OpenCCK — async PHP framework поверх AMPHP v3 + Revolt Event Loop с архитектурой Domain-Driven Design. Один процесс обслуживает тысячи соединений без thread overhead.

## Три закона

1. **Zero-blocking** — любой I/O только через async. `file_get_contents` → `Amp\File\read`. `sleep` → `Amp\delay`.
2. **Immutability** — Domain-сущности не меняются снаружи. `readonly` свойства, изменения через фабрики.
3. **Single Responsibility** — каждый класс делает одно. Controller не знает про БД, Entity не знает про HTTP.

## Технологический стек

- **Revolt Event Loop** — нативный PHP 8.1+ event loop через Fibers
- **AMPHP v3** — HTTP Server, WebSocket, Redis, MySQL, Process, Parallel
- **Cycle ORM** — аннотации `#[Entity]`, `#[Column]` для схемы БД
- **drift-dbal** — async DBAL обёртка для React/MySQL
- **nikic/fast-route** — основа роутинга

## DDD-слои

```
Infrastructure → App → Domain
```

- Domain не зависит ни от чего
- App зависит только от Domain
- Infrastructure зависит от App и Domain
- **Никогда наоборот**
