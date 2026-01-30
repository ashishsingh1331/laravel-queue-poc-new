<?php

namespace App\Jobs;

use App\Models\PocTask;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use RuntimeException;
use Throwable;

class ProcessPocTask implements ShouldQueue
{
    use Queueable;

    public int $tries = 3;

    public int $timeout = 30;

    /**
     * Create a new job instance.
     */
    public function __construct(public int $pocTaskId)
    {
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        $task = PocTask::findOrFail($this->pocTaskId);
        $payload = $task->payload ?? [];

        $task->update(['status' => 'processing']);
        $task->increment('attempts');

        $sleepFor = (int) ($payload['sleep'] ?? 2);
        if ($sleepFor > 0) {
            sleep($sleepFor);
        }

        if (!empty($payload['fail'])) {
            throw new RuntimeException('Intentional failure for queue POC.');
        }

        $task->update([
            'status' => 'completed',
            'processed_at' => now(),
        ]);
    }

    public function failed(Throwable $exception): void
    {
        $task = PocTask::find($this->pocTaskId);

        if ($task) {
            $task->update([
                'status' => 'failed',
                'processed_at' => now(),
            ]);
        }
    }
}
