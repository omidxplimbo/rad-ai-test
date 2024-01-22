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



class GenericRequest
{
    public $uri;
    public $method;
    public $body;
    public $headers;
    public $timeout;
}

class MessageVO
{
    public $content;
    public $receivers;
    public $messageId;
}

class MessageWrapperVO
{
    public $type;
    public $content;
}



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
        $messageId = rand(1000000, 1000000000);
        $peerId = 9156;
        $queue = $this->queueConfig();

        // Assuming there's a JsonUtil class or function available in your PHP environment.

// Set your STOMP broker details
        $stompBroker = $queue['uri'];
        $stompUsername = $queue['user'];
        $stompPassword = $queue['password'];

// Create a STOMP connection
        $client = new Client($stompBroker);
        $client->setLogin($queue["user"], $queue["password"]);

        $stomp = new SimpleStomp($client);

        $genericRequest = new GenericRequest();
        $genericRequest->uri = "https://dummy.restapiexample.com/api/v1/employees";
        $genericRequest->method = "GET";
        $genericRequest->body = '{"id":1}';
        $genericRequest->headers = [
            'Accept' => ['application/json'],
            'Content-type' => ['application/json'],
        ];
        $genericRequest->timeout = 1000;

        $messageWrapperVO = new MessageWrapperVO();
        $messageWrapperVO->type = 3;

        $messageVO = new MessageVO();
        $messageVO->content = json_encode($genericRequest); // Assuming JsonUtil is available
        $messageVO->receivers = [$peerId];
        $messageVO->messageId = $messageId;

        $messageWrapperVO->content = json_encode($messageVO); // Assuming JsonUtil is available

// Send the message to a STOMP queue
        $res = $stomp->send($queue['out'], new Message(json_encode($messageWrapperVO)));
        dump('id:' . $messageId, 'result:' . $res);
// Disconnect from the STOMP server
        $client->disconnect();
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
