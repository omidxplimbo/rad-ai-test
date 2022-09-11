<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTemporaryBusinessesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('temporary_businesses', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('api_token')->unique();
            $table->string('client_id')->unique()->nullable();
            $table->string('client_secret')->unique()->nullable();
            $table->string('business_id');
            $table->string('name');
            $table->string('description')->nullable();
            $table->string('sso_id');
            $table->string('user_id');
            $table->string('username');
            $table->bigInteger('creator_user_sso_id');
            $table->string('creator_username');
            $table->string('updater_username');
            $table->bigInteger('updater_user_sso_id');
            $table->bigInteger('creator_business_id');
            $table->bigInteger('creator_business_sso_id');
            $table->boolean('registered')->default(0);
            $table->bigInteger('registered_sso_id')->nullable();
            $table->string('registered_username')->nullable();
            $table->timestamp('registered_at')->nullable();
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
        Schema::dropIfExists('temporary_businesses');
    }
}
