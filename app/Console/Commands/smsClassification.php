<?php

namespace App\Console\Commands;

use Cms\Packages\pod_business\PodBusiness;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class smsClassification extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'smsClassification:start {counter}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'smsClassification';

    /**
     * Create a new command instance.
     *
     * @return void
     */
    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Execute the console command.
     *
     * @return mixed
     */
    public function handle()
    {
        $chunk = !empty($this->argument('counter')) ? $this->argument('counter') : 5000;
        $oldProvider = '';
        $division = 0;
        $bulkDivisions = [];
        $providers = PodBusiness::where('type', 'provider')->pluck('id')->toArray();
        foreach ($providers as $provider) {
            $rows = DB::table('sms_message_queues')
                ->where([
                    'status' => 0,
                ])
                ->whereNull('provider_id')
                ->offset($division)
                ->limit($chunk)
                ->get();
            if ($rows->isNotEmpty()) {
                foreach ($rows as $row) {
                    if (count($bulkDivisions)) {
                        foreach ($bulkDivisions as $prov => $ocrs) {
                            foreach ($ocrs as $ocr) {
                                if ($row->license == $ocr['license']) {
                                    $oldProvider = $prov;
                                }
                            }
                        }
                    }
                    if ($oldProvider == '') {
                        $haveProvider = DB::table('sms_message_queues')
                            ->where([
                                'status' => 0,
                            ])
                            ->whereNotNull('provider_id')
                            ->where('license', $row->license)
                            ->orderBy('id', 'desc')
                            ->first();
                        if (!empty($haveProvider)) {
                            $oldProvider = $haveProvider->provider_id;
                        }
                    }
                    if ($oldProvider == '') {
                        $bulkDivisions[$provider][] = [
                            'id' => $row->id,
                            'license' => $row->license,
                        ];

                    } else {
                        $bulkDivisions[$oldProvider][] = [
                            'id' => $row->id,
                            'license' => $row->license,
                        ];

                    }

                }

            }
            $division += $chunk;
        }
        $data=[];
        if (!empty($bulkDivisions)) {
                    try {
            foreach ($bulkDivisions as $prov => $ocrs) {
                foreach ($ocrs as $ocr) {
                    dd($ocr['ocr_id']);
                       $rrr= DB::table('sms_message_queues')->where(['ocr_id' => $ocr['ocr_id']])->update([
                            'provider_id' => (int)$prov
                        ]);
                    $data[]=$rrr;
                }
            }
                        DB::commit();
                    } catch (\Exception $e) {
                        DB::rollback();
                        dd($e->getMessage());
                    }
                    dd($data);
        }
    }
}
