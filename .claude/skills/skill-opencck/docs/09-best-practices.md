# Best Practices

## Singleton + getInstance()

- App, Server, Services, Storage — Singleton
- Entities, Controllers — создаются на каждый запрос

## EventLoop

- `EventLoop::repeat(N, fn)` — периодические задачи (сохранение Storage, health-check)
- `EventLoop::delay(N, fn)` — одноразовая отложенная задача
- `EventLoop::queue(fn)` — немедленная задача в event loop

## Zero-blocking

- `sleep()` → `Amp\delay()`
- `file_get_contents()` HTTP → `$httpClient->request()`
- `file_get_contents()` файл → `Amp\File\read()`
- `curl_exec()` → `$httpClient->request()`
- `PDO` → `Query` (drift-dbal) или React\MySQL

## Env через getEnv()

```php
use function OpenCCK\getEnv;

$port = (int) (getEnv('HTTP_PORT') ?: 8080);
```

Используй `?:` (а не `??`) для дефолтов — getEnv() возвращает `null` если не задано.

## JSON

- Всегда `JSON_THROW_ON_ERROR` в `json_encode` и `json_decode`
- `JSON_UNESCAPED_UNICODE` для русского текста

## Обработка ошибок

- `throw new Exception('message', HTTP_STATUS_CODE)`
- Mapper автоматически ловит и форматирует ошибку
- `EventLoop::setErrorHandler()` для необработанных ошибок

## Docker

- `php:8.1-cli` (не fpm, не apache)
- Расширения: `pcntl`, `sockets`, `ev`
- JIT: `opcache.jit=1255`, `opcache.jit_buffer_size=256M`

Подробно: [references/docker.md](../references/docker.md)

## Логирование

```php
App::getLogger()?->info('message');
App::getLogger()?->error('error', ['trace' => $e->getTraceAsString()]);
```

## Prometheus метрики

- `MetricsController` с `content-type: text/plain; version=0.0.4`
- Gauge формат: `# HELP name desc\n# TYPE name gauge\nname{labels} value`

Подробно: [references/prometheus-exporter.md](../references/prometheus-exporter.md)
