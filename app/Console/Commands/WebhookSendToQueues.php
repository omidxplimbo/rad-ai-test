<?php

namespace App\Console\Commands;

use App\Http\Helper\WebhookHelper;
use App\Webhook;
use Carbon\Carbon;
use Core\System\Helper\ApiRepository;
use Illuminate\Console\Command;
use Illuminate\Contracts\Http\Kernel;
use Stomp\Client;
use Stomp\Network\Connection;
use Stomp\Network\Observer\HeartbeatEmitter;
use Stomp\SimpleStomp;
use Stomp\StatefulStomp;
use Stomp\Transport\Message;

class WebhookSendToQueues extends Command
{
    private array $webhookConfigs;
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'queue:webhook-send';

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
        $queue = $this->queueConfig();
        $this->sendToQueue($queue);
    }

    public function sendToQueue($queue)
    {
        try {

            $connection = new Connection($queue["uri"]);

            $client = new Client($connection);

            $client->setLogin($queue["user"], $queue["password"]);

            $client->setHeartbeat(0, 500);

            $emitter = new HeartbeatEmitter($client->getConnection());

            $client->getConnection()->getObservers()->addObserver($emitter);

            $connection->setReadTimeout(36000);

            $stomp = new StatefulStomp($client);

            $client->connect();
        } catch (Exception $e) {
            dump('#1 exception');
            dd($e->getMessage());
        }

        try {

//            $stomp->subscribe($queue["in"], null, 'client');
//
//            $response = $stomp->read();
//            $body = json_decode($response->body);

            $trackerId = 12332112334;
            try {
                $result = json_encode(
                    [

                        "content" => json_encode(

                            [
                                "content" => json_encode(
                                    ["uri" => "https://api.pod.ir/srv/core/nzh/getUserProfile/", "method" => 'GET']
                                ),
                                "peerName" => "cms-server-webhook",
                                "messageId" => 9156,
                            ]

                        ),
                        "trackerId" => $trackerId,
                        "type" => 3
                    ]
                );

                $stomp->begin();

                $res = $stomp->send($queue["out"], new Message($result));
                dump($res);

                $stomp->commit();
            } catch (Exception $sendEx) {

                dump('#3 exception');
                dd($sendEx->getMessage());
            }


        } catch (Exception $e) {
            dump('#2 exception');
            dd($e->getMessage());
        }

    }

    private function queueConfig()
    {
        return [
            "uri" => "tcp://10.35.44.35:61613",
            "user" => "root",
            "password" => "j]Bm0RU8gLhbPUG",
            "in" => "rad-in-cms-server",
            "out" => "rad-out-cms-server",
        ];
    }
}
