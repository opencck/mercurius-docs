<?php
declare(strict_types=1);

namespace OpenCCK\Domain\Entity;

use Cycle\Annotated\Annotation\Column;
use Cycle\Annotated\Annotation\Entity;
use Cycle\Annotated\Annotation\Relation\HasOne;
use Cycle\Annotated\Annotation\Table\Index;
use OpenCCK\Domain\Repository\UserRepository;

/**
 * Пользователь системы.
 *
 * Паттерны:
 * - Cycle ORM Entity с аннотациями
 * - Валидация в сеттерах с @throws
 * - toArray() для БД (все поля), toObject() для API (без пароля)
 * - implements EntityInterface для работы с AbstractRepository
 */
#[Entity(repository: UserRepository::class, table: 'users')]
#[Index(columns: ['username'], unique: true)]
#[Index(columns: ['email'], unique: true)]
class User implements EntityInterface {
    #[Column(type: 'primary')]
    public int $id = 0;

    #[Column(type: "enum('active','disabled')", default: 'active')]
    private string $state = 'active';

    #[Column(type: "enum('user','manager','admin','superadmin')", default: 'user')]
    public string $role = 'user';

    #[Column(type: 'string(255)', nullable: true)]
    public ?string $username = null;

    #[Column(type: 'string(511)', default: '')]
    private string $password = '';

    #[Column(type: 'string(255)', nullable: true)]
    public ?string $email = null;

    #[Column(type: 'decimal(10,6)', default: '0')]
    public float $balance = 0.0;

    #[Column(type: 'datetime')]
    public \DateTimeImmutable $date_create;

    #[Column(type: 'datetime')]
    public \DateTimeImmutable $date_modify;

    // HasOne: один Profile на пользователя.
    // FK хранится в таблице profiles (profiles.users_id → users.id).
    // cascade: true — сохранять Profile вместе с User.
    // fkOnDelete: CASCADE — удалять Profile при удалении User.
    #[HasOne(target: Profile::class, outerKey: 'users_id', cascade: true, nullable: true, fkOnDelete: 'CASCADE', load: 'lazy')]
    public ?Profile $profile = null;

    public function __construct(
        int $id = 0,
        string $state = 'active',
        string $role = 'user',
        ?string $username = null,
        string $password = '',
        ?string $email = null,
        float $balance = 0.0,
        ?\DateTimeImmutable $date_create = null,
        ?\DateTimeImmutable $date_modify = null,
    ) {
        $this->id = $id;
        $this->state = $state;
        $this->role = $role;
        $this->username = $username;
        $this->password = $password;
        $this->email = $email;
        $this->balance = $balance;
        $this->date_create = $date_create ?? new \DateTimeImmutable();
        $this->date_modify = $date_modify ?? new \DateTimeImmutable();
    }

    /**
     * @throws \Exception если username короче 3 символов или содержит недопустимые символы
     */
    public function setUsername(string $username): void {
        if (strlen($username) < 3) {
            throw new \Exception('Username too short, minimum 3 characters', 400);
        }
        if (!preg_match('/^[a-zA-Z0-9_]+$/', $username)) {
            throw new \Exception('Username may only contain letters, digits and underscore', 400);
        }
        $this->username = $username;
    }

    /**
     * Хэширует пароль через HMAC-SHA256 с рандомной солью.
     *
     * @throws \Exception если пароль короче 6 символов
     */
    public function setPassword(string $password): void {
        if (strlen($password) < 6) {
            throw new \Exception('Password too short, minimum 6 characters', 400);
        }
        $salt = substr(base64_encode(random_bytes(32)), 0, 16);
        $secret = getenv('SYS_SECRET') ?: 'default_secret';
        $this->password = $salt . ':' . base64_encode(
            hash_hmac('sha256', $salt . '.' . $password, $secret, true)
        );
    }

    public function checkPassword(string $password): bool {
        $parts = explode(':', $this->password, 2);
        if (count($parts) !== 2) {
            return false;
        }
        [$salt, $hash] = $parts;
        $secret = getenv('SYS_SECRET') ?: 'default_secret';
        $expected = base64_encode(hash_hmac('sha256', $salt . '.' . $password, $secret, true));
        return hash_equals($hash, $expected);
    }

    public function getState(): string { return $this->state; }
    public function setState(string $state): void { $this->state = $state; }
    public function getRole(): string { return $this->role; }

    // EntityInterface
    public function getPrimaryKey(): array {
        return ['id' => $this->id];
    }

    public function toArray(): array {
        return [
            'id'          => $this->id,
            'state'       => $this->state,
            'role'        => $this->role,
            'username'    => $this->username,
            'password'    => $this->password,
            'email'       => $this->email,
            'balance'     => $this->balance,
            'date_create' => $this->date_create->format('Y-m-d H:i:s'),
            'date_modify' => $this->date_modify->format('Y-m-d H:i:s'),
        ];
    }

    /** Без пароля для API-ответов. */
    public function toObject(): object {
        return (object) [
            'id'          => $this->id,
            'state'       => $this->state,
            'role'        => $this->role,
            'username'    => $this->username,
            'email'       => $this->email,
            'balance'     => $this->balance,
            'date_create' => $this->date_create->format('Y-m-d H:i:s'),
        ];
    }
}
