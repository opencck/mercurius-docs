<?php
declare(strict_types=1);

namespace OpenCCK\App\Service;

use OpenCCK\Domain\Entity\User;
use OpenCCK\Domain\Repository\UserRepository;
use OpenCCK\Infrastructure\API\JWT;

/**
 * Сервис управления пользователями.
 *
 * Паттерны:
 * - Singleton (private constructor + static getInstance())
 * - Хранит текущего аутентифицированного пользователя сессии
 * - static-методы для JWT (не требуют instance)
 */
final class UserService implements ServiceInterface {
    private static self $_instance;
    private UserRepository $repository;
    private ?User $user = null;

    private function __construct() {
        $this->repository = new UserRepository();
    }

    public static function getInstance(): self {
        return self::$_instance ??= new self();
    }

    public function getUser(): ?User {
        return $this->user;
    }

    public function setUser(?User $user): void {
        $this->user = $user;
    }

    /**
     * @throws \Exception (404) если пользователь не найден
     * @throws \Exception (401) при неверном пароле
     */
    public function checkLogin(string $username, string $password): User {
        $user = $this->repository->getByUsername($username);
        if ($user === null) {
            throw new \Exception('User not found', 404);
        }
        if (!$user->checkPassword($password)) {
            throw new \Exception('Invalid password', 401);
        }
        return $user;
    }

    /**
     * @throws \Exception (409) если username уже занят
     */
    public function register(string $username, string $password): User {
        if ($this->repository->getByUsername($username) !== null) {
            throw new \Exception('User already exists', 409);
        }
        $user = new User(username: $username);
        $user->setPassword($password);
        return $this->repository->save($user);
    }

    /**
     * @throws \Exception (404) если email не найден
     */
    public function reset(string $email): bool {
        $user = $this->repository->getByEmail($email);
        if ($user === null) {
            throw new \Exception('User not found', 404);
        }
        $token = self::getUserToken($user, expiration: 3600);
        // Отправить токен сброса пароля через NoticeService или MailTask
        return true;
    }

    /**
     * Создаёт JWT с hash от date_modify — токен инвалидируется при смене пароля.
     */
    public static function getUserToken(User $user, int $expiration = 3600): string {
        return JWT::getToken([
            'id'   => $user->id,
            'hash' => md5((string) $user->date_modify->getTimestamp()),
            'exp'  => time() + $expiration,
        ]);
    }

    /**
     * Проверяет JWT-токен пользователя.
     */
    public static function checkUserToken(User $user, string $token): bool {
        try {
            $payload = JWT::getPayload($token);
            return $payload->get('hash') === md5((string) $user->date_modify->getTimestamp());
        } catch (\Exception) {
            return false;
        }
    }
}
