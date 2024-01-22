<?php

namespace App\Console\Commands;

use Core\System\Helper\AsyncStompHelper;
use Illuminate\Console\Command;

class ReadWebhookRequest extends Command
{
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
        $stomp = new AsyncStompHelper("webhook-local");

        $body = $stomp->readIn();

        if (!empty($body)) {

            $content = json_decode($body->content, true);

            dd($content);
        }
    }
}
