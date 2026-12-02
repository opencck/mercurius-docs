<?php
declare(strict_types=1);

namespace OpenCCK\Domain\Factory;

use OpenCCK\Domain\Entity\EntityInterface;
use OpenCCK\Domain\Entity\User;
use OpenCCK\Infrastructure\API\Input;
use OpenCCK\Infrastructure\API\Input\Filter;

/**
 * Фабрика для создания User из массива данных (из БД или запроса).
 *
 * Паттерны:
 * - implements FactoryInterface
 * - Input-фильтрация всех полей (Filter::INT, STR, EMAIL, FLOAT)
 * - Безопасные defaults для всех полей
 * - DateTimeImmutable создаётся из строки или ставится текущее время
 */
class UserFactory implements FactoryInterface {
    /**
     * @param array<string, mixed> $data
     */
    public function create(array $data = []): EntityInterface {
        $input = new Input($data);

        return new User(
            id:          $input->get('id', 0, Filter::INT),
            state:       $input->get('state', 'active', Filter::STR),
            role:        $input->get('role', 'user', Filter::STR),
            username:    $input->get('username', null, Filter::STR),
            password:    $input->get('password', '', Filter::STR),
            email:       $input->get('email', null, Filter::EMAIL),
            balance:     $input->get('balance', 0.0, Filter::FLOAT),
            date_create: isset($data['date_create']) && $data['date_create']
                             ? new \DateTimeImmutable((string) $data['date_create'])
                             : new \DateTimeImmutable(),
            date_modify: isset($data['date_modify']) && $data['date_modify']
                             ? new \DateTimeImmutable((string) $data['date_modify'])
                             : new \DateTimeImmutable(),
        );
    }
}
