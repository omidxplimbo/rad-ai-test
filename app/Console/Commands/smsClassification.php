<?php

namespace App\Console\Commands;

use Illuminate\Support\Facades\DB;
use Illuminate\Console\Command;
use Cms\Packages\pod_business\PodBusiness;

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
        $division = 0;
        $bulkDivisions = [];
        $providers = PodBusiness::where('type', 'provider')->pluck('id')->toArray();

        foreach ($providers as $provider) {
            $localProvider = '';// if assigned provider to license then other license get current provider
            $dbProvider = '';// if assigned provider to license then other license get current provider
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
                                    $localProvider = $prov;
                                    $bulkDivisions[$localProvider][] = [
                                        'ocr_id' => $row->ocr_id,
                                        'license' => $row->license,
                                    ];

                                }
                            }
                        }
                    }
                    if ($localProvider == '') {
                        $haveProvider = DB::table('sms_message_queues')
                            ->whereNotNull('provider_id')
                            ->where('license', $row->license)
                            ->first();
                        if (!empty($haveProvider)) {
                            $dbProvider = $haveProvider->provider_id;
                            $bulkDivisions[$dbProvider][] = [
                                'ocr_id' => $row->ocr_id,
                                'license' => $row->license,
                            ];
                        }
                    }
                    if ($localProvider == '' && $dbProvider == '') {
                        $bulkDivisions[$provider][] = [
                            'ocr_id' => $row->ocr_id,
                            'license' => $row->license,
                        ];
                    }
                }
            }
            $division += $chunk;
        }
        if (!empty($bulkDivisions)) {
            try {
                foreach ($bulkDivisions as $prov => $ocrs) {
                    foreach ($ocrs as $ocr) {
                        DB::table('sms_message_queues')->where(['ocr_id' => $ocr['ocr_id']])->update([
                            'provider_id' => (int)$prov
                        ]);
                    }
                }
                DB::commit();
            } catch (\Exception $e) {
                DB::rollback();
                dd($e->getMessage());
            }
        }
    }
}
