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
            $table->increments('id');
            $table->integer('parent_business_id')->unsigned();;
            $table->integer('business_id');
            $table->string('name');
            $table->string('description');
            $table->integer('sso_id');
            $table->integer('user_id');
            $table->string('username');
            $table->timestamps();

            $table->foreign('parent_business_id')->references('id')->on('parent_businesses');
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
