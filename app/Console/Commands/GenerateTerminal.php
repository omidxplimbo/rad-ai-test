<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use ParentBusiness;
use SubBusiness;

class GenerateTerminal extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'generateTerminal:start';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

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
        $businesses = \DB::table('pivot_businesses')
            ->select("pivot_businesses.*", "sub_businesses.business_id")
            ->join("sub_businesses", "sub_businesses.id", "pivot_businesses.sub_business_id")
            ->where("parent_business_id", 4)->get();

        if (!empty($businesses)) {
            foreach ($businesses as $business) {
                $this->addPaymentTerminalPermission($business);
            }
        }
    }


    public function addPaymentTerminalPermission($business)
    {
        $curl = curl_init();

        curl_setopt_array($curl, array(
            CURLOPT_URL => 'https://api.pod.ir/srv/core/nzh/biz/addPaymentTerminalPermission/?terminalNumber=2404602&businessId=' . $business->business_id . '&guildCode=TOURISM_GUILD&guildCode=TOILETRIES_GUILD&guildCode=FOOD_GUILD',
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => '',
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 0,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => 'POST',
            CURLOPT_HTTPHEADER => array(
                '_token_: 5d855e7806b74907ad3ebd010ee93578',
                '_token_issuer_: 1'
            ),
        ));

        $response = curl_exec($curl);

        curl_close($curl);

        $generatedTerminal = json_decode($response);

        if ($generatedTerminal->hasError) {
            echo "\t Business Updated " . $business->business_id . "\n";
        }else{
            echo $business->business_id . " Done  \n";
        }

    }
}
