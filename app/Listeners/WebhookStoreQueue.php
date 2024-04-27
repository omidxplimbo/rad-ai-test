<?php

namespace App\Listeners;

use App\Events\WebhookApiCalled;
use App\Http\Helper\WebhookHelper;
use App\Webhook;
use Core\Packages\webhook\src\enums\WebhookQueueStatusEnum;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Redis;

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
            if(is_array($responseObject) && ! isset($responseObject['result'])) {
                throw new \Exception('invalid result data');
            }
            $this->pullOutParamsValue($responseObject);
            $subjectTypeUniqueId = $this->paramsAndValues[$this->webhookConfig['uniqueId']] ?? null;
            $customConfig = $selectedConfig = $this->getCustomConfig($event->service, $subjectTypeUniqueId);

            if (!$customConfig) {
                $selectedConfig = $this->getGeneralConfig($event->service);
            }

            if ($selectedConfig and $selectedConfig->enable ?? false) {
                Webhook::create([
                    'client_id' => request()->header('client-id'),
                    'queue_status' => WebhookQueueStatusEnum::PENDING,
                    'tracker_id' => abs(crc32(uniqid())),
                    'subject_type_unique_id' => $subjectTypeUniqueId,
                    'service' => $event->service,
                    'params' => $this->paramsAndValues,
                    'url' => $selectedConfig->url,
                    'enable' => $selectedConfig->enable,
                    'duration' => $selectedConfig->duration,
                    'execution_time' => Carbon::now()->addSeconds($selectedConfig->duration),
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
        $cacheKey = request()->header('client-id') . '_webhook_general_config';
        $service = WebhookHelper::sanitizeActionUrl($service);
        $configs = $this->getCache($cacheKey);
        if ($configs === null) {
            $result = \Core\Packages\webhook\Webhook::_()->getGeneralConfig();
            if (!$result['result'] || empty($result['config'])) {
                throw new \Exception('Failed to get webhook general config');
            }
            $this->setCache($cacheKey, $result['config']);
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
        $cacheKey = request()->header('client-id') . '_' . $subjectTypeUniqueId . '_webhook';
        $configs = $this->getCache($cacheKey);
        if ($configs === null){
            $result = \Core\Packages\webhook\Webhook::_()->getCustomConfig($subjectTypeUniqueId);
            if (!$result['result']) {
                throw new \Exception('Failed to get webhook custom config');
            }
            $this->setCache($cacheKey, $result['config']);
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


    /**
     * Set cache data redis.
     * @param $key
     * @param $data
     * @return mixed
     */
    private function setCache($key, $data)
    {
        return Redis::set($key, json_encode($data));
    }

    /**
     * Get cache data from redis.
     * @param $key
     * @return mixed
     */
    private function getCache($key)
    {
        return json_decode(Redis::get($key));
    }

}
