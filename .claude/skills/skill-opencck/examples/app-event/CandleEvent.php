<?php
declare(strict_types=1);

namespace OpenCCK\App\Event;

/**
 * Событие получения новых данных (свеча, тик, обновление).
 *
 * Паттерны:
 * - extends AbstractEvent (реализует StoppableEventInterface)
 * - readonly свойства — событие несёт данные, не изменяет их
 * - Геттеры для доступа к payload
 * - Используется стратегиями для обработки потоковых данных
 *
 * @see AbstractEvent — базовый класс событий
 *
 * /**
 *  * abstract class AbstractEvent implements StoppableEventInterface {
 *  *     private bool $propagationStopped = false;
 *  *     public function isPropagationStopped(): bool { return $this->propagationStopped; }
 *  *     public function stopPropagation(): void { $this->propagationStopped = true; }
 *  * }
 *  *\/
 */
final class CandleEvent extends AbstractEvent {
    public function __construct(
        private readonly string $key,
        private readonly float $open,
        private readonly float $close,
        private readonly float $high,
        private readonly float $low,
        private readonly float $volume,
        private readonly \DateTimeImmutable $time
    ) {}

    public function getKey(): string { return $this->key; }
    public function getOpen(): float { return $this->open; }
    public function getClose(): float { return $this->close; }
    public function getHigh(): float { return $this->high; }
    public function getLow(): float { return $this->low; }
    public function getVolume(): float { return $this->volume; }
    public function getTime(): \DateTimeImmutable { return $this->time; }
}
