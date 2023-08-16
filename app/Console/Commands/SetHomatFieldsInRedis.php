<?php

namespace App\Console\Commands;
use Core\System\Helper\ApiRepository;

use Fanap\Platform\Fanapium;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Redis;

class SetHomatFieldsInRedis extends Command
{

    protected $signature = 'setHomatFieldsInRedis:start';

    public function __construct()
    {
        parent::__construct();
    }

    public function handle()
    {
        $rows = Fanapium::_()->templateList(['offset' => 0, 'size' => 50]);
        if ($rows->hasError == false && !empty($rows->result)) {
            $promises = [];
            for ($i = 0; $i < $rows->count; $i += 50) {
                $promises[] = [
                    'data' => ['offset' => $i, 'size' => 50],
                    'url' => 'templateList'
                ];
            }

            $responsePromise = ApiRepository::_()->get(ApiRepository::_()->_threadApi . '/multi-url', ['threads' => $promises]);
            $igsApi = [];
            foreach ($responsePromise as $promise) {
                if ($promise->hasError == false && !empty($promise->result)) {
                    foreach ($promise->result as $result) {
                        $igsApi[] = $result->code;
                    }
                }
            }

            $igsInfo = [];
            foreach ($igsApi as $igCode) {
//                if (!in_array($igCode,['1282:IG-0000561:3','261:IG-0000281:0'])) {
                    $rows = Fanapium::_()->homatList([$igCode]);
                    if ($rows->hasError == false && !empty($rows->result)) {
                        $igsInfo[$igCode] = $rows->result[0];
                    }
//                }
            }

            if (count($igsInfo)) {
                Redis::set("igs", json_encode($igsInfo));
            }
        }
    }
}
