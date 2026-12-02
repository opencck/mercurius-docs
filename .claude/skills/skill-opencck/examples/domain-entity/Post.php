<?php
declare(strict_types=1);

namespace OpenCCK\Domain\Entity;

use Cycle\Annotated\Annotation\Column;
use Cycle\Annotated\Annotation\Entity;
use Cycle\Annotated\Annotation\Relation\BelongsTo;
use Cycle\Annotated\Annotation\Relation\HasMany;
use Cycle\Annotated\Annotation\Relation\ManyToMany;
use Cycle\Annotated\Annotation\Relation\RefersTo;
use Cycle\Annotated\Annotation\Table\Index;
use OpenCCK\Domain\Repository\PostRepository;

/**
 * Статья блога.
 *
 * Демонстрирует все основные типы связей:
 * - BelongsTo  → User (автор, обязательно)
 * - BelongsTo  → Category (рубрика, опционально)
 * - HasMany    → Comment (комментарии)
 * - ManyToMany → Tag (теги через PostTag)
 * - RefersTo   → Post (родительская статья, самореференция)
 *
 * toArray() возвращает плоскую структуру для БД (FK-поля как int).
 * toObject() возвращает объект для API (вложенные объекты).
 */
#[Entity(repository: PostRepository::class, table: PostRepository::TABLE)]
#[Index(columns: ['user_id'])]
#[Index(columns: ['category_id'])]
#[Index(columns: ['slug'], unique: true)]
#[Index(columns: ['state'])]
#[Index(columns: ['published_at'])]
final class Post implements EntityInterface {
    public function __construct(
        // --- Primary Key ---
        #[Column(type: 'primary')]
        public int $id,

        // --- BelongsTo: обязательная связь (FK users_id в этой таблице) ---
        // Таблица posts содержит колонку users_id → FK → users.id
        #[BelongsTo(target: User::class, innerKey: 'users_id', cascade: true, nullable: false, fkAction: 'CASCADE')]
        public User $author,

        // --- BelongsTo: опциональная связь (FK categories_id, nullable) ---
        #[BelongsTo(target: Category::class, innerKey: 'categories_id', cascade: true, nullable: true, fkOnDelete: 'SET NULL')]
        public ?Category $category,

        // --- RefersTo: самореференция (posts.parent_id → posts.id, nullable) ---
        // RefersTo используется вместо BelongsTo для nullable/cyclic связей
        #[RefersTo(target: Post::class, innerKey: 'parent_id', nullable: true, fkAction: 'NO ACTION')]
        public ?Post $parent,

        // --- HasMany: коллекция дочерних (FK post_id в таблице comments) ---
        // Cascade: при удалении Post удаляются все его Comment
        #[HasMany(
            target:     Comment::class,
            outerKey:   'posts_id',
            cascade:    true,
            fkAction:   'CASCADE',
            fkOnDelete: 'CASCADE',
            where:      ['deleted' => false],
            orderBy:    ['created_at' => 'ASC'],
            load:       'lazy',
        )]
        public array $comments,

        // --- ManyToMany: через pivot-сущность PostTag ---
        // Cascade: false — удаление Post не удаляет Tag-и, только строки в post_tags
        #[ManyToMany(
            target:          Tag::class,
            through:         PostTag::class,
            throughInnerKey: 'posts_id',
            throughOuterKey: 'tags_id',
            cascade:         false,
            fkOnDelete:      'CASCADE',
            orderBy:         ['name' => 'ASC'],
            load:            'lazy',
        )]
        public array $tags,

        // --- Скалярные колонки ---
        #[Column(type: 'string(255)')]
        public string $title,

        #[Column(type: 'string(255)', unique: false)]
        public string $slug,

        #[Column(type: 'text')]
        public string $body,

        #[Column(type: "enum('draft','published','archived')", default: 'draft')]
        private string $state,

        #[Column(type: 'datetime', default: 'CURRENT_TIMESTAMP')]
        public \DateTimeImmutable $created_at,

        #[Column(type: 'datetime', nullable: true)]
        public ?\DateTimeImmutable $published_at = null,
    ) {}

    public function getState(): string { return $this->state; }
    public function setState(string $state): void { $this->state = $state; }

    public function getPrimaryKey(): array {
        return ['id' => $this->id];
    }

    /**
     * Плоская структура для сохранения в БД.
     * BelongsTo/RefersTo → сохраняем только ID, не объект.
     */
    public function toArray(): array {
        return [
            'id'           => $this->id,
            'users_id'     => $this->author->id,
            'categories_id'=> $this->category?->id,
            'parent_id'    => $this->parent?->id,
            'title'        => $this->title,
            'slug'         => $this->slug,
            'body'         => $this->body,
            'state'        => $this->state,
            'created_at'   => $this->created_at->format('Y-m-d H:i:s'),
            'published_at' => $this->published_at?->format('Y-m-d H:i:s'),
        ];
    }

    /**
     * Вложенные объекты для API-ответов.
     * HasMany/ManyToMany → не включаем (загружаются отдельно при необходимости).
     */
    public function toObject(): object {
        return (object) [
            'id'           => $this->id,
            'author'       => $this->author->toObject(),
            'category'     => $this->category?->toObject(),
            'title'        => $this->title,
            'slug'         => $this->slug,
            'body'         => $this->body,
            'state'        => $this->state,
            'created_at'   => $this->created_at->format('Y-m-d H:i:s'),
            'published_at' => $this->published_at?->format('Y-m-d H:i:s'),
        ];
    }
}
