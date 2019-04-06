<?php

namespace App\Console\Commands;

use Cms\Packages\traverser\TraverserLicense;
use Fanap\Platform\Fanapium;
use Illuminate\Console\Command;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class addThings extends Command
{

    const LIMITED = 100 ;


    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'addThings:start {apiToken}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'php artisan addThings:start {apiToken}';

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
        $rows = DB::table('traverse_ocrs')
            ->select('traverse_ocrs.license', 'traverse_ocrs.vehicle_class')
            ->leftJoin('traverser_licenses', 'traverse_ocrs.license', '=', 'traverser_licenses.license')
            ->whereNull('traverser_licenses.license')
            ->limit(self::LIMITED)
            ->get();

        if ($rows->isNotEmpty()){
            foreach ($rows as $row) {
                $thing = $this->createThingsJob([
                    'name' => $row->license,
                    'type' => 'vehicle',
                    'metadata' => json_encode(['vehicle_class' => $row->vehicle_class])
                ]);
                if( ( !empty($thing->error) && $thing->error == 'conflict_username' ) ||  !empty($thing->id) ){
                    try {
                        TraverserLicense::_()->insert(['license' => $row->license]);
                    } catch (\Exception $e) {

                    }
                }
            }
        }
    }

    public function createThingsJob($thing)
    {
        $requestUrl = 'https://accounts.pod.land/things';
        $ch = curl_init($requestUrl);
        curl_setopt($ch, CURLOPT_CUSTOMREQUEST, "PUT");
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($thing));
        curl_setopt($ch, CURLOPT_HTTPHEADER, ["Authorization:Bearer {$this->argument('apiToken')}"]);
        curl_setopt($ch, CURLOPT_HTTPAUTH, CURLAUTH_BASIC);
        $response = curl_exec($ch);
        curl_close($ch);
        return json_decode($response);
    }
}
