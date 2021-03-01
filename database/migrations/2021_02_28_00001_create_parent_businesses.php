<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateParentBusinesses extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('parent_businesses', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('business_id')->unique();
            $table->text('tree');
            $table->string('service');
            $table->string('sso');
            $table->string('sso_service');
            $table->string('elastic_index');
            $table->string('elastic_node');
            $table->string('client_id')->unique();
            $table->string('api_token')->unique();
            $table->string('client_secret')->unique();
            $table->string('homat');
            $table->integer('ticket_template');
            $table->string('core');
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
        Schema::dropIfExists('parent_businesses');
    }
}
