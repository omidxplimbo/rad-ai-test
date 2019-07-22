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
        $chunk = !empty($this->argument('counter')) ? $this->argument('counter') :5000 ;
        dd($chunk);
        $division = 0;
        $bulkDivisions = [];
        $providers = PodBusiness::where('type', 'provider')->pluck('id')->toArray();
        foreach ($providers as $provider){
            $rows =  DB::table('sms_message_queues')
                ->where([
                    'status' => 0,
                ])
                ->whereNull('provider_id')
                ->offset($division)
                ->limit($chunk)
                ->get();
            if($rows->isNotEmpty()){
                foreach ($rows as $row){
                    $haveProvider =  DB::table('sms_message_queues')
                        ->where([
                            'status' => 0,
                        ])
                        ->whereNotNull('provider_id')
                        ->where('license',$row->license)
                        ->orderBy('id', 'desc')
                        ->first();
                    if(empty($haveProvider)){
                        $bulkDivisions[$provider][] = $row->id;
                    }
                    else{
                        $bulkDivisions[$haveProvider->provider_id][] = $row->id;
                        dd($bulkDivisions);
                    }

                }

            }
            $division += $chunk  ;
        }
        if(!empty($bulkDivisions)){
            foreach ($bulkDivisions as $p => $bulkDivision){
                DB::table('sms_message_queues')->whereIn('id',$bulkDivision)->update([
                    'provider_id' => $p
                ]);
            }
        }
    }
}
