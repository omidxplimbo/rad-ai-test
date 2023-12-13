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
            ->table('dump_files')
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
                ->table('dump_file_items')
                ->select('dump_file_id', 'dump_file_items.status')
                ->join('dump_files', 'dump_files.id', 'dump_file_items.dump_file_id')
                ->where('dump_files.status', 'imported')
                ->whereIn('dump_file_id', $contentFileIds)
                ->get();

            if ($contentFileItems->isNotEmpty()) {
                $data = [];
                $completeIds = [];

                foreach ($contentFileItems->toArray() as $row) {
                    $data[$row->dump_file_id][] = $row->status;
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
                        ->table('dump_files')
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
