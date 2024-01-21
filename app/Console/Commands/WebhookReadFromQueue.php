<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Stomp\Client;
use Stomp\Network\Connection;
use Stomp\Network\Observer\HeartbeatEmitter;
use Stomp\StatefulStomp;

class WebhookReadFromQueue extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'queue:webhook-read';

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
        $queue = [
            "uri" => "tcp://10.35.44.35:61613",
            "user" => "root",
            "password" => "j]Bm0RU8gLhbPUG",
            "in" => "rad-in-cms-server",
            "out" => "rad-out-cms-server",
        ];

        $this->read1($queue);


    }



    private function read1($queue)
    {
        try {

            $connection = new Connection($queue["uri"]);

            $client = new Client($connection);

            $client->setLogin($queue["user"], $queue["password"]);

            $client->setHeartbeat(0, 500);

            $emitter = new HeartbeatEmitter($client->getConnection());

            $client->getConnection()->getObservers()->addObserver($emitter);

            $connection->setReadTimeout(10);

            $stomp = new StatefulStomp($client);

            $client->connect();
        } catch (Exception $e) {
            dump('#1 exception');
            dd($e->getMessage());
        }

        $res = $stomp->subscribe($queue["in"], null, 'client');
        dump('sub:');
        dump($res);

        while (true) {
            dump('wile loop');
            $response = $stomp->read();
            dump('response:', $response);
//            $body = json_decode($response->body);

            usleep(1000); // Sleep for 100 milliseconds before checking for new messages
        }
    }
}
