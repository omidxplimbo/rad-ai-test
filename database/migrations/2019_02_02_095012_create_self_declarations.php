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
            $table->integer('provider_id')->unsigned();
            $table->integer('gateway_serial');
            $table->string('delegation_hash')->nullable(false);
            $table->decimal('price')->nullable(false);
            $table->date('traverse_time')->nullable(false);
            $table->integer('ocr_id')->nullable()->unique();
            $table->integer('license')->nullable(false);
            $table->string('payment_id')->nullable(false);
            $table->integer('vehicle_class');
            $table->string('type')->nullable(false);
            $table->timestamps();
            $table->foreign('provider_id')->references('user_id')->on('pod_businesses');
            $table->foreign('vehicle_class')->references('vehicle_class')->on('vehicles');
            $table->foreign('gateway_serial')->references('serial')->on('gateways');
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
