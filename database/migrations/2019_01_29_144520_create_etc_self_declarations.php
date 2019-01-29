<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateEtcSelfDeclarations extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('etc_self_declarations', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('provider_id');
            $table->integer('gateway_serial');
            $table->integer('license');
            $table->integer('sso_id');
            $table->integer('traverse_time');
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
        Schema::dropIfExists('etc_self_declarations');
    }
}
