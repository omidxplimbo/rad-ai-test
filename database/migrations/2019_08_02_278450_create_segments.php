<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateSegments extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('segments', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('freeway_serial');
            $table->integer('serial')->unique();
            $table->string('name')->unique();
            $table->string('status')->nullable()->default(1);
            $table->timestamps();
            $table->foreign('freeway_serial')->references('serial')->on('freeways');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('segments');
    }
}
