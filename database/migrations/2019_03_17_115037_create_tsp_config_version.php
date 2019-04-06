<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateTspConfigVersion extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('tsp_config_versions', function (Blueprint $table) {
            $table->integer('id');
            $table->integer('camera_serial');
            $table->integer('tsp_serial');
            $table->integer('gateway_serial');
            $table->integer('author_id');
            $table->integer('accuracy_license');
            $table->integer('version');
            $table->unique(['id','version']);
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
        Schema::dropIfExists('tsp_config_version');
    }
}
