<?php
declare(strict_types=1);

namespace OpenCCK\Domain\Strategy;

use OpenCCK\App\Event\SignalEvent;
use OpenCCK\Infrastructure\Storage\MainStorage;

/**
 * Стратегия комбинации сигналов — итоговое решение на основе нескольких входных сигналов.
 *
 * Паттерны:
 * - extends AbstractStrategy
 * - Подписка на SignalEvent, публикация итогового SignalEvent
 * - Комбинирование сигналов от других стратегий
 *
 * @see AbstractStrategy — базовый класс стратегий
 *
 * /**
 *  * // SignalEvent — событие сигнала
 *  * final class SignalEvent extends AbstractEvent {
 *  *     public function __construct(
 *  *         public readonly string $key,
 *  *         public readonly string $name,
 *  *         public readonly float $value
 *  *     ) {}
 *  * }
 *  *\/
 */
final class ExactStrategy extends AbstractStrategy {
    private array $state = [];

    public function __construct() {
        parent::__construct();

        // Подписка на сигналы от других стратегий
        $this->dispatcher->addEventListener(SignalEvent::class, [$this, 'onSignal']);
    }

    public function onSignal(SignalEvent $event): void {
        $key = $event->key;
        $name = $event->name;
        $value = $event->value;

        if (!isset($this->state[$key])) {
            $this->state[$key] = ['entry' => 0, 'cross' => 0, 'exact' => 0];
        }

        $state = &$this->state[$key];
        $state[$name] = $value;

        // Комбинация: EXACT = BUY если entry + cross вверх, SELL если entry + cross вниз
        if ($state['entry'] === 1 && $state['cross'] === 1) {
            $state['exact'] = 1;
        } elseif ($state['entry'] === 1 && $state['cross'] === -1) {
            $state['exact'] = -1;
        } elseif ($state['entry'] === 0) {
            $state['exact'] = 0;
        }

        // Публикация итогового сигнала
        $this->dispatcher->dispatch(new SignalEvent($key, 'exact', (float) $state['exact']));

        $this->logger->debug("Exact signal: {$key} = {$state['exact']}");
    }
}
