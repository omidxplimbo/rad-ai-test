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

            $this->voucherGeneratorPerBusiness($business);
        }
    }


    public function voucherGeneratorPerBusiness($business)
    {

        $business = (object) $business;

        $getBusiness = \DB::table("pivot_businesses")
            ->select("sub_businesses.business_id as bizId")
            ->join("sub_businesses", "sub_businesses.id", "pivot_businesses.sub_business_id")
            ->where("api_token", $business->apiToken)->first();


        $voucherCodes = [
            "sandaly-marjan-" . $this->voucherSuffix . "-" . $getBusiness->bizId,
            "sandaly-saba-" . $this->voucherSuffix  . "-" . $getBusiness->bizId,
            "sandaly-milad-" . $this->voucherSuffix  . "-" . $getBusiness->bizId,
        ];

        echo "Generating Voucher Business : " . $getBusiness->bizId . "\n";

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
                CURLOPT_URL => 'https://rad-sandbox.pod.ir/api/cms/vouchers',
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
}
