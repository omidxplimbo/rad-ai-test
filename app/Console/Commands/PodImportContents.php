<?php

namespace App\Console\Commands;

use Core\System\Exceptions\CoreException;
use Illuminate\Console\Command;
use Illuminate\Database\Eloquent\Relations\Pivot;
use Core\Packages\product\Products;
use DB;
use Carbon\Carbon;

class PodImportContents extends Command
{
    protected $signature = 'podImportContents:start';
    protected $description = 'Command description';

    public function descriptionLog($response, $row)
    {
        $field = ['try' . $row->tryCount + 1 => [
            'time' => Carbon::now()->format("Y/m/d H:i:s"),
            'error' => json_encode($response, JSON_UNESCAPED_UNICODE)
        ]];

        $description = $field;

        if (!empty($row->description)) {
            $description = (array)json_decode($row->description);
            $description = $description + $field;

        }

        return $description;
    }

    public function errorPodRequestLog($response, $row)
    {
        $lastCount = $row->tryCount + 1;
        DB::connection('content')->table('content_file_items')
            ->whereId($row->id)
            ->update([
                'description' => $this->descriptionLog($response, $row),
                'tryCount' => $lastCount,
                'status' => $lastCount == 3 ? 'failed' : 'waiting'
            ]);
    }

    public function handle()
    {
        $rows = DB::connection('content')->table('content_file_items')
            ->where('status', 'waiting')
            ->where('tryCount', '<', '3')
            ->get();

        foreach ($rows as $row) {
            $data = [];
            foreach (json_decode($row->fields) as $fc => $fv) {
                $data['fieldCode'][] = $fc;
                $data['fieldValue'][] = $fv;
            }

            $data['keyword'] = !empty($row->keyword) ? explode(',', $row->keyword) : [];
            $data['metaDescription'] = $row->meta_description;

            $data[$row->type == 'content' ? 'contentDescription' : 'productDescription'] = $row->content_description;
            $data['name'] = $row->name;
            $data['tags'] = !empty($row->tags) ? explode(',', $row->tags) : [];
            $data['tagTrees'] = !empty($row->tag_trees) ? explode(',', $row->tag_trees) : [];
            $data['tagTreeCategoryName'] = $row->tag_tree_category_name;
            $data['canComment'] = $row->can_comment;
            $data['canLike'] = $row->can_like;
            $data['canRate'] = $row->can_rate;
            $data['enable'] = $row->enable;
            $data['version'] = $row->version;
            $data['isSearchable'] = $row->is_searchable;
            $data['unique_id'] = $row->content_unique_id;

            if ($row->type == 'product') {
                $data['providerBusinessId'] = $row->provider_business_id;
            }

            DB::connection('content')->beginTransaction();

            try {

                if ($row->type == 'content') {
                    if (!empty($row->entityId)) {
                        $response = Contents::_()->update($data, $row->content_type_unique_id, $row->entityId, '', false, false, false, true);
                    } else {
                        $response = Contents::_()->store($data, $row->content_type_unique_id, false, false, true, false, true);
                    }
                } else {
                    if (!empty($row->entityId)) {
                        $response = Products::_()->update($data, $row->content_type_unique_id, $row->entityId, false, false, true);
                    } else {
                        $response = Products::_()->store($data, $row->content_type_unique_id);
                    }
                }

                if ($response->hasError == true || empty($response->result)) {
                    $this->errorPodRequestLog($response->result, $row);
                }

                DB::connection('content')->table('content_file_items')
                    ->whereId($row->id)
                    ->update([
                        'status' => 'done',
                        'tryCount' => $row->tryCount + 1,
                        'response' => json_encode($response->result),
                        'response_date' => Carbon::now()
                    ]);

                DB::connection('content')->commit();

            } catch (CoreException $exception) {
                DB::connection('content')->rollback();
                $this->errorPodRequestLog($exception->getMessage(), $row);
            }
        }
    }
}
