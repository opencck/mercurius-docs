<?php
declare(strict_types=1);

namespace OpenCCK\App\Service;

use Amp\ByteStream\BufferException;
use Amp\ByteStream\StreamException;
use Amp\Http\Client;
use Amp\Http\Client\HttpClient;
use Amp\Http\Client\HttpClientBuilder;
use Amp\Http\Client\HttpException;
use Amp\Http\Tunnel\Http1TunnelConnector;
use Monolog\Logger;
use OpenCCK\Infrastructure\API\App;
use function Amp\delay;
use function OpenCCK\getEnv;

/**
 * Базовый HTTP REST сервис.
 *
 * Паттерны:
 * - implements ServiceInterface
 * - HttpClientBuilder + UnlimitedConnectionPool с поддержкой прокси из ENV
 * - Retry логика с экспоненциальным backoff (1s, 2s, 4s)
 * - Методы request() и requestWithFile() — базовые примитивы
 * - Наследники добавляют конкретные API-методы поверх этих примитивов
 */
abstract class AbstractRestService implements ServiceInterface {
    protected HttpClient $httpClient;
    protected ?Logger $logger;
    protected string $baseURL = '';

    /**
     * @throws \Throwable
     */
    public function __construct(?string $proxyAddress = null) {
        $proxyAddress = $proxyAddress ?? getEnv('HTTP_PROXY_ADDRESS');

        if ($proxyAddress) {
            $connector = new Http1TunnelConnector(
                $proxyAddress,
                getEnv('HTTP_PROXY_AUTH')
                    ? ['proxy-authorization' => 'Basic ' . base64_encode((string) getEnv('HTTP_PROXY_AUTH'))]
                    : []
            );
            $this->httpClient = (new HttpClientBuilder())
                ->usingPool(
                    new Client\Connection\UnlimitedConnectionPool(
                        new Client\Connection\DefaultConnectionFactory($connector)
                    )
                )
                ->build();
        } else {
            $this->httpClient = (new HttpClientBuilder())->build();
        }

        $this->logger = App::getLogger();
    }

    /**
     * Выполнить HTTP запрос с автоматическим retry.
     *
     * GET — параметры через query string, POST — JSON body.
     *
     * @throws BufferException
     * @throws HttpException
     * @throws StreamException
     */
    protected function request(
        string $url,
        string $method = 'GET',
        array  $params = [],
        array  $headers = [],
        int    $maxRetries = 3,
        int    $attempt = 1
    ): mixed {
        $this->logger?->notice("{$method} {$url}");

        $request = new Client\Request($url, $method);
        $request->setInactivityTimeout(60);
        $request->setTransferTimeout(60);
        $request->setTlsHandshakeTimeout(30);
        $request->setTcpConnectTimeout(30);

        foreach ($headers as $name => $value) {
            $request->setHeader($name, $value);
        }

        if ($method === 'GET') {
            $request->setQueryParameters($params);
        } else {
            $request->setHeader('Content-Type', 'application/json');
            $request->setBody(json_encode($params, JSON_THROW_ON_ERROR));
        }

        try {
            $response = $this->httpClient->request($request);
        } catch (\Throwable $e) {
            $this->logger?->error($e->getMessage(), ['attempt' => $attempt]);
            if ($attempt < $maxRetries) {
                delay(2 ** ($attempt - 1)); // 1s → 2s → 4s
                return $this->request($url, $method, $params, $headers, $maxRetries, $attempt + 1);
            }
            throw $e;
        }

        $body = $response->getBody()->buffer();
        $data = json_decode($body);
        return $data ?? $body;
    }

    /**
     * Отправить файл через multipart/form-data с дополнительными полями.
     *
     * @param array<string, string> $fields Дополнительные поля формы
     * @throws BufferException
     * @throws HttpException
     * @throws StreamException
     */
    protected function requestWithFile(
        string $url,
        string $filePath,
        array  $fields = [],
        array  $headers = [],
        string $fileFieldName = 'file',
        int    $maxRetries = 3,
        int    $attempt = 1
    ): mixed {
        $request = new Client\Request($url, 'POST');
        $request->setInactivityTimeout(120);
        $request->setTransferTimeout(300); // крупные файлы могут идти долго
        $request->setTlsHandshakeTimeout(30);
        $request->setTcpConnectTimeout(30);

        foreach ($headers as $name => $value) {
            $request->setHeader($name, $value);
        }

        $form = new Client\Form();
        $form->addFile($fileFieldName, $filePath);
        foreach ($fields as $key => $value) {
            $form->addField($key, (string) $value);
        }
        $request->setBody($form);

        try {
            $response = $this->httpClient->request($request);
        } catch (\Throwable $e) {
            $this->logger?->error($e->getMessage(), ['attempt' => $attempt]);
            if ($attempt < $maxRetries) {
                delay(2 ** ($attempt - 1));
                return $this->requestWithFile($url, $filePath, $fields, $headers, $fileFieldName, $maxRetries, $attempt + 1);
            }
            throw $e;
        }

        $body = $response->getBody()->buffer();
        $data = json_decode($body);
        return $data ?? $body;
    }
}
