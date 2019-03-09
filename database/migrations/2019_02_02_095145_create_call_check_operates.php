<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateCallCheckOperates extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('call_check_operates', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('traverse_ocr_id')->unique()->unsigned();
            $table->integer('tsp_serial');
            $table->integer('gateway_serial');
            $table->integer('accuracy_front_license');
            $table->integer('accuracy_back_license');
            $table->integer('accuracy_vehicle_class');
            $table->integer('traverse_time');
            $table->integer('accuracy_license_back_front');
            $table->integer('combination_accuracy_license_back_front');
            $table->integer('license');
            $table->timestamps();
            $table->foreign('gateway_serial')->references('serial')->on('gateways');
            $table->foreign('traverse_ocr_id')->references('id')->on('traverse_ocrs');
            $table->foreign('tsp_serial')->references('serial')->on('pod_businesses');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('call_check_operates');
    }
}
