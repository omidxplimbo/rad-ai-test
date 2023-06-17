<?php

namespace App\Http\Helper;

use Core\System\Exceptions\CoreException;
use Fanap\Platform\Fanapium;

class PodAuthProvider
{

    protected static $instance = null;

    public static function __(){

        if(self::$instance == null){
            self::$instance = new PodAuthProvider();
        }

        return self::$instance;
    }

    public function auth()
    {

        $server = request()->server();
        $query = request()->all();

        $clientId = 'default';

        if (!empty($server['HTTP_CLIENT_ID'])) {
            $clientId = $server['HTTP_CLIENT_ID'];
        }

        if (!empty($query['client'])) {
            $clientId = $query['client'];
        }


        if (isset($clientId)) {

            $configRedis = config("database.redis.default");

            $redis = new \Predis\Client('tcp://' . $configRedis["host"] . ':' . $configRedis["port"], [
                "parameters" => [
                    "password" => $configRedis["password"],
                    "database" => $configRedis["database"],
                ]
            ]);

            if ($redis->exists('db_pivot_' . $clientId)) {
                $config = unserialize($redis->get('db_pivot_' . $clientId));
            }

            if(!empty($clientId)){
                if(file_exists("config/templates/".$clientId.".php")){
                    include base_path("config/templates/".$clientId.".php");
                }
            }


            if (!empty($config)) {

                config(['oauth' => $config]);

            } else {

                $result = \DB::table('pivot_businesses')
                    ->join('sub_businesses', 'pivot_businesses.sub_business_id', '=', 'sub_businesses.id')
                    ->where('client_id', $clientId)->get()->toArray();


                if (!empty($result)) {

                    $result = (array) $result[0];

                    if ($result['is_active'] == 0) {
                        throw new CoreException('خطایی برای این کسب وکار رخ داده است. لطفا با مدیر سیستم تماس بگیرید');
                    }

                    $result = $this->createTreeResult($result);


                    $finalResult = $this->setAddress($result);

                    config(['oauth' => $finalResult]);

                    $redis->setex('db_pivot_' . $clientId, 300, serialize($finalResult));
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
