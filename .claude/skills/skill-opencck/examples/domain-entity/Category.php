<?php
declare(strict_types=1);

namespace OpenCCK\Domain\Entity;

use Cycle\Annotated\Annotation\Column;
use Cycle\Annotated\Annotation\Entity;
use Cycle\Annotated\Annotation\Relation\HasMany;
use Cycle\Annotated\Annotation\Relation\RefersTo;
use Cycle\Annotated\Annotation\Table\Index;
use OpenCCK\Domain\Repository\CategoryRepository;

/**
 * Категория — иерархическое дерево через самореференцию.
 *
 * Связи:
 * - RefersTo Category (parent)   — опциональный родитель (nullable self-reference)
 * - HasMany  Category (children) — дочерние категории
 * - HasMany  Post     (posts)    — статьи в этой категории
 *
 * RefersTo вместо BelongsTo для parent потому что:
 *   1. Связь nullable (корневые категории не имеют родителя)
 *   2. Самореференция — RefersTo не блокирует FK при null
 *   3. fkAction: 'NO ACTION' — нет каскадного удаления дерева
 */
#[Entity(repository: CategoryRepository::class, table: CategoryRepository::TABLE)]
#[Index(columns: ['parent_id'])]
#[Index(columns: ['slug'], unique: true)]
#[Index(columns: ['ordering'])]
final class Category implements EntityInterface {
    public function __construct(
        #[Column(type: 'primary')]
        public int $id,

        // Родительская категория (nullable самореференция)
        #[RefersTo(
            target:   Category::class,
            innerKey: 'parent_id',
            nullable: true,
            fkAction: 'NO ACTION',  // не удалять дерево каскадом
        )]
        public ?Category $parent,

        // Дочерние категории (ленивая загрузка)
        #[HasMany(
            target:   Category::class,
            outerKey: 'parent_id',
            cascade:  false,
            load:     'lazy',
        )]
        public array $children,

        // Статьи в категории
        #[HasMany(
            target:     Post::class,
            outerKey:   'categories_id',
            cascade:    false,
            fkAction:   'SET NULL',
            fkOnDelete: 'SET NULL',
            load:       'lazy',
        )]
        public array $posts,

        #[Column(type: 'string(255)')]
        public string $name,

        #[Column(type: 'string(255)')]
        public string $slug,

        #[Column(type: 'integer', default: 0)]
        public int $ordering = 0,

        #[Column(type: 'boolean', default: true)]
        public bool $active = true,
    ) {}

    public function getPrimaryKey(): array {
        return ['id' => $this->id];
    }

    public function toArray(): array {
        return [
            'id'        => $this->id,
            'parent_id' => $this->parent?->id,
            'name'      => $this->name,
            'slug'      => $this->slug,
            'ordering'  => $this->ordering,
            'active'    => $this->active,
        ];
    }

    public function toObject(): object {
        return (object) [
            'id'        => $this->id,
            'parent_id' => $this->parent?->id,
            'name'      => $this->name,
            'slug'      => $this->slug,
            'ordering'  => $this->ordering,
            'active'    => $this->active,
        ];
    }
}
