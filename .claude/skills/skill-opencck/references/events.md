# Events + EventDispatcher в OpenCCK

## Интерфейсы

```php
interface EventInterface {}

interface StoppableEventInterface extends EventInterface {
    public function isPropagationStopped(): bool;
}
```

## AbstractEvent

```php
abstract class AbstractEvent implements StoppableEventInterface {
    private bool $propagation = true;

    public function stopPropagation(): self {
        $this->propagation = false;
        return $this;
    }

    public function isPropagationStopped(): bool {
        return !$this->propagation;
    }
}
```

## Конкретное событие

```php
<?php
declare(strict_types=1);

namespace OpenCCK\App\Event;

final class ChatSaveEvent extends AbstractEvent {
    public function __construct(
        private readonly Chat $chat
    ) {}

    public function getChat(): Chat {
        return $this->chat;
    }
}

// Событие с примитивными данными
final class SignalEvent extends AbstractEvent {
    public function __construct(
        public readonly string $ticker,
        public readonly string $name,
        public readonly float $value,
    ) {}
}
```

## EventDispatcher

```php
final class EventDispatcher implements EventDispatcherInterface {
    public function __construct(
        private readonly ListenerProviderInterface $provider = new ListenerProvider()
    ) {}

    public function dispatch(EventInterface $event): EventInterface {
        foreach ($this->provider->getListenersForEvent($event) as $listener) {
            if (!$event->isPropagationStopped()) {
                async($listener, $event)->await(); // async выполнение каждого listener
            }
        }
        return $event;
    }

    public function addEventListener(string $eventName, callable $handler, bool $once = false): self {
        if ($once) {
            $this->provider->once($eventName, $handler);
        } else {
            $this->provider->on($eventName, $handler);
        }
        return $this;
    }

    public function removeEventListener(string $eventName, callable $handler): self {
        $this->provider->off($eventName, $handler);
        return $this;
    }
}
```

## ListenerProvider

```php
final class ListenerProvider implements ListenerProviderInterface {
    // Ключ — md5 от имени класса события
    private array $listeners = [];

    public function on(string $eventClass, callable $handler): self {
        $key = md5($eventClass);
        $this->listeners[$key][] = $handler;
        return $this;
    }

    public function once(string $eventClass, callable $handler): self {
        $key = md5($eventClass);
        $wrapper = null;
        $wrapper = function ($event) use ($handler, $eventClass, &$wrapper) {
            ($handler)($event);
            $this->off($eventClass, $wrapper);
        };
        $this->listeners[$key][] = $wrapper;
        return $this;
    }

    public function off(string $eventClass, callable $handler): self {
        $key = md5($eventClass);
        $this->listeners[$key] = array_filter(
            $this->listeners[$key] ?? [],
            fn($l) => $l !== $handler
        );
        return $this;
    }

    public function getListenersForEvent(object $event): iterable {
        return $this->listeners[md5($event::class)] ?? [];
    }
}
```

## Использование — подписка на события

```php
// В конструкторе Service или Module
$dispatcher = App::getInstance()->getDispatcher();

// Постоянный listener
$dispatcher->addEventListener(CandleEvent::class, function (CandleEvent $event) {
    $candle = $event->candle;
    // обработка свечи
});

// Одноразовый listener
$dispatcher->addEventListener(UserCreatedEvent::class, function (UserCreatedEvent $event) {
    // выполнится только один раз
}, once: true);
```

## Использование — диспетчеризация события

```php
// В Service или Storage при изменении данных
$dispatcher = App::getInstance()->getDispatcher();
$dispatcher->dispatch(new SignalEvent(
    ticker: 'SBER',
    name: 'sma_cross',
    value: 1.0
));
```

## Остановка распространения

```php
$dispatcher->addEventListener(CandleEvent::class, function (CandleEvent $event) {
    if ($event->candle->volume < 100) {
        $event->stopPropagation(); // Следующие listeners не получат событие
        return;
    }
    // обработка
});
```

## Доступ к EventDispatcher из любого места

```php
// Через App (глобально)
$dispatcher = App::getInstance()->getDispatcher();

// В AbstractStrategy (через конструктор)
abstract class AbstractStrategy {
    protected EventDispatcher $dispatcher;

    public function __construct() {
        $this->dispatcher = App::getInstance()->getDispatcher();
        // Подписываемся в конструкторе
        $this->dispatcher->addEventListener(CandleEvent::class, [$this, 'onCandle']);
    }

    abstract public function onCandle(CandleEvent $event): void;
}
```
