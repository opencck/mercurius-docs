# Namespace и PSR-4

Подробное описание: [references/namespaces-psr4.md](../references/namespaces-psr4.md)

## Корневой namespace

Все проекты используют `OpenCCK\` как корневой namespace.

## composer.json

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

## Автоматическое разрешение

- URL `/api/users` → `OpenCCK\App\Controller\UsersController`
- URL `/api/admin/orders` → `OpenCCK\App\Controller\Admin\OrderController`
- `UserRepository` → автоматически находит `UserFactory`
