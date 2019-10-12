<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateTollPrices extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('toll_prices', function (Blueprint $table) {
            $table->increments('id');
            $table->decimal('price');
            $table->integer('gateway_serial');
            $table->integer('vehicle_class');
            $table->integer('weight')->nullable()->default(0);
            $table->integer('version')->default(1);
            $table->integer('product_id')->unique();
            $table->integer('freeway_amount')->default(0);
            $table->timestamp('start_date');
            $table->timestamps();
            $table->unique(['gateway_serial','vehicle_class','start_date']);
            $table->foreign('gateway_serial')->references('serial')->on('gateways');
            $table->foreign('vehicle_class')->references('vehicle_class')->on('vehicles');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('toll_prices');
    }
}
