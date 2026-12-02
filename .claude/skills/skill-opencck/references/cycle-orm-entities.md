# Cycle ORM — Entity аннотации и связи

Cycle ORM использует PHP-атрибуты `#[Attribute]` для описания схемы базы данных прямо в классах Domain Entity. Схема применяется через `MigrationTask`.

## Импорты

```php
use Cycle\Annotated\Annotation\Column;
use Cycle\Annotated\Annotation\Entity;
use Cycle\Annotated\Annotation\Table\Index;
use Cycle\Annotated\Annotation\Relation\BelongsTo;
use Cycle\Annotated\Annotation\Relation\HasMany;
use Cycle\Annotated\Annotation\Relation\HasOne;
use Cycle\Annotated\Annotation\Relation\ManyToMany;
use Cycle\Annotated\Annotation\Relation\RefersTo;
use Cycle\Annotated\Annotation\Relation\Inverse;
```

---

## #[Entity] — объявление сущности

```php
#[Entity(
    repository: UserRepository::class, // класс репозитория
    table:      'users',               // имя таблицы (по умолчанию = plural(role))
    role:       'user',                // роль (по умолчанию = lowercase class name)
)]
```

`table` — константа в репозитории: `const TABLE = 'users';`

---

## #[Column] — колонки

### Типы и примеры

```php
// Primary key (auto-increment)
#[Column(type: 'primary')]
public int $id;

// Составной primary key
#[Column(type: 'integer', primary: true)]
public int $post_id;
#[Column(type: 'integer', primary: true)]
public int $tag_id;

// Целые числа
#[Column(type: 'integer')]
public int $age;

#[Column(type: 'bigInteger', nullable: true)]
public ?int $external_id;

// Строки
#[Column(type: 'string(255)')]
public string $name;

#[Column(type: 'string(255)', nullable: true)]
public ?string $phone = null;

// Имя колонки отличается от имени свойства
#[Column(type: 'string(255)', name: 'snake_name')]
public string $camelCaseProp;

// Текст
#[Column(type: 'text')]
public string $description;

#[Column(type: 'text', nullable: true)]
public ?string $notes = null;

// Числа с плавающей точкой
#[Column(type: 'decimal(10,2)', default: '0')]
public float $price;

#[Column(type: 'double(2,5)', nullable: true)]
public ?float $rating;

// Булево значение
#[Column(type: 'boolean', default: false)]
public bool $active;

// Дата и время
#[Column(type: 'datetime')]
public \DateTimeImmutable $created_at;

#[Column(type: 'datetime', default: 'CURRENT_TIMESTAMP')]
private readonly \DateTimeImmutable $updated_at;

#[Column(type: 'datetime', nullable: true)]
public ?\DateTimeImmutable $deleted_at = null;

// Enum
#[Column(type: "enum('active','disabled','banned')", default: 'active')]
private string $state = 'active';

// JSON
#[Column(type: 'json', nullable: true)]
public ?string $meta = null;
```

### Параметры Column

| Параметр | Тип | По умолчанию | Описание |
|---------|-----|-------------|---------|
| `type` | string | — | Тип колонки (обязательный) |
| `name` | ?string | null | Имя колонки в БД (если отличается от свойства) |
| `nullable` | bool | false | Разрешить NULL |
| `default` | mixed | null | Значение по умолчанию |
| `primary` | bool | false | Пометить как PK (для составных PK) |
| `typecast` | mixed | null | Правило приведения типа |

---

## #[Table\Index] — индексы

```php
// Простой индекс (ускоряет поиск)
#[Index(columns: ['status'])]
#[Index(columns: ['user_id'])]

// Уникальный индекс
#[Index(columns: ['email'], unique: true)]
#[Index(columns: ['slug'], unique: true)]

// Составной индекс
#[Index(columns: ['user_id', 'status'])]
#[Index(columns: ['category_id', 'published_at'])]

// Составной уникальный (пара user+post должна быть уникальна)
#[Index(columns: ['user_id', 'post_id'], unique: true)]

// С именем
#[Index(columns: ['lat', 'lng'], name: 'idx_coordinates')]
```

---

## Отношения между сущностями

### HasOne (1:1) — дочерняя запись

Родитель → дочерний объект. FK хранится **в дочерней таблице**.

