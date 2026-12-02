<?php
declare(strict_types=1);

namespace OpenCCK\Domain\Entity;

use Cycle\Annotated\Annotation\Column;
use Cycle\Annotated\Annotation\Entity;
use Cycle\Annotated\Annotation\Relation\ManyToMany;
use Cycle\Annotated\Annotation\Table\Index;
use OpenCCK\Domain\Repository\TagRepository;

/**
 * Тег для статей.
 *
 * Сторона ManyToMany: Tag знает о своих Post-ах через ту же pivot-таблицу,
 * но обычно этот список не загружается (load: 'lazy' и используется редко).
 *
 * Обратная сторона связи объявляется в Post::$tags через ManyToMany(through: PostTag::class).
 * Здесь повторять ту же связь необязательно — добавляй только если нужен доступ с этой стороны.
 */
#[Entity(repository: TagRepository::class, table: TagRepository::TABLE)]
#[Index(columns: ['slug'], unique: true)]
final class Tag implements EntityInterface {
    public function __construct(
        #[Column(type: 'primary')]
        public int $id,

        #[Column(type: 'string(100)')]
        public string $name,

        #[Column(type: 'string(100)')]
        public string $slug,

        // Обратная сторона ManyToMany (опционально — только если нужно Tag → Posts)
        #[ManyToMany(
            target:          Post::class,
            through:         PostTag::class,
            throughInnerKey: 'tags_id',
            throughOuterKey: 'posts_id',
            cascade:         false,
            load:            'lazy',
        )]
        public array $posts = [],
    ) {}

    public function getPrimaryKey(): array {
        return ['id' => $this->id];
    }

    public function toArray(): array {
        return [
            'id'   => $this->id,
            'name' => $this->name,
            'slug' => $this->slug,
        ];
    }

    public function toObject(): object {
        return (object) [
            'id'   => $this->id,
            'name' => $this->name,
            'slug' => $this->slug,
        ];
    }
}
