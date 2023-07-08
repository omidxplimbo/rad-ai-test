<?php

namespace App\Console\Commands;

use Carbon\Carbon;
use Core\Packages\temporary_business\TemporaryBusinesses;
use Fanap\Platform\Fanapium;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class UpdateTemporaryBusinessData extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'UpdateTemporaryBusinessData:start';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Update some data of temporary business if changes';

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        try {
            DB::beginTransaction();
            $tempBusiness = TemporaryBusinesses::all()->toArray();
            $apiTokens = [];
            if (!empty($tempBusiness)) {
                foreach ($tempBusiness as $value) {
                    $apiTokens[$value['id']] = $value;
                }
            }
            if (!empty($apiTokens)) {
                $podData = $this->getBusinessesInformation($apiTokens);
                $podData = $this->getBusinessesOwner($podData, $apiTokens);
                if (!empty($podData)) {
                    foreach ($podData as $key => $value) {
                        $tempBusiness = TemporaryBusinesses::find($key);
                        if ($tempBusiness->city != $value['city'] ||
                            $tempBusiness->state != $value['state'] ||
                            $tempBusiness->address != $value['address'] ||
                            $tempBusiness->active != $value['active'] ||
                            $tempBusiness->guilds != $value['guilds'] ||
                            (!empty($value['owner_name']) && $tempBusiness->owner_name != $value['owner_name']) ||
                            (!empty($value['owner_username']) && $tempBusiness->owner_username != $value['owner_username'])) {
                            $tempBusiness->city = $value['city'] ?? $tempBusiness->city;
                            $tempBusiness->guilds = $value['guilds'] ?? $tempBusiness->guilds;
                            $tempBusiness->state = $value['state'] ?? $tempBusiness->state;
                            $tempBusiness->address = $value['address'] ?? $tempBusiness->address;
                            $tempBusiness->active = $value['active'] ?? $tempBusiness->active;
                            $tempBusiness->owner_name = $value['owner_name'] ?? $tempBusiness->owner_name;
                            $tempBusiness->owner_username = $value['owner_username'] ?? $tempBusiness->username;
                            $tempBusiness->updated_at = Carbon::now('Asia/Tehran')->format('Y-m-d H:i:s');
                            $tempBusiness->save();
                        }
                    }
                    $this->info('Process successful');
                    DB::commit();
                }
            }
        } catch (\Exception $e) {
            $this->error('Process Unsuccessful');
            DB::rollBack();
        }
    }

    private function getBusinessesInformation($apiTokens)
    {
        $promises = [];
        $podData = [];
        $url = Fanapium::_()->getFanapiumServices()['bizGetBusiness'];

        // create request
        foreach ($apiTokens as $key => $tempBusiness) {
            $promises[$key] = [
                'url' => $url,
                'data' => [
                    '_token_' => $tempBusiness['api_token'],
                ]
            ];
        }
        if (!empty($promises)) {
            $response = Fanapium::_()->guzzleRequestsAsync($promises, true);
            foreach ($response as $key => $value) {

                if ($value->hasError) {
                    continue;
                }

                if (!empty($value->result)) {
                    $podData[$key] = [
                        'city' => !empty($value->result->city) ? $value->result->city : "",
                        'state' => !empty($value->result->state) ? $value->result->state : "",
                        'address' => !empty($value->result->address) ? $value->result->address : "",
                        'guilds' => !empty($value->result->guilds) ? json_encode($value->result->guilds, JSON_UNESCAPED_UNICODE) : "",
                        'active' => $value->result->active ?? "",
                    ];
                }
            }
        }
        return $podData;
    }

    private function getBusinessesOwner(array $podData, array $apiTokens)
    {
        $promises = [];
        $url = Fanapium::_()->getFanapiumServices()['getBusinessOwnerProfile'];

        // create request
        foreach ($apiTokens as $key => $tempBusiness) {
            $promises[$key] = [
                'url' => $url,
                'data' => [
                    '_token_' => $tempBusiness['api_token'],
                    '_token_issuer_' => 1
                ]
            ];
        }
        if (!empty($promises)) {
            $response = Fanapium::_()->guzzleRequestsAsync($promises, true);
            foreach ($response as $key => $value) {
                if (!isset($value->hasError) || $value->hasError) {
                    continue;
                }
                if (!empty($value->result)) {
                    $owner = [
                        'owner_name' => $value->result->name,
                        'owner_username' => $value->result->username
                    ];
                    $podData[$key] = array_merge($podData[$key], $owner);
                }
            }
        }
        return $podData;
    }
}
