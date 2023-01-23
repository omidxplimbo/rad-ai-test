<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Exception;
use GuzzleHttp\Client as GuzzleHttpClient;
use Stomp\Client;
use Stomp\Network\Connection;
use Stomp\StatefulStomp;
use Stomp\Transport\Message;

class StompQueue extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'stompQueue:start';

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

    /**
     * Execute the console command.
     *
     * @return mixed
     */
    public function handle()
    {
        $connection = new Connection('tcp://192.168.112.23:61613');

        $client = new Client($connection);

        $client->setLogin('root', 'j]Bm0RU8gLhbPUG');

        try {
            $client->connect();
        } catch (Exception $e) {
            dd($e->getMessage());
        }

        $stomp = new StatefulStomp($client);

        $stomp->subscribe('cms-in-CMS');

        $stomp->begin();

        $response = $stomp->read();

        $body = json_decode($response->body);

        if (!empty($body)) {

            $content = json_decode($body->content, true);

            $guzzleRequest = new GuzzleHttpClient(["base_uri" => "https://rad-sandbox.pod.ir"]);

            $headers = [];
            if (!empty($content["headers"])) {
                foreach ($content["headers"] as $h => $header) {
                    $headers[$h] = $header[0];
                }
            }

            $request = $guzzleRequest->request($content["method"], $content["uri"], [
                "headers" => $headers
            ]);

            $response = json_decode($request->getBody());

            $result = json_encode(["content" => json_encode(["content" => json_encode(["body" => json_encode($response), "statusCode" => $request->getStatusCode()])]), "trackerId" => $body->trackerId, "type" => 3 ]);

            $stomp->send("cms-out-CMS",  new Message($result));

            $stomp->commit();

        }
    }
}
