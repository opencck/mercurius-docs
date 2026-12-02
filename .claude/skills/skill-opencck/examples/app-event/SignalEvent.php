<?php
declare(strict_types=1);

namespace OpenCCK\App\Event;

/**
 * Событие сигнала — результат работы стратегии.
 *
 * Паттерны:
 * - extends AbstractEvent
 * - public readonly свойства — прямой доступ без геттеров (для лёгких DTO)
 * - Используется для передачи сигналов между стратегиями
 */
final class SignalEvent extends AbstractEvent {
    public function __construct(
        public readonly string $key,
        public readonly string $name,
        public readonly float $value
    ) {}
}
