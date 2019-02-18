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
            $table->integer('sso_id')->unsigned();
            $table->integer('issuer_id')->unsigned();
            $table->string('state');
            $table->decimal('delegation')->nullable();
            $table->timestamps();
            $table->unique(['sso_id','issuer_id']);
            $table->foreign('sso_id')->references('sso_id')->on('traverser_licenses');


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
