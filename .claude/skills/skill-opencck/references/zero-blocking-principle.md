# Zero-blocking принцип

## Суть

В OpenCCK **запрещены** любые блокирующие вызовы в основном event loop. Revolt Event Loop — однопоточный: одна блокирующая операция останавливает ВСЕ обработчики.

## Запрещённые функции

| Блокирующая | Async-замена |
|-------------|-------------|
| `sleep()` | `Amp\delay($seconds)` |
| `file_get_contents()` | `Amp\File\read()` |
| `file_put_contents()` | `Amp\File\write()` |
| `fopen/fread/fwrite` | `Amp\File\openFile()` |
| `curl_exec()` | `Amp\Http\Client\HttpClient` |
| `PDO::query()` | `Amp\Mysql\MysqlConnectionPool` или drift-dbal |
| `mysqli_*` | `Amp\Mysql\*` |
| `Redis::get()` | `Amp\Redis\RedisClient` |
| `stream_socket_*` | `Amp\Socket\*` |
| `dns_get_record()` | `Amp\Dns\resolve()` |
| `proc_open()` | `Amp\Process\Process` |

## Правильные паттерны

### Отложенное выполнение

```php
use Revolt\EventLoop;

// Вместо sleep():
Amp\delay(5); // Неблокирующая пауза 5 секунд

// Вместо cron/setInterval:
EventLoop::repeat(60, function () {
    MainStorage::getInstance()->save();
});

// Однократное отложенное:
EventLoop::delay(10, function () {
    App::getLogger()?->info('Delayed task executed');
});

// Поставить в очередь (выполнится в следующем тике):
EventLoop::queue(function () {
    // ...
});
```

### Параллельные операции

```php
use function Amp\async;
use function Amp\Future\await;

// Запустить несколько IO-операций параллельно
[$users, $orders, $stats] = await([
    async(fn() => UserService::getInstance()->getAll()),
    async(fn() => OrderService::getInstance()->getRecent()),
    async(fn() => StatsService::getInstance()->calculate()),
]);
```

### CPU-bound задачи → Worker

Тяжёлые вычисления выносятся в отдельный процесс через `amphp/parallel`:

```php
use function Amp\Parallel\Worker\workerPool;

// Выполняется в отдельном worker-процессе, не блокирует event loop
$result = workerPool()->submit(new HeavyComputationTask($data))->await();
```

### Таймауты

```php
use Amp\TimeoutCancellation;

$response = $httpClient->request($request, new TimeoutCancellation(5));
```

## Проверка

Если видишь в коде любую функцию из левой колонки таблицы — это баг. Единственное исключение: код внутри `Task::run()` (worker-процесс), где event loop отдельный.
