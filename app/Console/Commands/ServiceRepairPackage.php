<?php

namespace App\Console\Commands;

use Exception;
use Illuminate\Console\Command;

class ServiceRepairPackage extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'serviceRepairPackage:start';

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

        $businesses = config("businesses");

        foreach ($businesses as $business) {
            $this->manageServices($business);
        }
    }



    public function manageServices($business)
    {

        $business = (object) $business;

        
        echo "Generating Service Business : " . $business->bizId . "\n";

        $packages = [
            5,
            10,
            50,
            100,
            200,
            500
        ];

        foreach($packages as $package){

            $curl = curl_init();

            curl_setopt_array($curl, array(
                // CURLOPT_URL => 'https://rad-services.pod.ir/api/core/services/manage?offset=0&size=20&getProvider=true&orderTagTree=child&name=پکیج '.$package.'&operationName=is',
                CURLOPT_URL => 'https://rad-services.pod.ir/api/core/services/manage?offset=0&size=20&getProvider=true&orderTagTree=child&name=%D9%BE%DA%A9%DB%8C%D8%AC%20' . $package . '&operationName=is',
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_ENCODING => '',
                CURLOPT_MAXREDIRS => 10,
                CURLOPT_TIMEOUT => 0,
                CURLOPT_FOLLOWLOCATION => true,
                CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
                CURLOPT_CUSTOMREQUEST => 'GET',
                CURLOPT_HTTPHEADER => array(
                    'access-token: ' . $business->apiToken,
                    'client-id: ' . $business->clientId . '',
                ),
            ));

            $response = curl_exec($curl);

            curl_close($curl);

            $rows = json_decode($response);


            if (!empty($rows->result)) {

                foreach ($rows->result as $row) {

                    try {

                        $this->updateServiceContent($business, $row);
                    } catch (Exception $e) {

                        dd($e->getMessage());
                    }
                }
            }

        }
        
    }




    public function updateServiceContent($business, $service)
    {
        $curl = curl_init();

        $arrayOfTagTrees = [];
        if (!empty($service->tagTrees)) {
            foreach ($service->tagTrees as $tagTree) {
                $arrayOfTagTrees[] = $tagTree->name;
            }
        }

        $serviceData = [
            "name" => $service->name,
            "agentId" => $service->metadata->agentId ?? "",
            "location" => $service->metadata->location,
            "description" => $service->data,
            "condition" => $service->metadata->condition,
            "tagTrees" => $arrayOfTagTrees,
            "preview" => $service->metadata->preview ?? "",
            "contentId" => "",
            "businessId" => $service->metadata->businessId,
            "businessType" => $service->metadata->businessType,
            "useBeforeStartTime" => "",
            "useBeforeEndTime" => ""
        ];

        curl_setopt_array($curl, array(
            CURLOPT_URL => 'https://rad-services.pod.ir/api/core/services/' . $service->entityId . '?serviceSetContentId=' . $business->serviceSetContentId . '',
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => '',
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 0,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => 'PUT',
            CURLOPT_POSTFIELDS =>  http_build_query($serviceData),
            CURLOPT_HTTPHEADER => array(
                'access-token: ' . $business->apiToken . '',
                'client-id: ' . $business->clientId . '',
            ),
        ));

        $response = curl_exec($curl);

        curl_close($curl);

        $updatedService = json_decode($response);


        if (!empty($updatedService->result)) {

            $getSections = $updatedService->result;

            echo "updatedService : " . $getSections->entityId . " \n";

            if (!empty($getSections->metadata->sections)) {

                if (count($getSections->metadata->sections) > 1) {
                    \Log::info("__MultiSections__Service" . $getSections->entityId);
                }

                foreach ($getSections->metadata->sections as $section) {

                    $this->handleSections($business, $service, $section);
                }
            }
        }
    }


    public function handleSections($business, $service, $section)
    {

        $curl = curl_init();

        $sectionData = [
            "name" => $section->name,
            "sectionUniqueId" => $section->uniqueId
        ];

        curl_setopt_array($curl, array(
            CURLOPT_URL => 'https://rad-services.pod.ir/api/core/services/' . $service->entityId . '/section?maxCapacity=1000&minCapacity=1',
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => '',
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 0,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => 'PUT',
            CURLOPT_POSTFIELDS => http_build_query($sectionData),
            CURLOPT_HTTPHEADER => array(
                'access-token: ' . $business->apiToken . '',
                'client-id: ' . $business->clientId . '',
            ),
        ));

        $response = curl_exec($curl);
        curl_close($curl);

        $sectionUpdated = json_decode($response);

        if (!$sectionUpdated->hasError) {

            echo "\t Section Updated " . $section->name . "\n";
        }
    }
}
