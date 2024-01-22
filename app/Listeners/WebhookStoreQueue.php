<?php

namespace App\Listeners;

use App\Events\WebhookApiCalled;
use App\Http\Helper\WebhookHelper;
use App\Webhook;
use Illuminate\Support\Carbon;

class WebhookStoreQueue
{
    private $webhookConfig;
    private $allWebhookConfig;
    private $webhookConfigUrls;
    private array $paramsAndValues = [];
    private array $params = [];
    private array $podParams = [];


    /**
     * Handle the event.
     *
     * @param object $event
     * @return void
     */
    public function handle(WebhookApiCalled $event)
    {
        try {
            $this->allWebhookConfig = config('webhook.validServices');
            $this->webhookConfigUrls = array_column($this->allWebhookConfig, 'url');
            $serviceAction = request()->route()->getAction()['uses'];
            $this->webhookConfig = $this->getWebhookConfig($serviceAction);

            $responseObject = $event->responseObject;
            $this->params = $this->webhookConfig['params'];
            $this->podParams = array_keys($this->params);
            $responseResult = $responseObject['result'][0];
            $this->pullOutParamsValue($responseResult);
            $subjectTypeUniqueId = $this->paramsAndValues[$this->webhookConfig['uniqueId']];

            $customConfig = $this->getCustomConfig($event->service, $subjectTypeUniqueId);
            if (!$customConfig) {
                $generalConfig = $this->getGeneralConfig($event->service);
            }
            $selectedConfig = $customConfig ?? $generalConfig;
            if ($selectedConfig)
            {
                Webhook::create([
                    'subjectTypeUniqueId' => $subjectTypeUniqueId,
                    'service' => $event->service,
                    'params' => json_encode($this->paramsAndValues),
                    'url' => $selectedConfig->url,
                    'enable' => $selectedConfig->enable,
                    'duration' => $selectedConfig->duration,
                    'execution_time' => Carbon::now()->addSeconds($selectedConfig->duration),
                ]);
            }
        } catch (\Exception $e) {
            dd($e->getMessage());
        }
    }

    /**
     * Get webhook config from config files.
     * @param $service
     * @return mixed
     */
    private function getWebhookConfig($service)
    {
        $service = WebhookHelper::sanitizeActionUrl($service);
        $webhookConfigsUrls = WebhookHelper::sanitizeActionUrl($this->webhookConfigUrls);
        $key = array_search($service, array_column($webhookConfigsUrls, 'url'));
        return $this->allWebhookConfig[$key];
    }

    /**
     * Map config params to related values from response object.
     * @param $object
     * @return void
     */
    private function pullOutParamsValue($object)
    {
        $this->paramsAndValues = [];
        $this->iterateObjectAndArray($object);
    }

    /**
     * Look form params values in nested array or object.
     * @param $object
     * @return void
     */
    private function iterateObjectAndArray($object)
    {
        foreach ($object as $key => $value) {
            if (is_array($value) || is_object($value)) {
                $this->iterateObjectAndArray($value);
            } else {
                if (in_array($key, $this->podParams)) {
                    $this->paramsAndValues[$this->params[$key]] = $value;
                }
            }
        }
    }

    private function getGeneralConfig($service)
    {
        $service = WebhookHelper::sanitizeActionUrl($service);
        $result = \Core\Packages\webhook\Webhook::_()->getGeneralConfig();
        if (!$result['result'] || empty($result['config'])) {
            throw new \Exception('Failed to get webhook general config');
        }
        $services = WebhookHelper::sanitizeActionUrl(array_column($result['config'], 'service'));
        return $result['config'][array_search($service, $services)];
    }

    private function getCustomConfig($service, $subjectTypeUniqueId)
    {
        $service = WebhookHelper::sanitizeActionUrl($service);
        $webhookConfig = $this->allWebhookConfig[array_search($service, $this->allWebhookConfig)];
        $result = \Core\Packages\webhook\Webhook::_()->{$webhookConfig['customConfigMethod']}($subjectTypeUniqueId);
        if (!$result['result']) {
            throw new \Exception('Failed to get webhook custom config');
        }
        if ($result['config']) {
            $services = WebhookHelper::sanitizeActionUrl(array_column($result['config'], 'service'));
            return $result['config'][array_search($service, $services)];
        } else {
            return null;
        }
    }


}
