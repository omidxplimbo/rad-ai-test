<?php

namespace App\Console\Commands;

use Core\System\Exceptions\CoreException;
use Fanap\Platform\Fanapium;
use Fanap\Platform\shared\FanapElastic;
use Illuminate\Console\Command;
use Core\Packages\content\Contents;
use Core\Packages\product\Products;
use DB;
use Carbon\Carbon;
use Core\System\Helper\ApiRepository;
use Illuminate\Support\Facades\Http;
use const Siler\Config\config;

class PodImportContents extends Command
{
    protected $signature = 'podImportContents:start';
    protected $description = 'Command description';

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
        DB::connection('content')->table('dump_file_items')
            ->whereId($row->id)
            ->update([
                'response_date' => $nowTime,
                'response_error' => json_encode($descriptionLog,JSON_UNESCAPED_UNICODE),
                'try_count' => $lastCount,
                'status' => $lastCount == 3 ? 'failed' : 'waiting',
                'updated_at' => $nowTime
            ]);
    }

    public function createTreeResult($config)
    {
        $config['tree'] = [
            'root' => $config['root'],
            'rootName' => $config['rootName'],
            'business' => $config['business'],
            'product' => $config['product'],
            'service' => $config['serviceTag'],
            'entertainment' => $config['entertainment'],
            'movie' => $config['movie'],
            'activities' => $config['activities'],
        ];
        unset($config['root']);
        unset($config['rootName']);
        unset($config['business']);
        unset($config['product']);
        unset($config['serviceTag']);
        unset($config['entertainment']);
        unset($config['movie']);
        unset($config['activities']);

        return $config;
    }

    public function setAddress($payload)
    {
        $getAddress = Fanapium::_()->setEnvironment($payload['environment']);
        $payload = $payload + $getAddress;
        return $payload;
    }

    public function sendRequest($row, $data, $apiTokens)
    {
        $baseUrl = env('RAD_ENV');
        $url = $row->url;
        $inputs = json_decode($row->inputs);

        if (!empty($inputs->pathParams->entityId) && strpos($inputs->pathParams->entityId, 'uniqueId-') !== false) {
            sleep(3);
            $productUniqueId = explode('-', $inputs->pathParams->entityId)[1];

            $metaQuery = [
                'field' => 'product_type_id',
                'exist' => 'true',
                'and' => [
                    [
                        'field' => '_item.uniqueId',
                        'is' => $productUniqueId
                    ]
                ]
            ];

            $attributes['isProduct'] = true;
            $attributes['metaQuery'] = $metaQuery;

            $productUniqueRow = Http::withHeaders([
                'Access-Token' => $apiTokens[$row->client_id],
                'Client-Id' => $row->client_id,
                'Accept' => 'application/json',
            ])->get( rtrim(env("LUMEN_API_URL"), '/') . ApiRepository::_()->_postsApi ,$attributes);
            $productUniqueRow = (object)$productUniqueRow->json();
            if ($productUniqueRow->hasError || empty($productUniqueRow->result)) {
//                $this->errorPodRequestLog(['hasError'=>true,'message'=>'شناسه یکتا محصول یافت نشد'] , $row, $data);
//                return;
            } else {
                $productEntityId = $productUniqueRow->result[0]['entityId'];
                $inputs->pathParams->entityId = $productEntityId;
            }
        }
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

        $rows = DB::connection('content')->table('dump_file_items')
            ->select(['dump_files.client_id', 'dump_file_items.*'])
            ->where('dump_file_items.status', 'waiting')
            ->join('dump_files', 'dump_files.id', 'dump_file_items.dump_file_id')
            ->where('try_count', '<', '3')
            ->orderBy('id', 'ASC')
            ->limit(50)
            ->get();
        if ($rows->isEmpty()) {
            return;
        }

        $contentTypeUniqueIds = [];
        $clientIds = [];
        foreach ($rows as $row) {
            $clientIds[] = $row->client_id;
            $inputs = json_decode($row->inputs);
            $contentTypeUniqueIds[$row->client_id][] = $inputs->pathParams->contentTypeUniqueId;
        }
        $pivotBusinesses = DB::table('pivot_businesses')
            ->join('sub_businesses', 'pivot_businesses.sub_business_id', '=', 'sub_businesses.id')
            ->whereIn('client_id', $clientIds)
            ->get();

        $apiTokens = [];
        foreach ($pivotBusinesses as $pivotBusiness) {
            $apiTokens[$pivotBusiness->client_id] = $pivotBusiness->api_token;
        }

        $multiValues = [];
        if (count($contentTypeUniqueIds)) {
            foreach ($clientIds as $clientId) {
                $response = Http::withHeaders([
                    'Access-Token' => $apiTokens[$clientId],
                    'Client-Id' => $clientId,
                    'Accept' => 'application/json',
                ])->post(env("LUMEN_API_URL") . ApiRepository::_()->_postsApi . '/' . 'by-uniqueId', ['uniqueIds' => array_unique($contentTypeUniqueIds[$clientId])]);
                $rowUniqueIds = (object)$response->json();
                if ($rowUniqueIds->hasError) {
                    return $rowUniqueIds;
                }

                if (!empty($rowUniqueIds->result)) {
                    foreach ($rowUniqueIds->result as $uId) {
                        if ($uId['metadata']['fields']) {
                            foreach ($uId['metadata']['fields'] as $field) {
                                if (isset($field['multiValue'])) {
                                    $multiValues[$clientId][$uId['uniqueId']][$field['code']] = $field['multiValue'];
                                }
                            }
                        }
                    }
                }
            }
        }

        foreach ($rows as $row) {
            $inputs = json_decode($row->inputs);
            $contentTypeUniqueId = $inputs->pathParams->contentTypeUniqueId;;

            $data = [];

            foreach ($inputs->fields as $fc => $fv) {
                if (isset($fv)) {
                    $data['fieldCode'][] = $fc;
                    if (count($multiValues) && isset($multiValues[$row->client_id][$contentTypeUniqueId])
                        && isset($multiValues[$row->client_id][$contentTypeUniqueId][$fc])
                        && $multiValues[$row->client_id][$contentTypeUniqueId][$fc]
                    ) {
                        $data['fieldValue'][] = explode(',,', $fv);
                    } else {
                        $data['fieldValue'][] = $fv;
                    }
                }
            }

            if (strpos($row->url, '/api/core/contents') !== false) {
                $type = 'content';
            } elseif (strpos($row->url, 'sub-product') !== false) {
                $type = 'sub-product';
            } else {
                $type = 'product';
            }
            $data['name'] = $inputs->name;
            $data[$type == 'content' ? 'contentDescription' : 'productDescription'] = $inputs->description;
            if ($type != 'sub-product') {
                $data['keyword'] = !empty($inputs->keyword) ? explode(',', $inputs->keyword) : [];
                $data['metaDescription'] = $inputs->metaDescription;
                $data['tags'] = !empty($inputs->tags) ? explode(',', $inputs->tags) : [];
                $data['tagTrees'] = !empty($inputs->tagTrees) ? explode(',', $inputs->tagTrees) : [];
//                $data['tagTreeCategoryName'] = $inputs->tagTreeCategoryName;
                $data['isSearchable'] = $inputs->isSearchable == "true" ? true : false;
            }

            $data['enable'] = $inputs->enable ;

            if (!empty($inputs->version)) {
                $data['version'] = $inputs->version;
            }

            if ($type == 'product') {
                $data['providerBusinessId'] = $inputs->providerBusinessId;
                $data['canComment'] = $inputs->canComment;
                $data['canLike'] = $inputs->canLike;
                $data['canRate'] = $inputs->canRate;

            } elseif ($type == 'content') {
                $data['canComment'] = $inputs->canComment == "true" ? '1' : '0';
                $data['canLike'] = $inputs->canLike == "true" ? '1' : '0';
                $data['canRate'] = $inputs->canRate == "true" ? '1' : '0';
                $data['enable'] = $inputs->enable == "true" ? '1' : '0';
            }

            $data['cron'] = true;

            DB::connection('content')->beginTransaction();
            try {

                $response = $this->sendRequest($row, $data, $apiTokens);
                if ($response->hasError == true || empty($response->result)) {
                    $this->errorPodRequestLog($response, $row, $data);
                } else {
                    $elastic['_id'] = 123;
                    DB::connection('content')->table('dump_file_items')
                        ->whereId($row->id)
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
                            'elastic_ref' => $elastic['_id'],
                            'updated_at' => Carbon::now()
                        ]);
                }

                DB::connection('content')->commit();
            } catch (CoreException $exception) {
                DB::connection('content')->rollback();
                $this->errorPodRequestLog($exception->getMessage(), $row, $data);
            }
        }
    }
}
