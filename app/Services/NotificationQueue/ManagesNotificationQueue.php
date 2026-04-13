<?php

namespace App\Services\NotificationQueue;

use App\Services\NotificationQueue\Model\NotificationQueue;
use App\Services\NotificationQueue\Src\Enum\NotificationQueueOrder;
use App\Services\NotificationQueue\Src\Enum\NotificationQueueType;
use Core\Packages\notification\Notifications;
use Fanap\Platform\Fanapium;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

trait ManagesNotificationQueue
{

    //----------------------------------------- Add Data To Database Functions-----------------------------------//

    public function addToNotificationQueue(array $payload, string $method, NotificationQueueType $type, NotificationQueueOrder $order = NotificationQueueOrder::ONE, int $maxRetryCount = null): NotificationQueue
    {

        $clientId = config('oauth.client_id');
        $businessId = config('oauth.business_id');
        $now = now('Asia/Tehran');
        $maxRetryCount = !empty($maxRetryCount) ? $maxRetryCount : config('notification.retry_limit');
        $currentUser = Fanapium::_()->getUserProfile();

        return NotificationQueue::create([
            'unique_id' => uniqid(),
            'notification_payload' => json_encode($payload, JSON_UNESCAPED_UNICODE),
            'retry_count' => 0,
            'is_sent' => false,
            'order' => $order,
            'type' => $type,
            'client_id' => $clientId,
            'business_id' => $businessId,
            'max_retry_count' => $maxRetryCount,
            'is_locked' => false,
            'has_error' => false,
            'parent_method' => $method,
            'created_at' => $now,
            'updated_at' => $now,
            'creator_user_sso_id' => !empty($currentUser->result->ssoId) ? $currentUser->result->ssoId : null,
            'updater_user_sso_id' => !empty($currentUser->result->ssoId) ? $currentUser->result->ssoId : null,
        ]);
    }

    public function addBulkToNotificationQueue(array $payloads, string $method, NotificationQueueType $type, NotificationQueueOrder $order = NotificationQueueOrder::ONE, int $maxRetryCount = null): int
    {
        $clientId = config('oauth.client_id');
        $businessId = config('oauth.business_id');
        $maxRetryCount = !empty($maxRetryCount) ? $maxRetryCount : config('notification.retry_limit');
        $currentUser = Fanapium::_()->getUserProfile();

        if (empty($payloads)) {
            return 0;
        }

        $data = [];
        $now = now('Asia/Tehran');

        foreach ($payloads as $payload) {
            $data[] = [
                'unique_id' => uniqid(),
                'notification_payload' => json_encode($payload, JSON_UNESCAPED_UNICODE),
                'retry_count' => 0,
                'is_sent' => false,
                'created_at' => $now,
                'updated_at' => $now,
                'type' => $type,
                'order' => $order,
                'client_id' => $clientId,
                'business_id' => $businessId,
                'max_retry_count' => $maxRetryCount,
                'is_locked' => false,
                'has_error' => false,
                'parent_method' => $method,
                'creator_user_sso_id' => !empty($currentUser->result->ssoId) ? $currentUser->result->ssoId : null,
                'updater_user_sso_id' => !empty($currentUser->result->ssoId) ? $currentUser->result->ssoId : null,
            ];
        }

        NotificationQueue::insert($data);

        Log::channel('notification_queue')->info('Bulk notifications added to queue', [
            'count' => count($data)
        ]);

        return count($data);
    }

    //----------------------------------------- Processing Functions-----------------------------------//

    public function getPendingNotificationQueue(int $limit = 50): Collection
    {
        return DB::transaction(function () use ($limit) {

            $items = NotificationQueue::where('is_sent', false)
                ->whereColumn('retry_count', '<', 'max_retry_count')
                ->where(function ($q) {
                    $q->where('is_locked', false)
                        ->orWhere('locked_at', '<', now('Asia/Tehran')->subMinutes(config('notification.lock_timeout', 5)));
                })
                ->orderBy('order', 'asc')
                ->orderBy('created_at', 'asc')
                ->limit($limit)
                ->lockForUpdate()
                ->get();

            if ($items->isEmpty()) {
                return $items;
            }

            $ids = $items->pluck('id')->toArray();

            NotificationQueue::whereIn('id', $ids)->update([
                'is_locked' => true,
                'locked_at' => now('Asia/Tehran')
            ]);

            return $items;
        });
    }

