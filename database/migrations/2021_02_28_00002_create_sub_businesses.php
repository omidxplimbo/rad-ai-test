<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateSubBusinesses extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('sub_businesses', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->bigInteger('business_id')->unique();
            $table->string('name');
            $table->string('description')->nullable();
            $table->bigInteger('sso_id');
            $table->bigInteger('user_id');
            $table->string('username');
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
        Schema::dropIfExists('sub_businesses');
    }
}
