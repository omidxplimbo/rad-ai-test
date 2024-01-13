<?php

namespace App\Listeners;

use App\Events\WebhookApiCalled;
use App\Webhook;

class WebhookStoreQueue
{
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
            $serviceAction = request()->route()->getAction()['uses'];
            $responseObject = $event->responseObject;
            $config = $this->getConfig($serviceAction);
            $this->params = $config['params'];
            $this->podParams = array_keys($this->params);
            $responseResult = $responseObject['result'][0];
            $this->pullOutParamsValue($responseResult);
            $subjectTypeUniqueId = $this->paramsAndValues[$config['uniqueId']];
            Webhook::create([
                'subjectTypeUniqueId' => $subjectTypeUniqueId,
                'service' => $event->service,
                'params' => json_encode($this->paramsAndValues)
            ]);
        } catch (\Exception $e) {
            dd($e->getMessage());
        }
    }

    /**
     * Get webhook config from config files.
     * @param $service
     * @return mixed
     */
    private function getConfig($service)
    {
        $generalServices = config('webhook.validServices');
        $key = array_search($service, array_column($generalServices, 'url'));
        return $generalServices[$key];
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


}
