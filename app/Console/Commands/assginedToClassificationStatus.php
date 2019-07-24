<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use Cms\Packages\check_operate_classification\CheckOperateClassification;


/*
 * assginedOperatorPackagesTocheckOperateClassification
 */


class assginedToClassificationStatus extends Command
{
    const  ITOLL_SSO_ID = 6979385;
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'assginedToClassificationStatus:start {counter}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'assginedToClassificationStatus:start';

    /**
     * Create a new command instance.
     *
     * @return void
     */

    /**
     * Execute the console command.
     *
     * @return mixed
     */
    public function handle()
    {
        $chunk = !empty($this->argument('counter')) ? $this->argument('counter') : 1000;
        $rows = DB::table('check_operate_classifications')
            ->join("assigned_operator_packages", 'assigned_operator_packages.traverse_ocr_id', '=', 'check_operate_classifications.ocr_id')
            ->where('send', 1)
            ->where('check_operate_classifications.status', 'pending')
            ->limit($chunk)
            ->get();
        if (count($rows)) {
            try {
                foreach ($rows as $item) {
                    dd(CheckOperateClassification::_()->status([
                        'ocr_id' => $item->ocr_id,
                        'license' => $item->license,
                        'state' => $item->status,
                    ]));
                }
                DB::commit();
            } catch (\Exception $e) {
                DB::rollback();
                dd($e->getMessage());
            }
        }
    }

}
