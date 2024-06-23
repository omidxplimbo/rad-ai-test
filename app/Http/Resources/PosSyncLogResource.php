<?php

namespace App\Http\Resources;

use Carbon\Carbon;
use Illuminate\Http\Resources\Json\JsonResource;

class PosSyncLogResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array|\Illuminate\Contracts\Support\Arrayable|\JsonSerializable
     */
    public function toArray($request)
    {
        $data = parent::toArray($request);

        foreach ($data as $key => $value) {
            unset($data[$key]);
            $data[underlinesToCamelCase($key)] = $value;
        }

        $createdAtTimestamp = Carbon::parse($data['createdAt'])->timestamp;
        $updatedAtTimestamp = Carbon::parse($data['updatedAt'])->timestamp;

        $data['created'] = [
            'at' => $createdAtTimestamp,
            'user_name' => '',
            'ssoId' => $data['tmsRequester'],
        ];

        $data['updated'] = [
            'at' => $updatedAtTimestamp,
            'user_name' => '',
            'ssoId' => $data['tmsRequester'],
        ];

        unset($data['createdAt']);
        unset($data['updatedAt']);

        return $data;
    }
}
