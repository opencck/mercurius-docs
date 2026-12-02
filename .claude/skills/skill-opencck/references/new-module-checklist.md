# Чек-лист создания нового модуля/сервиса

## При создании нового Domain Entity

- [ ] Файл в `src/Domain/Entity/`, имя без суффикса (например, `Order.php`)
- [ ] `declare(strict_types=1)` в начале файла
- [ ] Свойства `readonly` где возможно (или private с геттерами)
- [ ] Метод `toArray()` — для сохранения в БД
- [ ] Метод `toObject()` — для API-ответа (без паролей и чувствительных данных)
- [ ] Метод `getPrimaryKey()` — если Entity хранится в БД
- [ ] Валидация в конструкторе или сеттерах (throw Exception с HTTP-кодом)
- [ ] Cycle ORM аннотации если нужна БД: `#[Entity]`, `#[Column]`, `#[Index]`
- [ ] Без зависимостей от HTTP, Repository, Infrastructure

## При создании новой Factory

- [ ] Файл в `src/Domain/Factory/`, суффикс `Factory`
- [ ] `implements FactoryInterface` с методом `create(array $data): EntityInterface`
- [ ] Использовать `Input` класс для фильтрации с `Filter::INT/STR/FLOAT/...`
- [ ] Безопасные defaults для всех полей (0, '', null, new \DateTimeImmutable())
- [ ] Имя класса = имя Entity + 'Factory' (для автообнаружения из Repository)

## При создании нового Repository

- [ ] Файл в `src/Domain/Repository/`, суффикс `Repository`
- [ ] `extends AbstractRepository` (или реализует `RepositoryInterface`)
- [ ] Константа `protected const TABLE = 'table_name'`
- [ ] Переопределить `update()` для auto-timestamp (`date_modify`)
- [ ] Добавить методы поиска: `getByEmail()`, `getActive()`, `getByExternalId()` и т.д.
- [ ] Все методы возвращают Entity, не массивы

## При создании нового Service

- [ ] Файл в `src/App/Service/`, суффикс `Service`
- [ ] `implements ServiceInterface`
- [ ] `private static SelfClass $_instance` + `static getInstance()` — Singleton
- [ ] `private function __construct()` — private конструктор
- [ ] Инициализация Repository в конструкторе
- [ ] Если нужны периодические задачи — `EventLoop::repeat(N, fn() => ...)` в конструкторе
- [ ] Если нужна немедленная инициализация — `EventLoop::queue(fn() => ...)` в конструкторе
- [ ] Сервис доступен через Singleton: `MyService::getInstance()` (вызывается из контроллеров)

## При создании нового Controller

### С Mapper (основной вариант, проекты с JsonRPC/DefaultMapper)

- [ ] Файл в `src/App/Controller/`, суффикс `Controller`
- [ ] `extends AbstractController`
- [ ] Конструктор принимает `Request $request, MapperInterface $mapper, Session $session, ?array $headers = null`
- [ ] Публичные методы (list, get, create, update, delete) — вызываются через `execute()`
- [ ] Методы принимают `Input $params` и возвращают `mixed` (массив, объект, скаляр)
- [ ] `$params->get('key', default, Filter::INT)` для фильтрации параметров
- [ ] `$this->session->get('user_id')` для проверки авторизации
- [ ] Throw Exception с HTTP-кодом при ошибках: `throw new \Exception('msg', 404)`
- [ ] Не обращаться к БД напрямую — только через Service
- [ ] Для admin-контроллеров: наследуй `AdminController` с проверкой роли в конструкторе

### Без Mapper (простые проекты — мониторинг, экспортёры)

- [ ] Конструктор принимает `Request $request, array $headers = []`
- [ ] Метод `getBody(): string` — возвращает тело ответа
- [ ] `__invoke(): Response` — точка вызова

## При создании нового Event

- [ ] Файл в `src/App/Event/`, суффикс `Event`
- [ ] `extends AbstractEvent`
- [ ] `readonly` свойства данных события
- [ ] Геттеры для каждого свойства
- [ ] Название = что произошло: `UserCreatedEvent`, `ChatSaveEvent`, `CandleEvent`

## При создании нового Storage

- [ ] Файл в `src/Infrastructure/Storage/`, суффикс `Storage`
- [ ] `implements StorageInterface` (get/set/has)
- [ ] Singleton: `private static self $_instance` + `getInstance()`
- [ ] Загрузка из JSON-файла в конструкторе (если persistent)
- [ ] `EventLoop::repeat(60, fn() => $this->save())` для автосохранения
- [ ] Папка `storage/` добавлена в `.gitignore`
- [ ] Метод `save()` с `json_encode(..., JSON_THROW_ON_ERROR)`

## При создании нового Module

- [ ] `implements AppModuleInterface` с `start()` и `stop()`
- [ ] Singleton (если нужен глобальный доступ)
- [ ] Зарегистрировать в `index.php`: `->addHandler(fn($app) => MyModule::getInstance())`
- [ ] В `start()` — инициализация, подключение, запуск задач
- [ ] В `stop()` — освобождение ресурсов

## При добавлении нового маршрута

- [ ] Добавить маршрут в `RouterFactory::create()`
- [ ] Создать соответствующий Controller если нужен
- [ ] Проверить: нужен ли Middleware (Auth, Session, CORS)?
- [ ] Документировать маршрут в README или CLAUDE.md проекта

## Общее для любого PHP файла в OpenCCK

- [ ] `declare(strict_types=1)` в начале каждого файла
- [ ] `JSON_THROW_ON_ERROR` в каждом `json_encode/json_decode`
- [ ] Нет `sleep()`, `curl_exec()`, `file_get_contents()` для HTTP, `PDO` — только async
- [ ] Нет блокирующих операций внутри Event Loop
- [ ] Логирование через `App::getLogger()?->info/error/debug(...)`
- [ ] Exceptions с правильными HTTP-кодами (400, 401, 403, 404, 500)
