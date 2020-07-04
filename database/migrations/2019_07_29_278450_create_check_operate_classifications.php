<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateCheckOperateClassifications extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('check_operate_classifications', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('sso_id');
            $table->integer('ocr_id')->unique();
            $table->enum('status',['accept','reject','pending'])->default('pending');
            $table->integer('delivered')->nullable()->default(0);
            $table->integer('changed')->nullable()->default(0);
            $table->integer('license')->nullable();
            $table->timestamps();
            $table->foreign('sso_id')->references('sso_id')->on('check_operate_sharings');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('check_operate_classifications');
    }
}
