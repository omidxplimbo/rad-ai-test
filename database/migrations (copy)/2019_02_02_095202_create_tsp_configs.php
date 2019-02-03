<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateTspConfigs extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('tsp_configs', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('camera_serial');
            $table->integer('tsp_serial');
            $table->integer('gateway_serial');
            $table->integer('accuracy_front_license');
            $table->integer('accuracy_back_license');
            $table->integer('accuracy_vehicle_class');
            $table->integer('version');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('tsp_configs');
    }
}
