<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateSelfDeclarations extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('self_declarations', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('provider_id');
            $table->integer('gateway_serial');
            $table->decimal('price');
            $table->integer('traverse_time');
            $table->integer('license');
            $table->string('payment_id');
            $table->integer('sso_id');
            $table->integer('vehicle_id');
            $table->string('type');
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
        Schema::dropIfExists('self_declarations');
    }
}
