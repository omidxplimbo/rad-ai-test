<?php

namespace App\Console\Commands;

use App\Http\Helper\WebhookHelper;
use App\Webhook;
use Core\System\Helper\ApiRepository;
use Illuminate\Console\Command;
use Stomp\Client;
use Stomp\Network\Connection;
use Stomp\StatefulStomp;
use Stomp\Transport\Message;

class WebhookSendToQueues extends Command
{
    private array $webhookConfigs;
    private array $webhookConfigsActions;
    private array $generalConfigs;
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'webhook:send';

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
        // 1: get unsent queues
        // 2: get custom and general config
        // 3: update the queue row
        // 4: send to queue
        $this->webhookConfigs = config('webhook.validServices');
        $this->webhookConfigsActions = array_column($this->webhookConfigs, 'url');
        $this->webhookConfigsActions = WebhookHelper::sanitizeActionUrl($this->webhookConfigsActions);
        $queues = Webhook::get();
        $this->generalConfigs = $this->getGeneralConfig();
        $sanitizedGeneralServices = WebhookHelper::sanitizeActionUrl(
            array_column($this->getGeneralConfig(), 'service')
        );
        foreach ($queues as $queue) {
            try {
                $sanitizedService = WebhookHelper::sanitizeActionUrl($queues['service']);
                $generalConfig = $this->generalConfigs[array_search($sanitizedService, $sanitizedGeneralServices)];
                $customConfig = $this->getCustomConfig($queue['service']);
                if ($customConfig['result'] and isset($customConfig['config'])) {
                } else {
                }
            } catch (\Exception $e) {
                dd($e->getMessage());
            }
        }
//        $queue = [
//            "uri" => "tcp://10.35.44.35:61613",
//            "user" => "root",
//            "password" => "j]Bm0RU8gLhbPUG",
//            "in" => "rad-in-cms-server",
//            "out" => "rad-out-cms-server",
//            'pear'
//        ];
//
//        $connection = new Connection($queue['uri']);
//
//        $client = new Client($connection);
//
//        $client->setLogin('root', 'j]Bm0RU8gLhbPUG');
//        try {
//            $data = ['entityId' => 34235235, 'content_type_id' => 'adfadf'];
//            $con = $client->connect();
//            dd($con);
//            $stomp = new StatefulStomp($client);
//            $stomp->begin();
//
//            $res = $stomp->send($queue["out"], new Message(json_encode($data)));
//
//            $stomp->commit();
//            dd($res);
//        } catch (Exception $e) {
//            dd($e->getMessage());
//        }
    }


    private function getGeneralConfig()
    {
        return \Core\Packages\webhook\Webhook::_()->getGeneralConfig();
    }

    private function getCustomConfig($service)
    {
        $service = strtolower(str_replace(['\/', '@'], '', $service));
        $webhookConfig = $this->webhookConfigs[array_search($service, $this->webhookConfigsUrls)];
        $res = \Core\Packages\webhook\Webhook::_()->{$webhookConfig['customConfigMethod']}(12);
    }

}
