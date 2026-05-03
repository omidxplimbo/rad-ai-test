<?php

namespace App\Console\Commands;

use Core\Packages\sub_business\PivotBusinesses;
use Core\Packages\sub_business\SubBusinesses;
use Fanap\Platform\Fanapium;
use Fanap\Platform\traits\Cache;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class subName extends Command
{
    use Cache;

    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'sub:name';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Update name and description from pod to sub businesses table';

    /**
     * Create a new command instance.
     *
     * @return void
     */
    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Execute the console command.
     *
     * @return mixed
     */
    public function handle()
    {
        $getAllSub = SubBusinesses::all(['id', 'business_id'])->toArray();
        $allApiToken = [];
        $nameAndDec = [];
        $promise = [];
        if (!empty($getAllSub)) {
            try {
                // get api_token from database
                foreach ($getAllSub as $item) {
                    $allApiToken[$item['id']] = PivotBusinesses::where('sub_business_id', $item['id'])->pluck('api_token')->toArray();
                }

                if (!empty($allApiToken)) {
                    // create unique items
                    foreach ($allApiToken as $key => $value) {
                        $value = array_values(array_unique($value));
                        if (isset($value[0])) {
                            $allApiToken[$key] = $value[0];
                        }
                    }

                    // create promise for async request
                    foreach ($allApiToken as $key => $item) {
                        $data = ['_token_' => $item];
                        $promise[] = ['url' => Fanapium::_()->getFanapiumServices()['bizGetBusiness'], 'data' => $data];
                    }
                    $response = Fanapium::_()->guzzleRequestsAsync($promise, true);
                    if (isset($response->hasError) && $response->hasError == true) {
                        $this->error($response->message);
                    }

                    // create payload for update database
                    foreach ($response as $key => $value) {
                        if ($value->hasError || empty($value->result) || !isset($value->result->id)) {
                            continue;
                        }
                        $nameAndDec[] = ['businessId' => $value->result->id, 'name' => $value->result->name, 'description' => $value->result->description,
                            'pod_make' => 0];
                    }

                }
                if (!empty($nameAndDec)) {
                    $keys = $this->getCacheKeysWithoutClient('*db_pivot');
                    if (!empty($keys)) {
                        $this->delCacheArray($keys);
                    }
                    try {
                        DB::beginTransaction();
                        foreach ($nameAndDec as $key => $item) {
                            $businessId = $item['businessId'];
                            unset($item['businessId']);
                            SubBusinesses::where('business_id', $businessId)->update($item);
                        }
                        DB::commit();
                    } catch (\Exception $exception) {
                        DB::rollBack();
                        $this->error('Unsuccessful Copy');
                    }
                }
                $this->info('Successful Copy');
            } catch (\Exception $exception) {
                $this->error('Unsuccessful Copy');
            }

        } else {
            $this->error('Noting to Change');
        }
    }
}
