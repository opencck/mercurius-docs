# Event-Driven архитектура

## Компоненты

| Класс | Назначение |
|-------|-----------|
| `AbstractEvent` | Базовый класс событий (implements `StoppableEventInterface`) |
| `EventDispatcher` | Диспетчер событий (Singleton внутри App) |
| `ListenerProvider` | Хранит подписчиков на события |

## EventDispatcher

```php
use OpenCCK\Infrastructure\EventDispatcher\EventDispatcher;
use OpenCCK\Infrastructure\EventDispatcher\ListenerProvider;

final class EventDispatcher {
    public function __construct(
        private readonly ListenerProviderInterface $provider = new ListenerProvider()
    ) {}

    // Подписка (постоянная)
    public function addEventListener(string $eventName, callable $handler, bool $once = false): self {
        $this->provider->on($eventName, $handler);
        return $this;
    }

    // Отписка
    public function removeEventListener(string $eventName, callable $handler): self {
        $this->provider->remove($eventName, $handler);
        return $this;
    }

    // Диспетчеризация — вызывает всех подписчиков асинхронно
    public function dispatch(object $event): object {
        foreach ($this->provider->getListenersForEvent($event) as $listener) {
            async($listener, $event)->await();
        }
        return $event;
    }
}
```

## ListenerProvider

```php
final class ListenerProvider implements ListenerProviderInterface {
    // Постоянная подписка
    public function on(string $eventName, callable $handler): void { ... }

    // Одноразовая подписка (автоматически удаляется после первого вызова)
    public function once(string $eventName, callable $handler): void { ... }

    // Удаление подписчика
    public function remove(string $eventName, callable $handler): void { ... }

    // Получить слушателей для события
    public function getListenersForEvent(object $event): iterable { ... }
}
```

## AbstractEvent

```php
abstract class AbstractEvent implements StoppableEventInterface {
    private bool $propagationStopped = false;

    public function isPropagationStopped(): bool {
        return $this->propagationStopped;
    }

    public function stopPropagation(): void {
        $this->propagationStopped = true;
    }
}
```

## Создание события

```php
final class OrderCreatedEvent extends AbstractEvent {
    public function __construct(
        private readonly EntityInterface $entity
    ) {}

    public function getEntity(): EntityInterface {
        return $this->entity;
    }
}
```

## Использование

### Подписка

```php
$dispatcher = App::getInstance()->getDispatcher();

// В конструкторе Strategy/Service/Handler:
$dispatcher->addEventListener(OrderCreatedEvent::class, [$this, 'onOrderCreated']);
$dispatcher->addEventListener(OrderCreatedEvent::class, function (OrderCreatedEvent $e) {
    App::getLogger()?->info('Order created: ' . $e->getEntity()->getId());
});
```

### Публикация

```php
// В сервисе или контроллере:
$event = new OrderCreatedEvent($order);
App::getInstance()->getDispatcher()->dispatch($event);
```

### Одноразовая подписка

```php
$dispatcher->addEventListener(OrderCreatedEvent::class, function (OrderCreatedEvent $e) {
    // Вызовется только один раз
    NotificationService::getInstance()->sendWelcome($e->getEntity());
}, once: true);
```

## Паттерны

1. **Событие = readonly DTO** — несёт данные, не изменяет их
2. **Dispatch в сервисном слое** — контроллер вызывает сервис, сервис публикует событие
3. **Async dispatch** — каждый listener вызывается через `async()->await()`
4. **StoppableEvent** — `stopPropagation()` прекращает вызов последующих слушателей
5. **Fluent interface** — `addEventListener()` и `removeEventListener()` возвращают `self`

Смотри: [references/events.md](events.md), [examples/app-event/](../examples/app-event/)
