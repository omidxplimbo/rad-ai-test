<?php

namespace App\Console\Commands;

use Illuminate\Contracts\Http\Kernel;
use Illuminate\Console\Command;
use Exception;
use Stomp\Client;
use Stomp\Network\Connection;
use Stomp\StatefulStomp;
use Stomp\Transport\Message;
use Stomp\Network\Observer\HeartbeatEmitter;

class AsyncQueue extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'asyncQueue:start';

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

    public function getQueueConfig()
    {
        $env = env("POD_ENV");

        $default = [
            "uri" => "tcp://192.168.112.23:61613",
            "user" => "root",
            "password" => "j]Bm0RU8gLhbPUG",
            "in" => "cms-in-CMS",
            "out" => "cms-out-CMS",
        ];

        if ($env == "sandbox") {
            $default  = [
                "uri" => "tcp://10.56.12.25:61613",
                "user" => "root",
                "password" => "royLhAvLRdG1lObqPcprODFwm",
                "in" => "rad-in-cms-sandbox",
                "out" => "rad-out-cms-sandbox",
            ];
        }

        return $default;
    }

    public function handle()
    {

        $queue = $this->getQueueConfig();

        $connection = new Connection($queue["uri"]);

        $client = new Client($connection);

        $client->setLogin($queue["user"], $queue["password"]);

        $client->setHeartbeat(500);

        // in order to simplify the process of sending such signals we use a heartbeat emitter
        $emitter = new HeartbeatEmitter($client->getConnection());
        // and add it to our connection observers
        $client->getConnection()->getObservers()->addObserver($emitter);
        // we must assure that no operation blocks longer than 500 ms
        // in fact we must assure that we'll send data within less than 500ms so our read timeout must be lower as well
        $connection->setReadTimeout(0, 250000); // 250ms

        $stomp = new StatefulStomp($client);

        $client->connect();

        $stomp->subscribe($queue["in"], null, 'client');

        while (true) {

            $response = $stomp->read();

            if (!empty($response->body)) {

                $body = json_decode($response->body);

                if (!empty($body)) {

                    $stomp->ack($response);

                    $content = json_decode($body->content, true);

                    $kernel = app()->make(Kernel::class);

                    $request = request();

                    $request->setMethod($content["method"]);

                    $uri = $content["uri"];

                    if (!empty($content["parameters"])) {
                        foreach ($content["parameters"] as $pr => $parameter) {
                            $word = "{" . $pr . "}";
                            if (strpos($content["uri"], $word) !== false) {
                                $uri = str_replace($word, $parameter[0], $uri);
                            } else {
                                $request->merge([$pr => $parameter[0]]);
                            }
                        }
                    }
                    if (!empty($content["headers"])) {
                        foreach ($content["headers"] as $h => $header) {
                            $serverKey = "HTTP_" . strtoupper(str_replace("-", "_", $h));
                            $request->server->set($serverKey, $header[0]);
                            $request->headers->set($h, $header[0]);
                        }
                    }
                    $request->server->set('REQUEST_URI', $uri);
                    $response = $kernel->handle($request);
                    $result = json_encode(["content" => json_encode(["content" => json_encode(["body" => $response->getContent(), "statusCode" => $response->status()])]), "trackerId" => $body->trackerId, "type" => 3]);
                    try {
                        $stomp->begin();
                        $stomp->send($queue["out"],  new Message($result));
                        $stomp->commit();
                    } catch (Exception $sendEx) {
                        dd($sendEx->getMessage());
                    }
                }
            }

        }
    }
}
