<?php

namespace App\Console\Commands;

use Core\Packages\sub_business\PivotBusinesses;
use Core\Packages\sub_business\SubBusinesses;
use Fanap\Platform\Fanapium;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class businessNameUpdate extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'businessNameUpdate:start';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Update businesses name and description if changed';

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

                    // create payload for update database
                    foreach ($response as $value) {
                        if ($value->hasError == true || empty($value->result) || !isset($value->result->id)) {
                            continue;
                        }
                        $nameAndDec[] = ['businessId' => $value->result->id, 'name' => $value->result->name, 'description' => $value->result->description, 'pod_make' => 0];
                    }

                }
                if (!empty($nameAndDec)) {
                    try {
                        DB::beginTransaction();
                        foreach ($nameAndDec as $item) {
                            $businessId = $item['businessId'];
                            unset($item['businessId']);
                            $subField = SubBusinesses::where('business_id', $businessId)->first();
                            if ($item['name'] !== $subField->name || $item['description'] !== $subField->description) {
                                $subField->fill($item)->save();
                            }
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
