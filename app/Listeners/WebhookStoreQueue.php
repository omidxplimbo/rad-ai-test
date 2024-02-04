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
            $responseResult = $responseObject['result'][0];
            $this->pullOutParamsValue($responseResult);
            $subjectTypeUniqueId = $this->paramsAndValues[$this->webhookConfig['uniqueId']];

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
            Log::error($e->getMessage());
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
        $cacheKey = request()->header('client-id') . '_webhook_general_config';
        $service = WebhookHelper::sanitizeActionUrl($service);
        if (Cache::has($cacheKey)) {
            $configs = Cache::get($cacheKey);
        } else {
            $result = \Core\Packages\webhook\Webhook::_()->getGeneralConfig();
            if (!$result['result'] || empty($result['config'])) {
                throw new \Exception('Failed to get webhook general config');
            }
            Cache::put($cacheKey, $result['config']);
            $configs = $result['config'];
        }
        $services = WebhookHelper::sanitizeActionUrl(array_column($configs, 'service'));
        return $configs[array_search($service, $services)];
    }


    private function getCustomConfig($service, $subjectTypeUniqueId)
    {
//        $cacheKey = 'webhook_custom_config_' . $subjectTypeUniqueId . '_' . request()->header('client-id');
        $cacheKey = request()->header('client-id') . '_' . $subjectTypeUniqueId . '_webhook';
        $cacheConfig = Redis::get($cacheKey);
        if ($cacheConfig) {
            $services = WebhookHelper::sanitizeActionUrl(array_column($cacheConfig, 'service'));
            $config = $cacheConfig[array_search($service, $services)];
        } else {
            if ($cacheConfig == []){
                $config = [];
            }else{
                $service = WebhookHelper::sanitizeActionUrl($service);
                $result = \Core\Packages\webhook\Webhook::_()->getCustomConfig($subjectTypeUniqueId);
                if (!$result['result']) {
                    throw new \Exception('Failed to get webhook custom config');
                }
                if ($result['config']) {
                    $services = WebhookHelper::sanitizeActionUrl(array_column($result['config'], 'service'));
                    $config = $result['config'][array_search($service, $services)];
                } else {
                    $config = [];
                }
                Redis::set($cacheKey, $result['config']);
            }
        }
        return $config;
    }


}
