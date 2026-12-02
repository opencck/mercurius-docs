# Tasks (amphp/parallel) в OpenCCK

## TaskInterface

```php
use Amp\Parallel\Worker\Task;
use Amp\Cancellation;
use Amp\Sync\Channel;

interface TaskInterface extends Task {
    public function run(Channel $channel, Cancellation $cancellation): mixed;
}
```

## MailTask — отправка email в отдельном процессе

```php
<?php
declare(strict_types=1);

namespace OpenCCK\Infrastructure\Task;

use Amp\Cancellation;
use Amp\Parallel\Worker\Task;
use Amp\Sync\Channel;

class MailTask implements Task {
    public function __construct(
        private string $to,
        private string $subject,
        private string $body,
        private string $from = '',
        private string $fromName = '',
    ) {}

    public function run(Channel $channel, Cancellation $cancellation): mixed {
        $mail = new \PHPMailer\PHPMailer\PHPMailer(true);

        try {
            // SMTP configuration
            $mail->isSMTP();
            $mail->Host = getenv('SMTP_HOST') ?: 'smtp.gmail.com';
            $mail->SMTPAuth = true;
            $mail->Username = getenv('SMTP_USER') ?: '';
            $mail->Password = getenv('SMTP_PASS') ?: '';
            $mail->SMTPSecure = \PHPMailer\PHPMailer\PHPMailer::ENCRYPTION_STARTTLS;
            $mail->Port = (int) (getenv('SMTP_PORT') ?: 587);
            $mail->CharSet = 'UTF-8';

            $mail->setFrom(
                $this->from ?: getenv('SMTP_USER') ?: '',
                $this->fromName ?: 'OpenCCK App'
            );
            $mail->addAddress($this->to);

            $mail->isHTML(true);
            $mail->Subject = $this->subject;
            $mail->Body = $this->body;

            $mail->send();
            return true;
        } catch (\Throwable $e) {
            return false;
        }
    }
}
```

## ShellTask — выполнение shell-команды

```php
class ShellTask implements Task {
    public function __construct(private string $command) {}

    public function run(Channel $channel, Cancellation $cancellation): mixed {
        return shell_exec($this->command);
    }
}
```

## MigrationsTask — DB миграции

```php
class MigrationsTask implements Task {
    public function run(Channel $channel, Cancellation $cancellation): mixed {
        // Выполнить SQL миграции
        $db = DB::getInstance();
        $migrations = glob(__DIR__ . '/../../migrations/*.sql');
        foreach ($migrations as $migration) {
            $sql = file_get_contents($migration);
            $db->execute($sql);
        }
        return true;
    }
}
```

## Запуск Task через Worker Pool

```php
use Amp\Parallel\Worker\DefaultWorkerPool;
use Amp\Parallel\Worker\WorkerPool;
use function Amp\Parallel\Worker\workerPool;

// Глобальный пул воркеров (рекомендуется)
$pool = workerPool();
$future = $pool->submit(new MailTask(
    to: 'user@example.com',
    subject: 'Welcome!',
    body: '<h1>Hello!</h1>'
));

// Async ожидание результата
$result = $future->await();

// Или без ожидания (fire-and-forget)
$pool->submit(new MailTask(...)); // не await — фоновая задача
```

## Создание нового Worker (createWorker)

```php
use function Amp\Parallel\Worker\createWorker;

// Отдельный воркер для тяжёлых задач
$worker = createWorker();
$future = $worker->submit(new GeoipTask($ips));
$result = $future->await();
$worker->shutdown();
```

## Fan-out: параллельные задачи

```php
// Отправить несколько email параллельно
$pool = workerPool();
$futures = [];
foreach ($recipients as $email) {
    $futures[] = $pool->submit(new MailTask(
        to: $email,
        subject: 'Notification',
        body: $body
    ));
}

// Ожидать все
$results = Amp\Future\await($futures);
```

## Использование Amp\Process вместо Task (для shell)

Для коротких shell-команд `amphp/process` удобнее:

```php
use Amp\Process\Process;

// Async ping
$process = Process::start("ping -c 5 google.com");
$output = '';
while (($chunk = $process->getStdout()->read()) !== null) {
    $output .= $chunk;
}
await($process->join());

// Парсинг времени из вывода ping
preg_match_all('/time=(\d+\.?\d*)\s*ms/', $output, $matches);
$times = array_map('floatval', $matches[1]);
$avgTime = array_sum($times) / count($times);
```

## В Server.php — запуск миграций при старте

```php
public function start(): void {
    // Запустить миграции перед стартом сервера
    EventLoop::queue(function () {
        $result = workerPool()->submit(new MigrationsTask())->await();
        App::getLogger()?->info('Migrations complete: ' . ($result ? 'ok' : 'failed'));
    });

    // ... остальной код старта сервера
}
```
