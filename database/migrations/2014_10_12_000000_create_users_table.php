<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateUsersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('etc_traverse_ocr', function (Blueprint $table) {
            $table->increments('id');
            // tag_serial
            // camera_code_front
            // camera_code_back
            // license
            // traverse_time
            // gateway_serial
            // accuracy_front_license
            // accuracy_back_license
            // vehicle_class
            // accuracy_vehicle_class
            // tsp_serial
            // license_type_front
            // license_type_back
            // state
            // status
            // userId
        });

        Schema::create('etc_tsp_config', function (Blueprint $table) {
            $table->increments('id');
            // camera_serial
            // tsp_serial
            // gateway_serial
            // accuracy_camera_front
            // accuracy_camera_back
            // accuracy_vehicle_class
            // version
        });


        Schema::create('etc_call_check_operate', function (Blueprint $table) {
            $table->increments('id');
            // f_traverse_ocr_id
            // camera_serial
            // tsp_serial
            // gateway_serial
            // accuracy_front_license
            // accuracy_back_license
            // accuracy_vehicle_class
        });


        Schema::create('etc_check_operate_result', function (Blueprint $table) {
            $table->increments('id');
            // f_reason_id
            // description
            // result
        });

        Schema::create('etc_const_check_operate', function (Blueprint $table) {
            $table->increments('id');
            // name
        });

        Schema::create('etc_gateway', function (Blueprint $table) {
            $table->increments('id');
            // name
            // serial
            // tsp_serial
        });

        Schema::create('etc_tsp', function (Blueprint $table) {
            $table->increments('id');
            // ssoId
            // serial
        });

        Schema::create('etc_provider', function (Blueprint $table) {
            $table->increments('id');
            // name
        });

        Schema::create('etc_vehicle_class', function (Blueprint $table) {
            $table->increments('id');
            // name
        });

        Schema::create('etc_toll_price', function (Blueprint $table) {
            $table->increments('id');
            // price
            // gateway_serial
            // tsp_serial
            // version
        });

        Schema::create('etc_issuer', function (Blueprint $table) {
            $table->increments('id');
            // ssoId
            // rate
        });

        Schema::create('etc_self_declaration', function (Blueprint $table) {
            $table->increments('id');
            // provider_id
            // gateway_serial
            // license
            // ssoId
            // traverse_time
        });


        Schema::create('etc_traverser_state', function (Blueprint $table) {
            $table->increments('id');
            // ssoId
            // issuerId
            // state
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('users');
    }
}
