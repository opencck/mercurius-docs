<?php
declare(strict_types=1);

/**
 * index.php — полный bootstrap: несколько модулей и сервисов.
 *
 * Порядок имеет значение:
 * 1. addHandler() — модули стартуют в порядке добавления, останавливаются в обратном
 * 2. HTTP Server — всегда первым (принимает соединения до старта остальных модулей)
 * 3. Модули с EventLoop::repeat() — после сервера
 * 4. Модули со стратегиями — конфигурируются цепочкой addStrategy() до start()
 * 5. Сервисы — доступны через getInstance() из контроллеров (Singleton)
 *
 * start() → modules[].start() → trapSignal(SIGINT, SIGTERM) → modules[].stop()
 */

use Amp\Http\Server\Driver\ConnectionLimitingClientFactory;
use Amp\Http\Server\Driver\ConnectionLimitingServerSocketFactory;
use Amp\Http\Server\Driver\DefaultHttpDriverFactory;
use Amp\Http\Server\Driver\SocketClientFactory;
use Amp\Http\Server\SocketHttpServer;
use Amp\Socket;
use Amp\Sync\LocalSemaphore;
use OpenCCK\Domain\Strategy\ExactStrategy;
use OpenCCK\Domain\Strategy\SMAStrategy;
use OpenCCK\Infrastructure\API\App;
use OpenCCK\Infrastructure\API\Handler\HTTPErrorHandler;
use OpenCCK\Infrastructure\API\RouterFactory;
use OpenCCK\Infrastructure\API\Server;
use OpenCCK\Infrastructure\Mapper\JsonRPCMapper;
use OpenCCK\Infrastructure\Module\DataProcessingModule;
use OpenCCK\Infrastructure\Module\NotificationModule;
use function OpenCCK\parseBytes;

require __DIR__ . '/vendor/autoload.php';

define('PATH_ROOT', __DIR__);

App::getInstance()
    // --- Модули (start/stop в порядке добавления / обратном порядке) ---

    // 1. HTTP-сервер — первым, чтобы слушать порт до старта остальных
    ->addHandler(fn(App $app) => Server::getInstance(
        httpServer: new SocketHttpServer(
            logger:              $app->getLogger(),
            serverSocketFactory: new ConnectionLimitingServerSocketFactory(
                new LocalSemaphore($app->getConnectionLimit())
            ),
            clientFactory:       new ConnectionLimitingClientFactory(
                new SocketClientFactory($app->getLogger()),
                $app->getLogger(),
                $app->getConnectionPerIpLimit()
            ),
            httpDriverFactory:   new DefaultHttpDriverFactory(
                logger:        $app->getLogger(),
                streamTimeout: 60,
                bodySizeLimit: parseBytes(ini_get('post_max_size'))
            )
        ),
        mapper:        new JsonRPCMapper(),
        routerFactory: new RouterFactory(),
        errorHandler:  new HTTPErrorHandler(),
        bindContext:   (new Socket\BindContext())->withoutTlsContext(),
        logger:        $app->getLogger()
    ))

    // 2. Модуль периодической обработки очередей (EventLoop::repeat)
    ->addHandler(fn(App $app) => NotificationModule::getInstance())

    // 3. Модуль обработки данных со стратегиями (fluent конфигурация)
    ->addHandler(fn(App $app) => DataProcessingModule::getInstance()
        ->addStrategy(new SMAStrategy())
        ->addStrategy(new ExactStrategy()))

    ->start();
