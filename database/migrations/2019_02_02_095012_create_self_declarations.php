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
            $table->integer('charged')->default(0);
            $table->string('bill_number')->nullable();
            $table->decimal('price')->nullable(false);
            $table->timestamp('traverse_time')->nullable(false);
            $table->integer('ocr_id')->nullable()->unique();
            $table->integer('license')->nullable(false);
            $table->string('payment_id')->nullable(false);
            $table->integer('vehicle_class');
            $table->string('type')->nullable(false);
            $table->string('pay_back')->nullable()->default(0);
            $table->timestamps();
            $table->foreign('vehicle_class')->references('vehicle_class')->on('vehicles');
            $table->foreign('gateway_serial')->references('serial')->on('gateways');
            $table->foreign('ocr_id')->references('id')->on('traverse_ocrs');
            $table->foreign('license')->references('license')->on('traverser_licenses');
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
