<?php
declare(strict_types=1);

namespace OpenCCK\Domain\Entity;

use Cycle\Annotated\Annotation\Column;
use Cycle\Annotated\Annotation\Entity;
use OpenCCK\Domain\Repository\PostTagRepository;

/**
 * Pivot-сущность для ManyToMany: Post ↔ Tag.
 *
 * Паттерны pivot-сущности:
 * - Два поля с `primary: true` образуют составной первичный ключ
 * - Нет отдельного auto-increment id
 * - Нет BelongsTo/HasMany аннотаций — pivot не знает о связях (их объявляют Post и Tag)
 * - Может содержать дополнительные поля (ordering, created_at и т.п.)
 * - getPrimaryKey() возвращает оба ключа
 *
 * Таблица: post_tags (posts_id PK, tags_id PK)
 * FK: posts_id → posts.id CASCADE, tags_id → tags.id CASCADE
 */
#[Entity(repository: PostTagRepository::class, table: PostTagRepository::TABLE)]
final class PostTag implements EntityInterface {
    public function __construct(
        #[Column(type: 'integer', primary: true)]
        public int $posts_id,

        #[Column(type: 'integer', primary: true)]
        public int $tags_id,

        // Дополнительные поля pivot-таблицы (опционально):
        #[Column(type: 'integer', default: 0)]
        public int $ordering = 0,
    ) {}

    public function getPrimaryKey(): array {
        return ['posts_id' => $this->posts_id, 'tags_id' => $this->tags_id];
    }

    public function toArray(): array {
        return [
            'posts_id' => $this->posts_id,
            'tags_id'  => $this->tags_id,
            'ordering' => $this->ordering,
        ];
    }

    public function toObject(): object {
        return (object) $this->toArray();
    }
}
