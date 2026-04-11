<?php

namespace App\Services\NotificationQueue\Job;

use App\Services\NotificationQueue\ManagesNotificationQueue;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class ProcessNotificationQueueJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;
    use ManagesNotificationQueue;

    public $timeout = 300;
    public $tries = 3;

    protected int $batchSize;
    protected $jobUniqueId;

    public function __construct(int $batchSize = 50)
    {
        $this->batchSize = $batchSize;
        $this->jobUniqueId = uniqid();
    }

    public function handle(): void
    {
        Log::channel('notification_queue')->info('🚀 Starting notification queue processing Job', [
            'batch_size' => $this->batchSize,
            'job_id' => $this->jobUniqueId
        ]);

        $stats = $this->processNotificationQueue($this->batchSize);

        Log::channel('notification_queue')->info('✅ Notification queue processing Job completed', [
            'job_id' => $this->jobUniqueId,
            'stats' => $stats
        ]);
    }

    public function failed(\Throwable $exception): void
    {
        Log::channel('notification_queue')->error('❌ Notification queue processing Job failed completely', [
            'job_id' => $this->jobUniqueId,
            'batch_size' => $this->batchSize,
            'error_message' => $exception->getMessage(),
            'error_file' => $exception->getFile(),
            'error_line' => $exception->getLine(),
            'stack_trace' => $exception->getTraceAsString()
        ]);
    }
}
