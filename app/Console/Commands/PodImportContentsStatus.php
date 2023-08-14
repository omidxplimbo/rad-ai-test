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
    protected $signature = 'podImportContents:status';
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
                ->whereIn('content_file_id', $contentFileIds)
                ->where('status', 'waiting')
                ->pluck('content_file_id');

            if ($contentFileItems->isNotEmpty()) {
                $contentFileItemIds = array_unique($contentFileItems->toArray());
                $completeIds=array_diff(array_unique($contentFileIds), $contentFileItemIds);
                if(count($completeIds)){
                    DB::connection('content')
                        ->table('content_files')
                        ->whereIn('id', $completeIds)
                        ->update(['status' => 'completed']);
                }
            }
        }
    }
}
