<?php
declare(strict_types=1);

namespace OpenCCK\Infrastructure\API;

use Amp\CompositeException;
use Amp\Http\Server\DefaultErrorHandler;
use Amp\Http\Server\Driver\ConnectionLimitingClientFactory;
use Amp\Http\Server\Driver\ConnectionLimitingServerSocketFactory;
use Amp\Http\Server\Driver\DefaultHttpDriverFactory;
use Amp\Http\Server\Driver\SocketClientFactory;
use Amp\Http\Server\ErrorHandler;
use Amp\Http\Server\HttpServer;
use Amp\Http\Server\HttpServerStatus;
use Amp\Http\Server\Router;
use Amp\Http\Server\Session\LocalSessionStorage;
use Amp\Http\Server\Session\RedisSessionStorage;
use Amp\Http\Server\Session\SessionFactory;
use Amp\Http\Server\SocketHttpServer;
use Amp\Redis\RedisConfig;
use Amp\Redis\RedisException;
use Amp\Redis\Sync\RedisMutex;
use Amp\Socket;
use Amp\Socket\BindContext;
use Amp\Sync\LocalKeyedMutex;
use Amp\Sync\LocalSemaphore;
use Monolog\Logger;

use OpenCCK\Infrastructure\Mapper\JsonRPCMapper;
use OpenCCK\Infrastructure\Mapper\MapperInterface;

use function Amp\Redis\createRedisClient;
use function OpenCCK\getEnv;

/**
 * HTTP Server модуль — Singleton обёртка над SocketHttpServer + Router + SessionFactory.
 *
 * Паттерны:
 * - Singleton + AppModuleInterface
 * - Connection limiting через LocalSemaphore
 * - Router создаётся через RouterFactory
 * - SessionFactory (Redis или Local) для сессий
 * - MapperInterface для формата ответов (JsonRPC / Default)
 * - Опционально: запуск MigrationTask через Worker при старте
 *
 * Два варианта Server:
 * 1. Полный (с Mapper, Session, Router) — для проектов с БД и авторизацией
 * 2. Простой (без Session/Mapper) — для экспортёров/мониторов
 */
final class Server implements AppModuleInterface {
    private static Server $_instance;
    private Router $router;

    /**
     * @param ?HttpServer $httpServer
     * @param ?MapperInterface $mapper
     * @param ?RouterFactoryInterface $routerFactory
     * @param ?SessionFactory $sessionFactory
     * @param ?ErrorHandler $errorHandler
     * @param ?BindContext $bindContext
     * @param ?Logger $logger
     * @throws RedisException
     */
    private function __construct(
        private ?HttpServer $httpServer,
        private ?MapperInterface $mapper,
        private ?RouterFactoryInterface $routerFactory,
        private ?SessionFactory $sessionFactory,
        private ?ErrorHandler $errorHandler,
        private ?Socket\BindContext $bindContext,
        private ?Logger $logger
    ) {
        $this->logger = $logger ?? App::getLogger();

        $serverSocketFactory = new ConnectionLimitingServerSocketFactory(
            new LocalSemaphore(App::getInstance()->getConnectionLimit())
        );
        $clientFactory = new ConnectionLimitingClientFactory(
            new SocketClientFactory($this->logger),
            $this->logger,
            App::getInstance()->getConnectionPerIpLimit()
        );
        $this->httpServer = $httpServer ?? new SocketHttpServer(
            logger: $this->logger,
            serverSocketFactory: $serverSocketFactory,
            clientFactory: $clientFactory,
            httpDriverFactory: new DefaultHttpDriverFactory(
                logger: $this->logger,
                streamTimeout: 120,
                connectionTimeout: 120
            )
        );
        $this->bindContext = $bindContext ?? (new Socket\BindContext())->withoutTlsContext();
        $this->errorHandler = $errorHandler ?? new DefaultErrorHandler();
        $this->mapper = $mapper ?? new JsonRPCMapper();

        // Сессии: Redis если задан SESSION_REDIS_HOST, иначе Local
        if (is_null($sessionFactory)) {
            if ($redisHost = getEnv('SESSION_REDIS_HOST')) {
                $redisClient = createRedisClient(
                    RedisConfig::fromUri('redis://' . $redisHost . ':' . (getEnv('SESSION_REDIS_PORT') ?? '6379'))
                        ->withPassword(getEnv('SESSION_REDIS_PASSWORD') ?? '')
                        ->withDatabase(getEnv('SESSION_REDIS_DB') ?? '0')
                );
                $this->sessionFactory = new SessionFactory(
                    new RedisMutex($redisClient),
                    new RedisSessionStorage(
                        client: $redisClient,
                        sessionLifetime: getEnv('SESSION_REDIS_TIMEOUT') ?? 3600 * 24
                    )
                );
            } else {
                $this->sessionFactory = new SessionFactory(new LocalKeyedMutex(), new LocalSessionStorage());
            }
        }

        // Создание роутера через фабрику
        $this->router = ($routerFactory ?: new RouterFactory())->create(
            $this->httpServer,
            $this->mapper,
            $this->sessionFactory,
            $this->errorHandler,
            $this->logger
        );
    }

    /**
     * @param ?HttpServer $httpServer
     * @param ?MapperInterface $mapper
     * @param ?RouterFactoryInterface $routerFactory
     * @param ?SessionFactory $sessionFactory
     * @param ?ErrorHandler $errorHandler
     * @param ?BindContext $bindContext
     * @param ?Logger $logger
     * @return Server
     * @throws RedisException
     */
    public static function getInstance(
        HttpServer $httpServer = null,
        MapperInterface $mapper = null,
        RouterFactoryInterface $routerFactory = null,
        SessionFactory $sessionFactory = null,
        ErrorHandler $errorHandler = null,
        Socket\BindContext $bindContext = null,
        Logger $logger = null
    ): Server {
        return self::$_instance ??= new self(
            $httpServer, $mapper, $routerFactory, $sessionFactory,
            $errorHandler, $bindContext, $logger
        );
    }

    public function start(): void {
        try {
            $this->httpServer->expose(
                new Socket\InternetAddress(getEnv('HTTP_HOST') ?? '0.0.0.0', getEnv('HTTP_PORT') ?? 8080),
                $this->bindContext
            );
            $this->httpServer->start($this->router, $this->errorHandler);
        } catch (Socket\SocketException | CompositeException $e) {
            $this->logger->warning($e->getMessage());
        } catch (\Throwable $e) {
            $this->logger->error($e->getMessage());
        }
    }

    public static function getLogger(): ?Logger {
        return self::$_instance->logger;
    }

    public function stop(): void {
        $this->httpServer->stop();
    }

    public function getStatus(): HttpServerStatus {
        return $this->httpServer->getStatus();
    }
}
