<?php

namespace App\Console\Commands;

use Carbon\Carbon;
use Core\Packages\sub_business\PivotBusinesses;
use Core\System\Exceptions\CoreException;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;
use DB;
use Core\Packages\schedule\src\model\Schedule as Schedules;

class schedule extends Command
{
    protected $signature = 'schedule:start';

    public function descriptionLog($response, $row, $data)
    {
        $item = ['try' . $row->try_count + 1 => [
            'time' => Carbon::now()->timestamp,
            'data' => json_encode($data),
            'error' => json_encode($response, JSON_UNESCAPED_UNICODE)
        ]];

        $responseError = $item;

        if (!empty($row->response_error)) {
            $responseError = (array)json_decode($row->response_error);
            $responseError = $responseError + $item;

        }
        return $responseError;
    }

    public function errorPodRequestLog($response, $row, $data)
    {
        $nowTime= Carbon::now();
        $descriptionLog = $this->descriptionLog($response, $row, $data);
        $lastCount = $row->try_count + 1;

        Schedules::whereId($row->id)
            ->update([
                'response_date' => $nowTime,
                'response_error' => json_encode($descriptionLog,JSON_UNESCAPED_UNICODE),
                'try_count' => $lastCount,
                'status' => $lastCount == 3 ? 'failed' : 'waiting',
                'updated_at' => $nowTime
            ]);
    }

    public function sendRequest($row, $data, $apiTokens)
    {
        sleep(1);

        $baseUrl = env('RAD_ENV');

        if($row->package=='content'){

            if($row->action=='publish'){
                $url ='/api/core/contents/{contentTypeUniqueId}/publish/{entityId}';
            }
            if($row->action=='unpublish'){
                $url ='/api/core/contents/{contentTypeUniqueId}/unpublish/{entityId}';
            }

        }

        if($row->package=='product'){

            if($row->action=='publish'){
                $url ='/api/core/products/{productTypeUniqueId}/publish/{entityId}';
            }
            if($row->action=='unpublish'){
                $url ='/api/core/products/{productTypeUniqueId}/unpublish/{entityId}';
            }

        }

        $inputs = json_decode($row->inputs);

        foreach ((array)$inputs->pathParams as $param => $value) {
            $url = str_replace('{' . $param . '}', $value, $url);
        }

        $response = Http::withHeaders([
            'Access-Token' => $apiTokens[$row->client_id],
            'Client-Id' => $row->client_id,
            'Accept' => 'application/json',
        ])->post($baseUrl . $url, $data);
        $response = (object)$response->json();
        return $response;
    }

    public function handle()
    {
        $rows=Schedules::where('status', 'waiting')
            ->where('try_count', '<', '3')
            ->orderBy('id', 'ASC')
            ->limit(50)
            ->get();

        if ($rows->isEmpty()) {
            return;
        }

        $clientIds = [];
        foreach ($rows as $row) {
            $clientIds[] = $row->client_id;
        }

        $pivotBusinesses =PivotBusinesses::with(['subBusiness', 'parentBusiness'])
            ->whereIn('client_id', array_unique($clientIds))
            ->get();

        $apiTokens = [];
        foreach ($pivotBusinesses as $pivotBusiness) {
            $apiTokens[$pivotBusiness->client_id] = $pivotBusiness->api_token;
        }

        foreach ($rows as $row) {

            DB::connection('content')->beginTransaction();
            try {
                $scheduleTime = Carbon::createFromTimestamp((integer)$row->date,'Asia/Tehran')->rawFormat('Y/m/d H:i:s');
                $nowTime =Carbon::now()->timezone('Asia/Tehran')->rawFormat('Y/m/d H:i:s');
                if($scheduleTime<$nowTime) {

                    $data = [];
                    $response = $this->sendRequest($row, [], $apiTokens);
                    if ($response->hasError == true || empty($response->result)) {
                        $this->errorPodRequestLog($response, $row, []);
                    } else {
                        Schedules::whereId($row->id)
                            ->update([
                                'status' => 'done',
                                'try_count' => $row->try_count + 1,
                                'response_success' => json_encode([
                                    'referenceNumber' => $response->referenceNumber,
                                    'refId' => $response->refId,
                                    'postId' => $response->result[0]['id'],
                                    'entityId' => $response->result[0]['entityId'],
                                ]),
                                'response_date' => Carbon::now(),
                                'updated_at' => Carbon::now()
                            ]);
                    }
                }

                DB::connection('content')->commit();
            } catch (CoreException $exception) {
                DB::connection('content')->rollback();
                $this->errorPodRequestLog($exception->getMessage(), $row, $data);
            }
        }
    }
}
