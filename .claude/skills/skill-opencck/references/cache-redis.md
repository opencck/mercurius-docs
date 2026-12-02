# Cache — Redis

## RedisCacheStorage

Синглтон-обёртка над `amphp/redis` для кэширования данных.

```
namespace OpenCCK\Infrastructure\Storage
```

### Создание и ENV

```php
// Автоматически читает ENV:
// CACHE_REDIS_HOST      (default: redis)
// CACHE_REDIS_PORT      (default: 6379)
// CACHE_REDIS_PASSWORD  (default: '')
// CACHE_REDIS_DB        (default: 1)
$cache = RedisCacheStorage::getInstance();
```

Внутри используется `createRedisClient(RedisConfig::fromUri(...))` — правильный способ в AMPHP v3.
**Не используй** `new RedisClient()` напрямую.

---

## API

### get / set — строки

```php
// Сохранить строку с TTL 600 секунд
$cache->set('key', 'value', (new SetOptions())->withTtl(600));

// TTL по умолчанию (60 сек)
$cache->set('key', 'value');

// Получить строку или null
$raw = $cache->get('key');
```

### getData / setData — JSON-объекты

```php
// Сохранить любые данные (object, array, scalar)
$cache->setData('products:page:1', $products, 300);

// Получить (json_decode → stdClass/array/scalar или null)
$products = $cache->getData('products:page:1');
```

### getClient() — прямой доступ к RedisClient

Для команд, которых нет в `RedisCacheStorage`:

```php
$client = $cache->getClient();

// Hashes (сессии, профили)
$client->hSet('session:abc', 'user_id', '42');
$client->hSet('session:abc', 'role',    'admin');
$userId = $client->hGet('session:abc', 'user_id');

// Pub/Sub (уведомления через WebSocket)
$client->publish('notifications', json_encode(['type' => 'order_updated', 'id' => $id]));

// Lists (очереди задач)
$client->lPush('mail:queue', json_encode(['to' => 'user@example.com']));
$task = $client->rPop('mail:queue');

// Счётчики
$client->incr('stats:requests');
$client->expire('stats:requests', 3600);

// Удаление
$client->del('products:page:1');
```

---

## Паттерн Cache-Aside

Самый распространённый паттерн: читаем из кэша, при промахе — из БД, кладём в кэш.

```php
$cache = RedisCacheStorage::getInstance();
$cacheKey = 'products:list';

$result = $cache->getData($cacheKey);
if ($result === null) {
    $result = $this->repository->getAll(); // запрос в БД
    $cache->setData($cacheKey, $result, 300); // TTL 5 минут
}
return $result;
```

### Инвалидация при изменении

```php
$this->repository->save($product);
$cache->getClient()->del('products:list'); // или несколько ключей
```

---

## Паттерн: кэширование с hash-ключом

Для сложных параметров генерировать ключ через `md5()` или `hash()`:

```php
$cacheKey = 'tours:' . md5(json_encode($searchParams, JSON_THROW_ON_ERROR));

if (!($result = $cache->getData($cacheKey))) {
    $result = $this->apiService->search($searchParams);
    $cache->setData($cacheKey, $result, 600);
}
```

---

## ENV переменные

| Переменная | По умолчанию | Описание |
|-----------|-------------|---------|
| `CACHE_REDIS_HOST` | `redis` | Хост Redis |
| `CACHE_REDIS_PORT` | `6379` | Порт |
| `CACHE_REDIS_PASSWORD` | `''` | Пароль (пустой = без пароля) |
| `CACHE_REDIS_DB` | `1` | Номер базы данных |

---

## Важно

- `createRedisClient()` создаёт **lazy** подключение — фактически соединяется при первом запросе.
- Все методы `get/set/getData/setData` — **синхронные** внутри fibers (используют `Amp\Redis` await). Не блокируют event loop.
- `SetOptions::withTtl(int $seconds)` — TTL в секундах. `withTtl(0)` = без TTL (ключ живёт вечно).

Смотри полный пример: [examples/infrastructure-cache/RedisCacheStorage.php](../examples/infrastructure-cache/RedisCacheStorage.php)
