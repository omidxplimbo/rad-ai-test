<?php

namespace App\Console\Commands;

use Fanap\Platform\Fanapium;
use Illuminate\Bus\Queueable;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\SerializesModels;
use Core\System\Helper\ApiRepository;
use Illuminate\Support\Facades\DB;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Redis;

class CloneBusinessServices extends command
{
    use Dispatchable, Queueable, SerializesModels;

    protected $signature = 'cloneBusinessServices:start';

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle()
    {
        $services = json_decode(Redis::get("serviceMarkers"), true);
        foreach ($services as $serviceKey => $service) {
            $service = (object) $service;

            if (isset($service->error) and $service->error) {
                continue;
            }

            try {
                $result = DB::table('pivot_businesses as pivot')
                    ->join('sub_businesses as sub', 'pivot.sub_business_id', '=', 'sub.id')
                    ->where('sub.business_id', $service->subBusinessId)
                    ->join('parent_businesses as parent', 'pivot.parent_business_id', '=', 'parent.id')
                    ->where('parent.business_id', $service->parentBusinessId)
                    ->select(['pivot.api_token as pivot_api_token', 'pivot.rootName', 'parent.api_token as parent_api_token', 'sub.name as sub_business_name'])
                    ->get()->toArray()[0];
            } catch (\Exception $e) {
                $errorLog = (object)[
                    'hasError' => true,
                    'dbResult' => $e,
                    'service' => $service
                ];
                logException($errorLog, 'CloneBusinessServices');
            }

            if (empty($result))
            {
                $errorLog = (object)[
                    'hasError' => true,
                    'dbResult' => null,
                    'service' => $service
                ];
                logException($errorLog, 'CloneBusinessServices');

                if (isset($service->errorCount)){
                    $service->errorCount = $service->errorCount + 1;
                }else{
                    $service->errorCount = 1;
                }
                $services[$serviceKey] =  $service;
            }
            if (!empty($result)) {
                $uniqueId = 'marketServices_' . $service->subBusinessId . '_' . $service->serviceEntityId;
                $parentService = Fanapium::_()->listTimelineWithResult(['uniqueId' => $uniqueId, '_token_' => $result->parent_api_token]);
                if (isset($service->archive) && $service->archive) {
                    if (!empty($parentService->result[0]->id)) {
                        $endResult = Fanapium::_()->archive([$parentService->result[0]->id, '_token_' => $result->parent_api_token]);
                    }
                } elseif (isset($service->unArchive) && $service->unArchive) {
                    $archived = Fanapium::_()->archivedList(['uniqueIds' =>  [$uniqueId], '_token_' => $result->parent_api_token]);
                    if (!empty($archived->result[0]->item)) {
                        $endResult = Fanapium::_()->unArchive([$archived->result[0]->item->id, '_token_' => $result->parent_api_token]);
                    }
                } else {
                    if (!empty($result->pivot_api_token)) {
                        $row = Fanapium::_()->listTimelineWithResult(['entityId' => $service->serviceEntityId, '_token_' => $result->pivot_api_token]);
                        if (!empty($row->result[0])) {
                            if (!in_array('tourismServices', $row->result[0]->tags)) {
                                unset($services[$serviceKey]);
                                continue;
                            }
                            if (empty($row->result[0]->metadata)) {
                                unset($services[$serviceKey]);
                                continue;
                            }
                            $parentServiceData = $this->prepareData($row->result[0], $service, $result);
                            if ($service->update and !empty($parentService->result)) {
                                if (!empty($parentService->result[0]->metadata)) {
                                    $metadata = json_decode($parentService->result[0]->metadata);
                                    $parentServiceData['metadata']->priority = $metadata->priority ?? '';
                                    $parentServiceData['metadata']->banner = $metadata->banner ?? '';
                                    $parentServiceData['metadata']->activities = $metadata->activities ?? [];
                                    $parentServiceData['metadata']->services = $metadata->services ?? [];
                                    $parentServiceData['metadata']->created = $metadata->created ?? '';
                                }
                                $tagTrees = [];
                                if (!empty($parentService->result[0]->tagTrees)) {
                                    foreach ($parentService->result[0]->tagTrees as $tagTree) {
                                        $tagTrees[] = $tagTree->name;
                                    }
                                }

                                if (!empty($tagTrees)){
                                    $parentServiceData['tagTrees'] = implode(',', $tagTrees);
                                    $parentServiceData['tagTreeCategoryName'] = $result->rootName;
                                }

                                $parentServiceData['metadata'] = json_encode($parentServiceData['metadata']);
                                $endResult = ApiRepository::_()->post('/posts/' . $parentService->result[0]->entityId, $parentServiceData);
                            } else {
                                $parentServiceData['metadata'] = json_encode($parentServiceData['metadata']);
                                $endResult = ApiRepository::_()->post('/posts', $parentServiceData);
                            }
                        }
                    }
                }
            }

            if (!empty($endResult)) {
                if ($endResult->hasError) {
                    $endResult->service = $service;
                    logException($endResult, 'CloneBusinessServices');

                    if (isset($service->errorCount)){
                        $service->errorCount = $service->errorCount + 1;
                    }else{
                        $service->errorCount = 1;
                    }
                    $getConfig = config('error_count');

                    if ($service->errorCount > $getConfig['errorCount']){
                        $service->error = true;
                    }
                    $services[$serviceKey] =  $service;
                } else {
                    unset($services[$serviceKey]);
                }
            }
        }
        Redis::set("serviceMarkers", json_encode($services));
    }

