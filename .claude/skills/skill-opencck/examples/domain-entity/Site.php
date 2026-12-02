<?php
declare(strict_types=1);

namespace OpenCCK\Domain\Entity;

use Revolt\EventLoop;

/**
 * Сущность наблюдаемого ресурса с периодической перезагрузкой данных.
 *
 * Паттерны:
 * - Entity без Cycle ORM (данные хранятся в JSON-файлах)
 * - Async периодическая перезагрузка через EventLoop::delay()
 * - public array свойства для частичного обновления
 */
final class Site {
    public function __construct(
        public readonly string $name,
        public readonly string $group,
        public array $domains = [],
        public array $dns = [],
        public int $timeout = 86400,
        public array $ip4 = [],
        public array $ip6 = [],
        public array $cidr4 = [],
        public array $cidr6 = [],
        public ?\stdClass $external = null,
    ) {}

    /**
     * Запускает периодическую перезагрузку данных.
     * После завершения планирует следующий вызов через $this->timeout секунд.
     */
    public function reload(): void {
        try {
            $this->doReload();
        } catch (\Throwable) {
            // Логировать ошибку при необходимости, но не останавливать цикл
        } finally {
            EventLoop::delay((float) $this->timeout, fn() => $this->reload());
        }
    }

    /**
     * Вся логика перезагрузки (DNS, CIDR, сохранение).
     * Переопределить или дополнить в конкретном проекте.
     */
    private function doReload(): void {
        // 1. DNS-резолвинг доменов → обновление ip4/ip6
        // 2. CIDR-обработка
        // 3. Сохранение в config-файл
    }

    /** Возвращает домены (или родительские для wildcard-режима). */
    public function getDomains(bool $wildcard = false): array {
        if (!$wildcard) {
            return $this->domains;
        }
        return array_values(array_unique(
            array_map(fn($d) => preg_replace('/^[^.]+\./', '', $d), $this->domains)
        ));
    }

    public function getConfig(): \stdClass {
        return (object) [
            'name'    => $this->name,
            'group'   => $this->group,
            'domains' => $this->domains,
            'ip4'     => $this->ip4,
            'ip6'     => $this->ip6,
            'cidr4'   => $this->cidr4,
            'cidr6'   => $this->cidr6,
        ];
    }
}
