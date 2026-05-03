<?php

namespace App\Console\Commands\deprecated;

use Exception;
use Illuminate\Console\Command;
use Illuminate\Contracts\Http\Kernel;
use Stomp\Client;
use Stomp\Network\Connection;
use Stomp\StatefulStomp;
use Stomp\Transport\Message;
use function app;
use function dd;
use function request;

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


        while (true) {

            $stomp = new StatefulStomp($client);

            $stomp->subscribe('cms-in-CMS', null, 'client');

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

                    $stomp->begin();

                    $stomp->send("cms-out-CMS",  new Message($result));

                    $stomp->commit();
                }
            }
        }
    }
}
