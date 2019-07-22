<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Cms\Packages\check_operate_sharing\CheckOperateSharing;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;


class checkOperateClassification extends Command
{
    const DATE = '2019-07-23';

    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'checkOperateClassification:start {co}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'checkOperateClassification:start';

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
        $chunk = !empty($this->argument('co')) ? $this->argument('co') : 1000;
        $division = 0;
        $providers = CheckOperateSharing::where('percent', '<>', 0)->get()->toArray();
        $traverseOcrs = [];
        /*
         * check if exists ocr, dosent need to check traverse_ocrs table
         */
        $checkOperateClassificationOcrs = DB::table('check_operate_classifications')
            ->pluck('ocr_id')
            ->toArray();

        foreach ($providers as $xx => $provider) {
            $limit = ($provider['percent'] * $chunk) / 100;
            $rows = DB::table('traverse_ocrs')
                ->where('state', 'check_operate')
                ->where('status', 'white')
                ->whereDate('traverse_time','>=', self::DATE )
                ->whereNotIn('id', $checkOperateClassificationOcrs)
                ->offset($division)
                ->limit($limit)
                ->pluck('id')
                ->toArray();
            $traverseOcrs[$provider['sso_id']] = $rows;
            $division += $limit;
        }
        if (!empty($traverseOcrs)) {
            DB::beginTransaction();
            try {
                foreach ($traverseOcrs as $bussiness_id => $ocrs) {
                    if (!empty($ocrs)) {

                        foreach ($ocrs as $ocr) {
                            DB::table('check_operate_classifications')->insert([
                                'sso_id' => $bussiness_id,
                                'ocr_id' => $ocr,
                                'status' => 'pending',
                                'created_at' => Carbon::now(),
                                'updated_at' => Carbon::now()
                            ]);
                        }

                    }
                }
                DB::commit();
            } catch (\Exception $e) {
                dd($e->getMessage());
                DB::rollback();
            }
        }
    }
}
