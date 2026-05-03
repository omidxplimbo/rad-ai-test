<?php

namespace App\Console\Commands\deprecated;

use Illuminate\Console\Command;
use function config;

class GrantGenerator extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'grantGenerator:start';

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
        $businesses = config("businesses");

        foreach ($businesses as $business) {
            $this->createGrant($business);
        }
    }

    public function createGrant($business){

        $business = (object) $business ;

        $curl = curl_init();

        curl_setopt_array($curl, array(
            CURLOPT_URL => 'https://accounts.pod.ir/oauth2/grants/users/09214694417?identityType=phone_number&client_id=' . $business->clientId,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => '',
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 0,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => 'PUT',
            CURLOPT_HTTPHEADER => array(
                'Content-Type: application/x-www-form-urlencoded',
                'Authorization: Bearer ' . $business->apiToken
            ),
        ));

        $response = curl_exec($curl);

        curl_close($curl);

        echo $business->apiToken . " ----- ". $response . "\n";

    }

}
