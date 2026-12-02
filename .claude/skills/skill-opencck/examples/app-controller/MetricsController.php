<?php
declare(strict_types=1);

namespace OpenCCK\App\Controller;

use Amp\Http\Server\Request;
use OpenCCK\Infrastructure\Storage\MainStorage;

use function OpenCCK\getEnv;

/**
 * Контроллер Prometheus-метрик.
 *
 * Паттерны:
 * - Нестандартный content-type (text/plain; version=0.0.4)
 * - Прямой доступ к Storage
 * - Форматирование Prometheus text exposition format
 */
final class MetricsController extends AbstractController {
    private MainStorage $storage;
    private string $prefix;

    public function __construct(Request $request, array $headers = []) {
        parent::__construct($request, $headers);
        $this->storage = MainStorage::getInstance();
        $this->prefix  = rtrim(getEnv('SYS_METRICS_PREFIX') ?? 'app', '_') . '_';
        $this->setHeaders(['content-type' => 'text/plain; version=0.0.4; charset=utf-8']);
    }

    public function getBody(): string {
        $lines = [];

        $portfolio = $this->storage->get('portfolio');
        if ($portfolio !== null && isset($portfolio->totalAmountShares)) {
            $lines[] = $this->gauge(
                $this->prefix . 'portfolio_shares',
                'Total portfolio shares value',
                (float) $portfolio->totalAmountShares
            );
        }

        $prices = $this->storage->get('prices') ?? [];
        foreach ($prices as $ticker => $price) {
            $lines[] = sprintf(
                '%sprice{ticker="%s"} %s',
                $this->prefix,
                addslashes((string) $ticker),
                (float) $price
            );
        }

        return implode("\n", $lines) . "\n";
    }

    private function gauge(string $name, string $help, float $value, array $labels = []): string {
        $labelStr = '';
        if ($labels) {
            $pairs = array_map(
                fn(string $k, string $v) => sprintf('%s="%s"', $k, addslashes($v)),
                array_keys($labels),
                array_values($labels)
            );
            $labelStr = '{' . implode(',', $pairs) . '}';
        }
        return sprintf(
            "# HELP %s %s\n# TYPE %s gauge\n%s%s %s",
            $name, $help, $name, $name, $labelStr, $value
        );
    }
}
