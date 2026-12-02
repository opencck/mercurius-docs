# Domain Entity в OpenCCK

## Принципы

- **Immutable**: свойства `readonly`, изменения через фабрики или минимальные сеттеры
- **Rich Domain Model**: методы `toArray()`, `toObject()`, `getPrimaryKey()`, валидация
- **Cycle ORM аннотации**: для проектов с БД — схема БД описывается прямо в Entity
- **Не знает про HTTP, Repository, фреймворк**

**Полный reference по аннотациям и всем типам связей:** [references/cycle-orm-entities.md](cycle-orm-entities.md)

---

## EntityInterface

```php
interface EntityInterface {
    public function getPrimaryKey(): array;  // ['id' => $this->id] или составной
    public function toArray(): array;        // плоская структура для БД
    public function toObject(): object;      // для API-ответов (без паролей и т.п.)
}
```

---

## Минимальная Entity без БД

```php
<?php
declare(strict_types=1);

namespace OpenCCK\Domain\Entity;

final class Site {
    public function __construct(
        public readonly string $name,
        public readonly string $group,
        public array $domains = [],
        public array $ip4 = [],
    ) {}

    public function toObject(): object {
        return (object) [
            'name'    => $this->name,
            'group'   => $this->group,
            'domains' => $this->domains,
            'ip4'     => $this->ip4,
        ];
    }
}
```

---

## Entity с Cycle ORM

### Правильные импорты

```php
use Cycle\Annotated\Annotation\Column;
use Cycle\Annotated\Annotation\Entity;
use Cycle\Annotated\Annotation\Table\Index;         // ← Table\Index, не просто Index!
use Cycle\Annotated\Annotation\Relation\BelongsTo;
use Cycle\Annotated\Annotation\Relation\HasMany;
use Cycle\Annotated\Annotation\Relation\HasOne;
use Cycle\Annotated\Annotation\Relation\ManyToMany;
use Cycle\Annotated\Annotation\Relation\RefersTo;
```

### Объявление Entity

```php
#[Entity(repository: UserRepository::class, table: UserRepository::TABLE)]
#[Index(columns: ['username'], unique: true)]
#[Index(columns: ['email'],    unique: true)]
#[Index(columns: ['state'])]
final class User implements EntityInterface {
    // ...
}
```

`table:` — указывай как константу репозитория: `const TABLE = 'users';`

---

## Типы колонок

```php
#[Column(type: 'primary')]                                    // auto-increment PK
#[Column(type: 'integer')]                                    // INT
#[Column(type: 'bigInteger', nullable: true)]                 // BIGINT nullable
#[Column(type: 'string(255)')]                                // VARCHAR(255)
#[Column(type: 'string(255)', name: 'db_col_name')]           // имя колонки ≠ свойство
#[Column(type: 'text')]                                       // TEXT
#[Column(type: 'text', nullable: true)]                       // TEXT nullable
#[Column(type: 'decimal(10,2)', default: '0')]                // DECIMAL
#[Column(type: 'double(2,5)',   nullable: true)]              // DOUBLE
#[Column(type: 'boolean',      default: false)]               // TINYINT(1)
#[Column(type: 'datetime')]                                   // DATETIME
#[Column(type: 'datetime',     default: 'CURRENT_TIMESTAMP')] // с дефолтом
#[Column(type: 'datetime',     nullable: true)]               // nullable datetime
#[Column(type: "enum('active','disabled')", default: 'active')] // ENUM
#[Column(type: 'json',         nullable: true)]               // JSON
#[Column(type: 'integer',      primary: true)]                // составной PK
```

---

## Типы связей — кратко

| Аннотация | Связь | FK где хранится |
|----------|-------|----------------|
| `#[HasOne(target: X)]` | 1:1 → дочерняя запись | в таблице X |
| `#[HasMany(target: X)]` | 1:N → коллекция | в таблице X |
| `#[BelongsTo(target: X)]` | N:1 обязательный | в этой таблице |
| `#[RefersTo(target: X)]` | N:1 nullable/cyclic | в этой таблице |
| `#[ManyToMany(target: X, through: Pivot)]` | N:M | в Pivot-таблице |

