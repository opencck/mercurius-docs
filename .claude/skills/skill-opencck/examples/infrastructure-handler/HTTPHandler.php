<?php
declare(strict_types=1);

namespace OpenCCK\Infrastructure\API\Handler;

use Amp\Http\HttpStatus;
use Amp\Http\Server\Request;
use Amp\Http\Server\RequestHandler;
use Amp\Http\Server\RequestHandler\ClosureRequestHandler;
use Amp\Http\Server\Response;
use Amp\Http\Server\Router;
use Amp\Http\Server\Session\Session;
use Amp\Http\Server\Session\SessionFactory;
use Amp\Http\Server\Middleware;

use OpenCCK\Infrastructure\API\Session\SessionMiddleware;
use OpenCCK\Infrastructure\Mapper\MapperInterface;

use Psr\Log\LoggerInterface;
use Throwable;

use function OpenCCK\getEnv;

/**
 * HTTP обработчик запросов (полная версия с Mapper + Session).
 *
 * Паттерны:
 * - Singleton через getInstance(LoggerInterface, MapperInterface, SessionFactory)
 * - ClosureRequestHandler для async обработки
 * - SessionMiddleware оборачивает handler через Middleware\stackMiddleware()
 * - Динамическое разрешение контроллера из route args ({namespace}/{controller})
 * - Mapper используется для формата ответов (JsonRPC, Default)
 * - Exception → Mapper::error() → Response
 *
 * Варианты Handler:
 * - getHandler() — основной HTTP API (GET/POST /api/{controller})
 * - getUploadHandler() — загрузка файлов (POST /api/admin/upload)
 * - getControllerHandler(name) — фиксированный контроллер для специфичных маршрутов
 */
final class HTTPHandler extends Handler implements HTTPHandlerInterface {
    private ClosureRequestHandler $requestHandler;

    private function __construct(
        private readonly LoggerInterface $logger,
        private readonly MapperInterface $mapper,
        private SessionFactory $sessionFactory,
        private ?array $headers = null
    ) {
        $this->requestHandler = new ClosureRequestHandler(
            function (Request $request) use ($logger, $mapper, $headers): Response {
                /** @var Session $session */
                $session = $request->getAttribute(Session::class);
                try {
                    $logger->notice('HTTP Request', [$request->getHeaders()]);
                    $args = $request->getAttribute(Router::class);
                    $response = $this->getController(
                        isset($args['namespace'])
                            ? ucfirst($args['namespace']) . '\\' . ucfirst($args['controller'])
                            : ucfirst($args['controller']),
                        $request,
                        $mapper,
                        $session
                    )->getResponse();
                } catch (Throwable $e) {
                    $logger->warning('Exception', [
                        'exception' => $e::class,
                        'error'     => $e->getMessage(),
                        'code'      => $e->getCode(),
                    ]);
                    $response = new Response(
                        status: $e->getCode() ?: 500,
                        headers: $headers ?? $mapper::getDefaultHeaders(),
                        body: $mapper::mapBody(
                            $mapper::error(array_merge(
                                ['message' => $e->getMessage(), 'code' => $e->getCode()],
                                getEnv('DEBUG') === 'true'
                                    ? ['file' => $e->getFile() . ':' . $e->getLine()]
                                    : []
                            ))
                        )
                    );
                }

                return $response;
            }
        );
    }

    public static function getInstance(
        LoggerInterface $logger,
        MapperInterface $mapper,
        SessionFactory $sessionFactory,
        array $headers = null
    ): HTTPHandler {
        return new self($logger, $mapper, $sessionFactory, $headers);
    }

    /**
     * Основной handler с SessionMiddleware.
     */
    public function getHandler(): RequestHandler {
        return Middleware\stackMiddleware($this->requestHandler, new SessionMiddleware($this->sessionFactory));
    }

    /**
     * Handler для загрузки файлов (фиксированный контроллер Admin\Upload).
     */
    public function getUploadHandler(): RequestHandler {
        return Middleware\stackMiddleware(
            new ClosureRequestHandler(function (Request $request): Response {
                /** @var Session $session */
                $session = $request->getAttribute(Session::class);
                try {
                    $this->logger->notice('HTTP Upload Request', [$request->getHeaders()]);
                    $response = $this->getController(
                        'Admin\\Upload', $request, $this->mapper, $session
                    )->getResponse();
                } catch (Throwable $e) {
                    $this->logger->warning('Exception', [
                        'exception' => $e::class,
                        'error'     => $e->getMessage(),
                        'code'      => $e->getCode(),
                    ]);
                    $response = new Response(
                        status: $e->getCode() ?: 500,
                        headers: $this->mapper::getDefaultHeaders(),
                        body: $this->mapper::mapBody(
                            $this->mapper::error([
                                'message' => $e->getMessage(),
                                'code'    => $e->getCode(),
                            ])
                        )
                    );
                }
                return $response;
            }),
            new SessionMiddleware($this->sessionFactory)
        );
    }

    /**
     * Handler для фиксированного контроллера (например, /api/bot/{method}).
     */
    public function getControllerHandler(string $controllerName): RequestHandler {
        return Middleware\stackMiddleware(
            new ClosureRequestHandler(function (Request $request) use ($controllerName): Response {
                /** @var Session $session */
                $session = $request->getAttribute(Session::class);
                try {
                    $this->logger->notice('HTTP Request', [$request->getHeaders()]);
                    $response = $this->getController(
                        $controllerName, $request, $this->mapper, $session
                    )->getResponse();
                } catch (Throwable $e) {
                    $this->logger->warning('Exception', [
                        'exception' => $e::class,
                        'error'     => $e->getMessage(),
                        'code'      => $e->getCode(),
                    ]);
                    $response = new Response(
                        status: $e->getCode() ?: 500,
                        headers: $this->mapper::getDefaultHeaders(),
                        body: $this->mapper::mapBody(
                            $this->mapper::error([
                                'message' => $e->getMessage(),
                                'code'    => $e->getCode(),
                            ])
                        )
                    );
                }
                return $response;
            }),
            new SessionMiddleware($this->sessionFactory)
        );
    }
}

/**
 * Базовый Handler — getController() создаёт контроллер через Reflection.
 *
 * @see Handler::getController()
 *
 * abstract class Handler implements HandlerInterface {
 *     protected function getController(
 *         string $name,
 *         Request $request,
 *         MapperInterface $mapper,
 *         Session $session,
 *         array $headers = null
 *     ): AbstractController {
 *         $className = '\\OpenCCK\\App\\Controller\\' . ucfirst($name) . 'Controller';
 *         if (!class_exists($className)) {
 *             throw new \Exception('Controller ' . $className . ' not found', HttpStatus::NOT_FOUND);
 *         }
 *         return new $className($request, $mapper, $session, $headers ?? $mapper::getDefaultHeaders());
 *     }
 * }
 */
