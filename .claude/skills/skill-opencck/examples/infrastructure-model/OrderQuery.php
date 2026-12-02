<?php
declare(strict_types=1);

namespace OpenCCK\Infrastructure\Model;

use Doctrine\Common\Collections\ArrayCollection;
use Drift\DBAL\Result;
use OpenCCK\Infrastructure\Model\DB\Query;

/**
 * Примеры работы с Query — fluent query builder поверх Drift DBAL.
 *
 * Инициализация DB при старте приложения (в App или Module):
 *   DB::setDefaultOptions([
 *       'host'     => getEnv('DB_HOST')     ?? 'mysql',
 *       'port'     => getEnv('DB_PORT')     ?? '3306',
 *       'user'     => getEnv('DB_USER')     ?? 'root',
 *       'password' => getEnv('DB_PASS')     ?? '',
 *       'db'       => getEnv('DB_NAME')     ?? 'app',
 *   ]);
 *   DB::getInstance(); // создаёт соединение один раз
 *
 * Особенности Query:
 * - new Query()          — берёт DB::getInstance() автоматически
 * - fetch()              — sync, возвращает ArrayCollection ассоциативных строк
 * - execute()            — sync, возвращает Drift\DBAL\Result (lastInsertId, rowCount)
 * - asyncExecute()       — возвращает PromiseInterface<Result> для параллельных запросов
 * - execute()/fetch() используют React\Async\await — блокируют fiber, но не event loop
 * - where(array)         — ключ = имя поля, значение = строка (IN если array-of-values)
 * - where(string)        — сырое SQL-условие
 * - values()/set()       — все значения передаются строками (quoting внутри Query)
 */
final class OrderQuery {
    /**
     * SELECT с JOIN и условием WHERE (array-форма).
     *
     * @return ArrayCollection
     * @throws \Throwable
     */
    public function getActiveOrders(): ArrayCollection {
        return (new Query())
            ->select([
                'o' => ['id', 'status', 'total', 'created_at'],
                'u' => ['username', 'email'],
            ])
            ->from('orders', 'o')
            ->leftJoin('o', 'users', 'u', '`u`.`id` = `o`.`user_id`')
            ->where(['o.status' => 'active'])
            ->order(['o.created_at' => 'DESC'])
            ->limit(100)
            ->fetch();
    }

    /**
     * SELECT с raw string-условием и limit(1).
     *
     * @throws \Throwable
     */
    public function getById(int $id): ?array {
        $rows = (new Query())
            ->select('o.*, u.username')
            ->from('orders', 'o')
            ->leftJoin('o', 'users', 'u', '`u`.`id` = `o`.`user_id`')
            ->where(['o.id' => (string) $id])
            ->limit(1)
            ->fetch();

        return $rows->first() ?: null;
    }

    /**
     * WHERE IN: статус из списка допустимых значений.
     *
     * @throws \Throwable
     */
    public function getByStatuses(array $statuses): ArrayCollection {
        return (new Query())
            ->select('*')
            ->from('orders')
            ->where(['status' => $statuses]) // генерирует WHERE `status` IN ('pending','active')
            ->order(['id' => 'DESC'])
            ->fetch();
    }

    /**
     * INSERT → возвращает lastInsertId.
     *
     * @throws \Throwable
     */
    public function insert(int $userId, float $total): int {
        $result = (new Query())
            ->insert('orders')
            ->values([
                'user_id'    => (string) $userId,
                'total'      => (string) $total,
                'status'     => 'pending',
                'created_at' => date('Y-m-d H:i:s'),
            ])
            ->execute();

        return (int) $result->getLastInsertId();
    }

    /**
     * UPDATE по условию.
     *
     * @throws \Throwable
     */
    public function updateStatus(int $id, string $status): void {
        (new Query())
            ->update('orders')
            ->set([
                'status'     => $status,
                'updated_at' => date('Y-m-d H:i:s'),
            ])
            ->where(['id' => (string) $id])
            ->execute();
    }

    /**
     * DELETE по условию.
     *
     * @throws \Throwable
     */
    public function delete(int $id): void {
        (new Query())
            ->delete('orders')
            ->where(['id' => (string) $id])
            ->execute();
    }

    /**
     * GROUP BY + HAVING + агрегатные функции.
     *
     * @return ArrayCollection
     * @throws \Throwable
     */
    public function totalByStatus(): ArrayCollection {
        return (new Query())
            ->select('status, COUNT(*) AS cnt, SUM(total) AS sum_total')
            ->from('orders')
            ->group(['status'])
            ->having('cnt > 0')
            ->order(['sum_total' => 'DESC'])
            ->fetch();
    }

    /**
     * Пример asyncExecute() для параллельных запросов.
     * Оба запроса выполняются одновременно, результат собирается через await().
     *
     * @return array{orders: ArrayCollection, users: ArrayCollection}
     * @throws \Throwable
     */
    public function getParallel(): array {
        $ordersPromise = (new Query())
            ->select('*')->from('orders')->limit(50)->asyncExecute();

        $usersPromise = (new Query())
            ->select('*')->from('users')->limit(50)->asyncExecute();

        // Оба запроса летят в DB одновременно
        [$ordersResult, $usersResult] = \React\Async\await(
            \React\Promise\all([$ordersPromise, $usersPromise])
        );

        return [
            'orders' => new \Doctrine\Common\Collections\ArrayCollection($ordersResult->fetchAllRows()),
            'users'  => new \Doctrine\Common\Collections\ArrayCollection($usersResult->fetchAllRows()),
        ];
    }
}
