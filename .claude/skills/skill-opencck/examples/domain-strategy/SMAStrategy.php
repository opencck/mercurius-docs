<?php
declare(strict_types=1);

namespace OpenCCK\Domain\Strategy;

use OpenCCK\App\Event\CandleEvent;
use OpenCCK\Infrastructure\Storage\MainStorage;

/**
 * Стратегия вычисления скользящей средней (SMA).
 *
 * Паттерны:
 * - extends AbstractStrategy — наследует logger и dispatcher
 * - Подписка на события в конструкторе
 * - Внутреннее состояние (массив цен по ключам)
 * - Публикация результатов в Storage
 *
 * @see AbstractStrategy — базовый класс стратегий
 * @see MainStorage — singleton-хранилище для сигналов
 *
 * /**
 *  * class AbstractStrategy {
 *  *     protected Logger $logger;
 *  *     protected EventDispatcher $dispatcher;
 *  *     public function __construct() {
 *  *         $this->logger = App::getLogger();
 *  *         $this->dispatcher = App::getInstance()->getDispatcher();
 *  *     }
 *  * }
 *  *\/
 */
final class SMAStrategy extends AbstractStrategy {
    private array $state = []; // Состояние по каждому ключу
    private int $period;

    public function __construct(int $period = 20) {
        parent::__construct();
        $this->period = $period;

        // Подписка на событие обновления данных
        $this->dispatcher->addEventListener(CandleEvent::class, [$this, 'onCandleUpdate']);
    }

    public function onCandleUpdate(CandleEvent $event): void {
        $key = $event->getKey();
        $price = $event->getClose();

        if (!isset($this->state[$key])) {
            $this->state[$key] = ['prices' => [], 'sma' => null, 'prev_sma' => null];
        }

        $state = &$this->state[$key];
        $state['prices'][] = $price;

        // Ограничить окно до N периодов
        if (count($state['prices']) > $this->period) {
            array_shift($state['prices']);
        }

        // Расчёт SMA
        $sma = array_sum($state['prices']) / count($state['prices']);
        $state['prev_sma'] = $state['sma'];
        $state['sma'] = $sma;

        // ENTRY сигнал: цена в коридоре ±5% от SMA
        $precision = 0.05;
        $deviation = abs($price - $sma) / $sma;
        $entrySignal = $deviation <= $precision ? 1 : 0;

        // CROSS сигнал: пересечение нуля
        $crossSignal = 0;
        if ($state['prev_sma'] !== null) {
            $diff = $price - $sma;
            $prevDiff = $price - $state['prev_sma'];
            if ($prevDiff <= 0 && $diff > 0) $crossSignal = 1;  // Пробой вверх
            if ($prevDiff >= 0 && $diff < 0) $crossSignal = -1; // Пробой вниз
        }

        // Сохранить сигналы
        $storage = MainStorage::getInstance();
        $storage->set("sma_entry:{$key}", $entrySignal);
        $storage->set("sma_cross:{$key}", $crossSignal);

        $this->logger->debug("SMA processed: {$key} sma={$sma} entry={$entrySignal} cross={$crossSignal}");
    }
}
