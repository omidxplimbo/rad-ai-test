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
            $table->integer('author_id');
            $table->integer('accuracy_license');
            $table->integer('version')->default(1);
            $table->unique(['camera_serial','tsp_serial','gateway_serial']);
            $table->foreign('gateway_serial')->references('serial')->on('gateways');
            $table->foreign('tsp_serial')->references('serial')->on('pod_businesses');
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
