<?php

namespace App\Listeners;

use App\Events\WebhookApiCalled;
use App\Http\Helper\WebhookHelper;
use App\Webhook;
use Core\Packages\webhook\src\enums\WebhookQueueStatusEnum;
use Fanap\Platform\traits\Cache;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Log;

class WebhookStoreQueue
{
    use Cache;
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
            if(is_array($responseObject) && ! isset($responseObject['result'])) {
                throw new \Exception('invalid result data');
            }
            $this->pullOutParamsValue($responseObject);
            $subjectTypeUniqueId = $this->paramsAndValues[$this->webhookConfig['uniqueId']] ?? null;
            $customConfig = $selectedConfig = $this->getCustomConfig($event->service, $subjectTypeUniqueId);

            if (!$customConfig) {
                $selectedConfig = $this->getGeneralConfig($event->service);
            }

            if ($selectedConfig && $selectedConfig->enable ?? false) {
                $businessId = config('oauth.business_id');
                Webhook::create([
                    'business_id' => $businessId,
                    'client_id' => request()->header('client-id'),
                    'queue_status' => WebhookQueueStatusEnum::PENDING,
                    'retry_count' => 0,
                    'tracker_id' => abs(crc32(uniqid())),
                    'subject_type_unique_id' => $subjectTypeUniqueId,
                    'service' => $event->service,
                    'params' => $this->paramsAndValues,
                    'url' => $selectedConfig->url,
                    'enable' => $selectedConfig->enable,
                    'duration' => $selectedConfig->duration,
                    'headers' => $selectedConfig->header ?? null,
                    'execution_time' => Carbon::now()->timezone('Asia/Tehran')->addSeconds((int)$selectedConfig->duration),
                ]);
            }
        } catch (\Exception $e) {
            Log::error($e->getMessage() . ",Line:" . $e->getLine());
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
        $key = array_search($service, $webhookConfigsUrls);
        return $this->allWebhookConfig[$key];
    }

    /**
     * Map config params to related values from response object.
     * @param $object
     * @return void
     */
    private function pullOutParamsValue($object)
    {
        if(! is_iterable($object)){
            throw new \Exception("invalid result format");
        }

        $this->paramsAndValues = [];
        $this->iterateObjectAndArray($object);

        //Set values to null if not present
        foreach ($this->params as $localKey)
        {
            if (!array_key_exists($localKey, $this->paramsAndValues)){
                $this->paramsAndValues[$localKey] = null;
            }
        }
        $category = data_get($this->webhookConfig, "category.name");
        if ($category == 'content') {
            $this->paramsAndValues['contentTypeUniqueId'] = data_get($object, 'result.0.metadata.content_type_id');
            $this->paramsAndValues['entityId'] = data_get($object, 'result.0.entityId');
        }
        if ($category == 'product') {
            $this->paramsAndValues['contentTypeUniqueId'] = data_get($object, 'result.0.metadata.product_type_id');
            $this->paramsAndValues['entityId'] = data_get($object, 'result.0.entityId');
        }
    }

    /**
     * Look form params values in nested array or object.
     * @param $object
     * @return void
     */
    private function iterateObjectAndArray($object, $parentKey=null)
    {
        foreach ($object as $key => $value) {
            if (is_array($value) || is_object($value)) {
                $this->iterateObjectAndArray($value, $key);
            } else {
                if (in_array($key, $this->podParams)) {
                    $this->paramsAndValues[$this->params[$key]] = $value;
                }
                //for nested keys.
                if (in_array("$parentKey.$key", $this->podParams)) {
                    $this->paramsAndValues[$this->params["$parentKey.$key"]] = $value;
                }
            }
        }
    }

    private function getGeneralConfig($service)
    {
        $cacheKey = 'webhook_general_config';
        $service = WebhookHelper::sanitizeActionUrl($service);
        $configs = json_decode($this->getCache($cacheKey));
        if ($configs === null) {
            $result = \Core\Packages\webhook\Webhook::_()->getGeneralConfig();
            if (!$result['result'] || empty($result['config'])) {
                return 0;
            }
            $this->setCache($cacheKey, json_encode($result['config']));
            $configs = $result['config'];
        }
        $services = WebhookHelper::sanitizeActionUrl(array_column($configs, 'service'));
        return in_array($service, $services) ? $configs[array_search($service, $services)] : [];
    }


    private function getCustomConfig($service, $subjectTypeUniqueId)
    {
        if (!isset($subjectTypeUniqueId)) {
            return [];
        }
        $service = WebhookHelper::sanitizeActionUrl($service);
        $cacheKey = $subjectTypeUniqueId . '_webhook';
        $configs = json_decode($this->getCache($cacheKey));
        if ($configs === null){
            $result = \Core\Packages\webhook\Webhook::_()->getCustomConfig($subjectTypeUniqueId);
            if (!$result['result']) {
                throw new \Exception('Failed to get webhook custom config');
            }
            $this->setCache($cacheKey, json_encode($result['config']));
            $configs = $result['config'];
        }
        if($configs)
        {
            $services = WebhookHelper::sanitizeActionUrl(array_column($configs, 'service'));
            return (in_array($service, $services))  ? $configs[array_search($service, $services)] : [];
        }else{
            return [];
        }

    }

}
