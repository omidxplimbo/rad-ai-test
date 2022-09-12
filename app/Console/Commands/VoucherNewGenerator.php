<?php

namespace App\Console\Commands;

use Exception;
use Illuminate\Console\Command;

class VoucherNewGenerator extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'voucherNewGenerator:start';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    protected $voucherSuffix  = 80;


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

        $businesses = config("businesses");

        foreach ($businesses as $business) {

            $getBusiness =  $this->getBusinessData($business["apiToken"]);

            if ($getBusiness->hasError) {

                echo " \t " . $business["apiToken"] . " Not Found \n ";

                continue;
            }

            $this->voucherGeneratorPerBusiness($business,  $getBusiness->result->id);
        }
    }


    public function voucherGeneratorPerBusiness($business, $businessId)
    {

        $business = (object) $business;

        $voucherCodes = [
            "sandaly-rdbO" . $this->voucherSuffix . "-" . $businessId
        ];

        echo "Generating Voucher Business : " . $businessId . "\n";

        foreach ($voucherCodes as $code) {

            $explodeVoucher = explode("-", $code);

            $curl = curl_init();

            $voucherData = [
                "hash" =>  $code,
                // "name" =>  $explodeVoucher[1],
                "name" =>  "سینما کوروش",
                "guildCode" => "TOURISM_GUILD",
                "count" => 1,
                "voucherType" => "percent",
                "discountPercentage" => $this->voucherSuffix,
                "amount" => "10000000",
                "expireDate" => "1401/06/24",
                "description" =>  "کد تخفیف برای بلاگر " . $explodeVoucher[1] . "",
                "productId" => [],
                "limitedConsumerId" => "",
                "effectiveDates" => "1401/06/17",
                "minInvoiceItemCount" => "",
                "minInvoiceAmount" => "",
                "currencyCode" => "",
                "type" => "16"
            ];


            curl_setopt_array($curl, array(
                CURLOPT_URL => 'https://rad-services.pod.ir/api/cms/vouchers',
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_ENCODING => '',
                CURLOPT_MAXREDIRS => 10,
                CURLOPT_TIMEOUT => 0,
                CURLOPT_FOLLOWLOCATION => true,
                CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
                CURLOPT_CUSTOMREQUEST => 'POST',
                CURLOPT_POSTFIELDS =>  http_build_query($voucherData),
                CURLOPT_HTTPHEADER => array(
                    'access-token: ' . $business->apiToken,
                    'client-id: ' . $business->clientId,
                ),
            ));

            // curl_setopt_array($curl, array(
            //     CURLOPT_URL => 'https://rad-services.pod.ir/api/cms/vouchers',
            //     CURLOPT_RETURNTRANSFER => true,
            //     CURLOPT_ENCODING => '',
            //     CURLOPT_MAXREDIRS => 10,
            //     CURLOPT_TIMEOUT => 0,
            //     CURLOPT_FOLLOWLOCATION => true,
            //     CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            //     CURLOPT_CUSTOMREQUEST => 'POST',
            //     CURLOPT_POSTFIELDS =>  http_build_query($voucherData),
            //     CURLOPT_HTTPHEADER => array(
            //         'access-token: ' . $business->apiToken,
            //         'client-id: ' . $business->clientId,
            //     ),
            // ));

            $response = curl_exec($curl);

            curl_close($curl);

            $createdVoucher  = json_decode($response);

            if (!empty($createdVoucher->result)) {

                echo  "\t" . $code . " : " . $createdVoucher->result[0]->id . " Generated \n";
            }
        }
    }

    public function getBusinessData($apiToken)
    {
        $curl = curl_init();
        curl_setopt_array($curl, array(
            CURLOPT_URL => 'https://api.pod.ir/srv/core/nzh/biz/getBusiness/',
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => '',
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 0,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => 'GET',
            CURLOPT_HTTPHEADER => array(
                'accept: application/json',
                '_token_: ' . $apiToken,
                '_token_issuer_: 1'
            ),
        ));
        $response = curl_exec($curl);
        curl_close($curl);
        return json_decode($response);
    }
}
