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
            ['name' => 'سالن طره', 'bizId' => '1224509', 'serviceSetContentId' => '3478243', 'clientId' => '22270168f158c4f3e95610816a49b7e02', 'apiToken' => '4f450d6224f4420daedd8d2887415568'],
        ];

        foreach ($businesses as $business) {

            $this->voucherGeneratorPerBusiness($business);
        }
    }


    public function voucherGeneratorPerBusiness($business)
    {

        $business = (object) $business;

        $voucherCodes = [
            "sandaly-marjan-" . $this->voucherSuffix . "-" . $business->bizId,
            "sandaly-saba-" . $this->voucherSuffix  . "-" . $business->bizId,
            "sandaly-milad-" . $this->voucherSuffix  . "-" . $business->bizId,
        ];

        echo "Generating Voucher Business : " . $business->bizId . "\n";

        foreach ($voucherCodes as $code) {

            $explodeVoucher = explode("-", $code);

            $curl = curl_init();

            $voucherData = [
                "hash" =>  $code,
                "name" =>  $explodeVoucher[1],
                "guildCode" =>  "TOURISM_GUILD",
                "count" =>  1,
                "voucherType" =>  "percent",
                "discountPercentage" =>  "20",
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

                echo  "\t" . $code . " : " . $createdVoucher->result->id . "Generated \n";
            }
        }
    }
}
