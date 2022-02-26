<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateBusinessProcessVariables extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('business_process_variables', function (Blueprint $table) {
            $table->bigIncrements('id');

            $table->bigInteger('business_process_id')->unsigned();
            $table->foreign('business_process_id')->references('id')->on('business_processes');

            $table->string("name");
            $table->string("type");
            $table->string("value")->nullable();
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
        Schema::dropIfExists('business_process_variables');
    }
}