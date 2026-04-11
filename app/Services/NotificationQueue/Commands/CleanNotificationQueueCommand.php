<?php

namespace App\Services\NotificationQueue\Commands;

use App\Services\NotificationQueue\ManagesNotificationQueue;
use Illuminate\Console\Command;

class CleanNotificationQueueCommand extends Command
{
    use ManagesNotificationQueue;

    protected $signature = 'notification:clean {--days=15 : Notifications older than this number of days}';
    protected $description = 'Clean up old sent notifications';

    public function handle(): int
    {
        $days = (int) $this->option('days');

        $deletedCount = $this->cleanOldSentNotifications($days);

        $this->info("✅ {$deletedCount} records deleted.");

        return 0;
    }
}
