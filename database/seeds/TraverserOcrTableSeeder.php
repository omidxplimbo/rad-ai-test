<?php

use Illuminate\Database\Seeder;

class TraverserOcrTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        \Cms\Packages\vehicle\Vehicle::query()->truncate();

        for ($i = 1; $i <= 30; $i++) {
            \Illuminate\Support\Facades\DB::table('traverse_ocrs')->insert([
                'tag_serial' => mt_rand(100000, 1000000),
                'camera_code_front' => mt_rand(100000, 1000000),
                'camera_code_back' => mt_rand(100000, 1000000),
                'license' => mt_rand(1000000, 10000000),
                'traverse_time' => strtotime(date()),
                'gateway_serial' => 20,
                'accuracy_front_license' => mt_rand(60, 80),
                'accuracy_back_license' => mt_rand(60, 80),
                'vehicle_class' => mt_rand(1, 8),
                'accuracy_vehicle_class' => mt_rand(60, 80),
                'tsp_serial' => 20,
                'license_type_front' => mt_rand(1, 2),
                'license_type_back' => mt_rand(1, 2),
                'state' => 1,
                'status' => 'edit',
                'sso_id' => 90939,
                'description' => ''
            ]);
        }
    }
}
