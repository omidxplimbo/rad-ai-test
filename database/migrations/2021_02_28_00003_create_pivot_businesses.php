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
            $table->text('tree');
            $table->string('sso');
            $table->string('service');
            $table->string('sso_service');
            $table->string('elastic_index')->unique();
            $table->string('elastic_node')->unique();
            $table->string('client_id')->unique();
            $table->string('api_token')->unique();
            $table->string('client_secret')->unique();
            $table->string('homat');
            $table->text('private_key')->nullable();
            $table->text('signature')->nullable();
            $table->bigInteger('ticket_template')->nullable();
            $table->string('core');
            $table->boolean('is_active')->default('1');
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
