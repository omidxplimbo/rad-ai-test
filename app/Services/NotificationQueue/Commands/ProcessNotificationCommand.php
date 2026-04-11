<?php

namespace App\Services\NotificationQueue\Commands;

use App\Services\NotificationQueue\Job\ProcessNotificationQueueJob;
use App\Services\NotificationQueue\ManagesNotificationQueue;
use Illuminate\Console\Command;

class ProcessNotificationCommand extends Command
{
    use ManagesNotificationQueue;

    protected $signature = 'notification:process
                            {--batch=50 : Number of notifications per batch}
                            ';

    protected $description = 'Process unsent notification queue';

    public function handle(): int
    {
        $this->info('━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━');
        $this->info('     Notification Queue Staring...');
        $this->info('━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━');
        $this->newLine();

        $batchSize = (int)$this->option('batch');
        ProcessNotificationQueueJob::dispatch($batchSize);

        return 0;
    }
}