```php
// User имеет один Profile
// В таблице profiles: user_id → FK → users.id
#[HasOne(
    target:      Profile::class,
    outerKey:    'user_id',   // поле в таблице profiles
    cascade:     true,        // сохранять Profile при сохранении User
    nullable:    true,        // Profile может отсутствовать
    fkAction:    'CASCADE',   // onUpdate: CASCADE
    fkOnDelete:  'CASCADE',   // onDelete: CASCADE
    load:        'eager',     // загружать сразу (default: lazy)
)]
public ?Profile $profile = null;
```

---

### HasMany (1:N) — коллекция

Родитель → массив дочерних. FK хранится **в дочерних таблицах**.

```php
// Post имеет много Comment
// В таблице comments: post_id → FK → posts.id
#[HasMany(
    target:     Comment::class,
    outerKey:   'post_id',    // поле в таблице comments
    cascade:    true,
    nullable:   false,
    where:      ['deleted' => false],     // фильтр при загрузке
    orderBy:    ['created_at' => 'ASC'],  // сортировка
    fkAction:   'CASCADE',
    fkOnDelete: 'CASCADE',
    load:       'lazy',
)]
public array $comments = [];
```

---

### BelongsTo (N:1) — ссылка на родителя

Эта сущность → родительская. FK хранится **в этой таблице**. Используется когда связь **обязательна** (not nullable).

```php
// Comment принадлежит Post
// В таблице comments: posts_id — FK → posts.id
#[BelongsTo(
    target:   Post::class,
    innerKey: 'posts_id',   // FK в этой таблице
    outerKey: 'id',         // PK в таблице posts (по умолчанию)
    cascade:  true,
    nullable: false,        // обязательная связь
    fkAction: 'CASCADE',
)]
public Post $post;

// Nullable BelongsTo (опциональная связь):
#[BelongsTo(
    target:   Category::class,
    innerKey: 'categories_id',
    cascade:  true,
    nullable: true,
)]
public ?Category $category = null;
```

---

### RefersTo (N:1 nullable) — мягкая ссылка

Как BelongsTo, но для **необязательных** самореференций и циклических связей. Не блокирует FK при null.

```php
// Comment может ссылаться на родительский Comment (дерево комментариев)
#[RefersTo(
    target:   Comment::class,
    innerKey: 'parent_id',
    nullable: true,
    fkAction: 'NO ACTION',    // не каскадировать
)]
public ?Comment $parent = null;
```

---

### ManyToMany (N:M) — через pivot-таблицу

Связь через промежуточную (pivot) сущность. Pivot-класс нужно создать отдельно.

```php
// Post связан со многими Tag через pivot PostTag
#[ManyToMany(
    target:         Tag::class,
    through:        PostTag::class,      // pivot Entity
    throughInnerKey: 'posts_id',         // FK в pivot → posts.id
    throughOuterKey: 'tags_id',          // FK в pivot → tags.id
    cascade:        false,               // не удалять Tag при удалении Post
    fkOnDelete:     'CASCADE',           // удалять строки в pivot при удалении Post
    orderBy:        ['name' => 'ASC'],
    load:           'lazy',
)]
public array $tags = [];
```

**Pivot-сущность** (составной PK, без отношений):

```php
#[Entity(repository: PostTagRepository::class, table: 'post_tags')]
final class PostTag implements EntityInterface {
    public function __construct(
        #[Column(type: 'integer', primary: true)] public int $posts_id,
        #[Column(type: 'integer', primary: true)] public int $tags_id,
    ) {}

    public function getPrimaryKey(): array {
        return ['posts_id' => $this->posts_id, 'tags_id' => $this->tags_id];
    }
    // toArray() / toObject() — как обычно
}
```

---

### Inverse — двусторонние связи

Позволяет обращаться к связи с обеих сторон без дублирования FK.

```php
// User сторона:
#[HasOne(target: Profile::class, inverse: new Inverse(as: 'user', type: 'belongsTo'))]
public ?Profile $profile = null;

// Profile сторона — автоматически получает BelongsTo через Inverse:
// public User $user; // создаётся автоматически через Inverse
```

---

## Полный пример: все типы связей

