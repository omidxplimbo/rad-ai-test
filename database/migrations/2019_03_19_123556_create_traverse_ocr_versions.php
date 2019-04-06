<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateTraverseOcrVersions extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('traverse_ocr_versions', function (Blueprint $table) {
            $table->integer('id');
            $table->bigInteger('tag_serial')->nullable();
            $table->integer('camera_serial_back');
            $table->integer('camera_serial_front');
            $table->integer('license');
            $table->integer('license_validate')->default(0);
            $table->timestamp('traverse_time');
            $table->integer('gateway_serial');
            $table->integer('event_id')->nullable(false);
            $table->integer('accuracy_front_license');
            $table->integer('version')->default(1);
            $table->integer('accuracy_back_license');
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
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('traverse_ocr_versions');
    }
}
