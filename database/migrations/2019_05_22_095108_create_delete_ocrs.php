<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateDeleteOcrs extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('delete_ocrs', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('traverse_ocr_id')->unique();
            $table->smallInteger('checked')->default(0);
            $table->integer('operator_id')->nullable();
            $table->timestamps();
            $table->foreign('traverse_ocr_id')->references('id')->on('traverse_ocrs');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('delete_ocrs');
    }
}
