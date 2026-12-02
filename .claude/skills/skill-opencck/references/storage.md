# Storage паттерн в OpenCCK

## StorageInterface

```php
interface StorageInterface {
    public function get(string $key): mixed;
    public function set(string $key, mixed $value): bool;
    public function has(string $key): bool;
}
```

## Файловое JSON-хранилище (CIDRStorage, MainStorage)

Singleton с периодическим сохранением через `EventLoop::repeat`.

```php
<?php
declare(strict_types=1);

namespace OpenCCK\Infrastructure\Storage;

use Revolt\EventLoop;
use function OpenCCK\getEnv;

final class MainStorage implements StorageInterface {
    private static MainStorage $_instance;
    private array $data = [];
    private string $path;

    private function __construct() {
        $this->path = __DIR__ . '/../../../storage/storage-main.json';

        // Загрузка при старте
        if (file_exists($this->path)) {
            $content = file_get_contents($this->path);
            $this->data = json_decode($content, true, 512, JSON_THROW_ON_ERROR) ?? [];
        }

        // Автосохранение каждые N секунд
        $interval = (int) (getEnv('STORAGE_SAVE_INTERVAL') ?: 60);
        EventLoop::repeat($interval, function () {
            $this->save();
        });
    }

    public static function getInstance(): self {
        return self::$_instance ??= new self();
    }

    public function get(string $key): mixed {
        return $this->data[$key] ?? null;
    }

    public function set(string $key, mixed $value): bool {
        $this->data[$key] = $value;
        return true;
    }

    public function has(string $key): bool {
        return isset($this->data[$key]);
    }

    public function save(): void {
        $dir = dirname($this->path);
        if (!is_dir($dir)) {
            mkdir($dir, 0755, true);
        }
        file_put_contents(
            $this->path,
            json_encode($this->data, JSON_THROW_ON_ERROR | JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE)
        );
    }
}
```

## Хранилище с событиями при изменении

```php
final class InstrumentsStorage implements StorageInterface {
    private static InstrumentsStorage $_instance;
    private array $prices = [];   // float по UID
    private array $candles = [];  // CandleEntity[] по FIGI
    private EventDispatcher $dispatcher;

    private function __construct() {
        $this->dispatcher = App::getInstance()->getDispatcher();
        $this->loadFromFile();
        EventLoop::repeat(60, fn() => $this->save());
    }

    public function setCandle(string $figi, CandleEntity $candle): void {
        $this->candles[$figi] = $candle;
        // Диспетчеризация события при изменении
        $this->dispatcher->dispatch(new CandleEvent($candle));
    }

    public function setPrice(string $uid, float $price): void {
        $this->prices[$uid] = $price;
    }

    public function getPrice(string $uid): ?float {
        return $this->prices[$uid] ?? null;
    }
}
```

## Redis Cache Storage

```php
final class RedisCacheStorage {
    private static RedisCacheStorage $_instance;
    private Redis $redis;

    private function __construct() {
        $this->redis = new Redis(new RedisConfig(
            host: getEnv('REDIS_HOST') ?: 'redis',
            port: (int) (getEnv('REDIS_PORT') ?: 6379),
        ));
    }

    public static function getInstance(): self {
        return self::$_instance ??= new self();
    }

    public function getData(string $key): mixed {
        $value = $this->redis->get($key);
        if ($value === null) return null;
        return json_decode($value, true, 512, JSON_THROW_ON_ERROR);
    }

    public function setData(string $key, mixed $data, int $ttl = 3600): void {
        $this->redis->set(
            $key,
            json_encode($data, JSON_THROW_ON_ERROR),
            $ttl
        );
    }
}
```

## Icons Storage (кэш с ручным сохранением)

```php
final class IconsStorage implements StorageInterface {
    private static IconsStorage $_instance;
    private array $data = [];
    private string $path;

    private function __construct() {
        $this->path = __DIR__ . '/../../../storage/icons.json';
        if (file_exists($this->path)) {
            $this->data = json_decode(file_get_contents($this->path), true) ?? [];
        }
        // Нет автосохранения — сохранение вручную
    }

    public function save(): void {
        file_put_contents($this->path, json_encode($this->data, JSON_UNESCAPED_UNICODE));
    }

    public function get(string $key): mixed { return $this->data[$key] ?? null; }
    public function set(string $key, mixed $value): bool {
        $this->data[$key] = $value;
        return true;
    }
    public function has(string $key): bool { return isset($this->data[$key]); }
}
```

## In-Memory хранилище (без персистентности)

```php
final class OrdersStorage implements StorageInterface {
    private static OrdersStorage $_instance;
    private array $orders = []; // OrderEntity indexed by orderId

    public function setData(array $orders): void {
        $this->orders = [];
        foreach ($orders as $order) {
            $this->orders[$order->orderId] = $order;
        }
    }

    public function getOrder(string $orderId): ?OrderEntity {
        return $this->orders[$orderId] ?? null;
    }
}
```

## Паттерн использования в Controller/Service

```php
// В Controller
$storage = MainStorage::getInstance();
$portfolio = $storage->get('portfolio');
$signals = $storage->get('signals') ?? [];

// В Service при обновлении
$storage = MainStorage::getInstance();
$storage->set('account', AccountFactory::create($account));

// Кэширование в Redis
$cache = RedisCacheStorage::getInstance();
$key = 'hotels:' . md5(serialize($params));
$cached = $cache->getData($key);
if ($cached !== null) return $cached;
$result = $this->fetchHotels($params);
$cache->setData($key, $result, ttl: 300);
return $result;
```
