<?php
declare(strict_types=1);

namespace OpenCCK\App\Service;

use Amp\ByteStream\BufferException;
use Amp\ByteStream\StreamException;
use Amp\Http\Client;
use Amp\Http\Client\HttpClientBuilder;
use Amp\Http\Client\HttpException;
use Monolog\Logger;
use OpenCCK\Infrastructure\API\App;
use function OpenCCK\getEnv;

/**
 * Google reCAPTCHA v2/v3 верификация токена.
 *
 * Паттерны:
 * - implements ServiceInterface (не Singleton — можно передать разные ключи)
 * - HttpClientBuilder::build() — простой клиент без пула (одиночные запросы)
 * - Client\Form — multipart/form-data (ожидает Google API)
 * - Секрет берётся из ENV: GOOGLE_RECAPTCHA_SECRET_KEY
 */
final class GoogleRecaptchaService implements ServiceInterface {
    private const VERIFY_URL = 'https://www.google.com/recaptcha/api/siteverify';

    private Client\HttpClient $httpClient;
    private string $secret;
    private ?Logger $logger;

    public function __construct(?string $secret = null) {
        $this->secret = $secret ?? (getEnv('GOOGLE_RECAPTCHA_SECRET_KEY') ?? '');
        $this->httpClient = (new HttpClientBuilder())->build();
        $this->logger = App::getLogger();
    }

    /**
     * Проверить captcha-токен от клиента.
     *
     * @param string      $token    Токен из g-recaptcha-response
     * @param string|null $remoteIp IP клиента (опционально, улучшает точность)
     * @return bool true если токен прошёл проверку
     * @throws BufferException
     * @throws HttpException
     * @throws StreamException
     */
    public function check(string $token, ?string $remoteIp = null): bool {
        $request = new Client\Request(self::VERIFY_URL, 'POST');
        $request->setInactivityTimeout(30);
        $request->setTransferTimeout(30);
        $request->setTlsHandshakeTimeout(30);
        $request->setTcpConnectTimeout(30);

        $form = new Client\Form();
        $form->addField('secret', $this->secret);
        $form->addField('response', $token);
        if ($remoteIp !== null) {
            $form->addField('remoteip', $remoteIp);
        }
        $request->setBody($form);

        $response = $this->httpClient->request($request);
        $body = $response->getBody()->buffer();
        $data = json_decode($body);

        if ($data === null) {
            $this->logger?->error('Invalid reCAPTCHA response', ['body' => $body]);
            return false;
        }

        $this->logger?->debug('reCAPTCHA check', [
            'success'      => $data->success,
            'error-codes'  => $data->{'error-codes'} ?? [],
        ]);

        return (bool) $data->success;
    }
}

// Использование в контроллере:
// $captcha = new GoogleRecaptchaService();
// if (!$captcha->check($input->get('captcha_token', Filter::STR), $request->getClient()->getRemoteAddress()->toString())) {
//     throw new \Exception('Captcha verification failed', 403);
// }
