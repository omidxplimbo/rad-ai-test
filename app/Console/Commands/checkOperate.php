<?php

namespace App\Console\Commands;

use Cms\Packages\call_check_operate\CallCheckOperate;
use Cms\Packages\traverse_ocr\TraverseOcr;
use Fanap\Platform\Fanapium;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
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
        DB::beginTransaction();
        try {
            CallCheckOperate::_()->insertRow($data);
            $this->ocrChangeStatus($data['traverse_ocr_id'], 'check_operate');
            DB::commit();
        } catch (\Exception $e) {
            DB::rollback();
        }

    }

    public function handle()
    {
        $selects = [
            'traverse_ocrs.id AS ocr_id',
            'traverse_ocrs.license As ocr_license',
            'traverse_ocrs.accuracy_front_license AS ocr_accuracy_front_license',
            'traverse_ocrs.accuracy_back_license AS ocr_accuracy_back_license',
            'traverse_ocrs.accuracy_vehicle_class AS ocr_accuracy_vehicle_class',
            'traverse_ocrs.gateway_serial AS ocr_gateway_serial',
            'traverse_ocrs.tsp_serial AS ocr_tsp_serial',
            'traverse_ocrs.traverse_time AS ocr_traverse_time',
            DB::raw('tsp_config_back.accuracy_license AS config_accuracy_license_back'),
            DB::raw('tsp_config_front.accuracy_license AS config_accuracy_license_front'),
            'gateway_vehicles.accuracy_vehicle_class AS gate_accuracy_vehicle_class',
            'gateway_vehicles.accuracy_license_back_front AS gate_accuracy_license_back_front',
        ];

        $rows = DB::table('traverse_ocrs')
            ->select($selects)
            ->join('tsp_configs as tsp_config_back', function ($join) {
                $join->on(DB::raw('tsp_config_back.gateway_serial'), '=', 'traverse_ocrs.gateway_serial');
                $join->on(DB::raw('tsp_config_back.tsp_serial'), '=', 'traverse_ocrs.tsp_serial');
                $join->on(DB::raw('tsp_config_back.camera_serial'), '=', 'traverse_ocrs.camera_serial_back');
            })
            ->join('tsp_configs as tsp_config_front', function ($join) {
                $join->on(DB::raw('tsp_config_front.gateway_serial'), '=', 'traverse_ocrs.gateway_serial');
                $join->on(DB::raw('tsp_config_front.tsp_serial'), '=', 'traverse_ocrs.tsp_serial');
                $join->on(DB::raw('tsp_config_front.camera_serial'), '=', 'traverse_ocrs.camera_serial_front');
            })
            ->join('gateway_vehicles', function ($join) {
                $join->on('gateway_vehicles.gateway_serial', '=', 'traverse_ocrs.gateway_serial');
            })
            ->where('traverse_ocrs.state', '=', 'unknown')//init state for traverse_ocrs is  unknown
            ->get();
        if ($rows->isNotEmpty()) {
            foreach ($rows as $row) {

                $accuracy_front_license =
                $accuracy_back_license =
                $accuracy_vehicle_class =
                $traverse_time = $license =
                $accuracy_license_back_front =
                $combination_accuracy_license_back_front = 1;

                if ($row->ocr_accuracy_front_license < $row->config_accuracy_license_front) {
                    $accuracy_front_license = 0;
                }

                if ($row->ocr_accuracy_back_license < $row->config_accuracy_license_back) {
                    $accuracy_back_license = 0;
                }

                if ($row->ocr_accuracy_vehicle_class < $row->gate_accuracy_vehicle_class) {
                    $accuracy_vehicle_class = 0;
                }

                if ($row->ocr_accuracy_back_license != $row->ocr_accuracy_front_license) {
                    $accuracy_license_back_front = 0;
                }

                if ($row->ocr_accuracy_back_license != $row->ocr_accuracy_front_license) {
                    $accuracy_license_back_front = 0;
                }

                if ($row->gate_accuracy_license_back_front < (($row->ocr_accuracy_back_license + $row->ocr_accuracy_front_license) / 2)) {
                    $combination_accuracy_license_back_front = 0;
                }

                if ($row->ocr_traverse_time > Carbon::now()) {
                    $traverse_time = 0;
                }

                if (strlen($row->ocr_license) != 9 || !is_numeric($row->ocr_license)) {
                    $license = 0;
                } else {
                    $part1 = substr($row->ocr_license, 0, 2);
                    $part2 = substr($row->ocr_license, 2, 2);
                    $part3 = substr($row->ocr_license, 4, 3);
                    $part4 = substr($row->ocr_license, 7, 2);
                    if ($part1 == "00" || $part2 == "00" || $part3 == "000" || $part4 == "00") {
                        $license = 0;
                    }
                }

                if (
                    !$accuracy_front_license ||
                    !$accuracy_back_license ||
                    !$accuracy_vehicle_class ||
                    !$traverse_time ||
                    !$license ||
                    !$accuracy_license_back_front ||
                    !$combination_accuracy_license_back_front
                ) {
                    $this->addCheckOperate([
                        'traverse_ocr_id' => $row->ocr_id,
                        'tsp_serial' => $row->ocr_tsp_serial,
                        'gateway_serial' => $row->ocr_gateway_serial,
                        'accuracy_front_license' => $accuracy_front_license,
                        'accuracy_back_license' => $accuracy_back_license,
                        'accuracy_vehicle_class' => $accuracy_vehicle_class,
                        'traverse_time' => $traverse_time,
                        'accuracy_license_back_front' => $accuracy_license_back_front,
                        'combination_accuracy_license_back_front' => $combination_accuracy_license_back_front,
                        'license' => $license
                    ]);
                } else {
                    $this->ocrChangeStatus($row->ocr_id, 'accept');
                }

            }
        }
    }

}
