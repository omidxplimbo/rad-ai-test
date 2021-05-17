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
            $table->bigInteger('business_id')->unique();
            $table->string('api_token')->unique();
            $table->string('sso_id')->unique();
            $table->string('username');
            $table->string('name');
            $table->string('client_id')->unique();
            $table->boolean('is_active')->default(true);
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
