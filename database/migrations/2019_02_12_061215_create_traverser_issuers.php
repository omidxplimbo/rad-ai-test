<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateTraverserIssuers extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('traverser_issuers', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('sso_id')->unsigned();
            $table->integer('issuer_id')->unsigned();
            $table->timestamps();
            $table->unique(['sso_id','issuer_id']);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('traverser_issuers');
    }
}
