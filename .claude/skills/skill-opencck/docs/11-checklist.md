# Чек-лист нового модуля/сервиса

Подробное описание: [references/new-module-checklist.md](../references/new-module-checklist.md)

## Краткий чек-лист

1. **Entity** — `readonly` свойства, `toArray()`, `toObject()`, `getPrimaryKey()`, Cycle ORM аннотации
2. **Factory** — `implements FactoryInterface`, `create(array): EntityInterface`, Input + Filter
3. **Repository** — `extends AbstractRepository`, `const TABLE`, CRUD + кастомные методы
4. **Service** — `implements ServiceInterface`, Singleton, `EventLoop::repeat` если нужно
5. **Controller** — `extends AbstractController`, методы принимают `Input`, возвращают массив/объект
6. **Event** — `extends AbstractEvent`, `readonly` свойства, геттеры
7. **Storage** — Singleton, JSON-файл + `EventLoop::repeat` для автосохранения
8. **Module** — `implements AppModuleInterface`, `start()` + `stop()`
9. **Router** — добавить маршрут в `RouterFactory::create()`
10. **Middleware** — если нужна авторизация, CORS, логирование
11. **Task** — `implements Task`, выполняется в worker-процессе через `workerPool()`
12. **Test** — `extends AsyncTest`, `@runInSeparateProcess`

## Общее для каждого PHP файла

- `declare(strict_types=1)`
- `JSON_THROW_ON_ERROR` в `json_encode/json_decode`
- Нет блокирующих вызовов (`sleep`, `curl_exec`, `file_get_contents` HTTP, `PDO`)
- Логирование через `App::getLogger()`
