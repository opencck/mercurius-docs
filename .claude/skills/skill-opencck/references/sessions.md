# Сессии (HTTP и WebSocket)

## Обзор

OpenCCK использует `amphp/http-server-session` для управления сессиями. Одна и та же сессия доступна как в HTTP-контроллерах, так и в WebSocket-обработчиках.

## SessionMiddleware

Кастомная middleware, оборачивающая стандартную amphp-сессию. Поддерживает идентификацию сессии через cookie и через query-параметр `?session=ID` (удобно для WebSocket-клиентов).

```php
<?php
declare(strict_types=1);

namespace OpenCCK\Infrastructure\API\Session;

use Amp\Http\Cookie\CookieAttributes;
use Amp\Http\Cookie\ResponseCookie;
use Amp\Http\Server\Middleware;
use Amp\Http\Server\Request;
use Amp\Http\Server\RequestHandler;
use Amp\Http\Server\Response;
use Amp\Http\Server\Session\Session;
use Amp\Http\Server\Session\SessionFactory;
use Amp\Http;

class SessionMiddleware implements Middleware {
    public const DEFAULT_COOKIE_NAME = 'session';

    private readonly CookieAttributes $cookieAttributes;

    public function __construct(
        private readonly SessionFactory $factory,
        CookieAttributes $cookieAttributes = null,
        private readonly string $cookieName = self::DEFAULT_COOKIE_NAME,
        private readonly string $requestAttribute = Session::class
    ) {
        $this->cookieAttributes =
            $cookieAttributes ?? CookieAttributes::default()->withSameSite(CookieAttributes::SAMESITE_LAX);
    }

    public function handleRequest(Request $request, RequestHandler $requestHandler): Response {
        // Поддержка сессии через cookie ИЛИ query-параметр
        $query = parseURLQuery($request->getUri()->getQuery());
        $cookie = $request->getCookie($this->cookieName);
        $originalId = $cookie?->getValue() ?? ($query['session'] ?? null);

        // Создание объекта сессии (не открывает до вызова ->open())
        $session = $this->factory->create($originalId);
        $request->setAttribute($this->requestAttribute, $session);

        $response = $requestHandler->handleRequest($request);

        // Авто-разблокировка при уничтожении Response
        $response->onDispose($session->unlockAll(...));

        // Cookie-менеджмент
        $id = $session->getId();
        if ($id === null && $originalId === null) {
            return $response;
        }

        if ($id === null || ($session->isRead() && $session->isEmpty())) {
            // Удалить cookie, если сессия пуста
            $attributes = $this->cookieAttributes->withExpiry(
                new \DateTimeImmutable('@0', new \DateTimeZone('UTC'))
            );
            $response->setCookie(new ResponseCookie($this->cookieName, '', $attributes));
        } else {
            $response->setCookie(new ResponseCookie($this->cookieName, $id, $this->cookieAttributes));
        }

        // Пометить ответ как private для корректного кэширования
        $response->setHeader('cache-control', 'private');

        return $response;
    }
}
```

## Использование сессий в HTTP-контроллерах

```php
// В HTTPHandler сессия открывается перед передачей в контроллер:
/** @var Session $session */
$session = $request->getAttribute(Session::class)->open();

// Передаётся в AbstractController:
$controller = new MainController($request, $mapper, $session, $headers);
$response = $controller->getResponse();

// После ответа — сохранить, если была заблокирована:
if ($session->isLocked()) {
    $session->save();
}
```

### Внутри контроллера

```php
final class UsersController extends AbstractController {
    public function login(Input $params): array {
        $username = $params->get('username', '', Filter::STR);
        $password = $params->get('password', '', Filter::STR);

        $user = UserService::getInstance()->checkLogin($username, $password);

        // Записать ID пользователя в сессию
        $this->session->set('user', (string) $user->getId());

        return ['session' => $this->session->getId(), 'user' => $user->toObject()];
    }

    public function logout(): bool {
        $this->session->destroy();
        return true;
    }

    public function auth(): ?array {
        $userId = $this->session->get('user');
        if (!$userId) {
            return null;
        }
        $user = UserService::getInstance()->getById((int) $userId);
        return ['session' => $this->session->getId(), 'user' => $user?->toObject()];
    }
}
```

