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
        $descriptionLog = $this->descriptionLog($response, $row, $data);
        $lastCount = $row->try_count + 1;
        DB::connection('content')->table('dump_file_items')
            ->whereId($row->id)
            ->update([
                'response_error' => $descriptionLog,
                'try_count' => $lastCount,
                'status' => $lastCount == 3 ? 'failed' : 'waiting',
                'updated_at' => Carbon::now()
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

    public function setOauth($clientInfo)
    {
        $clientInfo = (array)$clientInfo;

        if ($clientInfo['is_active'] == 0) {
            throw new CoreException('خطایی برای این کسب وکار رخ داده است. لطفا با مدیر سیستم تماس بگیرید');
        }

        $clientInfo = $this->createTreeResult($clientInfo);

        $finalResult = $this->setAddress($clientInfo);

        config(['oauth' => $finalResult]);
    }

    public function sendRequest($row, $data)
    {
        $url = $row->url;
        $inputs=json_decode($row->inputs);
        foreach ((array)$inputs->pathParams as $param => $value) {
            $url = str_replace('{'.$param.'}', $value, $url);
        }

        $response = Http::withHeaders([
            'Access-Token' => request()->header('access-token'),
            'Client-Id' => request()->header('client-id'),
            'Accept' => 'application/json',
        ])->post(url($url), $data);
        $response = (object)$response->json();
        dd($url,json_encode($data));
        return $response;
    }


    public function handle()
    {

        $rows = DB::connection('content')->table('dump_file_items')
            ->select(['dump_files.client_id', 'dump_file_items.*'])
            ->where('dump_file_items.status', 'waiting')
            ->join('dump_files', 'dump_files.id', 'dump_file_items.dump_file_id')
            ->where('try_count', '<', '3')
            ->limit(50)
            ->get();

        $pivotBusinesses = DB::table('pivot_businesses')
            ->join('sub_businesses', 'pivot_businesses.sub_business_id', '=', 'sub_businesses.id')
            ->get();

        $clientIds = [];
        foreach ($pivotBusinesses as $pivotBusiness) {
            $clientIds[$pivotBusiness->client_id] = $pivotBusiness;
        }

        $contentTypeUniqueIds = [];
        foreach ($rows as $row) {
            $inputs = json_decode($row->inputs);
            $contentTypeUniqueIds[] = $inputs->pathParams->contentTypeUniqueId;
        }

        $multiValues = [];
        if (count($contentTypeUniqueIds)) {

            $rowUniqueIds = ApiRepository::_()->post(ApiRepository::_()->_postsApi . '/' . 'by-uniqueId', ['uniqueIds' => array_unique($contentTypeUniqueIds)]);
            if ($rowUniqueIds->hasError) {
                return $rowUniqueIds;
            }

            if (!empty($rowUniqueIds->result)) {
                foreach ($rowUniqueIds->result as $uId) {
                    if ($uId->metadata->fields) {
                        foreach ($uId->metadata->fields as $field) {
                            if (isset($field->multiValue)) {
                                $multiValues[$uId->uniqueId][$field->code] = $field->multiValue;
                            }
                        }
                    }
                }
            }
        }

        if (!empty($rows)) {
            foreach ($rows as $row) {
                $inputs = json_decode($row->inputs);
                $contentTypeUniqueId = $inputs->pathParams->contentTypeUniqueId;;
                $entityId = isset($inputs->pathParams->entityId) ? $inputs->pathParams->entityId : NULL;

                $data = [];

                $this->setOauth($clientIds[$row->client_id]);

                foreach ($inputs->fields as $fc => $fv) {
                    if (isset($fv)) {
                        $data['fieldCode'][] = $fc;
                        if (count($multiValues) && isset($multiValues[$contentTypeUniqueId])
                            && isset($multiValues[$contentTypeUniqueId][$fc])
                            && $multiValues[$contentTypeUniqueId][$fc]
                        ) {
                            $data['fieldValue'][] = explode(',,', $fv);
                        } else {
                            $data['fieldValue'][] = $fv;
                        }
                    }
                }

                $data['keyword'] = !empty($inputs->keyword) ? explode(',', $inputs->keyword) : [];
                $data['metaDescription'] = $inputs->metaDescription;
                if (strpos($row->url, '/api/core/contents') !== false) {
                    $type = 'content';
                } else {
                    $type = 'product';
                }

                $data[$type == 'content' ? 'contentDescription' : 'productDescription'] = $inputs->description;
                $data['name'] = $inputs->name;
                $data['tags'] = !empty($inputs->tags) ? explode(',', $inputs->tags) : [];
                $data['tagTrees'] = !empty($inputs->tagTrees) ? explode(',', $inputs->tagTrees) : [];
                $data['tagTreeCategoryName'] = $inputs->tagTreeCategoryName;

                $data['isSearchable'] = $inputs->isSearchable == "true" ? true : false;
                $data['enable'] = $inputs->enable == "true" ? '1' : '0';

                $data['version'] = $inputs->version;

                if ($type == 'product') {
                    $data['providerBusinessId'] = $inputs->providerBusinessId;
                    $data['canComment'] = $inputs->canComment;
                    $data['canLike'] = $inputs->canLike;
                    $data['canRate'] = $inputs->canRate;
                } else {
                    $data['canComment'] = $inputs->canComment == "true" ? '1' : '0';
                    $data['canLike'] = $inputs->canLike == "true" ? '1' : '0';
                    $data['canRate'] = $inputs->canRate == "true" ? '1' : '0';
                }

                DB::connection('content')->beginTransaction();
                try {
                    $response = $this->sendRequest($row, $data);
                    if ($response->hasError == true || empty($response->result)) {
                        $this->errorPodRequestLog($response, $row, $data);
                    } else {
//                        $elastic=Fanapium::_()->elasticIndexLog('my_index', 'my_type', $response);//todo
                        $elastic['_id'] = 455;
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
}
