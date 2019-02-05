<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateCheckOperateResults extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('check_operate_results', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('call_check_id')->unsigned();
            $table->text('description');
            $table->integer('const_check_id')->unsigned();
            $table->timestamps();
            $table->foreign('call_check_id')->references('id')->on('call_check_operates');
            $table->foreign('const_check_id')->references('id')->on('const_check_operates');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('check_operate_results');
    }
}
