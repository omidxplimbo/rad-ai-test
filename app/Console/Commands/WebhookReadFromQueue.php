<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Stomp\Client;
use Stomp\Network\Connection;
use Stomp\Network\Observer\HeartbeatEmitter;
use Stomp\SimpleStomp;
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

        $this->read2($queue);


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

            $connection->setReadTimeout(1000);

            $stomp = new StatefulStomp($client);

            $client->connect();
        } catch (Exception $e) {
            dump('#1 exception');
            dd($e->getMessage());
        }

        $res = $stomp->subscribe($queue["out"], null, 'client');
        dump('sub:');
        dump($res);

        while (true) {
            dump('wile loop');
            $response = $stomp->read();
            dump('response:', $response);
//            $body = json_decode($response->body);

//            usleep(1000); // Sleep for 100 milliseconds before checking for new messages
        }
    }


    private function read2($queue)
    {
        // Set your STOMP broker details
        $stompBroker = $queue['uri'];
        $stompUsername = $queue['user'];
        $stompPassword = $queue['password'];

// Create a STOMP connection
        $connection = new Connection($queue["uri"]);

        $client = new Client($connection);

        $client->setLogin($queue["user"], $queue["password"]);

        $stomp = new StatefulStomp($client);

        try {
            // Connect to the STOMP server

            // Subscribe to a destination (queue or topic)
            $destination = $queue['out'];
            $s = $stomp->subscribe($destination);

            // Infinite loop to continuously listen for messages
            while (true) {
                // Receive a message
                $message = $stomp->read();

                if ($message !== false) {
                    // Process the message content
                    echo "Received Message: " . $message->body . PHP_EOL;

                    // Acknowledge the message to notify the server that it was received
                    $stomp->ack($message);
                }

                // Add a sleep to avoid high CPU usage in the loop
                usleep(100000); // 100 milliseconds
            }
        } catch (\Exception $e) {
            // Handle exceptions
            echo 'Error: ' . $e->getMessage() . PHP_EOL;
        } finally {
            // Disconnect from the STOMP server
        }

    }
}
