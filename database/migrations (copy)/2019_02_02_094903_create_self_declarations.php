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
            $table->string('license');
            $table->string('payment_id');
            $table->integer('sso_id');
            $table->integer('vehicle_class');
            $table->string('type');
            $table->timestamps();
//            $table->foreign('provider_id')->references('id')->on('providers');
//            $table->foreign('gateway_serial')->references('serial')->on('gateways');
//            $table->foreign('vehicle_class')->references('id')->on('vehicles');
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
