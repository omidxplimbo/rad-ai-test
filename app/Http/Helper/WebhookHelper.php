<?php
namespace App\Http\Helper;

class WebhookHelper
{

    /**
     * Remove back-slash and at(@) signs from strings.
     * @param string|array|null $service
     * @return string|array|null
     */
    public static function sanitizeActionUrl(string|array|null $service): string|array|null
    {
        $service = str_replace(["\\", '\/', '@', '\/\/'], '', $service);
        if (is_array($service)){
            $service = array_map('strtolower', $service);
        }else{
            $service = strtolower($service);
        }
        return $service;
    }


}
