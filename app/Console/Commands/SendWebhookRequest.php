<?php

namespace App\Console\Commands;

use App\Webhook;
use App\WebhookLog;
use Carbon\Carbon;
use Core\Packages\webhook\src\enums\WebhookQueueStatusEnum;
use Core\System\Helper\AsyncStompHelper;
use Fanap\Platform\traits\Logger;
use Illuminate\Console\Command;

class SendWebhookRequest extends Command
{
    use Logger;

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
            $stomp = new AsyncStompHelper('webhook');
            foreach ($queues as $queue) {
                try{
                    $queryStrings = http_build_query($queue->params);
                    $preparedHeaders = $this->prepareHeaders($queue->headers);
                    $content = [
                        "uri" => $queue->url . '?' . $queryStrings,
                        "method" => "GET"
                    ];
                    if (!empty($preparedHeaders)) {
                        $content['headers'] = $preparedHeaders;
                    }
                    $result = json_encode([
                        "content" => json_encode([
                            "messageId" => $queue->tracker_id,
                            "peerName" => "cms-server-webhook",
                            "content" => json_encode($content)
                        ]),
                        "type" => 3
                    ]);
                    $result = $stomp->writeOut($result);

                    if ($result) {
                        $queue->queue_status = WebhookQueueStatusEnum::SENT;
                        $queue->retry_count = $queue->retry_count + 1;
                        $queue->save();
                    }
                }catch (\Exception $e){
                    $this->logToDatabase(
                        ['webhook_id' => $queue->id, 'description' => $e->getMessage()]
                    );
                    $queue->retry_count = $queue->retry_count + 1;
                    $queue->save();
                    continue;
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
            ['retry_count', '<', 3],
            ['execution_time', '<=', now()->timezone('Asia/Tehran')->toDateTimeString()]
        ])->get();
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

    private function prepareHeaders($headers)
    {
        if (empty($headers)) {
            return [];
        }
        if (is_string($headers)) {
            $decoded = json_decode($headers, true);
            if (json_last_error() === JSON_ERROR_NONE && is_array($decoded)) {
                $headers = $decoded;
            } else {
                return [];
            }
        }

        if (is_object($headers)) {
            $headers = (array) $headers;
        }

        $prepared = [];

        if (is_array($headers)) {
            foreach ($headers as $key => $value) {
                if (is_string($key) && (is_string($value) || is_numeric($value)) && !empty($key) && !empty($value)) {
                    $prepared[$key] = [(string)$value];
                }
            }
        }
        return $prepared;
    }
    private function logToDatabase($data)
    {
        WebhookLog::create($data);
    }
}
