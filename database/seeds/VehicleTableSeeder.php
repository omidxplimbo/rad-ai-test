<?php

use Illuminate\Database\Seeder;

class VehicleTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        \Cms\Packages\vehicle\Vehicle::query()->truncate();
        $data = [
            1 => 'سواری',
            2 => 'وانت و مینی بوس',
            3 => 'کامیونت',
            4 => 'اتوبوس و کامیون دو محور',
            5 => 'کامیون سه محور',
            6 => 'تریلی',
            7 => 'تانکر و نفت کش',
            8 => 'سواری عمومی',
            9 => 'سواری بومی'
        ];
        foreach ($data as $key => $value) {
            \Illuminate\Support\Facades\DB::table('vehicles')->insert([
                'name' => $value,
                'vehicle_class' => $key
            ]);
        }
    }
}
