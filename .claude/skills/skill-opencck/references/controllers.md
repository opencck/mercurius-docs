# Controller паттерн в OpenCCK

## Два варианта AbstractController

В OpenCCK есть два подхода к контроллерам — зависит от того, используется ли Mapper.

---

## Вариант 1: Контроллер с Mapper (основной, из `opencck/core`)

Используется во всех проектах с `JsonRPCMapper` или `DefaultMapper`.

### AbstractControllerInterface

```php
interface ControllerInterface {
    public function execute(string $method, array|object $params = []): mixed;
    public function __call(string $method, array $arguments): mixed;
}

interface AbstractControllerInterface extends ControllerInterface {
    public function __construct(
        Request $request,
        MapperInterface $mapper,
        Session $session,
        array $headers
    );
}
```

### AbstractController (из opencck/core)

```php
abstract class AbstractController implements AbstractControllerInterface {
    private int $httpStatus = HttpStatus::OK;

    public function __construct(
        protected Request $request,
        protected MapperInterface $mapper,
        protected Session $session,
        protected ?array $headers = null
    ) {}

    public function execute(string $method, array|object $params = []): mixed {
        return call_user_func([$this, $method], new Input((array) $params));
    }

    public function __call(string $method, array $arguments = []): mixed {
        throw new Exception('Method ' . $method . ' not found', HttpStatus::METHOD_NOT_ALLOWED);
    }

    public function getResponse(): Response {
        $body = $this->mapper::map($this);
        $headers = $this->headers ?? $this->mapper::getDefaultHeaders();
        return new Response(status: $this->httpStatus, headers: $headers, body: $body);
    }

    public function getRequest(): Request { return $this->request; }

    public function setHeaders(array $headers): AbstractController {
        $this->headers = $headers;
        return $this;
    }

    public function redirect(string $url, bool $permanently = false): void {
        $this->httpStatus = $permanently ? HttpStatus::MOVED_PERMANENTLY : HttpStatus::SEE_OTHER;
        $this->headers = array_merge($this->headers ?? [], ['location' => $url]);
    }
}
```

### Конкретный контроллер (паттерн execute)

```php
final class ItemsController extends AbstractController {
    private ItemService $service;

    public function __construct(Request $request, MapperInterface $mapper, Session $session, ?array $headers = null) {
        parent::__construct($request, $mapper, $session, $headers);
        $this->service = ItemService::getInstance();
    }

    public function list(Input $params): array {
        $page = $params->get('page', 1, Filter::INT);
        $limit = $params->get('limit', 20, Filter::INT);
        return $this->service->getList($page, $limit);
    }

    public function get(Input $params): array {
        $id = $params->get('id', 0, Filter::INT);
        return $this->service->getById($id)->toObject();
    }
}
```

### Административный контроллер с проверкой сессии

```php
class AdminController extends AbstractController {
    protected ?User $user = null;

    public function __construct(Request $request, MapperInterface $mapper, Session $session, ?array $headers = null) {
        parent::__construct($request, $mapper, $session, $headers);

        // Проверка авторизации через Session
        $userId = $this->session->get('user_id');
        if (!$userId) {
            throw new Exception('Unauthorized', HttpStatus::UNAUTHORIZED);
        }
        $this->user = UserService::getInstance()->getById($userId);
        if (!$this->user || !in_array($this->user->getRole(), ['admin', 'superadmin'])) {
            throw new Exception('Forbidden', HttpStatus::FORBIDDEN);
        }
    }

    // CRUD методы, наследуемые дочерними контроллерами
    public function read(Input $params): array {
        // реализация в наследниках
        throw new Exception('Method not implemented', HttpStatus::METHOD_NOT_ALLOWED);
    }

    public function create(Input $params): array {
        throw new Exception('Method not implemented', HttpStatus::METHOD_NOT_ALLOWED);
    }

    public function update(Input $params): array {
        throw new Exception('Method not implemented', HttpStatus::METHOD_NOT_ALLOWED);
    }

    public function delete(Input $params): ?int {
        throw new Exception('Method not implemented', HttpStatus::METHOD_NOT_ALLOWED);
    }
}

// Конкретный admin-контроллер:
// namespace OpenCCK\App\Controller\Admin;
final class OrderController extends AdminController {
    public function read(Input $params): array {
        $page = $params->get('page', 1, Filter::INT);
        return OrderService::getInstance()->getList($page);
    }

    public function create(Input $params): array {
        $data = [
            'title' => $params->get('title', '', Filter::STR),
            'amount' => $params->get('amount', 0, Filter::FLOAT),
        ];
        return OrderService::getInstance()->create($data)->toObject();
    }
}
```

