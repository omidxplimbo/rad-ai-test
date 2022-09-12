<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

class LikeGenerator extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'likeGenerator:start';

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

        $businesses = $this->getBusinessData();

        if (!empty($businesses->result)) {

            foreach ($businesses->result  as $business) {

                echo "\n businessId " . $business->id . " ------ " . "\n\n";

                $this->enableCommentOnPost($business);

                $this->enableLikePost($business);
            
                $this->enableRatePost($business);

            }
        }
    }


    public function getBusinessData()
    {
        $curl = curl_init();

        curl_setopt_array($curl, array(
            CURLOPT_URL => 'https://rad-services.pod.ir/api/cms/businesses/sub/enable?offset=100&size=50',
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => '',
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 0,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => 'GET',
            CURLOPT_HTTPHEADER => array(
                'accept: application/json, text/plain, /',
                'access-token: a48694151c2e4cf5b3637c4d45df82d7.XzIwMjI5',
                'client-id: 19587064j7b27442c839dd63053857654',
            ),
        ));

        $response = curl_exec($curl);

        return json_decode($response);

    }


    public function enableCommentOnPost($business)
    {

        $curl = curl_init();

        curl_setopt_array($curl, array(
            CURLOPT_URL => 'http://api.pod.ir/srv/core/nzh/biz/enableCommentOnPost/?postIds=' . $business->relatedPost->id,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => '',
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 0,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => 'POST',
            CURLOPT_HTTPHEADER => array(
                'accept: application/json',
                '_token_: dee74b6f39174956aae6924ebae4a422',
                '_token_issuer_: 1',
            ),
        ));

        $response = curl_exec($curl);

        echo "\t" . $response . "\n";

    }

    public function enableLikePost($business)
    {

        $curl = curl_init();

        curl_setopt_array($curl, array(
            CURLOPT_URL => 'http://api.pod.ir/srv/core/nzh/biz/enableLikePost/?postIds=' . $business->relatedPost->id,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => '',
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 0,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => 'POST',
            CURLOPT_HTTPHEADER => array(
                'accept: application/json',
                '_token_: dee74b6f39174956aae6924ebae4a422',
                '_token_issuer_: 1',
            ),
        ));

        $response = curl_exec($curl);

        echo "\t" . $response . "\n";
    }


    public function enableRatePost($business)
    {

        $curl = curl_init();

        curl_setopt_array($curl, array(
            CURLOPT_URL => 'http://api.pod.ir/srv/core/nzh/biz/enableRatePost/?postIds=' . $business->relatedPost->id,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => '',
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 0,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => 'POST',
            CURLOPT_HTTPHEADER => array(
                'accept: application/json',
                '_token_: dee74b6f39174956aae6924ebae4a422',
                '_token_issuer_: 1',
            ),
        ));

        $response = curl_exec($curl);

        echo "\t" . $response . "\n";
    }
}
