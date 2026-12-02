# Prometheus Exporter в OpenCCK

Паттерн используется в проектах, которым нужно выгружать метрики в Prometheus.

## Формат Prometheus text/plain

```
# HELP metric_name Description of the metric
# TYPE metric_name gauge
metric_name{label1="value1",label2="value2"} 123.45
metric_name{label1="value3",label2="value4"} 678.90
```

## MetricsController — выгрузка метрик

```php
<?php
declare(strict_types=1);

namespace OpenCCK\App\Controller;

final class MetricsController extends AbstractController {
    public function __construct(Request $request, array $headers = []) {
        parent::__construct($request, $headers);
        $this->setHeaders(['content-type' => 'text/plain; version=0.0.4; charset=utf-8']);
    }

    public function getBody(): string {
        $storage = MainStorage::getInstance();
        $prefix = getEnv('SYS_METRICS_PREFIX') ?: 'app_';
        $output = [];

        // Простые gauge метрики
        $portfolio = $storage->get('portfolio');
        if ($portfolio) {
            $output[] = $this->gauge(
                $prefix . 'portfolio_total_shares',
                'Total amount in shares',
                $portfolio->totalAmountShares->get()
            );
        }

        // Метрики с labels
        $prices = $storage->get('prices') ?? [];
        foreach ($prices as $ticker => $price) {
            $output[] = $this->gauge(
                $prefix . 'price',
                'Current price',
                $price,
                ['ticker' => $ticker]
            );
        }

        // Метрики по проверяемым сайтам
        $sites = WebMonitorService::getInstance()->sites;
        $metrics = [];
        foreach ($sites as $site) {
            foreach ($site->checks as $check) {
                $metrics[$check->type][] = sprintf(
                    '%s_%s{name="%s",label="%s"} %s',
                    $prefix,
                    $check->type,
                    $site->name,
                    $check->name,
                    $check->value
                );
            }
        }
        foreach ($metrics as $type => $lines) {
            $output[] = "# HELP {$prefix}_{$type} {$type} check result";
            $output[] = "# TYPE {$prefix}_{$type} gauge";
            $output = array_merge($output, $lines);
        }

        return implode("\n", $output) . "\n";
    }

    private function gauge(string $name, string $help, float $value, array $labels = []): string {
        $labelStr = '';
        if ($labels) {
            $pairs = array_map(
                fn($k, $v) => "{$k}=\"{$v}\"",
                array_keys($labels),
                array_values($labels)
            );
            $labelStr = '{' . implode(',', $pairs) . '}';
        }
        return implode("\n", [
            "# HELP {$name} {$help}",
            "# TYPE {$name} gauge",
            "{$name}{$labelStr} {$value}",
        ]);
    }
}
```

## PrometheusMetricsService — получение метрик из Prometheus

```php
final class PrometheusMetricsService implements ServiceInterface {
    private static PrometheusMetricsService $_instance;
    private HttpClient $httpClient;
    private array $metricsConfig = [];
    private array $values = [];

    private function __construct() {
        $this->httpClient = HttpClientBuilder::buildDefault();
        $this->metricsConfig = json_decode(
            file_get_contents(__DIR__ . '/../../../metrics.json'),
            true,
            512,
            JSON_THROW_ON_ERROR
        );
        // Обновлять каждые 5 секунд
        EventLoop::repeat(5, fn() => $this->refresh());
        EventLoop::queue(fn() => $this->refresh());
    }

    private function refresh(): void {
        $prometheusUrl = getEnv('PROMETHEUS_HOST') ?: 'http://prometheus:9090';
        $user = getEnv('PROMETHEUS_USER') ?: '';
        $pass = getEnv('PROMETHEUS_PASSWORD') ?: '';

        foreach ($this->metricsConfig as $metricName => $query) {
            try {
                $url = $prometheusUrl . '/api/v1/query?query=' . urlencode($query);
                $request = new Request($url);
                if ($user) {
                    $request->setHeader('Authorization', 'Basic ' . base64_encode("$user:$pass"));
                }

                $response = $this->httpClient->request($request);
                $data = json_decode($response->getBody()->buffer(), false, 512, JSON_THROW_ON_ERROR);

                if ($data->status === 'success' && !empty($data->data->result)) {
                    $this->values[$metricName] = (float) $data->data->result[0]->value[1];
                }
            } catch (\Throwable $e) {
                App::getLogger()?->error("Prometheus query failed: $metricName: " . $e->getMessage());
            }
        }
    }

    public function getMetric(string $name): ?float {
        return $this->values[$name] ?? null;
    }
}
```

## metrics.json — конфигурация запросов

```json
{
    "sma_entry_SBER": "sma_entry{ticker=\"SBER\"}",
    "sma_cross_SBER": "sma_cross{ticker=\"SBER\"}",
    "portfolio_yield": "portfolio_expected_yield"
}
```

## docker-compose.yml — Prometheus + Grafana стек

```yaml
services:
  prometheus:
    image: prom/prometheus:latest
    volumes:
      - ./prometheus.yml:/etc/prometheus/prometheus.yml
    networks:
      - monitoring

  grafana:
    image: grafana/grafana:latest
    volumes:
      - grafana_data:/var/lib/grafana
      - ./grafana.json:/etc/grafana/provisioning/dashboards/dashboard.json
    networks:
      - monitoring
```

## prometheus.yml — scrape config

```yaml
scrape_configs:
  - job_name: 'myapp'
    scrape_interval: 15s
    static_configs:
      - targets: ['api:8080']
    basic_auth:
      username: admin
      password: secret
    metrics_path: /metrics
```

## SignalsController — приём алертов от Grafana

```php
final class SignalsController extends AbstractController {
    public function getBody(): string {
        $body = $this->request->getBody()->buffer();
        $data = json_decode($body, false, 512, JSON_THROW_ON_ERROR);

        $storage = MainStorage::getInstance();
        $dispatcher = App::getInstance()->getDispatcher();

        foreach ($data->alerts ?? [] as $alert) {
            $ticker = $alert->labels->ticker ?? '';
            $name = $alert->labels->name ?? '';
            $value = $alert->status === 'firing' ? 1.0 : 0.0;

            $storage->setSignal($ticker, $name, $value);
            $dispatcher->dispatch(new SignalEvent($ticker, $name, $value));
        }

        $this->setHeaders(['content-type' => 'application/json']);
        return json_encode(['status' => 'ok'], JSON_THROW_ON_ERROR);
    }
}
```