```
users (id)
 ├── profile (1:1 HasOne → profiles.user_id)
 ├── posts   (1:N HasMany → posts.user_id)
 └── role    (N:1 BelongsTo → users.roles_id)

posts (id, user_id, roles_id)
 ├── user     (N:1 BelongsTo → posts.user_id)
 ├── comments (1:N HasMany → comments.post_id)
 ├── parent   (N:1 RefersTo → posts.parent_id, nullable)
 └── tags     (N:M ManyToMany through post_tags)

tags (id)
post_tags (posts_id PK, tags_id PK)
```

Смотри примеры: [examples/domain-entity/](../examples/domain-entity/)

---

## MigrationTask — синхронизация схемы

`MigrationTask` — это `Amp\Parallel\Worker\Task`, запускаемый в отдельном процессе.

```php
// Infrastructure/Task/MigrationTask.php
use Amp\Cancellation;
use Amp\Parallel\Worker\Task;
use Amp\Sync\Channel;
use Cycle\Annotated;
use Cycle\Database;
use Cycle\Database\Config;
use Cycle\Schema;
use Spiral\Tokenizer\ClassLocator;
use function OpenCCK\getEnv;

final class MigrationTask implements Task {
    public function __construct(
        private readonly string|array $dirs
    ) {}

    public function run(Channel $channel, Cancellation $cancellation): mixed {
        // Авто-загрузка в worker-процессе
        require dirname(__DIR__, 3) . '/vendor/autoload.php';

        $finder = (new \Symfony\Component\Finder\Finder())->files()->in($this->dirs);
        $classLocator     = new ClassLocator($finder);
        $embeddingLocator = new Annotated\Locator\TokenizerEmbeddingLocator($classLocator);
        $entityLocator    = new Annotated\Locator\TokenizerEntityLocator($classLocator);

        $dbal = new Database\DatabaseManager(new Config\DatabaseConfig([
            'default'     => 'default',
            'databases'   => ['default' => ['connection' => 'mysql']],
            'connections' => [
                'mysql' => new Config\MySQLDriverConfig(
                    connection: new Config\MySQL\TcpConnectionConfig(
                        database: getEnv('MYSQL_DB')       ?? 'db',
                        host:     getEnv('MYSQL_HOST')     ?? 'mysql',
                        port:     (int)(getEnv('MYSQL_PORT') ?? 3306),
                        user:     getEnv('MYSQL_USER')     ?? 'mysql',
                        password: getEnv('MYSQL_PASSWORD') ?? 'mysql'
                    ),
                    queryCache: false
                ),
            ],
        ]));

        return (new Schema\Compiler())->compile(new Schema\Registry($dbal), [
            new Schema\Generator\ResetTables(),
            new Annotated\Embeddings($embeddingLocator),
            new Annotated\Entities($entityLocator),
            new Annotated\TableInheritance(),
            new Annotated\MergeColumns(),
            new Schema\Generator\GenerateRelations(),
            new Schema\Generator\GenerateModifiers(),
            new Schema\Generator\ValidateEntities(),
            new Schema\Generator\RenderTables(),
            new Schema\Generator\RenderRelations(),
            new Schema\Generator\RenderModifiers(),
            new Annotated\MergeIndexes(),
            new Schema\Generator\SyncTables(),  // ← применяет изменения в БД
            new Schema\Generator\GenerateTypecast(),
        ]);
    }
}
```

**Запуск при деплое** (в index.php или отдельном скрипте):

```php
use function Amp\Parallel\Worker\workerPool;

// Синхронно дождаться окончания миграции перед стартом сервера:
workerPool()->submit(new MigrationTask(dirs: PATH_ROOT . '/src/Domain/Entity'))->await();
```

---

## Правила и подводные камни

1. **Всегда** `use Cycle\Annotated\Annotation\Table\Index` — не `Cycle\Annotated\Annotation\Index`
2. **BelongsTo vs RefersTo**: BelongsTo — обязательная связь (non-nullable), RefersTo — опциональная или самореференция
3. **Cascade**: `cascade: true` на HasMany/HasOne — сохраняет дочерние при сохранении родителя. Для ManyToMany обычно `cascade: false` (Tag существует независимо)
4. **fkOnDelete**: отдельно управляет поведением при DELETE, имеет приоритет над fkAction
5. **Pivot Entity** для ManyToMany должна иметь составной PK из двух FK-полей
6. **toArray()** в BelongsTo-сущности: `'posts_id' => $this->post?->id` — не объект, а ID
7. **load: 'eager'** загружает связь сразу в одном запросе; **lazy** — при первом обращении
