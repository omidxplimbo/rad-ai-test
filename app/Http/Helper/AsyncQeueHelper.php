<?php

namespace App\Http\Helper;
use Exception;
use Stomp\Client;
use Stomp\Network\Connection;
use Stomp\Network\Observer\HeartbeatEmitter;
use Stomp\StatefulStomp;
use Stomp\Transport\Message;
use App\Http\Helper\Kernel ;

class AsyncQeueHelper {

    protected $queue ;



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

            $default = [
                "uri" => "tcp://10.56.12.55:61613",
                "user" => "root",
                "password" => "royLhAvLRdG1lObqPcprODFwm",
                "in" => "rad-in-cms-sandbox",
                "out" => "rad-out-cms-sandbox",
            ];

        }

        return $default;
    }


    public function __construct(){
        $this->queue = $this->getQueueConfig();
    }

    public function openConnection(){

        $connection = new Connection($this->queue["uri"]);

        $client = new Client($connection);

        $client->setLogin($this->queue["user"], $this->queue["password"]);

        $client->setHeartbeat(0, 500);

        $emitter = new HeartbeatEmitter($client->getConnection());

        $client->getConnection()->getObservers()->addObserver($emitter);

        $connection->setReadTimeout(36000);

        $stomp = new StatefulStomp($client);

        $client->connect();

        $stomp->subscribe($this->queue["in"], null, 'client');

        return $stomp;
    }


    public function runner($stomp)
    {
        $response = $stomp->read();

        if (!empty($response->body)) {

            $body = json_decode($response->body);

            if (!empty($body)) {

                $stomp->ack($response);

                $content = json_decode($body->content, true);

                $kernel = app()->make(Kernel::class);

                $request = new \Illuminate\Http\Request();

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

                $response->send();

                $kernel->terminate($request, $response);

                $result = json_encode(["content" => json_encode(["content" => json_encode(["body" => $response->getContent(), "statusCode" => 200])]), "trackerId" => $body->trackerId, "type" => 3]);

                try {

                    $stomp->begin();

                    $stomp->send($this->queue["out"], new Message($result));

                    $stomp->commit();

                } catch (Exception $sendEx) {

                    dd($sendEx->getMessage());

                }

            }
        }


    }

}
