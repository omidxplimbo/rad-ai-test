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
//        Vehicle::truncate();
        $vehicles = [
            ['id' => 1, 'name' => 'سواری', 'vehicle_class' => 1],
            ['id' => 2, 'name' => 'وانت و مینی بوس', 'vehicle_class' => 2],
            ['id' => 3, 'name' => 'کامیونت', 'vehicle_class' => 3],
            ['id' => 4, 'name' => 'اتوبوس و کامیون دو محور', 'vehicle_class' => 4],
            ['id' => 5, 'name' => 'کامیون سه محور', 'vehicle_class' => 5],
            ['id' => 6, 'name' => 'تریلی', 'vehicle_class' => 6],
            ['id' => 7, 'name' => 'تانکر و نفت کش', 'vehicle_class' => 7],
            ['id' => 8, 'name' => 'سواری عمومی', 'vehicle_class' => 8],
            ['id' => 9, 'name' => 'سواری بومی', 'vehicle_class' => 9],
        ];

        foreach ($vehicles as $vehicle) {
            Vehicle::create($vehicle);
        }
    }
}
