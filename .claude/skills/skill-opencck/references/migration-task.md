# MigrationTask — миграция схемы БД

## Назначение

`MigrationTask` синхронизирует структуру базы данных с аннотациями Cycle ORM на Domain-сущностях. Выполняется в отдельном worker-процессе через `amphp/parallel` **до старта HTTP-сервера**.

## Почему отдельный процесс

- Cycle ORM использует синхронные PDO-драйверы для DDL-операций (ALTER TABLE, CREATE TABLE)
- Worker-процесс имеет собственный event loop и не блокирует основной
- Autoload и ENV нужно инициализировать заново внутри `run()`

## Реализация

```php
<?php
declare(strict_types=1);

namespace OpenCCK\Infrastructure\Task;

use Amp\Cancellation;
use Amp\Parallel\Worker\Task;
use Amp\Sync\Channel;
use Cycle\Annotated;
use Cycle\Database;
use Cycle\Database\Config;
use Cycle\Schema;
use Spiral\Tokenizer\ClassLocator;
use Symfony\Component\Finder\Finder;
use function OpenCCK\getEnv;

final class MigrationTask implements Task {
    public function __construct(
        private readonly string|array $dirs
    ) {}

    public function run(Channel $channel, Cancellation $cancellation): mixed {
        // Worker-процесс не наследует autoload родительского процесса
        require dirname(__DIR__, 3) . '/vendor/autoload.php';

        // Сканирование Entity-классов через Spiral Tokenizer
        $finder           = (new Finder())->files()->in($this->dirs);
        $classLocator     = new ClassLocator($finder);
        $embeddingLocator = new Annotated\Locator\TokenizerEmbeddingLocator($classLocator);
        $entityLocator    = new Annotated\Locator\TokenizerEntityLocator($classLocator);

        // Подключение к БД (синхронное — worker не использует event loop)
        $dbal = new Database\DatabaseManager(
            new Config\DatabaseConfig([
                'default'     => 'default',
                'databases'   => ['default' => ['connection' => 'mysql']],
                'connections' => [
                    'mysql' => new Config\MySQLDriverConfig(
                        connection: new Config\MySQL\TcpConnectionConfig(
                            database: getEnv('MYSQL_DB')       ?? 'db',
                            host:     getEnv('MYSQL_HOST')     ?? 'mysql',
                            port:     (int) (getEnv('MYSQL_PORT') ?? 3306),
                            user:     getEnv('MYSQL_USER')     ?? 'mysql',
                            password: getEnv('MYSQL_PASSWORD') ?? 'mysql'
                        ),
                        queryCache: false
                    ),
                ],
            ])
        );

        // Компиляция схемы и применение миграций
        return (new Schema\Compiler())->compile(new Schema\Registry($dbal), [
            new Schema\Generator\ResetTables(),         // сброс кешированных схем
            new Annotated\Embeddings($embeddingLocator), // #[Embeddable] сущности
            new Annotated\Entities($entityLocator),      // #[Entity] сущности
            new Annotated\TableInheritance(),             // STI/JTI наследование
            new Annotated\MergeColumns(),                 // колонки из аннотаций
            new Schema\Generator\GenerateRelations(),     // FK и промежуточные ключи
            new Schema\Generator\GenerateModifiers(),
            new Schema\Generator\ValidateEntities(),      // проверка корректности
            new Schema\Generator\RenderTables(),          // DDL таблиц
            new Schema\Generator\RenderRelations(),       // DDL связей
            new Schema\Generator\RenderModifiers(),
            new Annotated\MergeIndexes(),                 // индексы
            new Schema\Generator\SyncTables(),            // ← ALTER TABLE / CREATE TABLE
            new Schema\Generator\GenerateTypecast(),      // приведение типов
        ]);
    }
}
```

## Запуск

В `index.php` **до** `App::getInstance()->start()`:

```php
use function Amp\Parallel\Worker\workerPool;

require __DIR__ . '/vendor/autoload.php';
define('PATH_ROOT', __DIR__);

// Миграция в worker-процессе (синхронное ожидание)
workerPool()->submit(new MigrationTask(
    dirs: PATH_ROOT . '/src/Domain/Entity'
))->await();

// Запуск приложения
App::getInstance()
    ->addHandler(fn(App $app) => Server::getInstance(...))
    ->start();
```

### Несколько папок с сущностями

```php
workerPool()->submit(new MigrationTask(
    dirs: [
        PATH_ROOT . '/src/Domain/Entity',
        PATH_ROOT . '/packages/my-package/src/Domain/Entity',
    ]
))->await();
```

## Зависимости

```json
{
    "require": {
        "cycle/annotated": "^4.0",
        "cycle/schema-builder": "^2.0",
        "cycle/database": "^2.0",
        "spiral/tokenizer": "^3.0",
        "symfony/finder": "^6.0|^7.0",
        "amphp/parallel": "^2.0"
    }
}
```

## Порядок генераторов схемы

1. `ResetTables` — очистить кеш предыдущей схемы
2. `Embeddings` — обработать `#[Embeddable]`
3. `Entities` — обработать `#[Entity]`
4. `TableInheritance` — STI/JTI
5. `MergeColumns` — колонки из аннотаций
6. `GenerateRelations` — FK, pivot-таблицы
7. `GenerateModifiers` — модификаторы схемы
8. `ValidateEntities` — валидация
9. `RenderTables` — генерация DDL
10. `RenderRelations` — DDL связей
11. `RenderModifiers` — рендер модификаторов
12. `MergeIndexes` — индексы из `#[Index]`
13. **`SyncTables`** — выполняет `ALTER TABLE` / `CREATE TABLE`
14. `GenerateTypecast` — приведение типов

Смотри примеры: [examples/infrastructure-task/MigrationTask.php](../examples/infrastructure-task/MigrationTask.php)
