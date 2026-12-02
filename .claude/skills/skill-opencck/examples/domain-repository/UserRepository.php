<?php
declare(strict_types=1);

namespace OpenCCK\Domain\Repository;

use OpenCCK\Domain\Entity\EntityInterface;
use OpenCCK\Domain\Entity\User;

/**
 * Репозиторий пользователей.
 *
 * Паттерны:
 * - extends AbstractRepository (TABLE, get, getAll, save, update, delete, exists, patch)
 * - Дополнительные методы поиска по полям сущности
 * - Переопределение update() для auto-timestamp date_modify
 *
 * AbstractRepository автоматически находит UserFactory по имени класса
 * (str_replace 'Repository' → 'Factory').
 */
final class UserRepository extends AbstractRepository {
    protected const TABLE = 'users';

    /**
     * Переопределяем update для автоматической установки date_modify.
     */
    public function update(User|EntityInterface $entity): ?int {
        if ($entity instanceof User) {
            $entity->date_modify = new \DateTimeImmutable();
        }
        return parent::update($entity);
    }

    /** @throws \Exception если пользователь не найден */
    public function getByEmail(string $email): ?User {
        /** @var User|null */
        return $this->get(['email' => $email]);
    }

    /** @throws \Exception если пользователь не найден */
    public function getByUsername(string $username): ?User {
        /** @var User|null */
        return $this->get(['username' => $username]);
    }

    /** @return User[] */
    public function getActive(): array {
        /** @var User[] */
        return $this->read("state = 'active'");
    }

    /** @return User[] */
    public function getAdmins(): array {
        /** @var User[] */
        return $this->read("role IN ('admin', 'superadmin')");
    }
}
