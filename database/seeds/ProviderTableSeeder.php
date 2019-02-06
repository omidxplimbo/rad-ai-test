<?php

use Illuminate\Database\Seeder;

class ProviderTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $data = [
            1 => '780',
            2 => 'آپ',
            3 => 'ماناپی',
            4 => 'روبیکا',
            5 => 'تاپ'
        ];
        foreach ($data as $key => $value) {
            \Illuminate\Support\Facades\DB::table('providers')->insert([
                'name' => $value
            ]);
        }
    }
}
