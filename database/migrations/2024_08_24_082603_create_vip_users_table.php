<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('vip_users', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->timestamps();
            $table->bigInteger('user_id')->nullable();
            $table->bigInteger('sso_id')->nullable();
            $table->string('unique_id')->unique();
            $table->string('client_id');
            $table->bigInteger('business_id');
            $table->enum('gender',['male', 'female'])->nullable();
            $table->string('name', 255)->nullable();
            $table->string('mobile');
            $table->string('national_code')->nullable();
            $table->string('updater_username')->nullable();
            $table->string('creator_username')->nullable();
            $table->bigInteger('updater_user_sso_id')->nullable();
            $table->bigInteger('creator_user_sso_id')->nullable();

        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('vip_users');
    }
};