    public function processNotificationQueue(int $batchSize = 50): array
    {
        $messages = $this->getPendingNotificationQueue($batchSize);

        if ($messages->isEmpty()) {
            Log::channel('notification_queue')->info('No notifications in queue to send');

            return [
                'processed' => 0,
                'success' => 0,
                'failed' => 0
            ];
        }

        $stats = [
            'processed' => $messages->count(),
            'success' => 0,
            'failed' => 0
        ];

        Log::channel('notification_queue')->info('Starting notification batch processing', [
            'batch_size' => $messages->count()
        ]);

        foreach ($messages as $notification) {

            try {

                $notificationData = Notifications::_()->send(
                    json_decode($notification->notification_payload, true)
                );

                if ($notificationData->hasError) {

                    $this->handleNotificationFailure(
                        $notification,
                        $notificationData->errorDescription,
                        $notificationData
                    );

                    $stats['failed']++;

                    $this->logNotificationError(
                        $notification,
                        new \Exception($notificationData->errorDescription)
                    );

                } else {

                    $this->markNotificationAsSent($notification, $notificationData);

                    $stats['success']++;

                    $this->logNotificationSuccess($notification);
                }

            } catch (\Exception $e) {

                $errorPayload = [
                    'message' => $e->getMessage(),
                    'code' => $e->getCode(),
                    'file' => $e->getFile(),
                    'line' => $e->getLine()
                ];

                $this->handleNotificationFailure(
                    $notification,
                    $e->getMessage(),
                    $errorPayload
                );

                $stats['failed']++;

                $this->logNotificationError($notification, $e);

            } finally {

                NotificationQueue::where('id', $notification->id)
                    ->update([
                        'is_locked' => false,
                        'locked_at' => null
                    ]);
            }

            usleep(config('notification.send_delay', 100000));
        }

        $this->logBatchSummary($stats);

        return $stats;
    }

    protected function markNotificationAsSent(NotificationQueue $notification, $notificationResult): void
    {
        $notification->increment('retry_count');

        $notification->refresh();

        $notification->update([
            'is_sent' => true,
            'sent_at' => now('Asia/Tehran'),
            'updated_at' => now('Asia/Tehran'),
            'error_message' => null,
            'result' => json_encode($notificationResult, JSON_UNESCAPED_UNICODE),
            'is_locked' => false,
            'has_error' => false
        ]);
    }

    protected function handleNotificationFailure(NotificationQueue $notification, string $errorMessage, $notificationResult = null): void
    {

        $newRetryCount = $notification->retry_count + 1;

        NotificationQueue::where('id', $notification->id)
            ->update([
                'retry_count' => $newRetryCount,
                'error_message' => $errorMessage,
                'result' => !empty($notificationResult)
                    ? json_encode($notificationResult, JSON_UNESCAPED_UNICODE)
                    : null,
                'updated_at' => now('Asia/Tehran'),
                'is_locked' => false,
                'has_error' => true
            ]);

        $retryLimit = $notification->max_retry_count;

        if ($newRetryCount >= $retryLimit) {

            Log::channel('notification_queue')->warning(
                'Notification failed after maximum attempts',
                [
                    'notificationId' => $notification->id,
                    'retryCount' => $newRetryCount,
                    'retryLimit' => $retryLimit,
                    'payload' => $notification->notification_payload,
                    'finalError' => $errorMessage
                ]
            );
        }
    }

    //----------------------------------------- Log Functions -----------------------------------//

    protected function logNotificationSuccess(NotificationQueue $notification): void
    {
        Log::channel('notification_queue')->info('✓ Notification sent successfully', [
            'notificationId' => $notification->id,
            'uniqueId' => $notification->unique_id,
            'payload' => $notification->notification_payload,
            'sentAt' => $notification->sent_at,
            'retryCount' => $notification->retry_count
        ]);
    }

    protected function logNotificationError(NotificationQueue $notification, \Exception $e): void
    {
        Log::channel('notification_queue')->error('✗ Error sending notification', [
            'notificationId' => $notification->id,
            'uniqueId' => $notification->unique_id,
            'retryCount' => $notification->retry_count,
            'payload' => $notification->notification_payload,
            'errorMessage' => $e->getMessage(),
            'errorFile' => $e->getFile(),
            'errorLine' => $e->getLine(),
        ]);
    }

    protected function logBatchSummary(array $stats): void
    {
        Log::channel('notification_queue')->info('📊 Notification batch processing completed', [
            'totalProcessed' => $stats['processed'],
            'successful' => $stats['success'],
            'failed' => $stats['failed'],
        ]);
    }

    public function cleanOldSentNotifications(int $days = 15): int
    {
        $environment = config('oauth');
        $productionEnv = false;
        if (!empty($environment['environment'] && $environment['environment'] == 'production')) {
            $productionEnv = true;
        } elseif (!empty($environment['env'] && $environment['env'] == 'production')) {
            $productionEnv = true;
        }

        if ($productionEnv) {
            $deletedCount = NotificationQueue::sent()
                ->where('sent_at', '<', now('Asia/Tehran')->subDays($days))
                ->delete();
        } else {
            $threshold = now('Asia/Tehran')->subDays($days);
            $deletedCount = NotificationQueue::where(function ($q) use ($threshold) {
                $q->where(function ($q2) use ($threshold) {
                    $q2->where('is_sent', true)
                        ->where('sent_at', '<', $threshold);
                })
                    ->orWhere(function ($q2) use ($threshold) {
                        $q2->where('created_at', '<', $threshold)
                            ->whereColumn('retry_count', '=', 'max_retry_count')
                            ->where('has_error', '=', true);
                    });

            })->delete();
        }


        if ($deletedCount > 0) {

            Log::channel('notification_queue')->info(
                'Old notifications cleaned up',
                [
                    'deletedCount' => $deletedCount,
                    'olderThanDays' => $days
                ]
            );
        }

        return $deletedCount;
    }
}
