# Repository паттерн в OpenCCK

## RepositoryInterface

В OpenCCK есть два варианта — зависит от драйвера БД:

### Вариант 1: Async (React\MySQL — основной)

```php
use React\Promise\PromiseInterface;

interface RepositoryInterface {
    public function create(array $data = []): EntityInterface;
    public function get(string|array $predicate): PromiseInterface;      // Promise<EntityInterface>
    public function read(string|array $predicate): PromiseInterface;     // Promise<EntityInterface[]>
    public function save(EntityInterface $entity): PromiseInterface;     // Promise<EntityInterface>
    public function update(EntityInterface $entity): PromiseInterface;   // Promise<?int>
    public function delete(EntityInterface $entity): PromiseInterface;   // Promise<bool>
}
```

### Вариант 2: Sync (drift-dbal)

```php
interface RepositoryInterface {
    public function create(array $data = []): EntityInterface;
    public function get(string|array $predicate): ?EntityInterface;
    public function read(string|array $predicate): array;
    public function save(EntityInterface $entity): ?int;
    public function update(EntityInterface $entity): ?int;
    public function delete(EntityInterface $entity): ?int;
    public function patch(EntityInterface $entity, array $data): bool;
}
```

В обоих случаях методы не блокируют event loop — async через React, sync через Revolt fibers.

## AbstractRepository — базовая реализация

```php
abstract class AbstractRepository implements RepositoryInterface {
    protected const TABLE = '';

    protected DB $db;

    public function __construct() {
        $this->db = DB::getInstance();
    }

    // Получить одну запись
    public function get(string|array $predicate): ?EntityInterface {
        $query = $this->getQuery()->select()->from(static::TABLE);
        if (is_string($predicate)) {
            $query->where($predicate);
        } else {
            foreach ($predicate as $key => $value) {
                $query->andWhere("$key = :$key")->setParameter($key, $value);
            }
        }
        $result = $query->fetch();
        return $result ? $this->getFactory()->create($result->first()->toArray()) : null;
    }

    // Получить все записи
    public function getAll(): array {
        $result = $this->getQuery()->select()->from(static::TABLE)->fetch();
        return $result->map(fn($row) => $this->getFactory()->create($row->toArray()))->toArray();
    }

    // Вставить новую запись
    public function save(EntityInterface $entity): EntityInterface {
        $data = $entity->toArray();
        unset($data['id']);
        $result = $this->getQuery()
            ->insert(static::TABLE)
            ->values($data)
            ->execute();
        $entity->id = $result->getLastInsertedId();
        return $entity;
    }

    // Обновить существующую запись
    public function update(EntityInterface $entity): ?int {
        $data = $entity->toArray();
        $pk = $entity->getPrimaryKey();
        $query = $this->getQuery()->update(static::TABLE);
        foreach ($data as $key => $value) {
            if (!array_key_exists($key, $pk)) {
                $query->set($key, ":$key")->setParameter($key, $value);
            }
        }
        foreach ($pk as $key => $value) {
            $query->where("$key = :pk_$key")->setParameter("pk_$key", $value);
        }
        return $query->execute()->getAffectedRows();
    }

    // Удалить запись
    public function delete(EntityInterface $entity): ?int {
        $pk = $entity->getPrimaryKey();
        $query = $this->getQuery()->delete(static::TABLE);
        foreach ($pk as $key => $value) {
            $query->where("$key = :$key")->setParameter($key, $value);
        }
        return $query->execute()->getAffectedRows();
    }

    // Существует ли запись
    public function exists(array $predicate): bool {
        return $this->get($predicate) !== null;
    }

    // Частичное обновление
    public function patch(EntityInterface $entity, array $data): ?int {
        foreach ($data as $key => $value) {
            if (property_exists($entity, $key)) {
                $entity->$key = $value;
            }
        }
        return $this->update($entity);
    }

    protected function getQuery(): Query {
        return new Query($this->db);
    }

    // Автоматически находит Factory по имени Repository
    private function getFactory(): FactoryInterface {
        $factoryClass = str_replace(
            ['\\Repository\\', 'Repository'],
            ['\\Factory\\', 'Factory'],
            static::class
        );
        return new $factoryClass();
    }
}
```

## Конкретный Repository

```php
<?php
declare(strict_types=1);

namespace OpenCCK\Domain\Repository;

use OpenCCK\Domain\Entity\User;

final class UserRepository extends AbstractRepository {
    protected const TABLE = 'users';

    // Переопределяем update для auto-timestamp
    public function update(User|EntityInterface $entity): ?int {
        $entity->date_modify = new \DateTimeImmutable();
        return parent::update($entity);
    }

    // Дополнительные методы
    public function getByEmail(string $email): ?User {
        return $this->get(['email' => $email]);
    }

    public function getByUsername(string $username): ?User {
        return $this->get(['username' => $username]);
    }

    public function getActive(): array {
        return $this->read("state = 'active'");
    }
}
```

## AsyncRepository — обёртка для async

```php
class AsyncRepository {
    public function __construct(private RepositoryInterface $repository) {}

    public function get(string|array $predicate): Future {
        return async(fn() => $this->repository->get($predicate));
    }

    public function getAll(): Future {
        return async(fn() => $this->repository->getAll());
    }

    public function save(EntityInterface $entity): Future {
        return async(fn() => $this->repository->save($entity));
    }
}

// Использование
$asyncRepo = new AsyncRepository(new UserRepository());
$user = await($asyncRepo->get(['id' => $id]));
```

## DB Query Builder

```php
use OpenCCK\Infrastructure\Model\DB\Query;

$query = new Query(DB::getInstance());

// SELECT с условиями
$users = $query
    ->select(['id', 'username', 'email'])
    ->from('users')
    ->andWhere("state = :state")
    ->setParameter('state', 'active')
    ->orderBy('date_create', 'DESC')
    ->limit(20)
    ->offset(($page - 1) * 20)
    ->fetch();

// INSERT
$result = $query
    ->insert('users')
    ->values(['username' => 'john', 'email' => 'john@example.com'])
    ->execute();
$newId = $result->getLastInsertedId();

// UPDATE
$query->update('users')
    ->set('state', ':state')
    ->setParameter('state', 'disabled')
    ->where("id = :id")
    ->setParameter('id', 42)
    ->execute();

// DELETE
$query->delete('users')
    ->where("id = :id")
    ->setParameter('id', 42)
    ->execute();
```
