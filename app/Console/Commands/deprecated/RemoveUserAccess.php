<?php

namespace App\Console\Commands\deprecated;

use Core\Packages\sub_business\PivotBusinesses;
use Illuminate\Console\Command;

class RemoveUserAccess extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'removeUserAccess:start';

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

        $removeUsers = [
            "masoudhasani65",
            "nimamoazez",
            "m.tavakoli",
            "user-16520892217452"
        ];

        foreach($businesses  as $business ) {
            foreach($removeUsers as $user) {

                echo $user . " : " . ( $business->alternative_name ?? "-" ) . "\n\n";

                $this->removeRadAccess($user, $business);

                $this->removePodAccess($user, $business);

            }

        }
    }

    public function removePodAccess($user, $business){

        $curl = curl_init();

        curl_setopt_array($curl, array(
            CURLOPT_URL => 'https://accounts.pod.ir/oauth2/grants/users/'.$user.'?identityType=username&client_id=sub%20bsiness%20Clinet%20Id',
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => '',
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 0,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => 'DELETE',
            CURLOPT_HTTPHEADER => array(
                'accept: application/json',
                'Content-Type: application/x-www-form-urlencoded',
                'Authorization: Bearer' . $business->api_token,
            ),
        ));

        curl_exec($curl);

        curl_close($curl);
    }
    public function removeRadAccess($user, $business){

        $curl = curl_init();

        curl_setopt_array($curl, array(
            CURLOPT_URL => 'https://rad-services.pod.ir/api/cms/users/'. $user,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => '',
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 0,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => 'DELETE',
            CURLOPT_HTTPHEADER => array(
                'Client-Id: '. $business->client_id,
                'Access-Token: ' . $business->api_token
            ),
        ));

        curl_exec($curl);

        curl_close($curl);
    }
}