---

## Вариант 2: Простой контроллер (без Mapper)

Используется в простых проектах (мониторинг, экспортёры) без `JsonRPCMapper`.

```php
abstract class AbstractController {
    private int $httpStatus = HttpStatus::OK;
    protected Request $request;
    protected array $headers = ['content-type' => 'application/json; charset=utf-8'];

    public function __construct(Request $request, array $headers = []) {
        $this->request = $request;
        if ($headers) $this->headers = array_merge($this->headers, $headers);
    }

    public function __invoke(): Response {
        return new Response(
            status: $this->httpStatus,
            headers: $this->headers,
            body: $this->getBody()
        );
    }

    abstract public function getBody(): string;

    public function setHeaders(array $headers): self {
        $this->headers = array_merge($this->headers, $headers);
        return $this;
    }

    public function redirect(string $url, bool $permanently = false): void {
        $this->httpStatus = $permanently ? HttpStatus::MOVED_PERMANENTLY : HttpStatus::SEE_OTHER;
        $this->headers['location'] = $url;
    }
}
```

```php
final class MetricsController extends AbstractController {
    public function __construct(Request $request, array $headers = []) {
        parent::__construct($request, $headers);
        $this->setHeaders(['content-type' => 'text/plain; version=0.0.4']);
    }

    public function getBody(): string {
        $storage = MainStorage::getInstance();
        $lines = [];
        foreach ($storage->get('metrics') as $key => $value) {
            $lines[] = "# HELP {$key} metric\n# TYPE {$key} gauge\n{$key} {$value}";
        }
        return implode("\n", $lines) . "\n";
    }
}
```

---

## Работа с сессией в контроллерах

### HTTP-запросы

```php
// Session доступна через конструктор AbstractController (вариант 1)
final class UsersController extends AbstractController {
    public function login(Input $params): array {
        $user = UserService::getInstance()->checkLogin(
            $params->get('username', '', Filter::STR),
            $params->get('password', '', Filter::STR)
        );
        // Сохранить в сессию
        $this->session->set('user_id', $user->id);
        $this->session->set('role', $user->getRole());
        return ['token' => UserService::getUserToken($user)];
    }

    public function me(Input $params): ?object {
        $userId = $this->session->get('user_id');
        if (!$userId) throw new Exception('Unauthorized', 401);
        return UserService::getInstance()->getById($userId)?->toObject();
    }

    public function logout(Input $params): bool {
        $this->session->destroy();
        return true;
    }
}
```

### WebSocket-запросы

```php
// Session доступна через Request attribute (SessionMiddleware)
public function handleClient(WebsocketClient $client, Request $request, Response $response): void {
    $session = $request->getAttribute(Session::class);
    $userId = $session?->get('user_id');

    if (!$userId) {
        $client->close(code: WebsocketCloseCode::NORMAL_CLOSE, reason: 'Unauthorized');
        return;
    }

    // Клиент авторизован, обрабатываем сообщения
    while ($message = $client->receive()) {
        $data = json_decode($message->read(), false, 512, JSON_THROW_ON_ERROR);
        // обработка
    }
}
```

---

## Динамическое разрешение контроллера в Handler

```php
// Handler.php — для варианта 1 (с Mapper)
protected function getController(
    string $name,
    Request $request,
    MapperInterface $mapper,
    Session $session,
    ?array $headers = null
): AbstractController {
    $className = '\\OpenCCK\\App\\Controller\\' . ucfirst($name) . 'Controller';
    if (!class_exists($className)) {
        throw new Exception('Controller not found', HttpStatus::NOT_FOUND);
    }
    return new $className($request, $mapper, $session, $headers);
}

// С namespace: /api/admin/orders → Admin\OrderController
$namespace = ucfirst($routeArgs['namespace'] ?? '');
$controller = ucfirst($routeArgs['controller'] ?? '');
$className = "\\OpenCCK\\App\\Controller\\{$namespace}\\{$controller}Controller";
```

## Redirect

```php
// В execute-контроллере:
public function redirectAction(Input $params): void {
    $this->redirect('/new-location', permanently: false);
}

// В простом контроллере:
public function getBody(): string {
    $this->redirect('/new-location');
    return '';
}
```
