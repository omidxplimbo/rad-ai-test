<?php

namespace App\Console\Commands;

use Core\System\Exceptions\CoreException;
use Illuminate\Console\Command;
use Illuminate\Database\Eloquent\Relations\Pivot;
use Core\Packages\product\Products;
use DB;
use Carbon\Carbon;

class PodImportContentsStatus extends Command
{
    protected $signature = 'PodImportContentsStatus:status';
    protected $description = 'Command description';

    public function handle()
    {
        $contentFiles = DB::connection('content')
            ->table('content_files')
            ->where('status', 'imported')
            ->get();

        $contentFileIds = [];
        if (!empty($contentFiles)) {
            foreach ($contentFiles as $contentFile) {
                $contentFileIds[] = $contentFile->id;
            }
        }

        if (count($contentFileIds)) {
            $contentFileItems = DB::connection('content')
                ->table('content_file_items')
                ->select('content_file_id', 'content_file_items.status')
                ->join('content_files', 'content_files.id', 'content_file_items.content_file_id')
                ->where('content_files.status', 'imported')
                ->whereIn('content_file_id', $contentFileIds)
                ->get();

            if ($contentFileItems->isNotEmpty()) {
                $data = [];
                $completeIds = [];

                foreach ($contentFileItems->toArray() as $row) {
                    $data[$row->content_file_id][] = $row->status;
                }

                foreach ($data as $contentId => $status) {
                    $isWaiting = false;

                    if(in_array('waiting',$status)){
                        $isWaiting = true;
                    }

                    if ($isWaiting == false) {
                        $completeIds[] = $contentId;
                    }
                }

                if (count($completeIds)) {
                    DB::connection('content')
                        ->table('content_files')
                        ->whereIn('id', $completeIds)
                        ->update([
                            'status' => 'completed',
                            'updated_at' =>Carbon::now()
                        ]);
                }
            }
        }
    }
}
