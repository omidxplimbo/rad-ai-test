<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateGatewayVehicles extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('gateway_vehicles', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('gateway_serial');
            $table->integer('vehicle_class');
            $table->integer('accuracy_vehicle_class');
            $table->unique(['gateway_serial','vehicle_class']);
            $table->integer('tsp_serial');
            $table->foreign('tsp_serial')->references('serial')->on('tsps');
            $table->foreign('vehicle_class')->references('vehicle_class')->on('vehicles');
            $table->foreign('gateway_serial')->references('serial')->on('gateways');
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
        Schema::dropIfExists('gateway_vehicles');
    }
}
