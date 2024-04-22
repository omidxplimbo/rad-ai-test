<?php

namespace App\Console\Commands;

use Core\System\Helper\AsyncStompHelper;
use Illuminate\Contracts\Http\Kernel;
use Illuminate\Console\Command;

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

        $stomp = new AsyncStompHelper();
        $readConnection = $stomp->readConnection();
        while (true) {

            $body = $stomp->readIn($readConnection);

            if (!empty($body)) {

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

                $stomp->writeOut($result);

            }
        }
    }
}
