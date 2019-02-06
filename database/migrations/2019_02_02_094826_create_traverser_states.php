<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateTraverserStates extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('traverser_states', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('sso_id')->unique();
            $table->integer('issuer_id')->unique()->unsigned();
            $table->string('state');
            $table->decimal('delegation');
            $table->timestamps();
            $table->foreign('issuer_id')->references('id')->on('issuers');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('traverser_states');
    }
}
