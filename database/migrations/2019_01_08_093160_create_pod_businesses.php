<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreatePodBusinesses extends Migration
{
    
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('pod_businesses', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('business_id')->unique()->unsigned();
            $table->integer('sso_id')->nullable(false);
            $table->integer('user_id');
            $table->string('api_token')->unique();
            $table->string('type')->nullable(false);
            $table->string('client_id')->nullable(false);
            $table->string('name')->nullable(false);
            $table->integer('serial')->nullable()->unique();
            $table->string('client_secret')->nullable(false);
            $table->integer('minimum_price')->nullable(false);
            $table->enum('status',['active','deactive'])->default('active');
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
        Schema::dropIfExists('pod_businesses');
    }
}
