<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

class UpdateInvoicePercent extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:update-invoice-percent';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    /**
     * Execute the console command.
     */
    public function handle()
    {

        $token = "49243083847e418b8fea994660048da4.XzIwMjQ1";
 
        $services = $this->getServices($token);

        foreach($services->result as $item){
            
            $this->multiInvoicePercent($token, $item);

        }
    }


    public function getServices($api_token){

        $curl = curl_init();

        curl_setopt_array($curl, [
        CURLOPT_URL => "https://rad-services.pod.ir/api/core/services/manage?size=50&offset=250",
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_ENCODING => "",
        CURLOPT_MAXREDIRS => 10,
        CURLOPT_TIMEOUT => 30,
        CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
        CURLOPT_CUSTOMREQUEST => "GET",
        CURLOPT_HTTPHEADER => [
            "Accept: application/json",
            "Access-Token: " . $api_token,
            "Client-Id: c5fd8h87b048578ebf4f4ca7e8603f",
        ],
        ]);

        $response = curl_exec($curl);
 
        curl_close($curl);

        return json_decode($response);
    }

    public function multiInvoicePercent($api_token, $item){

        if(!empty($item->metadata->multiInvoicePercent)){

            $multiInvoicePercents = $item->metadata->multiInvoicePercent ;

            foreach($multiInvoicePercents as $multiInvoicePercent) {
    
                $dealerBusinessIds = [];
                $dealerBusinessShares = [];
                $dealerBusinessShareTypes = [];
                
                if(!empty($multiInvoicePercent->dealers)){

                    foreach($multiInvoicePercent->dealers as $dealer){
                        array_push($dealerBusinessIds , $dealer->businessId);
                        array_push($dealerBusinessShares , $dealer->share);
                        array_push($dealerBusinessShareTypes , $dealer->shareType);
                    }
                  
                }

                $clientMetadata = $multiInvoicePercent->clientMetadata;

                if(isset($clientMetadata->fixedAmountPerItem)){

                    $clientMetadata->fixedAmountPerItem[0]->pricePerItem = 50050;

                }

                if(isset($clientMetadata->version)){

                    $clientMetadata->version = $clientMetadata->version + 1;    
                    $clientMetadata->date = date("Y/m/d");    
                    // $clientMetadata->version =  1;    
                }
                
                $payload = [
                    "dealerBusinessId" => $dealerBusinessIds ,
                    "dealerBusinessShare" => $dealerBusinessShares ,
                    "dealerBusinessShareType" => $dealerBusinessShareTypes ,
                    "clientMetadata" => $clientMetadata,
                    "mainShareType" => $multiInvoicePercent->mainBusiness->type,
                    "sellerShareType" => $multiInvoicePercent->sellerBusiness->type,
                    "providerShareType" => $multiInvoicePercent->providerBusiness->type,
                    "enable" => $multiInvoicePercent->enable,
                    "main" => $multiInvoicePercent->mainBusiness->share,
                    "provider" => $multiInvoicePercent->providerBusiness->share,
                    "seller" => $multiInvoicePercent->sellerBusiness->share,
                    "uniqueId" => $multiInvoicePercent->uniqueId
                ];

                if(!empty($multiInvoicePercent->businessLevel)){
                    $payload["businessLevel"] = $multiInvoicePercent->businessLevel;
                }

                $curl = curl_init();

                curl_setopt_array($curl, [
                    CURLOPT_URL => "https://rad-services.pod.ir/api/core/services/".$item->entityId."/multi-invoice-percent",
                    CURLOPT_RETURNTRANSFER => true,
                    CURLOPT_ENCODING => "",
                    CURLOPT_MAXREDIRS => 10,
                    CURLOPT_TIMEOUT => 30,
                    CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
                    CURLOPT_CUSTOMREQUEST => "PUT",
                    CURLOPT_POSTFIELDS => json_encode($payload),
                    CURLOPT_HTTPHEADER => [
                        "Accept: application/json",
                        "Access-Token: " . $api_token,
                        "Content-Type: application/json",
                        "Client-Id: c5fd8h87b048578ebf4f4ca7e8603f",
                    ],
                ]);
        
                $response = json_decode(curl_exec($curl));  

                if($response->hasError){
                    \Log::info($item->entityId);
                }
                else{
                    \Log::info("Done-------" . $item->entityId);
                }

                curl_close($curl);
                
            }

        }

    }
}
