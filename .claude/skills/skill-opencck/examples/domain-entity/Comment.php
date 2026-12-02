<?php
declare(strict_types=1);

namespace OpenCCK\Domain\Entity;

use Cycle\Annotated\Annotation\Column;
use Cycle\Annotated\Annotation\Entity;
use Cycle\Annotated\Annotation\Relation\BelongsTo;
use Cycle\Annotated\Annotation\Relation\HasMany;
use Cycle\Annotated\Annotation\Relation\RefersTo;
use Cycle\Annotated\Annotation\Table\Index;
use OpenCCK\Domain\Repository\CommentRepository;

/**
 * Комментарий к статье с поддержкой вложенности (дерево).
 *
 * Связи:
 * - BelongsTo Post  — FK posts_id (обязательно)
 * - BelongsTo User  — FK users_id (обязательно, автор)
 * - RefersTo Comment — FK parent_id (опционально, родительский комментарий)
 * - HasMany Comment  — дочерние комментарии (ответы)
 *
 * RefersTo вместо BelongsTo для parent: самореференция без жёсткого CASCADE.
 */
#[Entity(repository: CommentRepository::class, table: CommentRepository::TABLE)]
#[Index(columns: ['posts_id'])]
#[Index(columns: ['users_id'])]
#[Index(columns: ['parent_id'])]
#[Index(columns: ['deleted'])]
final class Comment implements EntityInterface {
    public function __construct(
        #[Column(type: 'primary')]
        public int $id,

        // Статья, к которой относится комментарий (обязательно)
        #[BelongsTo(target: Post::class, innerKey: 'posts_id', cascade: true, nullable: false, fkAction: 'CASCADE')]
        public Post $post,

        // Автор комментария (обязательно)
        #[BelongsTo(target: User::class, innerKey: 'users_id', cascade: true, nullable: false, fkAction: 'CASCADE')]
        public User $author,

        // Родительский комментарий (дерево; null = корневой)
        // RefersTo: nullable self-reference, не каскадирует удаление
        #[RefersTo(target: Comment::class, innerKey: 'parent_id', nullable: true, fkAction: 'NO ACTION')]
        public ?Comment $parent,

        // Ответы на этот комментарий (ленивая загрузка)
        #[HasMany(target: Comment::class, outerKey: 'parent_id', cascade: false, load: 'lazy')]
        public array $replies,

        #[Column(type: 'text')]
        public string $body,

        #[Column(type: 'boolean', default: false)]
        private bool $deleted,

        #[Column(type: 'datetime', default: 'CURRENT_TIMESTAMP')]
        public \DateTimeImmutable $created_at,
    ) {}

    public function isDeleted(): bool { return $this->deleted; }
    public function delete(): void { $this->deleted = true; }

    public function getPrimaryKey(): array {
        return ['id' => $this->id];
    }

    public function toArray(): array {
        return [
            'id'         => $this->id,
            'posts_id'   => $this->post->id,
            'users_id'   => $this->author->id,
            'parent_id'  => $this->parent?->id,
            'body'       => $this->body,
            'deleted'    => $this->deleted,
            'created_at' => $this->created_at->format('Y-m-d H:i:s'),
        ];
    }

    public function toObject(): object {
        return (object) [
            'id'         => $this->id,
            'posts_id'   => $this->post->id,
            'author'     => $this->author->toObject(),
            'parent_id'  => $this->parent?->id,
            'body'       => $this->body,
            'created_at' => $this->created_at->format('Y-m-d H:i:s'),
        ];
    }
}
