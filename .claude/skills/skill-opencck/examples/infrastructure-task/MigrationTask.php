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

/**
 * Синхронизация схемы БД через Cycle ORM аннотации.
 *
 * Паттерны:
 * - implements Amp\Parallel\Worker\Task — выполняется в отдельном worker-процессе
 * - Принимает путь(и) к папке с Domain\Entity через конструктор
 * - Сканирует классы через Spiral\Tokenizer\ClassLocator
 * - Применяет схему БД через Cycle\Schema\Generator\SyncTables
 *
 * ВАЖНО: Worker-процесс не наследует состояние основного процесса.
 *        Поэтому require autoload.php нужно вызвать внутри run().
 *
 * Запуск (до старта HTTP-сервера в index.php):
 *   workerPool()->submit(new MigrationTask(PATH_ROOT . '/src/Domain/Entity'))->await();
 *
 * ENV: MYSQL_HOST, MYSQL_PORT, MYSQL_USER, MYSQL_PASSWORD, MYSQL_DB
 */
final class MigrationTask implements Task {
    public function __construct(
        private readonly string|array $dirs
    ) {}

    public function run(Channel $channel, Cancellation $cancellation): mixed {
        // Worker-процесс не наследует autoload родительского процесса
        require dirname(__DIR__, 3) . '/vendor/autoload.php';

        // Сканирование Entity-классов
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

        // Компиляция схемы и синхронизация таблиц
        return (new Schema\Compiler())->compile(new Schema\Registry($dbal), [
            new Schema\Generator\ResetTables(),         // сброс кешированных схем
            new Annotated\Embeddings($embeddingLocator), // #[Embeddable] сущности
            new Annotated\Entities($entityLocator),      // #[Entity] сущности
            new Annotated\TableInheritance(),             // STI/JTI наследование
            new Annotated\MergeColumns(),                 // колонки из #[Entity(columns:)]
            new Schema\Generator\GenerateRelations(),     // FK и промежуточные ключи
            new Schema\Generator\GenerateModifiers(),
            new Schema\Generator\ValidateEntities(),      // проверка корректности схемы
            new Schema\Generator\RenderTables(),          // DDL таблиц
            new Schema\Generator\RenderRelations(),       // DDL связей
            new Schema\Generator\RenderModifiers(),
            new Annotated\MergeIndexes(),                 // индексы из #[Index]
            new Schema\Generator\SyncTables(),            // ← ALTER TABLE / CREATE TABLE
            new Schema\Generator\GenerateTypecast(),      // приведение типов
        ]);
    }
}

// Использование в index.php (перед стартом сервера):
//
// use function Amp\Parallel\Worker\workerPool;
//
// define('PATH_ROOT', __DIR__);
//
// // Синхронно дождаться завершения миграции
// workerPool()->submit(new MigrationTask(
//     dirs: PATH_ROOT . '/src/Domain/Entity'
// ))->await();
//
// App::getInstance()
//     ->addHandler(fn(App $app) => Server::getInstance(...))
//     ->start();
