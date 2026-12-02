<?php
declare(strict_types=1);

namespace OpenCCK\Infrastructure\Channel;

use OpenCCK\App\Event\ChatSaveEvent;
use OpenCCK\Domain\Channel\AbstractChannel;

/**
 * Канал трансляции сообщений чата.
 *
 * Паттерны:
 * - extends AbstractChannel (Singleton + auto-subscribe)
 * - getEventHandler() — closure для broadcast
 * - JSON-RPC actions формат для frontend
 * - Использует WebsocketClientGateway для рассылки
 */
final class ChatChannel extends AbstractChannel {
    protected function getEventClass(): string {
        return ChatSaveEvent::class;
    }

    public function getEventHandler(): callable {
        return function (ChatSaveEvent $event): void {
            $chat = $event->getEntity();

            $payload = $this->mapper::mapBody(
                $this->mapper::result([
                    'actions' => [
                        [
                            'name' => 'chat.addChat',
                            'data' => [$chat->toObject()],
                        ]
                    ],
                ])
            );

            // Broadcast всем подключённым WebSocket клиентам
            $this->getGateway()->broadcast($payload);
        };
    }
}

// Регистрация в Server.php или RouterFactory.php:
// $gateway = new WebsocketClientGateway();
// $mapper = new JsonRPCMapper();
// ChatChannel::getInstance($gateway, $mapper); // подписывается в конструкторе
