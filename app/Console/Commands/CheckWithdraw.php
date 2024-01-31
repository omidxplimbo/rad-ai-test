<?php

namespace App\Console\Commands;

use Carbon\Carbon;
use Core\Packages\notification\Notifications;
use Core\Packages\sub_business\PivotBusinesses;
use Fanap\Platform\Fanapium;
use Illuminate\Console\Command;

class CheckWithdraw extends Command
{

    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'checkWithdraw:start';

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

        // check pivot database
        $pivotData = PivotBusinesses::with('parentBusiness', 'subBusiness')
            ->where('check_withdraw', true)->get();


        if (!empty($pivotData)) {

            $businesses = [];
            $allApiTokens = [];

            // get invoices data
            foreach ($pivotData as $item) {
                $businesses[] = [
                    'id' => $item->id,
                    'businessId' => $item->subBusiness->business_id,
                    'apiToken' => $item->api_token,
                    'parentToken' => $item->parentBusiness->api_token,
                    'parentBusinessId' => $item->parentBusiness->business_id
                ];
                $allApiTokens[$item->id] = $item->parentBusiness->api_token;
            }

            if (!empty($businesses)) {

                // create promise for get invoices
                $getInvoices = $this->getInvoices($businesses);

                // create message data
                $messageData = $this->createMessageData($getInvoices, $allApiTokens);

                // send message
                if (!empty($messageData)) {
                    foreach ($messageData as $process) {
                        $finalProcess[] =
                            Fanapium::_()->sendNotificationMessage($process['data'], 'sendSmsNotification', true);
                    }
                    if (!empty($finalProcess)) {
                        Fanapium::_()->guzzleRequestsAsync($finalProcess, true);

                    }
                }

            }


        }

    }

    private function getInvoices($businesses)
    {
        $promise = [];
        foreach ($businesses as $item) {
            $data = [
                '_token_' => $item['apiToken'],
                '_token_issuer_' => 1,
                'withdrawable' => 'false',
                'isClosed' => 'true',
                'isPayed' => 'true',
                'size' => 1,
                'offset' => 0,
                'toDate' => converteDateToPersian(Carbon::now('Asia/Tehran')->subHours(36)->toDateTime()->format('Y/m/d H:i:s'), 'Y/m/d H:i:s', 'Y/m/d H:i:s')
            ];

            $promise[$item['id']] = ['url' => Fanapium::_()->getFanapiumServices()['getInvoiceListBrief'], 'data' => $data];
        }

        return Fanapium::_()->guzzleRequestsAsync($promise, true);

    }
    private function createMessageData($getInvoices, $allApiTokens): array
    {
        $messageData = [];
        $checkBusinessId = [];

        // set pod env
        $getEnv['environment'] = env('POD_ENV');

        // get parent owners
        list($owners, $agents) = $this->getOwnerData($allApiTokens);

        // get message config
        $messageConfig = config('businessWithdraw');
        $messageUsers = collect($messageConfig['ssoIds'])->values()->toArray();


        // create message data
        foreach ($getInvoices as $key => $item) {

            if (!$item->hasError && !empty($item->result)) {

                // init data
                $variables = [
                    '#businessName' => $item->result[0]->business->name,
                    '#businessId' => $item->result[0]->business->id,
                    '#totalAmount' => $item->aggregations->totalAmountSum,
                    '#count' => $item->count
                ];
                $content = strtr($messageConfig['message'], $variables);

                if (array_key_exists($item->result[0]->business->id, $checkBusinessId)) {

                    // check parent owner or agent
                    if (array_key_exists($key, $owners)) {
                        $checkBusinessId[$item->result[0]->business->id]['ssoId'][] = (int)$owners[$key];
                    }
                } else {
                    $payload = [
                        'type' => 'sms',
                        'content' => $content,
                        'ssoId' => $messageUsers
                    ];

                    // check parent owner or agent
                    if (array_key_exists($key, $owners)) {
                        $payload['ssoId'][] = (int)$owners[$key];
                    }
                    $checkBusinessId[$item->result[0]->business->id] = $payload;
                }

                if (array_key_exists($key, $agents)) {
                    $payload = [
                        'type' => 'sms',
                        'content' => $content,
                        'mobile' => $agents[$key]
                    ];
                    $messageData[] = Notifications::_()->send($payload, true, false, false, $getEnv);
                }
            }
        }

        if (!empty($checkBusinessId)) {
            foreach ($checkBusinessId as $item) {
                $item['ssoId'] = array_values(array_unique($item['ssoId']));
                $messageData[] = Notifications::_()->send($item, true, false, false, $getEnv);
            }
        }

        return $messageData;
    }
    private function getOwnerData($apiTokens)
    {
        $owners = [];
        $agents = [];
        $promise = [];

        foreach ($apiTokens as $key => $item) {
            $data = [
                '_token_' => $item,
                '_token_issuer_' => 1,
            ];
            $promise[$key] = ['url' => Fanapium::_()->getFanapiumServices()['bizGetBusiness'], 'data' => $data];
        }

        $response = Fanapium::_()->guzzleRequestsAsync($promise, true);

        foreach ($response as $key => $item) {
            if (!$item->hasError && !empty($item->result)) {
                if (isset($item->result->owner)) {
                    $owners[$key] = $item->result->owner->ssoId;
                } elseif (isset($item->result->agent)) {
                    $agents[$key] = $item->result->agent->cellphoneNumber;
                }
            }
        }

        return [$owners, $agents];
    }
}
