# Factory паттерн в OpenCCK

## Назначение

Factory — единственное место создания Domain-объектов. Скрывает детали конструирования,
обеспечивает безопасные значения по умолчанию, фильтрует входные данные.

## FactoryInterface

```php
interface FactoryInterface {
    public function create(array $data = []): EntityInterface;
}
```

## Простая Factory

```php
<?php
declare(strict_types=1);

namespace OpenCCK\Domain\Factory;

use OpenCCK\Domain\Entity\Site;

class SiteFactory {
    public static function create(string $name, string $group, object $config): Site {
        return new Site(
            name: $name,
            group: $group,
            domains: self::normalize($config->domains ?? []),
            ip4: self::normalize($config->ip4 ?? [], true),
            ip6: self::normalize($config->ip6 ?? [], true),
            cidr4: $config->cidr4 ?? [],
            cidr6: $config->cidr6 ?? [],
        );
    }

    private static function normalize(array $data, bool $isIp = false): array {
        $result = array_filter($data, fn($item) => !empty($item) && !str_starts_with($item, '#'));
        return array_values(array_unique($result));
    }
}
```

## Factory с Input-фильтрацией (для БД-сущностей)

```php
<?php
declare(strict_types=1);

namespace OpenCCK\Domain\Factory;

use OpenCCK\Domain\Entity\User;
use OpenCCK\Infrastructure\API\Input;
use OpenCCK\Infrastructure\API\Input\Filter;

class UserFactory implements FactoryInterface {
    public function create(array $data = []): User {
        $input = new Input($data);

        return new User(
            id: $input->get('id', 0, Filter::INT),
            state: $input->get('state', 'active', Filter::STR),
            username: $input->get('username', null, Filter::STR),
            password: $input->get('password', '', Filter::STR),
            email: $input->get('email', null, Filter::EMAIL),
            balance: $input->get('balance', 0, Filter::FLOAT),
            date_create: isset($data['date_create'])
                ? new \DateTimeImmutable($data['date_create'])
                : new \DateTimeImmutable(),
            date_modify: isset($data['date_modify'])
                ? new \DateTimeImmutable($data['date_modify'])
                : new \DateTimeImmutable(),
        );
    }
}
```

## Factory для API-ответов (без Entity, только преобразование)

```php
class CandleFactory {
    public static function create(object $data): CandleEntity {
        return new CandleEntity(
            figi: $data->figi ?? '',
            interval: $data->interval ?? '',
            open: AmountFactory::create($data->open ?? new \stdClass()),
            high: AmountFactory::create($data->high ?? new \stdClass()),
            low: AmountFactory::create($data->low ?? new \stdClass()),
            close: AmountFactory::create($data->close ?? new \stdClass()),
            volume: (int) ($data->volume ?? 0),
            time: $data->time ?? '',
        );
    }
}

class AmountFactory {
    public static function create(object $data): AmountEntity {
        return new AmountEntity(
            units: (int) ($data->units ?? 0),
            nano: (int) ($data->nano ?? 0),
            currency: $data->currency ?? 'RUB',
        );
    }
}
```

## Factory с зависимостями (Repository lookup)

Иногда Factory нужен Repository для разрешения связей:

```php
class ChatFactory implements FactoryInterface {
    private UserRepository $userRepository;

    public function __construct() {
        $this->userRepository = new UserRepository();
    }

    public function create(array $data = []): Chat {
        $input = new Input($data);

        // Разрешение User по ID
        $user = match (true) {
            isset($data['user']) && $data['user'] instanceof User => $data['user'],
            isset($data['users_id']) => await($this->userRepository->get(['id' => $data['users_id']])),
            default => null,
        };

        return new Chat(
            id: $input->get('id', 0, Filter::INT),
            user: $user,
            text: $input->get('text', '', Filter::STR),
            type: $input->get('type', 'telegram', Filter::STR),
        );
    }
}
```

## Связь Repository → Factory (автоматическое обнаружение)

AbstractRepository автоматически находит Factory по имени:

```php
// UserRepository → OpenCCK\Domain\Factory\UserFactory
private function getFactory(): FactoryInterface {
    $className = str_replace('Repository', 'Factory', static::class);
    return new $className();
}
```

## Использование

```php
// Из Repository
$user = $this->getFactory()->create($row);

// Статически (без БД)
$site = SiteFactory::create('google', 'search', $config);

// Из API данных
$candle = CandleFactory::create($apiResponse->candle);
```
