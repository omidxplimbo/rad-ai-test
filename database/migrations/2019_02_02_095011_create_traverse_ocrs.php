<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateTraverseOcrs extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('traverse_ocrs', function (Blueprint $table) {
            $table->increments('id');
            $table->bigInteger('tag_serial')->nullable();
            $table->integer('camera_serial_back')->nullable();
            $table->integer('camera_serial_front')->nullable();
            $table->integer('license');
            $table->integer('license_validate')->default(0);
            $table->timestamp('traverse_time');
            $table->timestamp('orginal_traverse_time')->nullable();
            $table->integer('gateway_serial');
            $table->string('event_id')->nullable(false)->unique();
            $table->integer('accuracy_front_license')->nullable();
            $table->integer('version')->default(1);
            $table->integer('accuracy_back_license')->nullable();
            $table->integer('vehicle_class');
            $table->integer('accuracy_vehicle_class');
            $table->integer('tsp_serial');
            $table->integer('license_text_image')->nullable(false);
            $table->string('license_type_front');
            $table->string('license_type_back');
            $table->string('state');
            $table->string('status')->nullable();
            $table->integer('check_operate_sso_id')->nullable();
            $table->string('description')->nullable();
            $table->timestamps();
            $table->foreign('vehicle_class')->references('vehicle_class')->on('vehicles');
            $table->foreign('gateway_serial')->references('serial')->on('gateways');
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
        Schema::dropIfExists('traverse_ocrs');
    }
}
