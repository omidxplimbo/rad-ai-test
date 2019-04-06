<?php

use Illuminate\Database\Seeder;
use Cms\Packages\tsp_config\TspConfig;

class TspConfigTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $tsps = [
            ['id' => 1, 'camera_serial' => 11, 'tsp_serial' => 10, 'gateway_serial' => 110, 'accuracy_license' => 50,'version'=>1,'author_id'=>18070],
            ['id' => 2, 'camera_serial' => 12, 'tsp_serial' => 10, 'gateway_serial' => 110, 'accuracy_license' => 50,'version'=>1,'author_id'=>18070],
            ['id' => 3, 'camera_serial' => 21, 'tsp_serial' => 10, 'gateway_serial' => 110, 'accuracy_license' => 50,'version'=>1,'author_id'=>18070],
            ['id' => 4, 'camera_serial' => 22, 'tsp_serial' => 10, 'gateway_serial' => 110, 'accuracy_license' => 50,'version'=>1,'author_id'=>18070],

            ['id' => 5, 'camera_serial' => 11, 'tsp_serial' => 10, 'gateway_serial' => 890, 'accuracy_license' => 50,'version'=>1,'author_id'=>18070],
            ['id' => 6, 'camera_serial' => 12, 'tsp_serial' => 10, 'gateway_serial' => 890, 'accuracy_license' => 50,'version'=>1,'author_id'=>18070],
            ['id' => 7, 'camera_serial' => 21, 'tsp_serial' => 10, 'gateway_serial' => 890, 'accuracy_license' => 50,'version'=>1,'author_id'=>18070],
            ['id' => 8, 'camera_serial' => 22, 'tsp_serial' => 10, 'gateway_serial' => 890, 'accuracy_license' => 50,'version'=>1,'author_id'=>18070],

            ['id' => 9, 'camera_serial' => 11, 'tsp_serial' => 10, 'gateway_serial' => 111, 'accuracy_license' => 50,'version'=>1,'author_id'=>18070],
            ['id' => 10, 'camera_serial' => 12, 'tsp_serial' => 10, 'gateway_serial' => 111, 'accuracy_license' => 50,'version'=>1,'author_id'=>18070],
            ['id' => 11, 'camera_serial' => 21, 'tsp_serial' => 10, 'gateway_serial' => 111, 'accuracy_license' => 50,'version'=>1,'author_id'=>18070],
            ['id' => 12, 'camera_serial' => 22, 'tsp_serial' => 10, 'gateway_serial' => 111, 'accuracy_license' => 50,'version'=>1,'author_id'=>18070],

            ['id' => 13, 'camera_serial' => 11, 'tsp_serial' => 10, 'gateway_serial' => 889, 'accuracy_license' => 50,'version'=>1,'author_id'=>18070],
            ['id' => 14, 'camera_serial' => 12, 'tsp_serial' => 10, 'gateway_serial' => 889, 'accuracy_license' => 50,'version'=>1,'author_id'=>18070],
            ['id' => 15, 'camera_serial' => 21, 'tsp_serial' => 10, 'gateway_serial' => 889, 'accuracy_license' => 50,'version'=>1,'author_id'=>18070],
            ['id' => 16, 'camera_serial' => 22, 'tsp_serial' => 10, 'gateway_serial' => 889, 'accuracy_license' => 50,'version'=>1,'author_id'=>18070],

            ['id' => 17, 'camera_serial' => 11, 'tsp_serial' => 10, 'gateway_serial' => 112, 'accuracy_license' => 50,'version'=>1,'author_id'=>18070],
            ['id' => 18, 'camera_serial' => 12, 'tsp_serial' => 10, 'gateway_serial' => 112, 'accuracy_license' => 50,'version'=>1,'author_id'=>18070],
            ['id' => 19, 'camera_serial' => 21, 'tsp_serial' => 10, 'gateway_serial' => 112, 'accuracy_license' => 50,'version'=>1,'author_id'=>18070],
            ['id' => 20, 'camera_serial' => 22, 'tsp_serial' => 10, 'gateway_serial' => 112, 'accuracy_license' => 50,'version'=>1,'author_id'=>18070],

            ['id' => 21, 'camera_serial' => 11, 'tsp_serial' => 10, 'gateway_serial' => 888, 'accuracy_license' => 50,'version'=>1,'author_id'=>18070],
            ['id' => 22, 'camera_serial' => 12, 'tsp_serial' => 10, 'gateway_serial' => 888, 'accuracy_license' => 50,'version'=>1,'author_id'=>18070],
            ['id' => 23, 'camera_serial' => 21, 'tsp_serial' => 10, 'gateway_serial' => 888, 'accuracy_license' => 50,'version'=>1,'author_id'=>18070],
            ['id' => 24, 'camera_serial' => 22, 'tsp_serial' => 10, 'gateway_serial' => 888, 'accuracy_license' => 50,'version'=>1,'author_id'=>18070],

            ['id' => 25, 'camera_serial' => 11, 'tsp_serial' => 10, 'gateway_serial' => 113, 'accuracy_license' => 50,'version'=>1,'author_id'=>18070],
            ['id' => 26, 'camera_serial' => 12, 'tsp_serial' => 10, 'gateway_serial' => 113, 'accuracy_license' => 50,'version'=>1,'author_id'=>18070],
            ['id' => 27, 'camera_serial' => 21, 'tsp_serial' => 10, 'gateway_serial' => 113, 'accuracy_license' => 50,'version'=>1,'author_id'=>18070],
            ['id' => 28, 'camera_serial' => 22, 'tsp_serial' => 10, 'gateway_serial' => 113, 'accuracy_license' => 50,'version'=>1,'author_id'=>18070],

            ['id' => 29, 'camera_serial' => 11, 'tsp_serial' => 10, 'gateway_serial' => 887, 'accuracy_license' => 50,'version'=>1,'author_id'=>18070],
            ['id' => 30, 'camera_serial' => 12, 'tsp_serial' => 10, 'gateway_serial' => 887, 'accuracy_license' => 50,'version'=>1,'author_id'=>18070],
            ['id' => 31, 'camera_serial' => 21, 'tsp_serial' => 10, 'gateway_serial' => 887, 'accuracy_license' => 50,'version'=>1,'author_id'=>18070],
            ['id' => 32, 'camera_serial' => 22, 'tsp_serial' => 10, 'gateway_serial' => 887, 'accuracy_license' => 50,'version'=>1,'author_id'=>18070],

            ['id' => 33, 'camera_serial' => 11, 'tsp_serial' => 10, 'gateway_serial' => 115, 'accuracy_license' => 50,'version'=>1,'author_id'=>18070],
            ['id' => 34, 'camera_serial' => 12, 'tsp_serial' => 10, 'gateway_serial' => 115, 'accuracy_license' => 50,'version'=>1,'author_id'=>18070],
            ['id' => 35, 'camera_serial' => 21, 'tsp_serial' => 10, 'gateway_serial' => 115, 'accuracy_license' => 50,'version'=>1,'author_id'=>18070],
            ['id' => 36, 'camera_serial' => 22, 'tsp_serial' => 10, 'gateway_serial' => 115, 'accuracy_license' => 50,'version'=>1,'author_id'=>18070],

            ['id' => 37, 'camera_serial' => 11, 'tsp_serial' => 10, 'gateway_serial' => 885, 'accuracy_license' => 50,'version'=>1,'author_id'=>18070],
            ['id' => 38, 'camera_serial' => 12, 'tsp_serial' => 10, 'gateway_serial' => 885, 'accuracy_license' => 50,'version'=>1,'author_id'=>18070],
            ['id' => 39, 'camera_serial' => 21, 'tsp_serial' => 10, 'gateway_serial' => 885, 'accuracy_license' => 50,'version'=>1,'author_id'=>18070],
            ['id' => 40, 'camera_serial' => 22, 'tsp_serial' => 10, 'gateway_serial' => 885, 'accuracy_license' => 50,'version'=>1,'author_id'=>18070],

            ['id' => 41, 'camera_serial' => 11, 'tsp_serial' => 10, 'gateway_serial' => 117, 'accuracy_license' => 50,'version'=>1,'author_id'=>18070],
            ['id' => 42, 'camera_serial' => 12, 'tsp_serial' => 10, 'gateway_serial' => 117, 'accuracy_license' => 50,'version'=>1,'author_id'=>18070],
            ['id' => 43, 'camera_serial' => 21, 'tsp_serial' => 10, 'gateway_serial' => 117, 'accuracy_license' => 50,'version'=>1,'author_id'=>18070],
            ['id' => 44, 'camera_serial' => 22, 'tsp_serial' => 10, 'gateway_serial' => 117, 'accuracy_license' => 50,'version'=>1,'author_id'=>18070],

            ['id' => 45, 'camera_serial' => 11, 'tsp_serial' => 10, 'gateway_serial' => 883, 'accuracy_license' => 50,'version'=>1,'author_id'=>18070],
            ['id' => 46, 'camera_serial' => 12, 'tsp_serial' => 10, 'gateway_serial' => 883, 'accuracy_license' => 50,'version'=>1,'author_id'=>18070],
            ['id' => 47, 'camera_serial' => 21, 'tsp_serial' => 10, 'gateway_serial' => 883, 'accuracy_license' => 50,'version'=>1,'author_id'=>18070],
            ['id' => 48, 'camera_serial' => 22, 'tsp_serial' => 10, 'gateway_serial' => 883, 'accuracy_license' => 50,'version'=>1,'author_id'=>18070],

            ['id' => 49, 'camera_serial' => 11, 'tsp_serial' => 10, 'gateway_serial' => 119, 'accuracy_license' => 50,'version'=>1,'author_id'=>18070],
            ['id' => 50, 'camera_serial' => 12, 'tsp_serial' => 10, 'gateway_serial' => 119, 'accuracy_license' => 50,'version'=>1,'author_id'=>18070],
            ['id' => 51, 'camera_serial' => 21, 'tsp_serial' => 10, 'gateway_serial' => 119, 'accuracy_license' => 50,'version'=>1,'author_id'=>18070],
            ['id' => 52, 'camera_serial' => 22, 'tsp_serial' => 10, 'gateway_serial' => 119, 'accuracy_license' => 50,'version'=>1,'author_id'=>18070],


            ['id' => 53, 'camera_serial' => 11, 'tsp_serial' => 10, 'gateway_serial' => 881, 'accuracy_license' => 50,'version'=>1,'author_id'=>18070],
            ['id' => 54, 'camera_serial' => 12, 'tsp_serial' => 10, 'gateway_serial' => 881, 'accuracy_license' => 50,'version'=>1,'author_id'=>18070],
            ['id' => 55, 'camera_serial' => 21, 'tsp_serial' => 10, 'gateway_serial' => 881, 'accuracy_license' => 50,'version'=>1,'author_id'=>18070],
            ['id' => 56, 'camera_serial' => 22, 'tsp_serial' => 10, 'gateway_serial' => 881, 'accuracy_license' => 50,'version'=>1,'author_id'=>18070],

            ['id' => 57, 'camera_serial' => 11, 'tsp_serial' => 20, 'gateway_serial' => 120, 'accuracy_license' => 50,'version'=>1,'author_id'=>18070],
            ['id' => 58, 'camera_serial' => 12, 'tsp_serial' => 20, 'gateway_serial' => 120, 'accuracy_license' => 50,'version'=>1,'author_id'=>18070],
            ['id' => 59, 'camera_serial' => 21, 'tsp_serial' => 20, 'gateway_serial' => 120, 'accuracy_license' => 50,'version'=>1,'author_id'=>18070],
            ['id' => 60, 'camera_serial' => 22, 'tsp_serial' => 20, 'gateway_serial' => 120, 'accuracy_license' => 50,'version'=>1,'author_id'=>18070],

            ['id' => 61, 'camera_serial' => 11, 'tsp_serial' => 20, 'gateway_serial' => 880, 'accuracy_license' => 50,'version'=>1,'author_id'=>18070],
            ['id' => 62, 'camera_serial' => 12, 'tsp_serial' => 20, 'gateway_serial' => 880, 'accuracy_license' => 50,'version'=>1,'author_id'=>18070],
            ['id' => 63, 'camera_serial' => 21, 'tsp_serial' => 20, 'gateway_serial' => 880, 'accuracy_license' => 50,'version'=>1,'author_id'=>18070],
            ['id' => 64, 'camera_serial' => 22, 'tsp_serial' => 20, 'gateway_serial' => 880, 'accuracy_license' => 50,'version'=>1,'author_id'=>18070],

            ['id' => 65, 'camera_serial' => 11, 'tsp_serial' => 20, 'gateway_serial' => 121, 'accuracy_license' => 50,'version'=>1,'author_id'=>18070],
            ['id' => 66, 'camera_serial' => 12, 'tsp_serial' => 20, 'gateway_serial' => 121, 'accuracy_license' => 50,'version'=>1,'author_id'=>18070],
            ['id' => 67, 'camera_serial' => 21, 'tsp_serial' => 20, 'gateway_serial' => 121, 'accuracy_license' => 50,'version'=>1,'author_id'=>18070],
            ['id' => 68, 'camera_serial' => 22, 'tsp_serial' => 20, 'gateway_serial' => 121, 'accuracy_license' => 50,'version'=>1,'author_id'=>18070],

            ['id' => 69, 'camera_serial' => 11, 'tsp_serial' => 20, 'gateway_serial' => 879, 'accuracy_license' => 50,'version'=>1,'author_id'=>18070],
            ['id' => 70, 'camera_serial' => 12, 'tsp_serial' => 20, 'gateway_serial' => 879, 'accuracy_license' => 50,'version'=>1,'author_id'=>18070],
            ['id' => 71, 'camera_serial' => 21, 'tsp_serial' => 20, 'gateway_serial' => 879, 'accuracy_license' => 50,'version'=>1,'author_id'=>18070],
            ['id' => 72, 'camera_serial' => 22, 'tsp_serial' => 20, 'gateway_serial' => 879, 'accuracy_license' => 50,'version'=>1,'author_id'=>18070],

            ['id' => 73, 'camera_serial' => 11, 'tsp_serial' => 30, 'gateway_serial' => 130, 'accuracy_license' => 50,'version'=>1,'author_id'=>18070],
            ['id' => 74, 'camera_serial' => 12, 'tsp_serial' => 30, 'gateway_serial' => 130, 'accuracy_license' => 50,'version'=>1,'author_id'=>18070],
            ['id' => 75, 'camera_serial' => 21, 'tsp_serial' => 30, 'gateway_serial' => 130, 'accuracy_license' => 50,'version'=>1,'author_id'=>18070],
            ['id' => 76, 'camera_serial' => 22, 'tsp_serial' => 30, 'gateway_serial' => 130, 'accuracy_license' => 50,'version'=>1,'author_id'=>18070],

            ['id' => 77, 'camera_serial' => 11, 'tsp_serial' => 30, 'gateway_serial' => 870, 'accuracy_license' => 50,'version'=>1,'author_id'=>18070],
            ['id' => 78, 'camera_serial' => 12, 'tsp_serial' => 30, 'gateway_serial' => 870, 'accuracy_license' => 50,'version'=>1,'author_id'=>18070],
            ['id' => 79, 'camera_serial' => 21, 'tsp_serial' => 30, 'gateway_serial' => 870, 'accuracy_license' => 50,'version'=>1,'author_id'=>18070],
            ['id' => 80, 'camera_serial' => 22, 'tsp_serial' => 30, 'gateway_serial' => 870, 'accuracy_license' => 50,'version'=>1,'author_id'=>18070],

            ['id' => 81, 'camera_serial' => 11, 'tsp_serial' => 30, 'gateway_serial' => 131, 'accuracy_license' => 50,'version'=>1,'author_id'=>18070],
            ['id' => 82, 'camera_serial' => 12, 'tsp_serial' => 30, 'gateway_serial' => 131, 'accuracy_license' => 50,'version'=>1,'author_id'=>18070],
            ['id' => 83, 'camera_serial' => 21, 'tsp_serial' => 30, 'gateway_serial' => 131, 'accuracy_license' => 50,'version'=>1,'author_id'=>18070],
            ['id' => 84, 'camera_serial' => 22, 'tsp_serial' => 30, 'gateway_serial' => 131, 'accuracy_license' => 50,'version'=>1,'author_id'=>18070],

            ['id' => 85, 'camera_serial' => 11, 'tsp_serial' => 30, 'gateway_serial' => 869, 'accuracy_license' => 50,'version'=>1,'author_id'=>18070],
            ['id' => 86, 'camera_serial' => 12, 'tsp_serial' => 30, 'gateway_serial' => 869, 'accuracy_license' => 50,'version'=>1,'author_id'=>18070],
            ['id' => 87, 'camera_serial' => 21, 'tsp_serial' => 30, 'gateway_serial' => 869, 'accuracy_license' => 50,'version'=>1,'author_id'=>18070],
            ['id' => 88, 'camera_serial' => 22, 'tsp_serial' => 30, 'gateway_serial' => 869, 'accuracy_license' => 50,'version'=>1,'author_id'=>18070],


            ['id' => 89, 'camera_serial' => 11, 'tsp_serial' => 40, 'gateway_serial' => 160, 'accuracy_license' => 50,'version'=>1,'author_id'=>18070],
            ['id' => 90, 'camera_serial' => 12, 'tsp_serial' => 40, 'gateway_serial' => 160, 'accuracy_license' => 50,'version'=>1,'author_id'=>18070],
            ['id' => 91, 'camera_serial' => 21, 'tsp_serial' => 40, 'gateway_serial' => 160, 'accuracy_license' => 50,'version'=>1,'author_id'=>18070],
            ['id' => 92, 'camera_serial' => 22, 'tsp_serial' => 40, 'gateway_serial' => 160, 'accuracy_license' => 50,'version'=>1,'author_id'=>18070],

            ['id' => 93, 'camera_serial' => 11, 'tsp_serial' => 40, 'gateway_serial' => 840, 'accuracy_license' => 50,'version'=>1,'author_id'=>18070],
            ['id' => 94, 'camera_serial' => 12, 'tsp_serial' => 40, 'gateway_serial' => 840, 'accuracy_license' => 50,'version'=>1,'author_id'=>18070],
            ['id' => 95, 'camera_serial' => 21, 'tsp_serial' => 40, 'gateway_serial' => 840, 'accuracy_license' => 50,'version'=>1,'author_id'=>18070],
            ['id' => 96, 'camera_serial' => 22, 'tsp_serial' => 40, 'gateway_serial' => 840, 'accuracy_license' => 50,'version'=>1,'author_id'=>18070],


            ['id' => 97, 'camera_serial' => 11, 'tsp_serial' => 30, 'gateway_serial' => 170, 'accuracy_license' => 50,'version'=>1,'author_id'=>18070],
            ['id' => 98, 'camera_serial' => 12, 'tsp_serial' => 30, 'gateway_serial' => 170, 'accuracy_license' => 50,'version'=>1,'author_id'=>18070],
            ['id' => 99, 'camera_serial' => 21, 'tsp_serial' => 30, 'gateway_serial' => 170, 'accuracy_license' => 50,'version'=>1,'author_id'=>18070],
            ['id' => 100, 'camera_serial' => 22, 'tsp_serial' => 30, 'gateway_serial' => 170, 'accuracy_license' => 50,'version'=>1,'author_id'=>18070],

            ['id' => 101, 'camera_serial' => 11, 'tsp_serial' => 30, 'gateway_serial' => 830, 'accuracy_license' => 50,'version'=>1,'author_id'=>18070],
            ['id' => 102, 'camera_serial' => 12, 'tsp_serial' => 30, 'gateway_serial' => 830, 'accuracy_license' => 50,'version'=>1,'author_id'=>18070],
            ['id' => 103, 'camera_serial' => 21, 'tsp_serial' => 30, 'gateway_serial' => 830, 'accuracy_license' => 50,'version'=>1,'author_id'=>18070],
            ['id' => 104, 'camera_serial' => 22, 'tsp_serial' => 30, 'gateway_serial' => 830, 'accuracy_license' => 50,'version'=>1,'author_id'=>18070],
        ];

        foreach ($tsps as $tsp) {
            TspConfig::create($tsp);
        }
    }
}
