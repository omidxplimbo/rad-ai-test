<?php

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        $this->call(GatewayTableSeeder::class);
        $this->call(TspTableSeeder::class);
        $this->call(VehicleTableSeeder::class);
        $this->call(TraverserOcrTableSeeder::class);
    }
}