    public function prepareData($row, $service, $result)
    {

        $data['name'] = $row->name;
        $data['uniqueId'] = 'marketServices_' . $service->subBusinessId . '_' . $service->serviceEntityId;
        $data['content'] = $row->data;
        $data['tagTrees'] = [];

        $search = array_search('tourismServices', $row->tags);
        if (is_int($search)) {
            unset($row->tags[$search]);
        }
        $data['lat'] = $row->latitude;
        $data['lng'] = $row->longitude;
        $data['tags'] = $row->tags;
        $data['tags'][] = 'marketServices';
        $data['metadata'] = json_decode($row->metadata);
        $data['metadata']->serviceId = $row->id;
        $data['metadata']->serviceEntityId = $service->serviceEntityId;
        $data['metadata']->serviceOwnerBusinessId = $service->subBusinessId;
        $data['metadata']->serviceOwnerBusinessName = $result->sub_business_name;
        $data['metadata']->servicesTagTree = $row->tagTrees;
        $data['metadata']->priority = '';
        $data['metadata']->marketEnable = false;
        $data['metadata']->postEnable = $row->enable;
        $data['metadata']->serviceCreated = $data['metadata']->created ?? [];
        $data['metadata']->serviceUpdated = $data['metadata']->updated ?? [];
        $data['metadata']->servicePublished = $data['metadata']->published ?? [];
        $data['metadata']->serviceUnpublished = $data['metadata']->unpublished ?? [];
        $data['metadata']->serviceEnabled = $data['metadata']->enabled ?? [];
        $data['metadata']->serviceDisabled = $data['metadata']->disabled ?? [];
        unset($data['metadata']->updated, $data['metadata']->published, $data['metadata']->unpublished, $data['metadata']->enabled, $data['metadata']->disabled);
        if (!empty($data['metadata']->agentId)) {
            $agent = Fanapium::_()->listTimelineWithResult(['entityId' => $data['metadata']->agentId, '_token_' => $result->pivot_api_token]);
            $data['metadata']->agentName = '';
            if ($agent->hasError == false and !empty($agent->result[0]) and !empty($agent->result[0]->metadata)) {
                $metadata = json_decode($agent->result[0]->metadata);
                $data['metadata']->agentName = $metadata->publicName ?? '';
            }
        }
        $data['_token_'] = $result->parent_api_token;
        return $data;
    }
}
