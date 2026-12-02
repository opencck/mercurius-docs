# Шаблон нового проекта

Подробное описание: [references/new-project-template.md](../references/new-project-template.md)

## Быстрый старт

```bash
mkdir myproject && cd myproject
mkdir -p src/Domain/{Entity,Factory,Repository} src/App/{Controller,Service,Event} \
         src/Infrastructure/API/{Handler,Middleware} src/Infrastructure/{Mapper,Storage,Task} \
         test public storage config
```

## composer.json

```json
{
    "name": "myorg/myproject",
    "require": {
        "opencck/server": "v1.1.1",
        "vlucas/phpdotenv": "^5.5"
    },
    "autoload": {
        "files": ["src/functions.php"],
        "psr-4": { "OpenCCK\\": ["src/"] }
    }
}
```

## index.php

```php
<?php
declare(strict_types=1);

use OpenCCK\Infrastructure\API\App;
use OpenCCK\Infrastructure\API\Server;

require_once __DIR__ . '/vendor/autoload.php';
define('PATH_ROOT', __DIR__);

App::getInstance()
    ->addHandler(fn(App $app) => Server::getInstance())
    ->start();
```

## Примеры index.php

- Минимальный: [examples/infrastructure-index/index-simple.php](../examples/infrastructure-index/index-simple.php)
- Полный с модулями: [examples/infrastructure-index/index-full.php](../examples/infrastructure-index/index-full.php)
