<?php

namespace App\Console\Commands;

use Core\Packages\sub_business\PivotBusinesses;
use Illuminate\Console\Command;
use Illuminate\Database\Eloquent\Relations\Pivot;

class AddFieldContent extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'addField:start';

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

        $businesses =   PivotBusinesses::where('parent_business_id',4)->get();

        foreach ($businesses as $business) {

            $curl = curl_init();
            curl_setopt_array($curl, array(
                CURLOPT_URL => 'https://api.pod.ir/srv/core/nzh/biz/addGuildToBusiness/?guildCode=TOILETRIES_GUILD&currency=IRR',
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_ENCODING => '',
                CURLOPT_MAXREDIRS => 10,
                CURLOPT_TIMEOUT => 0,
                CURLOPT_FOLLOWLOCATION => true,
                CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
                CURLOPT_CUSTOMREQUEST => 'GET',
                CURLOPT_HTTPHEADER => array(
                    'accept: application/json',
                    '_token_: ' . $business->api_token,
                    '_token_issuer_: 1',
                 ),
            ));

            $response = curl_exec($curl);

            curl_close($curl);

            echo  $response . "\n";
        }
    }
}
