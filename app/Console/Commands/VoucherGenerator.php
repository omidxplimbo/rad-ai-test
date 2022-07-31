<?php

namespace App\Console\Commands;

use Exception;
use Illuminate\Console\Command;

class VoucherGenerator extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'voucherGenerator:start';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    protected $voucherSuffix  = 20;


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
        $businesses = [
            [
                'clientId' => '17959574q2f0347718971594ccd86f3f4',
                'apiToken' => '0be610219c7841ee8864d943318ebd4b'
            ],
        ];

        foreach ($businesses as $business) {

            $getBusiness =  $this->getBusinessData($business["apiToken"]);

            if ($getBusiness->hasError) {

                echo $business["apiToken"] . "Not Found" ;

                continue;
            }

            $this->voucherGeneratorPerBusiness($business,  $getBusiness->result->id);
        }
    }


    public function voucherGeneratorPerBusiness($business,$businessId)
    {

        $business = (object) $business;

        $voucherCodes = [
            "sandaly-marjan-" . $this->voucherSuffix . "-" . $businessId,
            "sandaly-saba-" . $this->voucherSuffix  . "-" . $businessId,
            "sandaly-milad-" . $this->voucherSuffix  . "-" . $businessId,
        ];

        echo "Generating Voucher Business : " . $businessId . "\n";

        foreach ($voucherCodes as $code) {

            $explodeVoucher = explode("-", $code);

            $curl = curl_init();

            $voucherData = [
                "hash" =>  $code,
                "name" =>  $explodeVoucher[1],
                "guildCode" =>  "TOURISM_GUILD",
                "count" =>  1,
                "voucherType" =>  "percent",
                "discountPercentage" =>  $this->voucherSuffix,
                "amount" =>  "1000000000000000",
                "expireDate" =>  "1403/12/30",
                "description" =>  "کد تخفیف برای بلاگر " . $explodeVoucher[1] . "",
                "productId" =>  [],
                "limitedConsumerId" =>  "",
                "effectiveDates" =>  "",
                "minInvoiceItemCount" =>  "",
                "minInvoiceAmount" =>  "",
                "currencyCode" =>  "",
                "type" =>  "8",
                "perUserUsageLimitCount" => [
                    "1000"
                ]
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
