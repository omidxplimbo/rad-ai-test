<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
class CreateGateways extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('gateways', function (Blueprint $table) {
            $table->increments('id');
            $table->string('name')->unique();
            $table->integer('product_id')->unique();
            $table->integer('serial')->unique();
            $table->string('latitude')->nullable(false);
            $table->string('longitude')->nullable(false);
            $table->integer('tsp_serial');
            $table->timestamps();
            $table->foreign('tsp_serial')->references('serial')->on('tsps');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('gateways');
    }
}
