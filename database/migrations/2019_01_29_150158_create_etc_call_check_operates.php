<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateEtcCallCheckOperates extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('etc_call_check_operates', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('traverse_ocr_id');
            $table->integer('camera_serial');
            $table->integer('tsp_serial');
            $table->integer('gateway_serial');
            $table->integer('accuracy_front_license');
            $table->integer('accuracy_back_license');
            $table->integer('accuracy_vehicle_class');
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
        Schema::dropIfExists('etc_call_check_operates');
    }
}
