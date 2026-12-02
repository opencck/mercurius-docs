<?php
declare(strict_types=1);

namespace OpenCCK\Domain\Entity;

use Cycle\Annotated\Annotation\Column;
use Cycle\Annotated\Annotation\Entity;
use Cycle\Annotated\Annotation\Relation\BelongsTo;
use Cycle\Annotated\Annotation\Table\Index;
use OpenCCK\Domain\Repository\ProfileRepository;

/**
 * Профиль пользователя (дочерняя сторона HasOne).
 *
 * Связь HasOne объявляется в родительской сущности User:
 *   #[HasOne(target: Profile::class, outerKey: 'users_id')]
 *   public ?Profile $profile = null;
 *
 * Эта сущность (Profile) хранит FK users_id → FK → users.id.
 * BelongsTo здесь нужен чтобы Profile мог обращаться к своему User.
 *
 * Правило: FK всегда на стороне HasOne/HasMany-дочерней сущности.
 */
#[Entity(repository: ProfileRepository::class, table: ProfileRepository::TABLE)]
#[Index(columns: ['users_id'], unique: true)] // уникальный: один Profile на User
final class Profile implements EntityInterface {
    public function __construct(
        #[Column(type: 'primary')]
        public int $id,

        // FK → users.id (обязательная связь, cascade = удалить Profile при удалении User)
        #[BelongsTo(
            target:  User::class,
            innerKey: 'users_id',
            cascade: true,
            nullable: false,
            fkAction: 'CASCADE',
        )]
        public User $user,

        #[Column(type: 'string(255)', nullable: true)]
        public ?string $avatar = null,

        #[Column(type: 'string(255)', nullable: true)]
        public ?string $bio = null,

        #[Column(type: 'string(50)', nullable: true)]
        public ?string $phone = null,

        #[Column(type: 'datetime', default: 'CURRENT_TIMESTAMP')]
        public \DateTimeImmutable $updated_at = new \DateTimeImmutable(),
    ) {}

    public function getPrimaryKey(): array {
        return ['id' => $this->id];
    }

    public function toArray(): array {
        return [
            'id'         => $this->id,
            'users_id'   => $this->user->id,
            'avatar'     => $this->avatar,
            'bio'        => $this->bio,
            'phone'      => $this->phone,
            'updated_at' => $this->updated_at->format('Y-m-d H:i:s'),
        ];
    }

    public function toObject(): object {
        return (object) [
            'id'         => $this->id,
            'avatar'     => $this->avatar,
            'bio'        => $this->bio,
            'phone'      => $this->phone,
            'updated_at' => $this->updated_at->format('Y-m-d H:i:s'),
        ];
    }
}
