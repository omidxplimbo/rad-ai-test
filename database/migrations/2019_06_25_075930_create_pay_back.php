<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreatePayBack extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('pay_back', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('license')->unique();
            $table->integer('amount')->default(0);
            $table->integer('version')->default(0);
            $table->unique(['id','license']);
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
        Schema::dropIfExists('pay_back');
    }
}
