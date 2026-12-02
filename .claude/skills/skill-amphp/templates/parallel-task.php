<?php declare(strict_types=1);

/**
 * AMPHP v3 Worker Task template.
 *
 * Copy and adapt this class for any CPU-bound or blocking work that should
 * run in a separate worker process to avoid blocking the event loop.
 *
 * Rules:
 *   - Constructor arguments must be PHP-serializable (no closures, no resources)
 *   - Return value must be PHP-serializable
 *   - The class must be Composer-autoloadable (no anonymous classes)
 *   - Blocking I/O and CPU-heavy code are SAFE here — they run in a separate process
 *
 * Package required:
 *   composer require amphp/parallel
 */

use Amp\Cancellation;
use Amp\Parallel\Worker\Task;
use Amp\Sync\Channel;

/**
 * Example task: process a data chunk in isolation.
 *
 * Replace with your own logic. The return type can be anything serializable.
 */
final class ProcessDataTask implements Task
{
    /**
     * @param array<mixed> $data  Input data to process (must be serializable)
     * @param int          $chunkId  Identifier for progress tracking
     */
    public function __construct(
        private readonly array $data,
        private readonly int   $chunkId = 0,
    ) {}

    /**
     * Runs in a worker process.
     *
     * @param Channel      $channel      Bidirectional IPC channel with the parent process.
     *                                   Use $channel->send() to push progress/intermediate data.
     *                                   Use $channel->receive() to receive commands from parent.
     * @param Cancellation $cancellation Token to check for cancellation requests.
     *
     * @return array<mixed> Processed results (must be serializable).
     */
    public function run(Channel $channel, Cancellation $cancellation): array
    {
        $results = [];
        $total   = count($this->data);

        foreach ($this->data as $index => $item) {
            // Check for cancellation before each unit of work
            $cancellation->throwIfRequested();

            // --- Your CPU-bound or blocking work here ---
            $results[] = $this->processItem($item);
            // --------------------------------------------

            // Send progress update to parent (optional)
            $channel->send([
                'chunk'   => $this->chunkId,
                'step'    => $index + 1,
                'total'   => $total,
                'percent' => (int) round(($index + 1) / $total * 100),
            ]);
        }

        return $results;
    }

    /**
     * Your actual processing logic here.
     * Safe to use blocking functions (PDO, file_get_contents, etc.) inside worker tasks.
     */
    private function processItem(mixed $item): mixed
    {
        // Example: compute a hash
        return hash('sha256', serialize($item));
    }
}

// ── Usage (parent process) ────────────────────────────────────────────────────

// Single task:
// $result = \Amp\Parallel\Worker\submit(new ProcessDataTask($data))->await();

// Fan-out with progress tracking:
// use Amp\Sync\ChannelException;
// use function Amp\async;
// use function Amp\Future\await;
// use function Amp\Parallel\Worker\workerPool;
//
// $pool = workerPool();
// $executions = array_map(
//     fn(int $i) => $pool->submit(new ProcessDataTask($chunks[$i], $i)),
//     array_keys($chunks),
// );
//
// $progressFibers = [];
// foreach ($executions as $id => $execution) {
//     $channel = $execution->getChannel();
//     $progressFibers[$id] = async(function () use ($channel): void {
//         try {
//             while (true) {
//                 $update = $channel->receive(); // throws ChannelException when done
//                 echo "Chunk {$update['chunk']}: {$update['percent']}%\n";
//             }
//         } catch (ChannelException) { /* task finished */ }
//     });
// }
//
// $futures = array_map(fn($e) => $e->getFuture(), $executions);
// $results = await($futures);   // indexed by chunk id
// await($progressFibers);        // drain all progress receivers
