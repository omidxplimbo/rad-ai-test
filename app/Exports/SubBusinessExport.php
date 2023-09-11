<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromArray;


class SubBusinessExport implements FromArray
{
    /**
     * @return \Illuminate\Support\Collection
     */

    public function headings(): array
    {
        return [
            "id",
            "name",
            "description",
            "address",
            "city",
            "state",
            "userId",
            "ssoId",
            "firstName",
            "lastName",
            "active",
            "agent.firstName",
            "agent.lastName",
            "agent.ssoId",
            "agent.cellphoneNumber",
            "agent.nationalCode",
            "username",
            "creator.id",
            "creator.name",
            "owner.id",
            "owner.owner",
            "owner.ssoId",
            "businessType",
            "guilds.name"
        ];
    }

    public function array(): array
    {
        $businessResult = [];

        $items = \DB::table('pivot_businesses')
            ->join('sub_businesses', 'pivot_businesses.sub_business_id', '=', 'sub_businesses.id')
            ->where('parent_business_id', 4)
            ->orderBy("pivot_businesses.id", "desc")
            ->get();

        foreach ($items as $item) {

            $curl = curl_init();

            curl_setopt_array(
                $curl,
                array(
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
                        '_token_: ' . $item->api_token,
                        '_token_issuer_: 1',
                    ),
                )
            );

            $response = curl_exec($curl);

            curl_close($curl);

            $data = json_decode($response);

            if (!empty($data->result->id)) {

                $business = $data->result;

                $guilds = [] ;
                if( count($business->guilds) ) {
                    foreach($business->guilds as $guild){
                        $guilds[]= $guild->name;
                    }
                }

                $businessResult[] = [
                    "id" => $business->id,
                    "name" => $business->name,
                    "description" => $business->description,
                    "address" => $business->address,
                    "city" => $business->city,
                    "state" => $business->state,
                    "userId" => $business->userId,
                    "ssoId" => $business->ssoId,
                    "firstName" => $business->firstName ?? "",
                    "lastName" => $business->lastName ?? "",
                    "active" => $business->active,
                    "agent.firstName" => !empty($business->agent->firstName) ? $business->agent->firstName : "",
                    "agent.lastName" => !empty($business->agent->lastName) ? $business->agent->lastName : "",
                    "agent.ssoId" => !empty($business->agent->id) ? $business->agent->id : "",
                    "agent.cellphoneNumber" => !empty($business->agent->cellphoneNumber) ? $business->agent->cellphoneNumber : "",
                    "agent.nationalCode" => !empty($business->agent->nationalCode) ? $business->agent->nationalCode : "",
                    "username" => $business->username,
                    "creator.id" => !empty($business->creator->id) ? $business->creator->id : "",
                    "creator.name" => !empty($business->creator->name) ? $business->creator->name : "",
                    "owner.id" => !empty($business->owner->id) ? $business->owner->id : "",
                    "owner.name" => !empty($business->owner->name) ? $business->owner->name : "",
                    "owner.ssoId" => !empty($business->owner->ssoId) ? $business->owner->ssoId : "",
                    "businessType" =>  $business->businessType,
                    "guilds.name" => implode(",", $guilds)
                ];
            }
        }

        return $businessResult;
    }
}