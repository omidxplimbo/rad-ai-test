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

        if(!empty($contentFiles)){
            foreach ($contentFiles as $contentFile) {
                $contentFileItems = DB::connection('content')
                    ->table('content_file_items')
                    ->where('content_file_id', $contentFile->id)
                    ->where('status', 'waiting')
                    ->first();

                $completed = true;
                if ($contentFileItems) {
                    $completed = false;
                }

                if ($completed) {
                    DB::connection('content')
                        ->table('content_files')
                        ->whereId($contentFile->id)
                        ->update(['status' => 'completed']);
                }

            }
        }

    }
}
