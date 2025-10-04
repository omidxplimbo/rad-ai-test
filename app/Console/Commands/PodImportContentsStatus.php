<?php

namespace App\Console\Commands;

use Carbon\Carbon;
use Core\Packages\dump\src\model\DumpFileItems;
use Core\Packages\dump\src\model\DumpFiles;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class PodImportContentsStatus extends Command
{
    protected $signature = 'podImportContentsStatus:start';
    protected $description = 'Command description';

    public function handle()
    {
        $contentFiles = DumpFiles::where('status', 'imported')
            ->get();

        $contentFileIds = [];
        if (!empty($contentFiles)) {
            foreach ($contentFiles as $contentFile) {
                $contentFileIds[] = $contentFile->id;
            }
        }

        if (count($contentFileIds)) {
            $contentFileItems =DumpFileItems::with(['dumpFile'=>function ($query) {
                return $query->where('status', 'imported');
            }])
                ->whereIn('dump_file_id', $contentFileIds)
                ->get();

            if ($contentFileItems->isNotEmpty()) {
                $data = [];
                $completeIds = [];

                foreach ($contentFileItems as $row) {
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
                    DumpFiles::whereIn('id', $completeIds)
                        ->update([
                            'status' => 'completed',
                            'updated_at' =>Carbon::now()
                        ]);
                }
            }
        }
    }
}
