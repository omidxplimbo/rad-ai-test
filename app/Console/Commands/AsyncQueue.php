<?php

namespace App\Console\Commands;

use Illuminate\Contracts\Http\Kernel;
use Illuminate\Console\Command;
use Exception;
use Stomp\Client;
use Stomp\Network\Connection;
use Stomp\StatefulStomp;
use Stomp\Transport\Message;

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


    public function handle()
    {
        $connection = new Connection('tcp://10.56.12.25:61613');

        $client = new Client($connection);

        $client->setLogin('root', 'royLhAvLRdG1lObqPcprODFwm');

        try {

            $client->connect();

            while (true) {

                $stomp = new StatefulStomp($client);

                $stomp->subscribe('rad-in-cms-sandbox', null, 'client');

                try {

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
                                $stomp->send("rad-out-cms-sandbox",  new Message($result));
                                $stomp->commit();
                            } catch (Exception $sendEx) {
                                // dd($sendEx->getMessage());
                            }
                        }
                    }
                } catch (Exception $readEx) {
                    // dd($readEx->getMessage());
                }
            }
        } catch (Exception $e) {
            // dd($e->getMessage());
        }
    }
}
