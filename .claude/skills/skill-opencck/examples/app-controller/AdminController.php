<?php
declare(strict_types=1);

namespace OpenCCK\App\Controller;

use Amp\Http\HttpStatus;
use Amp\Http\Server\Request;
use Amp\Http\Server\Session\Session;
use OpenCCK\App\Service\UserService;
use OpenCCK\Domain\Entity\User;
use OpenCCK\Infrastructure\API\Input;
use OpenCCK\Infrastructure\API\Input\Filter;
use OpenCCK\Infrastructure\Mapper\MapperInterface;

/**
 * Базовый административный контроллер с проверкой сессии и роли.
 *
 * Паттерны:
 * - Проверка авторизации в конструкторе через Session
 * - Проверка роли пользователя (admin, superadmin)
 * - Наследуется конкретными Admin-контроллерами
 * - CRUD методы: read, get, create, update, delete
 *
 * Пример URL: POST /api/admin/orders → Admin\OrderController
 * Mapper: JsonRPCMapper — method/params из JSON body
 */
class AdminController extends AbstractController {
    protected ?User $user = null;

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

        // 1. Проверить авторизацию через сессию
        $userId = $this->session->get('user_id');
        if (!$userId) {
            throw new \Exception('Unauthorized', HttpStatus::UNAUTHORIZED);
        }

        // 2. Загрузить пользователя
        $this->user = UserService::getInstance()->getById((int) $userId);
        if (!$this->user) {
            throw new \Exception('User not found', HttpStatus::UNAUTHORIZED);
        }

        // 3. Проверить роль
        $allowedRoles = ['admin', 'superadmin'];
        if (!in_array($this->user->getRole(), $allowedRoles, true)) {
            throw new \Exception('Forbidden', HttpStatus::FORBIDDEN);
        }
    }

    // CRUD по умолчанию — переопределять в наследниках

    public function read(Input $params): array {
        throw new \Exception('Method not implemented', HttpStatus::METHOD_NOT_ALLOWED);
    }

    public function get(Input $params): ?object {
        throw new \Exception('Method not implemented', HttpStatus::METHOD_NOT_ALLOWED);
    }

    public function create(Input $params): array|object {
        throw new \Exception('Method not implemented', HttpStatus::METHOD_NOT_ALLOWED);
    }

    public function update(Input $params): array|object {
        throw new \Exception('Method not implemented', HttpStatus::METHOD_NOT_ALLOWED);
    }

    public function delete(Input $params): ?int {
        throw new \Exception('Method not implemented', HttpStatus::METHOD_NOT_ALLOWED);
    }
}

// Пример конкретного Admin-контроллера:
//
// namespace OpenCCK\App\Controller\Admin;
//
// final class OrderController extends AdminController {
//     public function read(Input $params): array {
//         $page = $params->get('page', 1, Filter::INT);
//         $limit = $params->get('limit', 20, Filter::INT);
//         return OrderService::getInstance()->getList($page, $limit);
//     }
//
//     public function get(Input $params): ?object {
//         $id = $params->get('id', 0, Filter::INT);
//         return OrderService::getInstance()->getById($id)?->toObject();
//     }
//
//     public function create(Input $params): object {
//         return OrderService::getInstance()->create([
//             'title' => $params->get('title', '', Filter::STR),
//             'amount' => $params->get('amount', 0, Filter::FLOAT),
//         ])->toObject();
//     }
//
//     public function delete(Input $params): ?int {
//         $id = $params->get('id', 0, Filter::INT);
//         return OrderService::getInstance()->delete($id);
//     }
// }
