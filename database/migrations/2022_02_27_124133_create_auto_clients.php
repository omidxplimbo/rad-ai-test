<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAutoClients extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('auto_clients', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string("client_id");
            $table->string("client_secret");
            $table->string("name")->nullable();
            $table->string("username")->nullable();
            $table->string("api_token");
            $table->string("user_id");
            $table->integer("unique_id");
            $table->integer("business_id");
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
        Schema::dropIfExists('auto_clients');
    }
}
