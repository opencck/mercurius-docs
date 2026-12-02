# OpenCCK Conformance Checklist

Чек-лист для проверки, что проект соответствует скиллу OpenCCK.

## Архитектура

- [ ] Структура `src/Domain/`, `src/App/`, `src/Infrastructure/`
- [ ] Зависимости: Infrastructure → App → Domain (не наоборот)
- [ ] `index.php` с `App::getInstance()->addHandler(...)->start()`
- [ ] `PATH_ROOT` определён
- [ ] `.env` загружается через `Dotenv::createImmutable(PATH_ROOT)->safeLoad()`

## Domain Layer

- [ ] Entity: `readonly` свойства, `toArray()`, `toObject()`, `getPrimaryKey()`
- [ ] Factory: `implements FactoryInterface`, безопасные defaults
- [ ] Repository: `extends AbstractRepository`, `const TABLE`
- [ ] Нет зависимостей от HTTP/фреймворка в Domain

## App Layer

- [ ] Controller: `extends AbstractController`
- [ ] Service: Singleton, `implements ServiceInterface`
- [ ] Event: `extends AbstractEvent`, `readonly` данные

## Infrastructure Layer

- [ ] App.php: Singleton, EventDispatcher, Logger
- [ ] Server.php: `implements AppModuleInterface`, connection limiting
- [ ] RouterFactory: все маршруты в одном месте
- [ ] Mapper: используется для форматирования ответов

## Async-First

- [ ] Нет `sleep()`, `curl_exec()`, `file_get_contents()` HTTP, `PDO`
- [ ] Storage сохраняется через `EventLoop::repeat()`
- [ ] HTTP-клиент через `amphp/http-client`
- [ ] `JSON_THROW_ON_ERROR` везде

## Файлы

- [ ] `declare(strict_types=1)` в каждом PHP файле
- [ ] `composer.json` с `opencck/server` в зависимостях
- [ ] `.env.example` с дефолтными значениями
- [ ] `Dockerfile` на базе `php:8.1-cli`

## Тестирование

- [ ] `extends AsyncTestCase` / `AsyncTest`
- [ ] `@runInSeparateProcess` для тестов с Singleton
- [ ] `phpunit.xml` с directory `test`
