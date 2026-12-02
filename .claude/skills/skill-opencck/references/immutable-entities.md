# Immutable Entities

## Принцип

Domain-сущности в OpenCCK используют `readonly` свойства PHP 8.1+. Сущность создаётся через Factory и не изменяется после создания (или изменяется только через явные setter-методы с валидацией).

## Базовый пример

```php
<?php
declare(strict_types=1);

namespace OpenCCK\Domain\Entity;

use Cycle\Annotated\Annotation\Column;
use Cycle\Annotated\Annotation\Entity;

#[Entity(table: 'users')]
final class User implements EntityInterface {
    public function __construct(
        #[Column(type: 'primary')]
        private readonly int $id,

        #[Column(type: 'string')]
        private readonly string $username,

        #[Column(type: 'string')]
        private readonly string $email,

        #[Column(type: 'string', default: 'user')]
        private readonly string $role = 'user',

        #[Column(type: 'datetime')]
        private readonly \DateTimeImmutable $createdAt = new \DateTimeImmutable()
    ) {}

    // Геттеры — единственный способ доступа к данным
    public function getId(): int { return $this->id; }
    public function getUsername(): string { return $this->username; }
    public function getEmail(): string { return $this->email; }
    public function getRole(): string { return $this->role; }
    public function getCreatedAt(): \DateTimeImmutable { return $this->createdAt; }

    // Сериализация для API-ответов
    public function toObject(): object {
        return (object) [
            'id' => $this->id,
            'username' => $this->username,
            'email' => $this->email,
            'role' => $this->role,
            'created_at' => $this->createdAt->format('Y-m-d H:i:s'),
        ];
    }
}
```

## Создание через Factory

```php
final class UserFactory implements FactoryInterface {
    public static function create(array|object $data): User {
        $data = (object) $data;
        return new User(
            id: (int) ($data->id ?? 0),
            username: (string) ($data->username ?? ''),
            email: (string) ($data->email ?? ''),
            role: (string) ($data->role ?? 'user'),
            createdAt: isset($data->created_at)
                ? new \DateTimeImmutable($data->created_at)
                : new \DateTimeImmutable()
        );
    }
}
```

## Изменение — только через новый объект

Если нужно "изменить" сущность, создай новую:

```php
// Паттерн withX (функциональный стиль):
final class User implements EntityInterface {
    // ...
    public function withRole(string $role): self {
        return new self(
            id: $this->id,
            username: $this->username,
            email: $this->email,
            role: $role,
            createdAt: $this->createdAt
        );
    }
}

// Использование:
$admin = $user->withRole('admin');
```

## EntityInterface

```php
interface EntityInterface {
    public function toObject(): object;
}
```

Все Entity реализуют `toObject()` для сериализации в JSON (используется в контроллерах для формирования ответа).

## Правила

1. **readonly** — все свойства объявлены readonly
2. **private** — свойства доступны только через геттеры
3. **Factory** — создание объектов только через `FactoryInterface::create()`
4. **DateTimeImmutable** — для дат вместо `DateTime`
5. **toObject()** — для сериализации, возвращает `object` (не массив)

Смотри примеры: [examples/domain-entity/](../examples/domain-entity/)
