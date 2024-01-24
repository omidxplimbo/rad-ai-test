<?php

namespace App\Console\Commands;

use App\Webhook;
use Carbon\Carbon;
use Core\Packages\webhook\src\enums\WebhookQueueStatusEnum;
use Core\System\Helper\AsyncStompHelper;
use Illuminate\Console\Command;

class SendWebhookRequest extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'sendWebhook:start';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    /**
     * Create a new command instance.
     *
     * @return void
     */
    public function __construct()
    {
        parent::__construct();
    }

    public function handle()
    {
        try {
            $queues = $this->unsendedQueues();
            $stomp = new AsyncStompHelper("webhook-local");

            foreach ($queues as $queue) {
                $queryStrings = http_build_query($queue->params);
                $this->info($queue->url . '?' . $queryStrings);
                $result = json_encode([
                    "content" => json_encode([
                        "messageId" => $queue->tracker_id,
                        "peerName" => "cms-server-webhook",
                        "content" => json_encode([
                            "uri" => $queue->url . '?' . $queryStrings,
                            "method" => "GET",
                        ])
                    ]),
                    "type" => 3
                ]);
                $result = $stomp->writeOut($result);
                if ($result) {
                    $queue->queue_status = WebhookQueueStatusEnum::SENT;
                    $queue->save();
                    $this->info('queue sent: #' . $queue->id);
                }
            }
        } catch (\Exception $e) {
            $this->log($e);
        }
    }

    private function unsendedQueues()
    {
        return Webhook::where([
            'queue_status' => WebhookQueueStatusEnum::PENDING,
            'enable' => 1,
            ['execution_time', '<=', now()]
        ])->get();
    }

    private function log($exception)
    {
        $log = [
            'uniqueId' => uniqid(),
            'date' => Carbon::now()->format('Y/m/d H:i:s.u'),
            'message' => $exception->getMessage()
        ];
        $jsonSerialized = json_encode($log, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
        file_put_contents(storage_path('logs/requestLogger_queue.log'), $jsonSerialized . "\n", FILE_APPEND);
    }
}
