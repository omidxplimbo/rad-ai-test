<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateRejectOcrs extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('reject_ocrs', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('traverse_ocr_id')->unique();
            $table->text('description');
            $table->enum('admin_status',['accept','reject','pending','update'])->default('pending');
            $table->integer('operator_id')->nullable();
            $table->integer('admin_id')->nullable();
            $table->integer('changed')->nullable()->default(0);
            $table->integer('license')->nullable();
            $table->timestamps();
            $table->foreign('traverse_ocr_id')->references('id')->on('traverse_ocrs');
            $table->foreign('operator_id')->references('sso_id')->on('operators');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('reject_ocrs');
    }
}
