<?php

namespace App\Console\Commands;

use Cms\Packages\call_check_operate\CallCheckOperate;
use Cms\Packages\traverse_ocr\TraverseOcr;
use Fanap\Platform\Fanapium;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Cms\Packages\issuer\TraverserLicense;
use Carbon\Carbon;

class checkOperate extends Command
{

    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'checkOperate:start';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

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

    function ocrChangeStatus($id, $status)
    {
        return TraverseOcr::where('id', $id)->update(['state' => $status]);
    }

    function addCheckOperate($data)
    {
        CallCheckOperate::_()->insertRow($data);
        $this->ocrChangeStatus($data['id'], 'check_operate');
    }

    public function handle()
    {
        DB::enableQueryLog();

        $selects = [
            'traverse_ocrs.id AS ocr_id',
            'traverse_ocrs.license As ocr_license',
            'traverse_ocrs.accuracy_front_license AS ocr_accuracy_front_license ',
            'traverse_ocrs.accuracy_back_license AS ocr_accuracy_back_license',
            'traverse_ocrs.accuracy_vehicle_class AS ocr_accuracy_vehicle_class ',
            'traverse_ocrs.gateway_serial AS ocr_gateway_serial',
            'traverse_ocrs.tsp_serial AS ocr_tsp_serial',
            'traverse_ocrs.traverse_time AS ocr_traverse_time',
            'traverse_ocrs.state',
            'tsp_configs.accuracy_license AS config_accuracy_license',
            'tsp_configs.camera_serial AS config_camera_serial'
        ];

        $rows = DB::table('traverse_ocrs')
            ->select($selects)
            ->join('tsp_configs', function ($join) {
                $join->on('tsp_configs.gateway_serial', '=', 'traverse_ocrs.gateway_serial');
                $join->on('tsp_configs.tsp_serial', '=', 'traverse_ocrs.tsp_serial');
                $join->on('tsp_configs.camera_serial', '=', 'traverse_ocrs.camera_serial');
            })
            ->join('gateway_vehicles', function ($join) {
                $join->on('gateway_vehicles.gateway_serial', '=', 'traverse_ocrs.gateway_serial');
                $join->on('gateway_vehicles.vehicle_class', '=', 'traverse_ocrs.vehicle_class');
            })
            ->where('traverse_ocrs.state', '=', 'unknown')//init state for traverse_ocrs is  unknown
            ->get();
        dd($rows);

        if ($rows->isNotEmpty()) {

            foreach ($rows as $row) {

                    $accuracy_front_license = $accuracy_back_license = $accuracy_vehicle_class = $traverse_time = $license=0;

                     if($row['ocr_accuracy_front_license'] >= $row['config_accuracy_license']) {
                         $accuracy_front_license = 1;
                     }

                    if ($row['ocr_accuracy_back_license'] >= $row['config_accuracy_license']) {
                        $accuracy_back_license = 1;
                    }

                    if ($row['ocr_accuracy_vehicle_class'] >= $row['accuracy_vehicle_class']) {
                        $accuracy_vehicle_class = 1;
                    }

                    if ($row['ocr_traverse_time'] <= Carbon::now()) {
                        $traverse_time = 1;
                    }

                    if (strlen($row['ocr_license'] != 9)) {
                        $license=1;
                    }

                    $this->addCheckOperate([
                        'traverse_ocr_id' => $row->ocr_id,
                        'camera_serial' => $row->config_camera_serial,
                        'tsp_serial' => $row->ocr_tsp_serial,
                        'gateway_serial' => $row->ocr_gateway_serial,
                        'accuracy_front_license' => $accuracy_front_license,
                        'accuracy_back_license' => $accuracy_back_license,
                        'accuracy_vehicle_class' => $accuracy_vehicle_class,
                        'traverse_time' => $traverse_time,
                        'license' => $license
                    ]);
            }
        }
    }

}
