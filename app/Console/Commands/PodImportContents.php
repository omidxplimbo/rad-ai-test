<?php

namespace App\Console\Commands;

use Core\System\Exceptions\CoreException;
use Fanap\Platform\Fanapium;
use Illuminate\Console\Command;
use Core\Packages\content\Contents;
use Core\Packages\product\Products;
use DB;
use Carbon\Carbon;
use Core\System\Helper\ApiRepository;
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

        DB::connection('content')->table('content_file_items')
            ->whereId($row->id)
            ->update([
                'response_error' => $descriptionLog,
                'try_count' => $lastCount,
                'status' => $lastCount == 3 ? 'failed' : 'waiting',
                'updated_at' =>Carbon::now()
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

    public function handle()
    {

        $rows = DB::connection('content')->table('content_file_items')
            ->select(['content_files.client_id', 'content_file_items.*'])
            ->where('content_file_items.status', 'waiting')
            ->join('content_files', 'content_files.id', 'content_file_items.content_file_id')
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
            $contentTypeUniqueIds[] = $row->content_type_unique_id;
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
                $data = [];

                $this->setOauth($clientIds[$row->client_id]);

                foreach (json_decode($row->fields) as $fc => $fv) {
                    if (isset($fv)) {
                        $data['fieldCode'][] = $fc;
                        if (count($multiValues) && isset($multiValues[$row->content_type_unique_id])
                            && isset($multiValues[$row->content_type_unique_id][$fc])
                            && $multiValues[$row->content_type_unique_id][$fc]
                        ) {
                            $data['fieldValue'][] = explode(',,', $fv);
                        } else {
                            $data['fieldValue'][] = $fv;
                        }
                    }
                }

                $data['keyword'] = !empty($row->keyword) ? explode(',', $row->keyword) : [];
                $data['metaDescription'] = $row->meta_description;
                $data[$row->type == 'content' ? 'contentDescription' : 'productDescription'] = $row->description;
                $data['name'] = $row->name;
                $data['tags'] = !empty($row->tags) ? explode(',', $row->tags) : [];
                $data['tagTrees'] = !empty($row->tag_trees) ? explode(',', $row->tag_trees) : [];
                $data['tagTreeCategoryName'] = $row->tag_tree_category_name;

                $data['isSearchable'] = $row->is_searchable == "true" ? true : false;
                $data['enable'] = $row->enable=="true" ? '1' : '0';

                $data['version'] = $row->version;

                if ($row->type == 'product') {
                    $data['providerBusinessId'] = $row->provider_business_id;
                    $data['canComment'] = $row->can_comment;
                    $data['canLike'] = $row->can_like;
                    $data['canRate'] = $row->can_rate;
                } else {
                    $data['canComment'] = $row->can_comment == "true" ? '1' : '0';
                    $data['canLike'] = $row->can_like == "true" ? '1' : '0';
                    $data['canRate'] = $row->can_rate == "true" ? '1' : '0';
                }

                DB::connection('content')->beginTransaction();
                try {
                    if ($row->type == 'content') {
                        if (!empty($row->entity_id)) {
                            $response = Contents::_()->update($data, $row->content_type_unique_id, $row->entity_id, '', false, false, false, true);
                        } else {
                            $response = Contents::_()->store($data, $row->content_type_unique_id, false, false, true, false, true);
                        }
                    } else {
                        if (!empty($row->entity_id)) {
                            $response = Products::_()->update($data, $row->content_type_unique_id, $row->entity_id, false, false, true);
                        } else {
                            $response = Products::_()->store($data, $row->content_type_unique_id,null,true);
                        }
                    }
                    if ($response->hasError == true || empty($response->result)) {
                        $this->errorPodRequestLog(isset($response->result) ? $response->result : $response, $row, $data);
                    } else {
                        DB::connection('content')->table('content_file_items')
                            ->whereId($row->id)
                            ->update([
                                'status' => 'done',
                                'try_count' => $row->try_count + 1,
                                'response_success' => json_encode(['referenceNumber' => $response->referenceNumber]),
                                'response_date' => Carbon::now(),
                                'updated_at' =>Carbon::now()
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
