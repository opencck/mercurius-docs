# Channel паттерн в OpenCCK (pub/sub для WebSocket)

## Назначение

Channel — это pub/sub канал, который транслирует доменные события
подписанным WebSocket-клиентам. Используется для broadcast
обновлений в реальном времени через WebSocket.

## AbstractChannel (из opencck/core)

```php
<?php
declare(strict_types=1);

namespace OpenCCK\Domain\Channel;

use Amp\Websocket\Server\WebsocketGateway;
use Amp\Websocket\WebsocketClient;
use OpenCCK\Infrastructure\API\WebsocketClientGateway;
use OpenCCK\Infrastructure\Mapper\JsonRPCMapper;
use OpenCCK\Infrastructure\Mapper\MapperInterface;

abstract class AbstractChannel implements ChannelInterface {
    protected static self $_instance;

    private function __construct(
        protected WebsocketClientGateway $gateway,
        protected MapperInterface $mapper
    ) {}

    public static function getInstance(
        WebsocketGateway $gateway = new WebsocketClientGateway(),
        MapperInterface $mapper = new JsonRPCMapper()
    ): self {
        return self::$_instance ??= new static($gateway, $mapper);
    }

    public function getGateway(): WebsocketClientGateway {
        return $this->gateway;
    }

    public function addClient(WebsocketClient $client): void {
        $this->gateway->addClient($client);
    }

    // Вернуть callable для обработки событий
    abstract public function getEventHandler(): callable;
}
```

### ChannelInterface

```php
interface ChannelInterface {
    public function addClient(WebsocketClient $client): void;
    public function getGateway(): AlterableWebsocketGateway;
    public static function getInstance(): self;
}
```

## ChatChannel — трансляция чата

```php
<?php
declare(strict_types=1);

namespace OpenCCK\Domain\Channel;

use OpenCCK\App\Event\ChatSaveEvent;
use OpenCCK\Infrastructure\API\WebsocketClientGateway;
use OpenCCK\Infrastructure\Mapper\MapperInterface;

final class ChatChannel extends AbstractChannel {
    protected function getEventClass(): string {
        return ChatSaveEvent::class;
    }

    public function getEventHandler(): callable {
        return function (ChatSaveEvent $event): void {
            $chat = $event->getChat();

            // Формат JSON-RPC action для frontend
            $payload = $this->mapper::mapBody([
                $this->mapper::result([
                    'actions' => [
                        [
                            'name' => 'chat.addChat',
                            'data' => [$chat->toObject()],
                        ]
                    ],
                ]),
            ]);

            // Broadcast всем подключённым WebSocket-клиентам
            $this->gateway->broadcast($payload);
        };
    }
}
```

## Регистрация Channel в RouterFactory/Server

```php
// В WebsocketHandler или RouterFactory
$gateway = new WebsocketClientGateway();
$mapper = new JsonRPCMapper();

// Channel создаётся один раз и подписывается на события
$chatChannel = ChatChannel::getInstance($gateway, $mapper);

// WebSocket handler использует тот же gateway
$wsHandler = new WebsocketHandler($gateway, $mapper);
```

## Диспетчеризация события (из BotService)

```php
// В BotService::onMessage()
public function onMessage(Context $ctx): void {
    $message = $ctx->getMessage();
    $user = $this->getUser($message->from->id);

    // Сохранить в БД
    $chat = new Chat(user: $user, text: $message->text ?? '');
    $this->chatRepository->save($chat);

    // Диспетчеризовать событие → Channel перехватит и сделает broadcast
    $dispatcher = App::getInstance()->getDispatcher();
    $dispatcher->dispatch(new ChatSaveEvent($chat));
}
```

## Многоадресная рассылка (multicast)

Если нужно отправить только определённым клиентам:

```php
// WebsocketClientGateway поддерживает multicast
final class NotificationChannel extends AbstractChannel {
    private array $userClientMap = []; // userId → clientId[]

    public function addUserClient(int $userId, int $clientId): void {
        $this->userClientMap[$userId][] = $clientId;
    }

    public function getEventHandler(): callable {
        return function (UserNotificationEvent $event): void {
            $clientIds = $this->userClientMap[$event->userId] ?? [];
            if (!$clientIds) return;

            $payload = json_encode($event->toObject(), JSON_THROW_ON_ERROR);
            $this->gateway->multicast($payload, $clientIds);
        };
    }
}
```

## WebsocketClientGateway — полная реализация

```php
final class WebsocketClientGateway {
    private array $clients = []; // id → WebsocketClient

    public function addClient(WebsocketClient $client): void {
        $id = spl_object_id($client);
        $this->clients[$id] = $client;
        $client->onClose(function () use ($id) {
            unset($this->clients[$id]);
        });
    }

    public function broadcast(string $data, array $excludeIds = []): void {
        foreach ($this->clients as $id => $client) {
            if (!in_array($id, $excludeIds)) {
                async(fn() => $client->send($data));
            }
        }
    }

    public function multicast(string $data, array $clientIds): void {
        foreach ($clientIds as $id) {
            if (isset($this->clients[$id])) {
                async(fn() => $this->clients[$id]->send($data));
            }
        }
    }

    public function send(string $data, int $clientId): void {
        if (isset($this->clients[$clientId])) {
            async(fn() => $this->clients[$clientId]->send($data));
        }
    }

    public function getClientCount(): int {
        return count($this->clients);
    }
}
```
