<?php
declare(strict_types=1);

namespace OpenCCK\Infrastructure\Module;

use OpenCCK\Infrastructure\API\App;
use OpenCCK\Infrastructure\API\AppModuleInterface;
use Revolt\EventLoop;

/**
 * Пример простого AppModule с периодической задачей.
 *
 * Паттерны:
 * - Singleton + implements AppModuleInterface (start / stop)
 * - start() запускает EventLoop::repeat() — таймер на каждую минуту
 * - stop() отменяет таймер через EventLoop::cancel($callbackId)
 * - Ошибки внутри repeat-коллбека логируются, но не роняют приложение
 *
 * Регистрация в index.php:
 *   App::getInstance()
 *     ->addHandler(fn(App $app) => NotificationModule::getInstance())
 *     ->start();
 */
final class NotificationModule implements AppModuleInterface {
    private static self $_instance;
    private ?string $timerId = null;

    private function __construct() {}

    public static function getInstance(): self {
        return self::$_instance ??= new self();
    }

    public function start(): void {
        $logger = App::getLogger();

        $this->timerId = EventLoop::repeat(60, function () use ($logger): void {
            try {
                $this->processQueue();
            } catch (\Throwable $e) {
                // Логируем ошибку, но не прерываем таймер
                $logger?->error('NotificationModule: ' . $e->getMessage());
            }
        });

        $logger?->info('NotificationModule started');
    }

    public function stop(): void {
        if ($this->timerId !== null) {
            EventLoop::cancel($this->timerId);
            $this->timerId = null;
        }
        App::getLogger()?->info('NotificationModule stopped');
    }

    private function processQueue(): void {
        // Логика периодической обработки:
        // - Читать задачи из Redis LPOP
        // - Отправлять email через workerPool()->submit(new MailTask(...))
        // - Обновлять кэш из базы данных
    }
}
