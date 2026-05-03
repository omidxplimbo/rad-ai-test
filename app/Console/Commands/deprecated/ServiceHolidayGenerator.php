<?php

namespace App\Console\Commands\deprecated;

use Illuminate\Console\Command;
use function config;

class ServiceHolidayGenerator extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'serviceHolidayGenerator:start';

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

            $getBusiness =  $this->getBusinessData($business["apiToken"]);

            if ($getBusiness->hasError) {

                echo " \t " . $business["apiToken"] . " Not Found \n " ;

                continue;
            }

            $this->serviceHolidayGeneratorPerBusiness($business,  $getBusiness->result->id);
        }
    }


    public function serviceHolidayGeneratorPerBusiness($business,$businessId)
    {

        $business = (object) $business;

        echo "Generating Service Holiday : " . $businessId . "\n";

        $curl = curl_init();

        curl_setopt_array($curl, array(
            CURLOPT_URL => 'https://rad-services.pod.ir/api/core/configurations/business?offDays%5B%5D=friday&offDates%5B%5D=2022/09/17&offDates%5B%5D=2022/09/25&offDates%5B%5D=2022/09/27&offDates%5B%5D=2022/10/05&offDates%5B%5D=2022/10/14&offDates%5B%5D=2022/12/27&offDates%5B%5D=2023/02/04&offDates%5B%5D=2023/02/11&offDates%5B%5D=2023/02/18&offDates%5B%5D=2023/03/08&offDates%5B%5D=2023/03/20',
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => '',
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 0,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => 'POST',
            CURLOPT_HTTPHEADER => array(
                'accept: application/json',
                'access-token:544b545120ac41cd9a622294e9550ff6',
                'client-id: ' . $business->clientId,
            ),
        ));


        $response = curl_exec($curl);


        curl_close($curl);

        $createdServiceHoliday  = json_decode($response);


        if (!empty($createdServiceHoliday->result)) {

            echo  "\t" . $createdServiceHoliday->result[0]->entityId . " Generated \n";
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
