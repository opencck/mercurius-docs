<?php
declare(strict_types=1);

namespace OpenCCK\Infrastructure\Storage;

use Revolt\EventLoop;
use function OpenCCK\getEnv;

/**
 * Основное JSON-хранилище приложения.
 *
 * Паттерны:
 * - Singleton
 * - Загрузка из JSON при старте
 * - EventLoop::repeat() для автосохранения
 * - Dispatch события при изменении сигналов
 */
final class MainStorage implements StorageInterface {
    private static MainStorage $_instance;
    private array $data = [];
    private string $path;

    private function __construct() {
        $this->path = PATH_ROOT . '/storage/storage-main.json';

        // Загрузка при старте
        if (file_exists($this->path)) {
            $content = file_get_contents($this->path);
            $this->data = json_decode($content, true, 512, JSON_THROW_ON_ERROR) ?? [];
        }

        // Автосохранение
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
        return array_key_exists($key, $this->data);
    }

    public function save(): void {
        $dir = dirname($this->path);
        if (!is_dir($dir)) mkdir($dir, 0755, true);

        file_put_contents(
            $this->path,
            json_encode($this->data, JSON_THROW_ON_ERROR | JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE)
        );
    }
}
