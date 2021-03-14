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
            $table->bigIncrements('id');
            $table->bigInteger('business_id');
            $table->text('tree');
            $table->string('service');
            $table->string('sso');
            $table->string('sso_service');
            $table->string('elastic_index')->unique();
            $table->string('elastic_node')->unique();
            $table->string('client_id')->unique();
            $table->string('api_token')->unique();
            $table->string('client_secret')->unique();
            $table->string('homat');
            $table->bigInteger('ticket_template')->nullable();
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
