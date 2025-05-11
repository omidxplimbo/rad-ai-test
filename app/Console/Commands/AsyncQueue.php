<?php

namespace App\Console\Commands;

use Carbon\Carbon;
use Core\System\Helper\AsyncStompHelper;
use Fanap\Platform\Fanapium;
use Illuminate\Contracts\Http\Kernel;
use Illuminate\Console\Command;
use Illuminate\Http\Request;
use ReflectionClass;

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

            list($body, $fullResponse) = $stomp->readIn($readConnection, true);

            // set read time
            $readTime = (int)Carbon::now('Asia/Tehran')->valueOf();
            $readTimeDate = Carbon::createFromTimestamp($readTime / 1000, 'Asia/Tehran')->rawFormat('Y/m/d H:i:s.u');


            if (!empty($body)) {
                $options = [];
                if (!empty($body->arn)) {
                    $options = [
                        'arn' => $body->arn,
                        'arnStep' => $body->arnstep
                    ];
                }

                $content = json_decode($body->content, true);

                $response = $this->handleKernel($content, $body, $fullResponse, $readTimeDate, $options);

                $result = json_encode(["content" => json_encode(["content" => json_encode(["body" => $response->getContent(), "statusCode" => 200])]), "trackerId" => $body->trackerId, "type" => 3]);
                $decodes = json_decode($response->getContent());
                if (isset($decodes->errorCode) && $decodes->errorCode == 404) {
                    \Log::info('Error: 404');
                    $response = $this->handleKernel($content, $body, $fullResponse, $readTimeDate, $options);
                    \Log::info('Error: 404' . $response->getContent());
                    $result = json_encode(["content" => json_encode(["content" => json_encode(["body" => $response->getContent(), "statusCode" => 200])]), "trackerId" => $body->trackerId, "type" => 3]);
                }
                $stomp->writeOut($result, true);
                // Clear variables
                unset($body, $fullResponse, $content, $request, $response, $readTime, $kernel, $uri, $result, $serverKey, $items, $readTimeDate);
                gc_collect_cycles();
                $musage = memory_get_usage();
                if ($musage > 15000000) {
                    \Log::info("killed_memory_get_usage_" . memory_get_usage() . "\n");
                    die;
                }

            }
            usleep(100000);
        }
    }

    private function setHeaders(mixed $body, mixed $response, Request $request, $readTime, $options)
    {

        $headers = $this->getFrameHeaders($response);

        $produceTime = Carbon::createFromTimestamp($headers['produceTime'] / 1000, 'Asia/Tehran')->rawFormat('Y/m/d H:i:s.u');
        $timestamp = Carbon::createFromTimestamp($headers['timestamp'] / 1000, 'Asia/Tehran')->rawFormat('Y/m/d H:i:s.u');

        // set async headers
        $request->headers->set('asyncJmxTime', $timestamp);
        $request->headers->set('asyncProduceTime', $produceTime);
        $request->headers->set('asyncTrackerId', $body->trackerId);
        $request->headers->set('asyncReadTime', $readTime);
        if (!empty($options['arn'])) {
            $request->headers->set('arn', $options['arn']);
            $request->headers->set('arnStep', $options['arnStep']);
        }
    }

    private function getFrameHeaders($response)
    {
        // Use reflection to access private/protected properties
        $reflectionClass = new ReflectionClass($response);

        // Access the 'headers' property
        $headersProperty = $reflectionClass->getProperty('headers');
        return $headersProperty->getValue($response);
    }

    private function handleKernel($content, $body, $fullResponse, $readTime, $options)
    {
        $kernel = app()->make(Kernel::class);

        $request = new \Illuminate\Http\Request();

        $request->setMethod($content["method"]);

        $uri = $content["uri"];
        $nestedArray = [];

        if (!empty($content["parameters"])) {
            foreach ($content["parameters"] as $pr => $parameter) {
                $key = rtrim($pr, '[]');

                $word = "{" . $key . "}";
                if (str_contains($content["uri"], $word)) {
                    $uri = str_replace($word, $parameter[0], $uri);
                } else {
                    if (preg_match('/\w+\[[a-zA-Z0-9]+\]/', $pr)) {
                        $getKey = explode('[', $key)[0];
                        $pattern = '/\[([^\]]+)\]/';
                        preg_match_all($pattern, $pr, $matches);
                        $extractedValues = $matches[1][0];
                        $nestedArray[$getKey][$extractedValues] = str_ends_with($pr, '[]') ? $parameter : $parameter[0];
                    } elseif (str_contains($pr, '[]')) {
                        $request->merge([$key => $parameter]);
                    } else {
                        $request->merge([$key => $parameter[0]]);
                    }
                }
            }
        }
        if (!empty($nestedArray)) {
            foreach ($nestedArray as $item => $value) {
                $request->merge([$item => $value]);
            }
        }

        if (!empty($content["body"])) {
            $items = json_decode($content["body"], true);
            if (!empty($items)) {
                foreach ($items as $b => $item) {
                    $request->merge([$b => $item]);
                }
            }

            // set ip address
            $request->merge(['clientIp' => $body->address]);
        }

        if (!empty($content["headers"])) {
            foreach ($content["headers"] as $h => $header) {
                $serverKey = "HTTP_" . strtoupper(str_replace("-", "_", $h));
                $request->server->set($serverKey, $header[0]);
                $request->headers->set($h, $header[0]);
            }
        }

        // add async headers
        $this->setHeaders($body, $fullResponse, $request, $readTime, $options);

        $request->server->set('REQUEST_URI', $uri);
        $request->server->set('PATH_INFO', $uri);
        $router = app('router');
        $route = $router->getRoutes()->match($request);
        $request->setRouteResolver(function () use ($route) {
            return $route;
        });
        $response = $kernel->handle($request);

        $response->send();

        $kernel->terminate($request, $response);

        return $response;
    }
}
