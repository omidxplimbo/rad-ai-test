<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateDiscountPackageGateways extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('discount_package_gateways', function (Blueprint $table) {
            $table->increments('id');
            $table->string('discount_package_id');
            $table->integer('gateway_serial');
            $table->foreign('gateway_serial')->references('serial')->on('gateways');
            $table->unique(['discount_package_id','gateway_serial']);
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
        Schema::dropIfExists('discount_package_gateways');
    }
}
