# Application Layer

Подробные описания:
- [references/controllers.md](../references/controllers.md)
- [references/service.md](../references/service.md)
- [references/events.md](../references/events.md)

## Controller

Два варианта:

### С Mapper (основной — проекты с JsonRPC/DefaultMapper)

- `extends AbstractController` из `opencck/core`
- Конструктор: `(Request, MapperInterface, Session, ?array $headers)`
- `execute(string $method, params)` → вызывает метод контроллера с `Input`
- `getResponse()` — форматирует через Mapper
- Admin-контроллеры проверяют `$this->session->get('user_id')` и роль

### Без Mapper (простые проекты)

- Конструктор: `(Request, array $headers = [])`
- `getBody(): string` — возвращает тело ответа
- `__invoke(): Response` — точка вызова

Примеры: [examples/app-controller/](../examples/app-controller/)

## Service

- `implements ServiceInterface`
- Singleton: `private static self $_instance` + `getInstance()`
- Оркестрирует Domain-объекты
- `EventLoop::repeat()` для периодических задач
- `EventLoop::queue()` для немедленной инициализации

Примеры: [examples/app-service/](../examples/app-service/)

## Event

- `extends AbstractEvent` (с `stopPropagation()`)
- `readonly` свойства данных события
- Диспетчеризация: `App::getInstance()->getDispatcher()->dispatch(new MyEvent(...))`

Примеры: [examples/app-event/](../examples/app-event/)
