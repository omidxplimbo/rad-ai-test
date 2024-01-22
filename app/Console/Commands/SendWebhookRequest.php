<?php

namespace App\Console\Commands;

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

        $result = json_encode([
            "content" => json_encode([
                "messageId" => 9156,
                "peerName" => "cms-server-webhook",
                "content" => json_encode(["uri" => "https://api.pod.ir/srv/core/nzh/getUserProfile/", "method" => "GET"
            ])]),
            "type" => 3
        ]);

        $stomp = new AsyncStompHelper("webhook-local");

        $stomp->writeOut($result);
 
    }
}
