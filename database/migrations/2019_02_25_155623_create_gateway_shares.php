<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateGatewayShares extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('gateway_shares', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('business_id');
            $table->enum('type',['percent','price']);
            $table->integer('amount');
            $table->integer('gateway_serial');
            $table->integer('freeway_amount');
            $table->integer('version')->default(1);
            $table->integer('author_id');
            $table->timestamps();
            $table->unique(['business_id','gateway_serial']);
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
        Schema::dropIfExists('gateway_shares');
    }
}
