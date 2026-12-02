<?php
declare(strict_types=1);

namespace OpenCCK\Domain\Factory;

use OpenCCK\Domain\Entity\Site;

/**
 * Фабрика для Site — создаёт из JSON-конфига (stdClass).
 *
 * Паттерны:
 * - static create() вместо implements FactoryInterface (т.к. нет зависимости от БД)
 * - Нормализация данных: удаление комментариев, пустых строк, приватных IP
 * - Deduplication через array_unique
 */
class SiteFactory {
    public static function create(string $name, string $group, object $config): Site {
        return new Site(
            name:     $name,
            group:    $group,
            domains:  self::normalizeArray((array) ($config->domains ?? [])),
            dns:      self::normalizeArray((array) ($config->dns ?? [])),
            timeout:  (int) ($config->timeout ?? 86400),
            ip4:      self::normalizeArray((array) ($config->ip4 ?? []), isIpAddresses: true),
            ip6:      self::normalizeArray((array) ($config->ip6 ?? []), isIpAddresses: true),
            cidr4:    self::normalizeArray((array) ($config->cidr4 ?? [])),
            cidr6:    self::normalizeArray((array) ($config->cidr6 ?? [])),
            external: $config->external ?? null,
        );
    }

    /** @param list<string> $data */
    private static function normalizeArray(array $data, bool $isIpAddresses = false): array {
        return array_values(array_unique(self::normalize($data, $isIpAddresses)));
    }

    /** @param list<string> $data */
    private static function normalize(array $data, bool $isIpAddresses = false): array {
        return array_filter(array_map('trim', $data), static function (string $item) use ($isIpAddresses): bool {
            if ($item === '' || str_starts_with($item, '#')) {
                return false;
            }
            if ($isIpAddresses) {
                // Отфильтровать приватные диапазоны
                if (str_starts_with($item, '0.') || str_starts_with($item, '127.')) return false;
                if (str_starts_with($item, '10.') || str_starts_with($item, '192.168.')) return false;
                if (preg_match('/^172\.(1[6-9]|2\d|3[01])\./', $item)) return false;
                if (str_starts_with($item, 'fd')) return false; // ULA IPv6
            }
            return true;
        });
    }
}
