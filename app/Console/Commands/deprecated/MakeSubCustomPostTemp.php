<?php

namespace App\Console\Commands\deprecated;

use Core\Packages\sub_business\SubBusinesses;
use Fanap\Platform\Fanapium;
use Fanap\Platform\traits\Cache;
use Illuminate\Console\Command;
use function config;
use function env;

class MakeSubCustomPostTemp extends Command
{
    use Cache;

    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'subCustomTemp:start';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    /**
     * Execute the console command.
     *
     * @return int
     */

    protected $uniqueId = 'sub_businesses';

    protected $tag = 'sub_businesses';

    protected $podName = 'کسب‌وکار سازمان';
    private $pgSize = 50;

    private $env;

    public function __construct()
    {
        parent::__construct();
        $this->env = env('CACHE_ENV');
    }

    public function handle()
    {
        // check database;
        $podMakeData = SubBusinesses::all()->makeHidden(['pod_make', 'podspace_key_id', 'podspace_private_key'])->toArray();

        // make changes
        if (!empty($podMakeData)) {
            $this->prepareData($podMakeData);

            // del cache db_pivot
            $keys = $this->getCacheKeysWithoutClient('*db_pivot');
            if (!empty($keys)) {
                $this->delCacheArray($keys);
            }
        }
    }


    public function prepareData($data)
    {


        if (count($data) > $this->pgSize) {
            // chunk for async request
            $data = array_chunk($data, $this->pgSize);
        } else {

            // for create same payload
            $data = [$data];
        }


        foreach ($data as $chunk) {
            $podData = [];
            $created = [];
            $updated = [];
            $uniqueIds = [];
            foreach ($chunk as $value) {
                if (!empty($value['business_id'])) {
                    $key = $this->env . '_' . $this->uniqueId . '_' . $value['business_id'];
                    $uniqueIds[$key] = $value;
                }
            }

            // try to send async request to pod to get custom posts if exist
            if (!empty($uniqueIds)) {

                foreach ($uniqueIds as $uniqueId => $value) {
                    $podData['multiIds'][] = "uniqueId=$uniqueId";
                }
                $podData['_token_'] = $this->getToken();


                // get data from pod
                $podCustomPosts = Fanapium::_()->listTimelineWithResult($podData);

                if (!$podCustomPosts->hasError) {

                    if (empty($podCustomPosts->result)) {

                        // make create data file for first time
                        $created = array_merge($created, $this->prepareCreateData($chunk));

                    } else {

                        foreach ($podCustomPosts->result as $podCustomPost) {

                            $updated = array_merge($updated, $this->prepareUpdateData($uniqueIds, $podCustomPost));
                        }
                        $created = array_merge($created, $this->prepareCreateData(array_diff_key($uniqueIds, $updated)));
                    }
                }

            }

            if (!empty($created)) {
                $this->createPodPost($created);
            }

            if (!empty($updated)) {
                $this->createPodPost($updated, true);
            }

        }

    }

    public function createPodPost($payload, $update = false)
    {
        // make payload async
        $promise = [];
        $dbUpdate = [];

        // get user data
        $userInfo = Fanapium::_()->getUserSSO($this->getToken());

        // create promise for async request
        foreach ($payload as $key => $item) {
            $data = $this->makeFinalPayload($item);
            if ($update) {
                $entityId = $item['entityId'];
                unset($item['entityId']);
                $promise[$item['id']] = Fanapium::_()->createPost(data: $data, entityId: $entityId, async: true, userData: $userInfo);
            } else {
                $promise[$item['id']] = Fanapium::_()->createPost(data: $data, async: true, userData: $userInfo);
            }
        }

        $responses = Fanapium::_()->guzzleRequestsAsync($promise);

        foreach ($responses as $dbId => $response) {
            if (!$response->hasError) {
                $dbUpdate[] = $dbId;
            }
        }

        if (!empty($dbUpdate)) {
            // update database
            $this->updateDatabase($dbUpdate);
        }

    }

    private function makeFinalPayload($data)
    {
        $payload['tags'] = [$this->tag];
        $payload['uniqueId'] = $this->env . '_' . $this->uniqueId . '_' . $data['business_id'];
        $payload['name'] = $payload['content'] = $this->podName;
        $payload['_token_'] = $this->getToken();
        $payload['canLike'] = $payload['canComment'] = $payload['canRate'] = false;
        $payload['metadata'] = json_encode($data);

        return $payload;
    }

    private function prepareCreateData($parentData)
    {
        $finalData = [];

        foreach ($parentData as $item) {
            $finalData[$this->env . '_' . $this->uniqueId . '_' . $item['business_id']] = $item;
        }

        return $finalData;
    }

    private function prepareUpdateData(mixed $dbData, mixed $podCustomPost)
    {
        if (isset($podCustomPost->uniqueId)) {
            if (!empty($dbData[$podCustomPost->uniqueId])) {

                $metadata = json_decode($podCustomPost->metadata, true);
                $updatePostData = $dbData[$podCustomPost->uniqueId];
                $updatePostData['created'] = $metadata['created'];
                $updatePostData['entityId'] = $podCustomPost->entityId;
                return [$podCustomPost->uniqueId => $updatePostData];
            }
        }
        return [];
    }

    private function updateDatabase(array $ids)
    {
        try {
            SubBusinesses::whereIn('id', $ids)
                ->update(['pod_make' => true]);
        } catch (\Exception $exception) {
            $this->error('Database error: ' . $exception->getMessage());
        }
    }

    private function getToken()
    {
        return config('oauth.api_token');
    }
}
