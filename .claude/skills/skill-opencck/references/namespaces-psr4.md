# Namespace и PSR-4 в OpenCCK

## Рекомендуемый корневой namespace

Рекомендуемый корневой namespace — `OpenCCK\`. Для отдельного бизнес-пакета внутри проекта допустим собственный namespace:

| Тип проекта | Namespace |
|-------------|-----------|
| Стандартный проект (один namespace) | `OpenCCK\` |
| Проект с выделенным бизнес-пакетом | `OpenCCK\` + `MyDomain\` для `packages/` |

## composer.json — настройка autoload

```json
{
    "autoload": {
        "files": ["src/functions.php"],
        "psr-4": {
            "OpenCCK\\": ["src/"]
        }
    },
    "autoload-dev": {
        "psr-4": {
            "OpenCCK\\Test\\": ["test/"]
        }
    }
}
```

### С локальными пакетами (Path repositories)

```json
{
    "autoload": {
        "files": ["src/functions.php"],
        "psr-4": {
            "OpenCCK\\": [
                "src/",
                "packages/opencck/core/src/",
                "packages/opencck/db/src/",
                "packages/opencck/http-server/src/",
                "packages/opencck/http-server-auth/src/",
                "packages/opencck/mail/src/"
            ]
        }
    },
    "repositories": [
        {"type": "path", "url": "packages/opencck/core"},
        {"type": "path", "url": "packages/opencck/db"}
    ],
    "require": {
        "opencck/core": "@dev",
        "opencck/db": "@dev"
    }
}
```

## Именование классов

| Тип | Суффикс | Пример |
|-----|---------|--------|
| Entity | нет | `User`, `Site`, `Order` |
| Factory | `Factory` | `UserFactory`, `SiteFactory` |
| Repository | `Repository` | `UserRepository` |
| Controller | `Controller` | `MainController`, `UsersController` |
| Service | `Service` | `UserService`, `BotService` |
| Event | `Event` | `ChatSaveEvent`, `CandleEvent` |
| Strategy | `Strategy` | `CandleStrategy`, `SMAStrategy` |
| Storage | `Storage` | `MainStorage`, `CIDRStorage` |
| Task | `Task` | `MailTask`, `ShellTask` |
| Handler | `Handler` | `HTTPHandler`, `WebsocketHandler` |
| Middleware | `Middleware` | `AuthorizationMiddleware` |
| Module | без суффикса | `Server`, `Telegram`, `TradingModule` |
| Mapper | `Mapper` | `JsonRPCMapper`, `DefaultMapper` |
| Interface | `Interface` | `AppModuleInterface`, `StorageInterface` |
| Abstract | `Abstract` prefix | `AbstractController`, `AbstractEvent` |

## Структура namespace по слоям

```
OpenCCK\
├── Domain\
│   ├── Entity\User
│   ├── Factory\UserFactory
│   ├── Repository\UserRepository
│   ├── Strategy\CandleStrategy
│   └── Channel\ChatChannel
├── App\
│   ├── Controller\MainController
│   ├── Service\UserService
│   └── Event\ChatSaveEvent
└── Infrastructure\
    ├── API\App
    ├── API\Server
    ├── API\Handler\HTTPHandler
    ├── API\Middleware\AuthorizationMiddleware
    ├── Mapper\JsonRPCMapper
    ├── Storage\MainStorage
    └── Task\MailTask
```

## Автоматическое разрешение классов (паттерн OpenCCK)

Handler разрешает контроллер по имени из URL автоматически:

```php
// URL: /api/users → контроллер UsersController
// URL: /api/admin/hotels → контроллер Admin\HotelsController

$className = '\\OpenCCK\\App\\Controller\\' . ucfirst($name) . 'Controller';
```

Repository автоматически находит Factory:

```php
// UserRepository → UserFactory
$className = str_replace('Repository', 'Factory', static::class);
```

## functions.php — глобальные функции

Каждый проект имеет `src/functions.php` с namespace `OpenCCK`:

```php
<?php
declare(strict_types=1);

namespace OpenCCK;

function getEnv(string $key): ?string {
    if (!isset($_ENV[$key])) return null;
    if (preg_match('/^"(.*)"$/i', $_ENV[$key], $matches)) {
        return $matches[1];
    }
    return $_ENV[$key];
}

function dbg(mixed $mixed, bool $exit = true): void {
    echo php_sapi_name() === 'cli'
        ? print_r($mixed, true)
        : '<pre>' . print_r($mixed, true) . '</pre>';
    if ($exit) exit();
}
```
