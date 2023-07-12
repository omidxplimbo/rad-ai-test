<?php

namespace App\Console\Commands;

use Core\Packages\temporary_business\TemporaryBusinesses;
use Fanap\Platform\Fanapium;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class TempBusinessUpdateNameAndDescription extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'tempBusinesses:updateName';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        $allTempData = [];
        $nameAndDec = [];
        $promise = [];
        try {
            $getAllTemps = TemporaryBusinesses::all(['id', 'api_token', 'name', 'description'])->toArray();
            if (!empty($getAllTemps)) {
                // create promise for async request
                foreach ($getAllTemps as $item) {
                    $allTempData[$item['id']] = $item;
                    $data = ['_token_' => $item['api_token'], '_token_issuer_' => 1];
                    $promise[$item['id']] = ['url' => Fanapium::_()->getFanapiumServices()['bizGetBusiness'], 'data' => $data];
                }
                unset($getAllTemps);
                $response = Fanapium::_()->guzzleRequestsAsync($promise, true);
                if (isset($response->hasError) && $response->hasError) {
                    $this->error($response->message);
                }

                // create payload for update database
                foreach ($response as $key => $value) {
                    if ($value->hasError || empty($value->result) || !isset($value->result->id)) {
                        continue;
                    }
                    $nameAndDec[$key] = ['name' => $value->result->name, 'description' => $value->result->description];
                }

            }
            if (!empty($nameAndDec)) {
                try {
                    DB::beginTransaction();
                    foreach ($nameAndDec as $key => $item) {
                        if ($item['name'] != $allTempData[$key]['name'] || $item['description'] != $allTempData[$key]['description']) {
                            DB::table('temporary_businesses')->where('id', $key)->update($item);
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

    }
}
