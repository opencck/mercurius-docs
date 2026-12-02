# Strategy паттерн в OpenCCK

## Назначение

Strategy — взаимозаменяемые алгоритмы. Используется когда:
- Нужно несколько вариантов обработки одних данных (например, разные алгоритмы анализа потоковых данных)
- Нужно выбирать алгоритм в runtime
- Алгоритмы живут независимо и могут заменяться

## AbstractStrategy

```php
<?php
declare(strict_types=1);

namespace OpenCCK\Domain\Strategy;

use Monolog\Logger;
use OpenCCK\Infrastructure\API\App;
use OpenCCK\Infrastructure\EventDispatcher\EventDispatcher;

abstract class AbstractStrategy {
    protected Logger $logger;
    protected EventDispatcher $dispatcher;

    public function __construct() {
        $this->logger = App::getLogger() ?? throw new \RuntimeException('Logger not initialized');
        $this->dispatcher = App::getInstance()->getDispatcher();
        $this->logger->info(static::class . ' initialized');
    }

    public function __destruct() {
        $this->logger->info(static::class . ' destroyed');
    }
}
```

## Конкретная Strategy — обработка свечей

```php
final class CandleStrategy extends AbstractStrategy {
    public function __construct() {
        parent::__construct();
        // Подписка на события при создании
        $this->dispatcher->addEventListener(CandleEvent::class, [$this, 'onCandle']);
    }

    public function onCandle(CandleEvent $event): void {
        $candle = $event->candle;
        $storage = MainStorage::getInstance();

        // Расчёт метрик объёма
        $volume = $candle->volume;
        $storage->set("volume:{$candle->figi}", $volume);

        $this->logger->debug("Candle processed: {$candle->figi} volume={$volume}");
    }
}
```

## SMAStrategy — вычисление скользящей средней

```php
final class SMAStrategy extends AbstractStrategy {
    private array $state = []; // Состояние по каждому тикеру

    public function __construct() {
        parent::__construct();
        $this->dispatcher->addEventListener(CandleEvent::class, [$this, 'onCandle']);
    }

    public function onCandle(CandleEvent $event): void {
        $candle = $event->candle;
        $figi = $candle->figi;
        $price = $candle->close->get();

        if (!isset($this->state[$figi])) {
            $this->state[$figi] = ['prices' => [], 'sma' => null, 'prev_sma' => null];
        }

        $state = &$this->state[$figi];
        $state['prices'][] = $price;

        // Скользящая средняя за 20 периодов
        if (count($state['prices']) > 20) {
            array_shift($state['prices']);
        }

        $sma = array_sum($state['prices']) / count($state['prices']);
        $state['prev_sma'] = $state['sma'];
        $state['sma'] = $sma;

        // ENTRY сигнал: цена в коридоре ±5% от SMA
        $precision = 0.05;
        $deviation = abs($price - $sma) / $sma;
        $entrySignal = $deviation <= $precision ? 1 : 0;

        // CROSS сигнал: пересечение нуля
        $crossSignal = 0;
        if ($state['prev_sma'] !== null) {
            $diff = $price - $sma;
            $prevDiff = $price - $state['prev_sma'];
            if ($prevDiff <= 0 && $diff > 0) $crossSignal = 1; // Пробой вверх
            if ($prevDiff >= 0 && $diff < 0) $crossSignal = -1; // Пробой вниз
        }

        // Сохранить сигналы
        $storage = MainStorage::getInstance();
        $storage->set("sma_entry:{$figi}", $entrySignal);
        $storage->set("sma_cross:{$figi}", $crossSignal);
    }
}
```

## ExactStrategy — комбинация сигналов

```php
final class ExactStrategy extends AbstractStrategy {
    private array $state = [];

    public function __construct() {
        parent::__construct();
        $this->dispatcher->addEventListener(SignalEvent::class, [$this, 'onSignal']);
    }

    public function onSignal(SignalEvent $event): void {
        $ticker = $event->ticker;
        $name = $event->name;
        $value = $event->value;

        if (!isset($this->state[$ticker])) {
            $this->state[$ticker] = ['entry' => 0, 'cross' => 0, 'exact' => 0];
        }

        $state = &$this->state[$ticker];
        $state[$name] = $value;

        // EXACT = BUY если вошли в ENTRY зону и CROSS пробил вверх
        if ($state['entry'] === 1 && $state['cross'] === 1) {
            $state['exact'] = 1;
        } elseif ($state['entry'] === 1 && $state['cross'] === -1) {
            $state['exact'] = -1;
        } elseif ($state['entry'] === 0) {
            $state['exact'] = 0;
        }

        // Диспетчеризация EXACT сигнала
        $this->dispatcher->dispatch(new SignalEvent($ticker, 'exact', (float) $state['exact']));
    }
}
```

## AbstractAppStrategyModule — модуль с несколькими стратегиями

```php
abstract class AbstractAppStrategyModule extends AbstractAppModule {
    protected array $strategies = [];

    public function addStrategy(AbstractStrategy $strategy): self {
        $this->strategies[$strategy::class] = $strategy;
        return $this;
    }

    public function getStrategy(string $class): ?AbstractStrategy {
        return $this->strategies[$class] ?? null;
    }
}

// Использование
final class TradingModule extends AbstractAppStrategyModule {
    public function start(): void {
        foreach ($this->strategies as $strategy) {
            $this->logger->info('Strategy active: ' . $strategy::class);
        }
    }
}

// В index.php
App::getInstance()
    ->addHandler(fn($app) => TradingModule::getInstance()
        ->addStrategy(new ExactStrategy())
        ->addStrategy(new SMAStrategy())
    )
    ->start();
```

## Выбор стратегии из модуля

```php
// В контроллере или сервисе
$tradingModule = App::getInstance()->getModules()[TradingModule::class];
$smaStrategy = $tradingModule->getStrategy(SMAStrategy::class);
```
