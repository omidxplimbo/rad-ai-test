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
            $table->integer('version')->default(1);
            $table->integer('accuracy_vehicle_class');
            $table->integer('author_id');
            $table->integer('accuracy_license_back_front');
            $table->unique(['gateway_serial']);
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
