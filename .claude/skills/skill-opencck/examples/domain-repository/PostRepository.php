<?php
declare(strict_types=1);

namespace OpenCCK\Domain\Repository;

use Doctrine\Common\Collections\ArrayCollection;
use OpenCCK\Domain\Entity\EntityInterface;
use OpenCCK\Domain\Entity\Post;
use OpenCCK\Infrastructure\Model\DB\Query;

/**
 * Репозиторий статей — пример работы с Query для сложных выборок.
 *
 * Паттерны:
 * - extends AbstractRepository (или implements RepositoryInterface)
 * - const TABLE — имя таблицы, используется в #[Entity(table: self::TABLE)]
 * - Сложные запросы (JOIN, группировки) через Query
 * - Простые CRUD — через AbstractRepository::getById / save / delete
 *
 * @throws \Throwable на любые ошибки БД (пробрасывать вверх в сервис/контроллер)
 */
final class PostRepository extends AbstractRepository {
    public const TABLE = 'posts';

    /**
     * Получить опубликованные статьи с автором и категорией.
     *
     * @return ArrayCollection<Post>
     * @throws \Throwable
     */
    public function getPublished(int $limit = 20, int $offset = 0): ArrayCollection {
        return (new Query())
            ->select([
                'p' => ['id', 'title', 'slug', 'state', 'published_at'],
                'u' => ['username'],
                'c' => ['name'],
            ])
            ->from(self::TABLE, 'p')
            ->leftJoin('p', 'users',      'u', '`u`.`id` = `p`.`users_id`')
            ->leftJoin('p', 'categories', 'c', '`c`.`id` = `p`.`categories_id`')
            ->where(['p.state' => 'published'])
            ->order(['p.published_at' => 'DESC'])
            ->limit($limit, $offset)
            ->fetch();
    }

    /**
     * Поиск по тегу — JOIN через pivot post_tags.
     *
     * @return ArrayCollection<Post>
     * @throws \Throwable
     */
    public function getByTag(int $tagId, int $limit = 20): ArrayCollection {
        return (new Query())
            ->select('p.*')
            ->from(self::TABLE, 'p')
            ->join('p', 'post_tags', 'pt', '`pt`.`posts_id` = `p`.`id`')
            ->where(['pt.tags_id' => (string) $tagId, 'p.state' => 'published'])
            ->order(['p.published_at' => 'DESC'])
            ->limit($limit)
            ->fetch();
    }

    /**
     * Статистика: количество статей по статусам.
     *
     * @throws \Throwable
     */
    public function countByState(): ArrayCollection {
        return (new Query())
            ->select('state, COUNT(*) AS cnt')
            ->from(self::TABLE)
            ->group(['state'])
            ->fetch();
    }

    /**
     * Найти по slug (уникальное поле).
     *
     * @throws \Throwable
     */
    public function getBySlug(string $slug): ?array {
        $rows = (new Query())
            ->select('*')
            ->from(self::TABLE)
            ->where(['slug' => $slug])
            ->limit(1)
            ->fetch();

        return $rows->first() ?: null;
    }

    /**
     * Привязать теги к статье (очистить старые, добавить новые).
     *
     * @param int[] $tagIds
     * @throws \Throwable
     */
    public function syncTags(int $postId, array $tagIds): void {
        // Удалить все текущие теги
        (new Query())
            ->delete('post_tags')
            ->where(['posts_id' => (string) $postId])
            ->execute();

        // Вставить новые
        foreach ($tagIds as $tagId) {
            (new Query())
                ->insert('post_tags')
                ->values(['posts_id' => (string) $postId, 'tags_id' => (string) $tagId])
                ->execute();
        }
    }
}
