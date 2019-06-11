<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateYellowOcrs extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('yellow_ocrs', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('ocr_id');
            $table->integer('license');
            $table->enum('status',['pending','accept','reject']);
            $table->unique('ocr_id');
            $table->unique('license');
            $table->timestamps();
            $table->foreign('ocr_id')->references('id')->on('traverse_ocrs');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('yellow_ocrs');
    }
}
