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
            2 => 'وانت',
            3 => 'مینی بوس',
            4 => 'کامیونت',
            5 => 'اتوبوس',
            6 => 'کامیون دو محور',
            7 => 'کامیون سه محور',
            8 => 'تریلی',
        ];
        foreach ($data as $key => $value) {
            \Illuminate\Support\Facades\DB::table('vehicles')->insert([
                'name' => $value,
                'vehicle_class' => $key
            ]);
        }
    }
}
