<?php
declare(strict_types=1);

namespace OpenCCK\App\Event;

use OpenCCK\Domain\Entity\EntityInterface;

/**
 * Событие сохранения сообщения (например, чата или уведомления).
 *
 * Паттерны:
 * - extends AbstractEvent (реализует StoppableEventInterface)
 * - readonly свойство — событие несёт данные, не изменяет их
 * - Геттер для доступа к payload
 * - Название = что произошло (ChatSaved, OrderCreated, UserRegistered...)
 */
final class ChatSaveEvent extends AbstractEvent {
    public function __construct(
        private readonly EntityInterface $entity
    ) {}

    public function getEntity(): EntityInterface {
        return $this->entity;
    }
}
