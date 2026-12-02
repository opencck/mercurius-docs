<?php
declare(strict_types=1);

namespace OpenCCK\Infrastructure\Storage;

use Amp\Redis\Command\Option\SetOptions;
use Amp\Redis\RedisClient;
use Amp\Redis\RedisConfig;
use Amp\Redis\RedisException;
use function Amp\Redis\createRedisClient;
use function OpenCCK\getEnv;

/**
 * Redis-хранилище для кэширования данных.
 *
 * Паттерны:
 * - Singleton
 * - createRedisClient() — правильный способ создания клиента в AMPHP v3
 *   (НЕ new RedisClient() напрямую — это ошибка)
 * - get/set для строк, getData/setData для JSON-объектов
 * - getClient() — прямой доступ к RedisClient для команд hset, publish, lrange и др.
 * - withPassword('') без пароля работает, не нужно пропускать вызов
 *
 * ENV:
 *   CACHE_REDIS_HOST      — хост Redis (по умолчанию: redis)
 *   CACHE_REDIS_PORT      — порт (по умолчанию: 6379)
 *   CACHE_REDIS_PASSWORD  — пароль (по умолчанию: пусто)
 *   CACHE_REDIS_DB        — номер БД (по умолчанию: 1)
 */
final class RedisCacheStorage implements CacheStorageInterface {
    private static self $_instance;
    private RedisClient $client;

    /**
     * @throws RedisException
     */
    private function __construct(private readonly int $ttl = 60) {
        $this->client = createRedisClient(
            RedisConfig::fromUri(
                'redis://' . (getEnv('CACHE_REDIS_HOST') ?? 'redis')
                . ':' . (getEnv('CACHE_REDIS_PORT') ?? '6379')
            )
                ->withPassword(getEnv('CACHE_REDIS_PASSWORD') ?? '')
                ->withDatabase((int) (getEnv('CACHE_REDIS_DB') ?? 1))
        );
    }

    /**
     * @throws RedisException
     */
    public static function getInstance(): self {
        return self::$_instance ??= new self();
    }

    /**
     * Прямой доступ к клиенту для нестандартных команд:
     * hset, hget, hgetall, publish, subscribe, lrange, lpush, rpop и др.
     */
    public function getClient(): RedisClient {
        return $this->client;
    }

    /** Получить строковое значение по ключу. */
    public function get(string $key): ?string {
        return $this->client->get($key);
    }

    /**
     * Сохранить строку. По умолчанию TTL = $this->ttl (60 сек).
     *
     * Для custom TTL:
     *   $storage->set('key', 'value', (new SetOptions())->withTtl(3600));
     */
    public function set(string $key, string $value, ?SetOptions $options = null): bool {
        $options ??= (new SetOptions())->withTtl($this->ttl);
        return $this->client->set($key, $value, $options);
    }

    /**
     * Получить JSON-декодированные данные (object, array или null).
     *
     * @throws \JsonException если данные в кэше невалидны
     */
    public function getData(string $key): mixed {
        $raw = $this->get($key);
        return $raw !== null ? json_decode($raw, false, 512, JSON_THROW_ON_ERROR) : null;
    }

    /**
     * Сохранить данные как JSON.
     *
     * @throws \JsonException
     */
    public function setData(string $key, mixed $data, int $ttl = 0): bool {
        return $this->set(
            $key,
            json_encode($data, JSON_THROW_ON_ERROR | JSON_UNESCAPED_UNICODE),
            (new SetOptions())->withTtl($ttl ?: $this->ttl)
        );
    }
}

// --- Паттерн использования в сервисе (cache-aside) ---
//
// $cache = RedisCacheStorage::getInstance();
//
// // 1. Простое кэширование результата
// if (!($result = $cache->getData("products:page:1"))) {
//     $result = $repository->getPage(1);
//     $cache->setData("products:page:1", $result, 300); // 5 минут
// }
//
// // 2. Инвалидация кэша при изменении
// $repository->save($product);
// $cache->getClient()->del("products:page:1");
//
// // 3. Publish/Subscribe (для уведомлений через WS)
// $cache->getClient()->publish('notifications', json_encode([
//     'type' => 'order_updated',
//     'id'   => $orderId,
// ], JSON_THROW_ON_ERROR));
//
// // 4. Hash-структуры (для сессий, счётчиков)
// $client = $cache->getClient();
// $client->hSet('session:abc123', 'user_id', '42');
// $client->hSet('session:abc123', 'role',    'admin');
// $userId = $client->hGet('session:abc123', 'user_id');
