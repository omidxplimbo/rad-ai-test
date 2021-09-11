<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateClientMapperTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('client_mapper', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->bigInteger('sub_id')->unsigned();
            $table->bigInteger('sub_business_id');
            $table->string('client_id')->unique();
            $table->string('username');
            $table->string('business_id');

            $table->foreign('sub_id')->references('id')->on('sub_businesses');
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
        Schema::dropIfExists('client_mapper');
    }
}
