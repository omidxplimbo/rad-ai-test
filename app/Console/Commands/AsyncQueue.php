<?php

namespace App\Console\Commands;

use Carbon\Carbon;
use Illuminate\Contracts\Http\Kernel;
use Illuminate\Console\Command;
use Exception;
use Stomp\Client;
use Stomp\Network\Connection;
use Stomp\Network\Observer\HeartbeatEmitter;
use Stomp\StatefulStomp;
use Stomp\Transport\Message;
use const Siler\Route\post;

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

        $uris = [
            "tcp://apamqfpsbpp0201:61613",
            "tcp://apamqfpsbpp0203:61613",
            "tcp://apamqfpsbpp0205:61613",
            "tcp://apamqfpsbpp0207:61613",
            "tcp://apamqfpsbpp0209:61613",
            "tcp://apamqfpsbpp0211:61613",
        ];

        $uri = $uris[array_rand($uris)];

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

        if ($env == "production") {

            $default = [
                "uri" => $uri,
                "user" => "root",
                "password" => "j]Bm0RU8gLhbPUG",
                "in" => "rad-in-cms-server",
                "out" => "rad-out-cms-server",
            ];
        }

        return $default;
    }

    public function handle()
    {

        $requestLogFile = storage_path('logs/requestLogger_queue.log');

        try {

            $queue = $this->getQueueConfig();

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

            $log = [
                'uniqeId' => uniqid(),
                'date' => Carbon::now()->format('Y/m/d H:i:s.u'),
                'message' => $e->getMessage()
            ];

            $jsonSerialized = json_encode($log, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);

            file_put_contents($requestLogFile, $jsonSerialized . "\n", FILE_APPEND);
        }

        while (true) {

            try {

                $stomp->subscribe($queue["in"], null, 'client');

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
                                $isArray = str_contains($pr, '[]');
                                $pr = str_replace('[]', '', $pr);
                                $word = "{" . $pr . "}";

                                if (str_contains($content["uri"], $word)) {
                                    $uri = str_replace($word, $parameter[0], $uri);
                                } else if ($isArray) {
                                    $request->merge([$pr => $parameter]);
                                } else {
                                    $request->merge([$pr => $parameter[0]]);
                                }
                            }
                        }

                        if (!empty($content["body"])) {
                            $items = json_decode($content["body"], true);
                            foreach ($items as $b =>  $item) {
                                $request->merge([$b => $item]);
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

                            if ($uri != "/api/core/tms-services/pos/sync") {

                                $stomp->begin();

                                $stomp->send($queue["out"], new Message($result));

                                $stomp->commit();
                            }
                        } catch (Exception $sendEx) {

                            $log = [
                                'uniqeId' => uniqid(),
                                'date' => Carbon::now()->format('Y/m/d H:i:s.u'),
                                'message' => $sendEx->getMessage()
                            ];

                            $jsonSerialized = json_encode($log, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);

                            file_put_contents($requestLogFile, $jsonSerialized . "\n", FILE_APPEND);

                        }
                    }
                }
            } catch (Exception $e) {

                $log = [
                    'uniqeId' => uniqid(),
                    'date' => Carbon::now()->format('Y/m/d H:i:s.u'),
                    'message' => $e->getMessage()
                ];

                $jsonSerialized = json_encode($log, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);

                file_put_contents($requestLogFile, $jsonSerialized . "\n", FILE_APPEND);

            }
        }
    }
}
