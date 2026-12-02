<?php
declare(strict_types=1);

namespace OpenCCK\Infrastructure\Task;

use Amp\Cancellation;
use Amp\Parallel\Worker\Task;
use Amp\Sync\Channel;

/**
 * Async задача отправки email через PHPMailer.
 *
 * Паттерны:
 * - implements Amp\Parallel\Worker\Task
 * - Выполняется в отдельном worker-процессе
 * - Не блокирует основной Event Loop
 * - Запуск: workerPool()->submit(new MailTask(...))->await()
 */
final class MailTask implements Task {
    public function __construct(
        private string $to,
        private string $subject,
        private string $body,
        private bool $isHtml = true,
        private string $from = '',
        private string $fromName = 'OpenCCK App',
    ) {}

    public function run(Channel $channel, Cancellation $cancellation): mixed {
        $mail = new \PHPMailer\PHPMailer\PHPMailer(true);

        try {
            $mail->isSMTP();
            $mail->Host = getenv('SMTP_HOST') ?: 'smtp.gmail.com';
            $mail->SMTPAuth = true;
            $mail->Username = getenv('SMTP_USER') ?: '';
            $mail->Password = getenv('SMTP_PASS') ?: '';
            $mail->SMTPSecure = \PHPMailer\PHPMailer\PHPMailer::ENCRYPTION_STARTTLS;
            $mail->Port = (int) (getenv('SMTP_PORT') ?: 587);
            $mail->CharSet = 'UTF-8';

            $from = $this->from ?: getenv('SMTP_USER') ?: '';
            $mail->setFrom($from, $this->fromName);
            $mail->addAddress($this->to);

            if ($this->isHtml) {
                $mail->isHTML(true);
                $mail->Body = $this->body;
                $mail->AltBody = strip_tags($this->body);
            } else {
                $mail->Body = $this->body;
            }
            $mail->Subject = $this->subject;

            $mail->send();
            return ['success' => true, 'to' => $this->to];
        } catch (\Throwable $e) {
            return ['success' => false, 'error' => $e->getMessage(), 'to' => $this->to];
        }
    }
}

// Использование:
// $result = workerPool()->submit(new MailTask('user@example.com', 'Subject', '<h1>Body</h1>'))->await();
// Или fire-and-forget:
// workerPool()->submit(new MailTask(...)); // без await
