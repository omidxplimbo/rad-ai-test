<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateEtcTraverseOcrs extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('etc_traverse_ocrs', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('tag_serial');
            $table->integer('camera_code_front');
            $table->integer('camera_code_back');
            $table->integer('license');
            $table->integer('traverse_time');
            $table->integer('gateway_serial');
            $table->integer('accuracy_front_license');
            $table->integer('accuracy_back_license');
            $table->integer('vehicle_class');
            $table->integer('vehicle_class');
            $table->integer('accuracy_vehicle_class');
            $table->integer('tsp_serial');
            $table->string('license_type_front');
            $table->string('license_type_back');
            $table->string('state');
            $table->string('status');
            $table->integer('sso_id')->nullable();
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
        Schema::dropIfExists('etc_traverse_ocrs');
    }
}