## Использование сессий в WebSocket-обработчике

WebSocket-клиенты получают сессию через `SessionMiddleware`, которая оборачивает `Websocket` handler.

```php
// В RouterFactory:
$wsHandler = WebsocketHandler::getInstance($httpServer, $logger, $mapper, $sessionFactory);
// Middleware автоматически привязывает Session к Request

// В WebsocketClientHandler:
public function handleClient(WebsocketClient $client, Request $request, Response $response): void {
    /** @var Session $session */
    $session = $request->getAttribute(Session::class)->open();

    // Проверить авторизацию — закрыть соединение, если нет сессии
    if (!$session->get('user')) {
        $client->close(CloseCode::NORMAL_CLOSE, 'User session required');
        $session->destroy();
        return;
    }
    $session->save(); // Освободить lock

    // Добавить клиента в gateway
    $this->gateway->addClient($client);

    // Цикл обработки сообщений
    while ($data = $client->receive()) {
        // Переоткрыть сессию для каждого сообщения (lock/unlock)
        $session = $session->open();

        // ... обработка сообщений, создание контроллеров ...

        $session->save(); // Освободить lock
        $client->send($responseData);
    }
}
```

## Ключевые паттерны

### Lock/Unlock

Сессия в amphp — это shared storage с механизмом блокировки:

```php
$session = $request->getAttribute(Session::class);

// open() — блокирует сессию для записи
$session->open();

// read() — читает без блокировки (shared lock)
$session->read();

// save() — сохраняет и разблокирует
$session->save();

// destroy() — удаляет все данные и ID сессии
$session->destroy();
```

### WebSocket: сессия через query-параметр

Браузерные WebSocket не поддерживают отправку cookie при handshake. Решение — передать session ID через query:

```javascript
// JavaScript клиент:
const ws = new WebSocket(`ws://localhost:8080/ws?session=${sessionId}`);
```

```php
// SessionMiddleware обрабатывает оба варианта:
$originalId = $cookie?->getValue() ?? ($query['session'] ?? null);
```

### Проверка авторизации в AdminController

```php
class AdminController extends AbstractController {
    protected User $user;

    public function __construct(Request $request, MapperInterface $mapper, Session $session, ?array $headers = null) {
        parent::__construct($request, $mapper, $session, $headers);

        // WebSocket: сохранить ссылку на клиента
        if ($request->hasAttribute(WebsocketClient::class)) {
            $this->client = $request->getAttribute(WebsocketClient::class);
        }

        // Проверить сессию
        $userId = $this->session->get('user');
        if (!$userId) {
            throw new \Exception('Unauthorized', HttpStatus::FORBIDDEN);
        }

        // Загрузить и проверить роль пользователя
        $this->user = UserService::getInstance()->getById((int) $userId);
        if ($this->user->getRole() !== 'admin') {
            throw new \Exception('Forbidden', HttpStatus::FORBIDDEN);
        }
    }
}
```

## SessionFactory в Server

```php
use Amp\Http\Server\Session\LocalSessionStorage;
use Amp\Http\Server\Session\SessionFactory;
use Amp\Redis\RedisClient;

// Локальное хранение (in-memory, для dev)
$sessionFactory = new SessionFactory(storage: new LocalSessionStorage());

// Redis (для production, если несколько воркеров)
// $redis = RedisClient::fromUri('redis://redis:6379');
// $sessionFactory = new SessionFactory(storage: new RedisSessionStorage($redis));
```

Смотри примеры: [examples/app-controller/AdminController.php](../examples/app-controller/AdminController.php)
