<?php

namespace App\Console\Commands;

use App\Webhook;
use Carbon\Carbon;
use Core\Packages\webhook\src\enums\WebhookQueueStatusEnum;
use Core\System\Helper\AsyncStompHelper;
use Exception;
use Fanap\Platform\traits\Logger;
use Illuminate\Console\Command;

class ReadWebhookRequest extends Command
{

    use Logger;

    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'readWebhook:start';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        try {
            $stomp = new AsyncStompHelper('webhook');
            $readConnection = $stomp->readConnection();
            while (true) {
                $body = $stomp->readIn($readConnection);
                if (!empty($body) and isset($body->senderMessageId)) {
                    $queue = Webhook::where('tracker_id', $body->senderMessageId)->first();
                    if ($queue) {
                        $queue->response_result = $body->content ?? null;
                        $content = json_decode($body->content, true);
                        $queue->response_status  = $content['statusCode'] ?? null;
                        $queue->queue_status = WebhookQueueStatusEnum::COMPLETED;
                        $queue->save();
                    }
                }
            }
        }catch (Exception $e){
            $this->log($e);
        }
    }

    private function log($exception)
    {
        $log = [
            'uniqueId' => uniqid(),
            'date' => Carbon::now()->timezone('Asia/Tehran')->format('Y/m/d H:i:s.u'),
            'message' => $exception->getMessage()
        ];
        $jsonSerialized = json_encode($log, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
        $this->setLogPermission(storage_path('logs/requestLogger_queue.log'));
        file_put_contents(storage_path('logs/requestLogger_queue.log'), $jsonSerialized . "\n", FILE_APPEND);
    }
}
