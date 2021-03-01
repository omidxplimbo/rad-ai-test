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
            $table->increments('id');
            $table->integer('parent_business_id')->unsigned();
            $table->integer('sub_business_id')->unsigned();
            $table->text('tree');
            $table->string('sso');
            $table->string('service');
            $table->string('sso_service');
            $table->string('elastic_index');
            $table->string('elastic_node');
            $table->string('client_id')->unique();
            $table->string('api_token')->unique();
            $table->string('client_secret')->unique();
            $table->string('homat');
            $table->text('private_key');
            $table->text('signature');
            $table->integer('ticket_template');
            $table->string('core');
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
