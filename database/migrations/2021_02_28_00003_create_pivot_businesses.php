<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreatePivotBusinesses extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('pivot_businesses', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->bigInteger('parent_business_id')->unsigned();
            $table->bigInteger('sub_business_id')->unsigned();
            $table->string('root')->nullable();
            $table->string('rootName')->nullable();
            $table->string('business')->nullable();
            $table->string('product')->nullable();
            $table->string('serviceTag')->nullable();
                        $table->string('entertainment')->nullable();
            $table->string('movie')->nullable();
            $table->string('activities')->nullable();
            $table->string('sso');
            $table->string('service');
            $table->string('sso_service');
            $table->string('podspaceViewer');
            $table->string('client_id')->unique();
            $table->string('api_token');
            $table->string('client_secret')->unique();
            $table->string('homat');
            $table->string('podspace');
            $table->string('notification');
            $table->bigInteger('ticketTemplate')->nullable();
            $table->string('core');
            $table->integer('is_active')->default(1);
            $table->integer('parent_business_percent');
            $table->timestamps();
            $table->foreign('parent_business_id')->references('id')->on('parent_businesses');
            $table->foreign('sub_business_id')->references('id')->on('sub_businesses');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('pivot_businesses');
    }
}
