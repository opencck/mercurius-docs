<?php
declare(strict_types=1);

namespace OpenCCK\Infrastructure\Module;

use OpenCCK\Domain\Strategy\AbstractStrategy;
use OpenCCK\Infrastructure\API\App;
use OpenCCK\Infrastructure\API\AppModuleInterface;

/**
 * Пример AppModule со стратегиями (Strategy Pattern).
 *
 * Паттерны:
 * - Singleton + implements AppModuleInterface
 * - addStrategy() — fluent builder, вызывается до App::start()
 * - start() активирует все стратегии в порядке добавления
 * - stop() деактивирует в обратном порядке (LIFO)
 * - Стратегии подписываются на события через EventDispatcher внутри start()
 *
 * Регистрация в index.php:
 *   App::getInstance()
 *     ->addHandler(fn(App $app) => DataProcessingModule::getInstance()
 *         ->addStrategy(new SMAStrategy())
 *         ->addStrategy(new ExactStrategy()))
 *     ->start();
 */
final class DataProcessingModule implements AppModuleInterface {
    private static self $_instance;

    /** @var array<string, AbstractStrategy> */
    private array $strategies = [];

    private function __construct() {}

    public static function getInstance(): self {
        return self::$_instance ??= new self();
    }

    /**
     * Зарегистрировать стратегию (fluent, вызывать до start()).
     */
    public function addStrategy(AbstractStrategy $strategy): self {
        $this->strategies[$strategy::class] = $strategy;
        return $this;
    }

    /**
     * Получить зарегистрированную стратегию по имени класса.
     *
     * @param class-string $className
     * @throws \OutOfBoundsException если стратегия не зарегистрирована
     */
    public function getStrategy(string $className): AbstractStrategy {
        if (!isset($this->strategies[$className])) {
            throw new \OutOfBoundsException("Strategy not registered: {$className}");
        }
        return $this->strategies[$className];
    }

    public function start(): void {
        $logger = App::getLogger();

        foreach ($this->strategies as $strategy) {
            $strategy->start();
            $logger?->info('Strategy started: ' . $strategy::class);
        }

        $logger?->info('DataProcessingModule started', ['strategies' => count($this->strategies)]);
    }

    public function stop(): void {
        foreach (array_reverse($this->strategies) as $strategy) {
            $strategy->stop();
        }
        App::getLogger()?->info('DataProcessingModule stopped');
    }
}
