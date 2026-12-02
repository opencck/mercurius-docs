# Service паттерн в OpenCCK

## ServiceInterface — маркерный интерфейс

```php
interface ServiceInterface {
    // Пустой маркерный интерфейс (регистрация в App не требуется)
}
```

## Паттерн: Singleton Service

Все сервисы — Singleton. Создаются один раз, живут на протяжении всего процесса.

```php
<?php
declare(strict_types=1);

namespace OpenCCK\App\Service;

use OpenCCK\Domain\Entity\User;
use OpenCCK\Domain\Repository\UserRepository;

final class UserService implements ServiceInterface {
    private static UserService $_instance;
    private UserRepository $repository;
    private ?User $currentUser = null;

    private function __construct() {
        $this->repository = new UserRepository();
    }

    public static function getInstance(): self {
        return self::$_instance ??= new self();
    }

    public function getUser(): ?User {
        return $this->currentUser;
    }

    public function setUser(?User $user): void {
        $this->currentUser = $user;
    }

    public function checkLogin(string $username, string $password): User {
        $user = $this->repository->getByUsername($username);
        if (!$user) {
            throw new \Exception('User not found', 404);
        }
        if (!$user->checkPassword($password)) {
            throw new \Exception('Invalid password', 401);
        }
        return $user;
    }

    public function register(string $username, string $password): User {
        if ($this->repository->exists(['username' => $username])) {
            throw new \Exception('User already exists', 409);
        }
        $user = new User(username: $username);
        $user->setPassword($password);
        return $this->repository->save($user);
    }

    // Статические методы для JWT токенов
    public static function getUserToken(User $user, ?int $expiration = 3600): string {
        return JWT::getToken([
            'id' => $user->id,
            'hash' => md5((string) $user->date_modify->getTimestamp()),
            'exp' => time() + $expiration,
        ]);
    }

    public static function checkUserToken(User $user, string $token): bool {
        try {
            $payload = JWT::getPayload($token);
            return $payload->get('hash') === md5((string) $user->date_modify->getTimestamp());
        } catch (\Exception) {
            return false;
        }
    }
}
```

## Сервис для внешнего REST API (AbstractRestService)

Полный пример с retry, прокси, multipart: [examples/app-service/AbstractRestService.php](../examples/app-service/AbstractRestService.php)

Ключевые паттерны:
- `HttpClientBuilder::build()` — базовый клиент
- `HttpClientBuilder()->usingPool(new UnlimitedConnectionPool(new DefaultConnectionFactory($connector)))->build()` — с прокси
- `Client\Request` + `setInactivityTimeout/setTransferTimeout/setTlsHandshakeTimeout/setTcpConnectTimeout`
- `$response->getBody()->buffer()` — читать тело ответа (ОБЯЗАТЕЛЬНО, иначе утечка соединений)
- Retry через рекурсию + `Amp\delay(2 ** ($attempt - 1))` — экспоненциальный backoff

```php
abstract class AbstractRestService implements ServiceInterface {
    protected HttpClient $httpClient;

    public function __construct(?string $proxyAddress = null) {
        $proxyAddress = $proxyAddress ?? getEnv('HTTP_PROXY_ADDRESS');
        if ($proxyAddress) {
            $connector = new Http1TunnelConnector($proxyAddress, []);
            $this->httpClient = (new HttpClientBuilder())
                ->usingPool(new Client\Connection\UnlimitedConnectionPool(
                    new Client\Connection\DefaultConnectionFactory($connector)
                ))
                ->build();
        } else {
            $this->httpClient = (new HttpClientBuilder())->build();
        }
    }

    protected function request(string $url, string $method = 'GET', array $params = []): mixed {
        $request = new Client\Request($url, $method);
        $request->setInactivityTimeout(60);
        $request->setTransferTimeout(60);
        if ($method === 'GET') {
            $request->setQueryParameters($params);
        } else {
            $request->setHeader('Content-Type', 'application/json');
            $request->setBody(json_encode($params, JSON_THROW_ON_ERROR));
        }
        $body = $this->httpClient->request($request)->getBody()->buffer();
        return json_decode($body) ?? $body;
    }

    // Отправка файла через multipart:
    protected function requestWithFile(string $url, string $filePath, array $fields = []): mixed {
        $request = new Client\Request($url, 'POST');
        $form = new Client\Form();
        $form->addFile('file', $filePath);
        foreach ($fields as $k => $v) $form->addField($k, (string) $v);
        $request->setBody($form);
        $body = $this->httpClient->request($request)->getBody()->buffer();
        return json_decode($body) ?? $body;
    }
}
```

