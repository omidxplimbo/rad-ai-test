<?php

use Illuminate\Database\Seeder;
use Cms\Packages\vehicle\Vehicle;
class VehicleTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $gateways = [
            ['id' => 1, 'gateway_serial' => 110, 'accuracy_vehicle_class' => 1, 'accuracy_license_back_front' => 25, 'author_id' => 18070],
            ['id' => 2, 'gateway_serial' => 890, 'accuracy_vehicle_class' => 1, 'accuracy_license_back_front' => 25, 'author_id' => 18070],

            ['id' => 3, 'gateway_serial' => 111, 'accuracy_vehicle_class' => 1, 'accuracy_license_back_front' => 25, 'author_id' => 18070],
            ['id' => 4, 'gateway_serial' => 889, 'accuracy_vehicle_class' => 1, 'accuracy_license_back_front' => 25, 'author_id' => 18070],

            ['id' => 5, 'gateway_serial' => 112, 'accuracy_vehicle_class' => 1, 'accuracy_license_back_front' => 25, 'author_id' => 18070],
            ['id' => 6, 'gateway_serial' => 888, 'accuracy_vehicle_class' => 1, 'accuracy_license_back_front' => 25, 'author_id' => 18070],

            ['id' => 7, 'gateway_serial' => 113, 'accuracy_vehicle_class' => 1, 'accuracy_license_back_front' => 25, 'author_id' => 18070],
            ['id' => 8, 'gateway_serial' => 887, 'accuracy_vehicle_class' => 1, 'accuracy_license_back_front' => 25, 'author_id' => 18070],

            ['id' => 9, 'gateway_serial' => 115, 'accuracy_vehicle_class' => 1, 'accuracy_license_back_front' => 25, 'author_id' => 18070],
            ['id' => 10,'gateway_serial' => 885, 'accuracy_vehicle_class' => 1, 'accuracy_license_back_front' => 25, 'author_id' => 18070],

            ['id' => 11, 'gateway_serial' => 117, 'accuracy_vehicle_class' => 1, 'accuracy_license_back_front' => 25, 'author_id' => 18070],
            ['id' => 12, 'gateway_serial' => 883, 'accuracy_vehicle_class' => 1, 'accuracy_license_back_front' => 25, 'author_id' => 18070],

            ['id' => 13, 'gateway_serial' => 119, 'accuracy_vehicle_class' => 1, 'accuracy_license_back_front' => 25, 'author_id' => 18070],
            ['id' => 14, 'gateway_serial' => 881, 'accuracy_vehicle_class' => 1, 'accuracy_license_back_front' => 25, 'author_id' => 18070],

            ['id' => 15, 'gateway_serial' => 120, 'accuracy_vehicle_class' => 1, 'accuracy_license_back_front' => 25, 'author_id' => 18070],
            ['id' => 16, 'gateway_serial' => 880, 'accuracy_vehicle_class' => 1, 'accuracy_license_back_front' => 25, 'author_id' => 18070],

            ['id' => 17, 'gateway_serial' => 121, 'accuracy_vehicle_class' => 1, 'accuracy_license_back_front' => 25, 'author_id' => 18070],
            ['id' => 18, 'gateway_serial' => 879, 'accuracy_vehicle_class' => 1, 'accuracy_license_back_front' => 25, 'author_id' => 18070],

            ['id' => 19, 'gateway_serial' => 130, 'accuracy_vehicle_class' => 1, 'accuracy_license_back_front' => 25, 'author_id' => 18070],
            ['id' => 20, 'gateway_serial' => 870, 'accuracy_vehicle_class' => 1, 'accuracy_license_back_front' => 25, 'author_id' => 18070],

            ['id' => 21, 'gateway_serial' => 131, 'accuracy_vehicle_class' => 1, 'accuracy_license_back_front' => 25, 'author_id' => 18070],
            ['id' => 22, 'gateway_serial' => 869, 'accuracy_vehicle_class' => 1, 'accuracy_license_back_front' => 25, 'author_id' => 18070],

            ['id' => 23, 'gateway_serial' => 160, 'accuracy_vehicle_class' => 1, 'accuracy_license_back_front' => 25, 'author_id' => 18070],
            ['id' => 24, 'gateway_serial' => 840, 'accuracy_vehicle_class' => 1, 'accuracy_license_back_front' => 25, 'author_id' => 18070],

            ['id' => 25, 'gateway_serial' => 170, 'accuracy_vehicle_class' => 1, 'accuracy_license_back_front' => 25, 'author_id' => 18070],
            ['id' => 26, 'gateway_serial' => 830, 'accuracy_vehicle_class' => 1, 'accuracy_license_back_front' => 25, 'author_id' => 18070]
        ];
        $rows = [] ;
        foreach ($gateways as $g => $gateway){
            $rows[] = [
                "business_id" => 3318,
                "type" => "percent",
                "amount" => 100,
                "gateway_serial" => (int) $gateway['gateway_serial'],
                "author_id" => 2191
            ];
            $rows[]  = [
                "business_id" => 2949,
                "type" => "price",
                "amount" => 0,
                "gateway_serial" => (int) $gateway['gateway_serial'],
                "author_id" => 2191
            ] ;
        }
        \Cms\Packages\gateway_share\GatewayShare::insert($rows);
    }
}
