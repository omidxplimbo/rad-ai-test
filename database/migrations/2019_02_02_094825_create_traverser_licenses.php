<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateTraverserLicenses extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('traverser_licenses', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('sso_id')->nullable();
            $table->integer('issuer_id')->nullable();
            $table->integer('license');
            $table->unique(['sso_id','license']);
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
        Schema::dropIfExists('traverser_licenses');
    }
}
