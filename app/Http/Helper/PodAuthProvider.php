<?php

namespace App\Http\Helper;

use Core\System\Exceptions\CoreException;
use Fanap\Platform\Fanapium;
use Fanap\Platform\traits\Cache;

class PodAuthProvider
{
    use Cache;

    protected static $instance = null;
    protected $oauthIndex = "db_pivot";

    public static function __()
    {

        if (self::$instance == null) {
            self::$instance = new PodAuthProvider();
        }

        return self::$instance;
    }

    public function auth()
    {

        $defaultClient = $this->defaultClients();

        $server = request()->server();

        $query = request()->all();

        $clientId = '';

        if (!empty($server['HTTP_CLIENT_ID'])) {
            $clientId = $server['HTTP_CLIENT_ID'];
        }

        if (!empty($query['client'])) {
            $clientId = $query['client'];
        }

        if (!empty($clientId)) {

            $newIndex = $this->oauthIndex;


            if (!empty($this->getCacheWithoutOauth($newIndex))) {
                $config = unserialize($this->getCacheWithoutOauth($newIndex));
            }


            if (!empty($config)) {

                config(['oauth' => $config]);

            } else {

                $result = \DB::table('pivot_businesses')
                    ->join('sub_businesses', 'pivot_businesses.sub_business_id', '=', 'sub_businesses.id')
                    ->where('client_id', $clientId)->get()->toArray();


                if (!empty($result)) {

                    $result = (array)$result[0];

                    if ($result['is_active'] == 0) {
                        throw new CoreException('خطایی برای این کسب وکار رخ داده است. لطفا با مدیر سیستم تماس بگیرید');
                    }

                    $result = $this->createTreeResult($result);


                    $finalResult = $this->setAddress($result);

                    config(['oauth' => $finalResult]);

                    if (!in_array($clientId, $defaultClient)) {
                        $this->setCache($newIndex, serialize($finalResult), $this->CACHE_TTL_HOUR);
                    }
                } else {
                    if (file_exists(config_path('templates/default.php'))) {
                        include config_path('templates/default.php');
                        config(['oauth' => $config]);
                    }
                }
            }
        }

    }

    public function createTreeResult($config)
    {
        $config['tree'] = [
            'root' => $config['root'],
            'rootName' => $config['rootName'],
            'business' => $config['business'],
            'product' => $config['product'],
            'service' => $config['serviceTag'],
            'entertainment' => $config['entertainment'],
            'movie' => $config['movie'],
            'activities' => $config['activities'],
        ];
        unset($config['root']);
        unset($config['rootName']);
        unset($config['business']);
        unset($config['product']);
        unset($config['serviceTag']);
        unset($config['entertainment']);
        unset($config['movie']);
        unset($config['activities']);

        return $config;
    }


    public function setAddress($payload)
    {
        $getAddress = Fanapium::_()->setEnvironment($payload['environment']);
        $payload = $payload + $getAddress;
        return $payload;
    }


}
