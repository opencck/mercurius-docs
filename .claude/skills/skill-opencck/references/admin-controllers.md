# Административные контроллеры

## Назначение

Контроллеры с проверкой авторизации и роли пользователя. Наследуются от `AbstractController`, проверяют сессию в конструкторе.

## Базовый AdminController

```php
<?php
declare(strict_types=1);

namespace OpenCCK\App\Controller;

use Amp\Http\HttpStatus;
use Amp\Http\Server\Request;
use Amp\Http\Server\Session\Session;
use Amp\Websocket\WebsocketClient;
use OpenCCK\App\Service\UserService;
use OpenCCK\Domain\Entity\User;
use OpenCCK\Infrastructure\API\Input;
use OpenCCK\Infrastructure\Mapper\MapperInterface;

class AdminController extends AbstractController {
    protected User $user;
    protected ?WebsocketClient $client = null;

    /**
     * @throws \Exception если пользователь не авторизован или не имеет прав
     */
    public function __construct(
        Request $request,
        MapperInterface $mapper,
        Session $session,
        ?array $headers = null
    ) {
        parent::__construct($request, $mapper, $session, $headers);

        // WebSocket: привязать клиента, если это WS-запрос
        if ($request->hasAttribute(WebsocketClient::class)) {
            $this->client = $request->getAttribute(WebsocketClient::class);
        }

        // 1. Проверить наличие сессии
        $userId = $this->session->get('user');
        if (!$userId) {
            throw new \Exception('Unauthorized', HttpStatus::FORBIDDEN);
        }

        // 2. Загрузить пользователя из сервиса
        $this->user = UserService::getInstance()->getById((int) $userId);
        if (!$this->user) {
            throw new \Exception('User not found', HttpStatus::FORBIDDEN);
        }

        // 3. Проверить роль
        if ($this->user->getRole() !== 'admin') {
            throw new \Exception('Forbidden', HttpStatus::FORBIDDEN);
        }
    }
}
```

## Конкретный Admin-контроллер (CRUD)

```php
namespace OpenCCK\App\Controller\Admin;

use OpenCCK\App\Controller\AdminController;
use OpenCCK\App\Service\OrderService;
use OpenCCK\Infrastructure\API\Input;
use OpenCCK\Infrastructure\API\Input\Filter;

final class OrderController extends AdminController {
    public function read(Input $params): array {
        $page = $params->get('page', 1, Filter::INT);
        $limit = $params->get('limit', 20, Filter::INT);
        return OrderService::getInstance()->getList($page, $limit);
    }

    public function get(Input $params): ?object {
        $id = $params->get('id', 0, Filter::INT);
        return OrderService::getInstance()->getById($id)?->toObject();
    }

    public function create(Input $params): object {
        return OrderService::getInstance()->create([
            'title' => $params->get('title', '', Filter::STR),
            'amount' => $params->get('amount', 0, Filter::FLOAT),
        ])->toObject();
    }

    public function delete(Input $params): ?int {
        $id = $params->get('id', 0, Filter::INT);
        return OrderService::getInstance()->delete($id);
    }
}
```

## Роутинг Admin-контроллеров

Admin-контроллеры доступны через namespace-маршрут:

```php
// POST /api/admin/order → Admin\OrderController
// POST /api/admin/user  → Admin\UserController
$router->addRoute('GET',  '/api/{namespace}/{controller}', $httpHandler->getHandler());
$router->addRoute('POST', '/api/{namespace}/{controller}', $httpHandler->getHandler());
```

HTTPHandler резолвит namespace в подпапку контроллеров:

```php
// Handler::getController()
protected function getController(
    string $name,
    Request $request,
    MapperInterface $mapper,
    Session $session,
    array $headers = null
): AbstractController {
    $className = '\\OpenCCK\\App\\Controller\\' . ucfirst($name) . 'Controller';
    if (!class_exists($className)) {
        throw new \Exception('Controller not found', HttpStatus::NOT_FOUND);
    }
    return new $className($request, $mapper, $session, $headers ?? $mapper::getDefaultHeaders());
}
```

При namespace-маршруте (`/api/admin/order`) Handler собирает полное имя:

```php
$args = $request->getAttribute(Router::class);
$controller = $args['namespace'] . '\\' . $args['controller'];
// → "admin\\order" → "Admin\OrderController"
```

## WebSocket Admin-контроллер

Тот же AdminController работает и через WebSocket. Различие — наличие `WebsocketClient` в запросе:

```php
class AdminController extends AbstractController {
    // WebSocket клиент доступен через $this->client
    protected ?WebsocketClient $client = null;

    // Подписка на Channel (только для WS)
    public function subscribe(Input $input): bool {
        $channel = $this->resolveChannel($input->get('channel', '', Filter::STR));
        $gateway = $channel->getGateway();
        if (!$gateway->hasClient($this->client)) {
            $gateway->addClient($this->client);
            return true;
        }
        return false;
    }

    public function unsubscribe(Input $input): bool {
        $channel = $this->resolveChannel($input->get('channel', '', Filter::STR));
        $gateway = $channel->getGateway();
        if ($gateway->hasClient($this->client)) {
            $gateway->removeClient($this->client);
            return true;
        }
        return false;
    }

    private function resolveChannel(string $name): ChannelInterface {
        $className = '\\OpenCCK\\Domain\\Channel\\' . ucfirst($name) . 'Channel';
        if (!class_exists($className)) {
            throw new \Exception('Channel not found', HttpStatus::NOT_FOUND);
        }
        return $className::getInstance();
    }
}
```

## Паттерны

1. **Авторизация в конструкторе** — исключение бросается до вызова методов
2. **Единая проверка для HTTP и WS** — один и тот же контроллер обслуживает оба протокола
3. **Ролевая модель** — проверка `getRole()` на сущности User
4. **WebSocket-специфичные методы** — subscribe/unsubscribe доступны только через WS

Смотри: [references/sessions.md](sessions.md), [references/controllers.md](controllers.md)