```php
// HasOne: FK в дочерней таблице (profiles.users_id)
#[HasOne(target: Profile::class, outerKey: 'users_id', cascade: true, nullable: true, fkOnDelete: 'CASCADE')]
public ?Profile $profile = null;

// HasMany: FK в дочерних (comments.posts_id)
#[HasMany(target: Comment::class, outerKey: 'posts_id', cascade: true, fkOnDelete: 'CASCADE', orderBy: ['created_at' => 'ASC'])]
public array $comments = [];

// BelongsTo: FK в этой таблице (posts.users_id), обязательная связь
#[BelongsTo(target: User::class, innerKey: 'users_id', cascade: true, nullable: false)]
public User $author;

// BelongsTo nullable (опциональная)
#[BelongsTo(target: Category::class, innerKey: 'categories_id', cascade: true, nullable: true, fkOnDelete: 'SET NULL')]
public ?Category $category = null;

// RefersTo: самореференция или nullable без cascade
#[RefersTo(target: Comment::class, innerKey: 'parent_id', nullable: true, fkAction: 'NO ACTION')]
public ?Comment $parent = null;

// ManyToMany через pivot
#[ManyToMany(target: Tag::class, through: PostTag::class, throughInnerKey: 'posts_id', throughOuterKey: 'tags_id', cascade: false, fkOnDelete: 'CASCADE')]
public array $tags = [];
```

**Подробно со всеми параметрами:** [references/cycle-orm-entities.md](cycle-orm-entities.md)

---

## toArray() и toObject()

```php
// toArray(): плоская структура для БД
// BelongsTo → сохраняем только ID, НЕ объект
public function toArray(): array {
    return [
        'id'             => $this->id,
        'users_id'       => $this->author->id,      // FK как int
        'categories_id'  => $this->category?->id,   // nullable FK
        'parent_id'      => $this->parent?->id,      // nullable self-ref
        'title'          => $this->title,
        'created_at'     => $this->created_at->format('Y-m-d H:i:s'),
    ];
}

// toObject(): вложенные объекты для API
// HasMany/ManyToMany обычно НЕ включаем (слишком много данных)
public function toObject(): object {
    return (object) [
        'id'      => $this->id,
        'author'  => $this->author->toObject(),      // вложенный объект
        'title'   => $this->title,
    ];
}
```

---

## Value Object (без ID, immutable)

```php
final class Money {
    public function __construct(
        public readonly int    $amount,   // в копейках/центах
        public readonly string $currency,
    ) {}

    public function toFloat(): float {
        return $this->amount / 100;
    }
}
```

---

## Примеры кода

| Файл | Что показывает |
|------|---------------|
| [examples/domain-entity/User.php](../examples/domain-entity/User.php) | Базовая Entity + HasOne Profile, enum, decimal, datetime, сеттеры с валидацией |
| [examples/domain-entity/Post.php](../examples/domain-entity/Post.php) | BelongsTo, HasMany, ManyToMany, RefersTo — все связи в одной сущности |
| [examples/domain-entity/Comment.php](../examples/domain-entity/Comment.php) | BelongsTo + RefersTo (дерево комментариев) |
| [examples/domain-entity/Profile.php](../examples/domain-entity/Profile.php) | Дочерняя сторона HasOne |
| [examples/domain-entity/Category.php](../examples/domain-entity/Category.php) | RefersTo + HasMany самореференция (дерево категорий) |
| [examples/domain-entity/Tag.php](../examples/domain-entity/Tag.php) | ManyToMany обратная сторона |
| [examples/domain-entity/PostTag.php](../examples/domain-entity/PostTag.php) | Pivot-сущность (составной PK) |
| [examples/domain-entity/Site.php](../examples/domain-entity/Site.php) | Entity без БД (readonly props) |
