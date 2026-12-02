# drift-dbal — асинхронная интеграция с БД

## Назначение

`drift-dbal` — асинхронная обёртка над Doctrine DBAL для Revolt Event Loop. Позволяет выполнять SQL-запросы без блокировки event loop.

## Подключение

```json
{
    "require": {
        "drift/dbal": "^0.3"
    }
}
```

## Конфигурация

```php
use Drift\DBAL\Credentials;
use Drift\DBAL\DBALConnection;
use Drift\DBAL\Driver\Mysql\MysqlDriver;
use React\EventLoop\Loop;

$credentials = new Credentials(
    host: $_ENV['MYSQL_HOST'] ?? 'mysql',
    port: (int) ($_ENV['MYSQL_PORT'] ?? 3306),
    user: $_ENV['MYSQL_USER'] ?? 'mysql',
    password: $_ENV['MYSQL_PASSWORD'] ?? 'mysql',
    dbName: $_ENV['MYSQL_DB'] ?? 'db'
);

$connection = DBALConnection::createConnected(
    new MysqlDriver(Loop::get()),
    $credentials
);
```

## Repository с drift-dbal

```php
<?php
declare(strict_types=1);

namespace OpenCCK\Domain\Repository;

use Drift\DBAL\DBALConnection;
use OpenCCK\Domain\Entity\User;
use OpenCCK\Domain\Entity\EntityInterface;
use OpenCCK\Domain\Factory\UserFactory;

class UserRepository implements RepositoryInterface {
    private DBALConnection $connection;

    public function __construct() {
        $this->connection = App::getInstance()->getConnection();
    }

    public function get(string|array $predicate): array {
        $qb = $this->connection->createQueryBuilder();
        $qb->select('*')->from('users');

        if (is_string($predicate)) {
            $qb->where("id = :id")->setParameter('id', $predicate);
        } elseif (is_array($predicate)) {
            foreach ($predicate as $key => $value) {
                $qb->andWhere("$key = :$key")->setParameter($key, $value);
            }
        }

        $result = $this->connection->query($qb)->await();
        return array_map(fn($row) => UserFactory::create($row), $result);
    }

    public function getByID(int $id): ?User {
        $qb = $this->connection->createQueryBuilder();
        $qb->select('*')->from('users')->where('id = :id')->setParameter('id', $id);
        $result = $this->connection->query($qb)->await();
        return !empty($result) ? UserFactory::create($result[0]) : null;
    }

    public function getAll(): array {
        $qb = $this->connection->createQueryBuilder();
        $qb->select('*')->from('users');
        $result = $this->connection->query($qb)->await();
        return array_map(fn($row) => UserFactory::create($row), $result);
    }

    public function save(EntityInterface $entity): void {
        $data = (array) $entity->toObject();
        if ($entity->getId()) {
            $this->connection->update('users', $data, ['id' => $entity->getId()])->await();
        } else {
            $this->connection->insert('users', $data)->await();
        }
    }

    public function delete(int $id): void {
        $this->connection->delete('users', ['id' => $id])->await();
    }
}
```

## Query builder

drift-dbal использует Doctrine DBAL QueryBuilder:

```php
$qb = $connection->createQueryBuilder();

// SELECT
$qb->select('u.*, COUNT(o.id) as order_count')
   ->from('users', 'u')
   ->leftJoin('u', 'orders', 'o', 'u.id = o.user_id')
   ->where('u.role = :role')
   ->groupBy('u.id')
   ->orderBy('u.created_at', 'DESC')
   ->setMaxResults(20)
   ->setFirstResult(0)
   ->setParameter('role', 'admin');

$result = $connection->query($qb)->await();

// INSERT
$connection->insert('users', [
    'username' => 'new_user',
    'email' => 'user@example.com',
])->await();

// UPDATE
$connection->update('users',
    ['email' => 'new@example.com'],
    ['id' => 42]
)->await();

// DELETE
$connection->delete('users', ['id' => 42])->await();
```

## Отличие от Cycle ORM

| Аспект | drift-dbal | Cycle ORM |
|--------|-----------|-----------|
| Назначение | Async SQL-запросы | ORM с миграциями |
| Блокирующий | Нет (React Promises) | Да (PDO) |
| Использование | Runtime-запросы | Миграции (в worker) |
| Сложность | Низкая (raw SQL) | Высокая (ORM) |

В OpenCCK типичный подход:
- **Cycle ORM** — для описания схемы БД аннотациями и миграций (через MigrationTask в worker-процессе)
- **drift-dbal** — для runtime-запросов в основном event loop (неблокирующие)

## Инициализация в App

```php
final class App {
    private ?DBALConnection $connection = null;

    private function __construct() {
        // ... остальная инициализация ...

        // DB connection (если проект с БД)
        $credentials = new Credentials(
            host: $_ENV['MYSQL_HOST'] ?? 'mysql',
            port: (int) ($_ENV['MYSQL_PORT'] ?? 3306),
            user: $_ENV['MYSQL_USER'] ?? 'mysql',
            password: $_ENV['MYSQL_PASSWORD'] ?? 'mysql',
            dbName: $_ENV['MYSQL_DB'] ?? 'db'
        );
        $this->connection = DBALConnection::createConnected(
            new MysqlDriver(Loop::get()),
            $credentials
        );
    }

    public function getConnection(): ?DBALConnection {
        return $this->connection;
    }
}
```

Смотри: [references/repository.md](repository.md), [references/db-query.md](db-query.md)
