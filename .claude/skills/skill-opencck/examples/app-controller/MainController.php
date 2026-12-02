<?php
declare(strict_types=1);

namespace OpenCCK\App\Controller;

use Amp\Http\Server\Request;

/**
 * Главный контроллер — health-check / корневой эндпоинт.
 *
 * Паттерны:
 * - extends AbstractController
 * - getBody() возвращает JSON-строку
 * - Конструктор принимает Request и опциональный массив headers
 */
final class MainController extends AbstractController {
    public function __construct(Request $request, array $headers = []) {
        parent::__construct($request, $headers);
    }

    public function getBody(): string {
        return json_encode([
            'status'    => 'ok',
            'timestamp' => time(),
            'version'   => '1.0.0',
        ], JSON_THROW_ON_ERROR | JSON_UNESCAPED_UNICODE);
    }
}
