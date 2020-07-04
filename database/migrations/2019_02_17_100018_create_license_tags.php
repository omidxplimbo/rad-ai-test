<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateLicenseTags extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('license_tags', function (Blueprint $table) {
            $table->increments('id');
            $table->bigInteger('tag_serial');
            $table->integer('issuer_id');
            $table->integer('license');
            $table->unique(['license','tag_serial','issuer_id']);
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
        Schema::dropIfExists('license_tags');
    }
}
