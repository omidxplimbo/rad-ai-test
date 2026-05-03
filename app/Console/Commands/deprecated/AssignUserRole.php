<?php

namespace App\Console\Commands\deprecated;

use Illuminate\Console\Command;
use function config;

class AssignUserRole extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'assignUserRole:start';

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

            $business = (object) $business;

            $rolesString = $this->getRoles($business);

            $this->createRoles($business, $rolesString);

        }
    }


    public function getRoles($business)
    {
        $curl = curl_init();

        curl_setopt_array($curl, array(
            CURLOPT_URL => 'https://rad-services.pod.ir/api/cms/roles/all?size=10&offset=0',
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => '',
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 0,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => 'GET',
            CURLOPT_HTTPHEADER => array(
                'accept: application/json',
                'client-id: ' . $business->clientId,
                'Content-Type: application/x-www-form-urlencoded',
                'Access-Token:' . $business->apiToken
            ),
        ));

        $response = curl_exec($curl);

        curl_close($curl);

        $roles = json_decode($response);

        $roleItems = [];

        if (!empty($roles->result)) {
            foreach ($roles->result as $role) {
                $roleItems[] = "roleId[]=" . $role->entityId;
            }
        }

        return implode("&", $roleItems);

    }


    public function createRoles($business, $rolesString)
    {

        $curl = curl_init();

        curl_setopt_array($curl, array(
            CURLOPT_URL => 'https://rad-services.pod.ir/api/cms/users/raminmaleki',
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => '',
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 0,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => 'POST',
            CURLOPT_POSTFIELDS => 'businessId='.$business->bizId.'&businessType=سازمان&status=active&'.$rolesString ,
            CURLOPT_HTTPHEADER => array(
                'Access-Token:' . $business->apiToken,
                'client-id: ' . $business->clientId,
            ),
        ));

        $response = curl_exec($curl);

        curl_close($curl);

        echo $business->bizId . "-------" .$response;
    }
}
