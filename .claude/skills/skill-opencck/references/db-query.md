# DB и Query — работа с MySQL

## Инициализация подключения

`DB` — синглтон, создаётся один раз при старте приложения (в App или Module).

```php
use OpenCCK\Infrastructure\Model\DB;
use function OpenCCK\getEnv;

// В конструкторе App или start() модуля:
DB::setDefaultOptions([
    'host'     => getEnv('DB_HOST')     ?? 'mysql',
    'port'     => getEnv('DB_PORT')     ?? '3306',
    'user'     => getEnv('DB_USER')     ?? 'root',
    'password' => getEnv('DB_PASS')     ?? '',
    'db'       => getEnv('DB_NAME')     ?? 'app',
]);
DB::getInstance(); // устанавливает соединение
```

`DB::getInstance()` возвращает тот же экземпляр при всех последующих вызовах.

---

## Query — fluent query builder

```php
use OpenCCK\Infrastructure\Model\DB\Query;
```

`new Query()` автоматически берёт `DB::getInstance()`. Можно передать конкретный экземпляр: `new Query($db)`.

### SELECT

```php
// Алиасная форма: 'алиас' => ['поле1', 'поле2']
$rows = (new Query())
    ->select([
        'o' => ['id', 'status', 'total'],
        'u' => ['username', 'email'],
    ])
    ->from('orders', 'o')
    ->leftJoin('o', 'users', 'u', '`u`.`id` = `o`.`user_id`')
    ->where(['o.status' => 'active'])
    ->order(['o.created_at' => 'DESC'])
    ->limit(50, 0)   // limit, offset
    ->fetch();       // ArrayCollection

// Raw string select + raw string condition
$rows = (new Query())
    ->select('o.*, u.username AS user')
    ->from('orders', 'o')
    ->leftJoin('o', 'users', 'u', '`u`.`id` = `o`.`user_id`')
    ->where("o.total > 1000 AND o.status != 'cancelled'")
    ->fetch();
```

### WHERE

```php
// array-форма: ключ = поле, строковое значение
->where(['status' => 'active', 'user_id' => '42'])

// array-форма: значение — массив → WHERE ... IN (...)
->where(['status' => ['pending', 'active', 'processing']])

// raw SQL
->where("created_at > '2024-01-01'")

// несколько where() накапливаются через AND
->where(['status' => 'active'])
->where("total > 0")
```

### JOIN

```php
// Один JOIN
->leftJoin('o', 'users', 'u', '`u`.`id` = `o`.`user_id`')

// Несколько JOIN через массив
->leftJoin([
    ['o', 'users',    'u', '`u`.`id` = `o`.`user_id`'],
    ['o', 'products', 'p', '`p`.`id` = `o`.`product_id`'],
])

// INNER JOIN
->join('o', 'statuses', 's', '`s`.`code` = `o`.`status`')
```

### INSERT

```php
$result = (new Query())
    ->insert('orders')
    ->values([
        'user_id'    => (string) $userId,
        'total'      => (string) $total,
        'status'     => 'pending',
        'created_at' => date('Y-m-d H:i:s'),
        'notes'      => null,           // NULL сохраняется как NULL
    ])
    ->execute();

$newId = (int) $result->getLastInsertId();
```

### UPDATE

```php
(new Query())
    ->update('orders')
    ->set([
        'status'     => $status,
        'updated_at' => date('Y-m-d H:i:s'),
    ])
    ->where(['id' => (string) $id])
    ->execute();
```

### DELETE

```php
(new Query())
    ->delete('orders')
    ->where(['id' => (string) $id])
    ->execute();
```

### GROUP BY + HAVING

```php
$stats = (new Query())
    ->select('status, COUNT(*) AS cnt, SUM(total) AS revenue')
    ->from('orders')
    ->group(['status'])
    ->having('cnt > 0')
    ->order(['revenue' => 'DESC'])
    ->fetch();
```

---

## execute() vs fetch() vs asyncExecute()

| Метод | Возвращает | Когда использовать |
|-------|-----------|-------------------|
| `execute()` | `Drift\DBAL\Result` | INSERT/UPDATE/DELETE, или если нужен `getLastInsertId()` |
| `fetch()` | `ArrayCollection` строк | SELECT, когда нужны данные синхронно |
| `asyncExecute()` | `PromiseInterface<Result>` | Параллельные запросы |
| `asyncFetch()` | `PromiseInterface<ArrayCollection>` | Параллельные SELECT |

`execute()` и `fetch()` используют `React\Async\await` внутри — блокируют текущий fiber, но **не** event loop. Другие fibers продолжают выполняться.

### Параллельные запросы

```php
use React\Promise;

$p1 = (new Query())->select('*')->from('orders')->asyncExecute();
$p2 = (new Query())->select('*')->from('users')->asyncExecute();

// Оба запроса летят в БД одновременно
[$r1, $r2] = \React\Async\await(Promise\all([$p1, $p2]));
```

---

## Типичные ошибки

- **Все значения в `values()` и `set()` — строки.** Query делает quoting сам. `null` нужно передавать как `null` (не `'null'`).
- **`where()` вызывается с `array` — ключи это имена полей**, не SQL-выражения. Для сложных условий используй строку.
- `DB::getInstance()` нужно вызвать хотя бы один раз до создания `Query`. Иначе `DB::$_instance` не инициализирован.

---

## Пример: полный репозиторий с Query

```php
final class OrderRepository {
    /** @throws \Throwable */
    public function findActive(): ArrayCollection {
        return (new Query())
            ->select('*')
            ->from('orders')
            ->where(['status' => 'active'])
            ->order(['id' => 'DESC'])
            ->fetch();
    }

    /** @throws \Throwable */
    public function save(array $data): int {
        $result = (new Query())->insert('orders')->values($data)->execute();
        return (int) $result->getLastInsertId();
    }
}
```

Смотри полный пример: [examples/infrastructure-model/OrderQuery.php](../examples/infrastructure-model/OrderQuery.php)