### Google reCAPTCHA

Смотри: [examples/app-service/GoogleRecaptchaService.php](../examples/app-service/GoogleRecaptchaService.php)

```php
$captcha = new GoogleRecaptchaService(); // берёт GOOGLE_RECAPTCHA_SECRET_KEY из ENV
$ok = $captcha->check($token, $remoteIp); // bool
```

### Отправка файлов на внешний API

Смотри: [examples/app-service/FileUploadService.php](../examples/app-service/FileUploadService.php)

```php
$service = FileUploadService::getInstance();
$path = $service->saveFile($fileName, $content); // сохранить локально через Amp\File
$result = $service->upload($apiUrl, $path, ['purpose' => 'training'], $token);
```

## Сервис с WebSocket стримингом

```php
abstract class AbstractStreamService implements ServiceInterface {
    private bool $connected = false;
    private \Closure $onMessage;

    public function connect(string $url): void {
        EventLoop::queue(function () use ($url) {
            while (true) {
                try {
                    $this->connected = true;
                    $connector = new Rfc6455Connector(new HttpClientBuilder());
                    $connection = $connector->connect($url)->getConnection();

                    // Heartbeat каждые 15 секунд
                    $heartbeat = EventLoop::repeat(15, fn() => $connection->ping());

                    while ($message = $connection->receive()) {
                        $data = json_decode($message->read(), false, 512, JSON_THROW_ON_ERROR);
                        ($this->onMessage)($data);
                    }
                } catch (\Throwable $e) {
                    App::getLogger()?->error('WS disconnected: ' . $e->getMessage());
                } finally {
                    EventLoop::cancel($heartbeat);
                    $this->connected = false;
                }
                Amp\delay(5.0); // Переподключение через 5 секунд
            }
        });
    }

    public function onMessage(\Closure $handler): self {
        $this->onMessage = $handler;
        return $this;
    }
}
```

## Сервис с EventLoop::repeat (периодические задачи)

```php
final class OperationsService implements ServiceInterface {
    private static OperationsService $_instance;
    private MainStorage $storage;

    private function __construct() {
        $this->storage = MainStorage::getInstance();
        // Обновлять портфель каждые 60 секунд
        EventLoop::repeat(60, fn() => $this->loadPortfolio());
        // Первая загрузка — сразу
        EventLoop::queue(fn() => $this->loadPortfolio());
    }

    private function loadPortfolio(): void {
        $portfolio = $this->restService->getPortfolio();
        $this->storage->set('portfolio', PortfolioFactory::create($portfolio));
    }
}
```

## Telegram уведомления

```php
final class TelegramService implements ServiceInterface {
    protected HttpClient $httpClient;
    private string $baseURL;

    public function __construct() {
        $this->httpClient = HttpClientBuilder::buildDefault();
        $this->baseURL = 'https://api.telegram.org/bot' . getEnv('TELEGRAM_BOT_TOKEN') . '/';
    }

    public function sendMessage(array $data): object|bool {
        $request = new Request($this->baseURL . 'sendMessage', 'POST');
        $request->setHeader('Content-Type', 'application/json');
        $request->setBody(json_encode(array_filter($data), JSON_THROW_ON_ERROR));

        try {
            $response = $this->httpClient->request($request);
            return json_decode($response->getBody()->buffer(), false, 512, JSON_THROW_ON_ERROR);
        } catch (\Throwable $e) {
            App::getLogger()?->error('Telegram error: ' . $e->getMessage());
            return false;
        }
    }

    public function deleteMessage(string $chatId, string $messageId): object|bool {
        return $this->sendMessage([
            'chat_id' => $chatId,
            'message_id' => $messageId,
        ]); // нет, нужен отдельный endpoint
    }
}
```
