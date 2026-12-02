# Domain Layer

Подробные описания:
- [references/domain-entity.md](../references/domain-entity.md)
- [references/cycle-orm-entities.md](../references/cycle-orm-entities.md)
- [references/factory.md](../references/factory.md)
- [references/repository.md](../references/repository.md)
- [references/strategy.md](../references/strategy.md)

## Entity

- Immutable: `readonly` свойства
- `implements EntityInterface` — `getPrimaryKey()`, `toArray()`, `toObject()`
- Cycle ORM аннотации: `#[Entity]`, `#[Column]`, `#[Index]`, связи
- Не знает про HTTP, Repository, фреймворк

Примеры: [examples/domain-entity/](../examples/domain-entity/)

## Factory

- `implements FactoryInterface` — `create(array $data): EntityInterface`
- Использует `Input` + `Filter` для безопасной фильтрации
- Две формы: `FactoryInterface::create(array)` и `static create(object)`

Примеры: [examples/domain-factory/](../examples/domain-factory/)

## Repository

- `extends AbstractRepository` (или `implements RepositoryInterface`)
- Константа `const TABLE = 'table_name'`
- CRUD: `get()`, `read()`, `save()`, `update()`, `delete()`
- Автообнаружение Factory: `UserRepository` → `UserFactory`
- Async через `PromiseInterface` (React\MySQL) или sync через fibers (drift-dbal)

Примеры: [examples/domain-repository/](../examples/domain-repository/)

## Strategy

- `extends AbstractStrategy`
- Подписывается на события через `EventDispatcher`
- Используется в `AbstractAppStrategyModule`

Примеры: [examples/domain-strategy/](../examples/domain-strategy/)
