<?php
declare(strict_types=1);

namespace OpenCCK\App\Service;

use Amp\ByteStream\BufferException;
use Amp\ByteStream\StreamException;
use Amp\File;
use Amp\Http\Client;
use Amp\Http\Client\HttpClientBuilder;
use Amp\Http\Client\HttpException;
use Monolog\Logger;
use OpenCCK\Infrastructure\API\App;
use function OpenCCK\getEnv;

/**
 * Сервис приёма и отправки файлов.
 *
 * Паттерны:
 * - Singleton
 * - Amp\File\write() — неблокирующая запись файла
 * - Client\Form::addFile() — multipart/form-data upload на внешний API
 * - Bearer token авторизация через setHeader()
 * - ENV: UPLOAD_DIR — директория для хранения файлов
 */
final class FileUploadService implements ServiceInterface {
    private static self $_instance;
    private Client\HttpClient $httpClient;
    private string $storageDir;
    private ?Logger $logger;

    private function __construct() {
        $this->httpClient = (new HttpClientBuilder())->build();
        $this->storageDir = rtrim(getEnv('UPLOAD_DIR') ?? (PATH_ROOT . '/storage/uploads'), '/');
        $this->logger = App::getLogger();
    }

    public static function getInstance(): self {
        return self::$_instance ??= new self();
    }

    /**
     * Сохранить бинарный контент в файл на диске (неблокирующая запись).
     *
     * @return string Абсолютный путь к сохранённому файлу
     * @throws \Throwable
     */
    public function saveFile(string $fileName, string $content): string {
        if (!File\isDirectory($this->storageDir)) {
            File\createDirectoryRecursively($this->storageDir, 0755);
        }

        $safeName = preg_replace('/[^a-zA-Z0-9._-]/', '_', $fileName);
        $path = $this->storageDir . '/' . uniqid('', true) . '_' . $safeName;

        File\write($path, $content);

        $this->logger?->info('File saved', ['path' => $path, 'size' => strlen($content)]);
        return $path;
    }

    /**
     * Отправить локальный файл на внешний API через multipart/form-data.
     *
     * @param string               $url           URL внешнего API
     * @param string               $filePath      Локальный путь к файлу
     * @param array<string,string> $fields        Дополнительные поля формы
     * @param string               $bearerToken   Bearer-токен для авторизации
     * @param string               $fileFieldName Имя поля файла в форме
     * @return object JSON-ответ от сервера
     * @throws BufferException
     * @throws HttpException
     * @throws StreamException
     * @throws \Exception если сервер вернул ошибку
     */
    public function upload(
        string $url,
        string $filePath,
        array  $fields = [],
        string $bearerToken = '',
        string $fileFieldName = 'file',
    ): object {
        $request = new Client\Request($url, 'POST');
        $request->setInactivityTimeout(120);
        $request->setTransferTimeout(300); // крупные файлы могут передаваться долго
        $request->setTlsHandshakeTimeout(30);
        $request->setTcpConnectTimeout(30);

        if ($bearerToken !== '') {
            $request->setHeader('Authorization', 'Bearer ' . $bearerToken);
        }

        $form = new Client\Form();
        $form->addFile($fileFieldName, $filePath);
        foreach ($fields as $key => $value) {
            $form->addField($key, $value);
        }
        $request->setBody($form);

        $response = $this->httpClient->request($request);
        $body = $response->getBody()->buffer();
        $data = json_decode($body);

        if ($data === null) {
            throw new \Exception('Invalid upload response: ' . $body, 502);
        }
        if (isset($data->error)) {
            throw new \Exception($data->error->message ?? 'Upload failed', 500);
        }

        $this->logger?->info('File uploaded', ['url' => $url, 'file' => basename($filePath)]);
        return $data;
    }
}

// Использование в контроллере (getUploadHandler парсит форму):
// $form = Form::fromRequest($request);                    // парсинг multipart
// $file = $form->getFile('file');
// $path = FileUploadService::getInstance()->saveFile($file->getName(), $file->getContents());
//
// Отправка на внешний API (аналогично OpenAI uploadFile):
// $result = FileUploadService::getInstance()->upload(
//     url:         'https://api.example.com/v1/files',
//     filePath:    $path,
//     fields:      ['purpose' => 'training'],
//     bearerToken: getEnv('API_TOKEN') ?? '',
// );
// // $result->id — ID файла на сервере
