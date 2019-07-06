<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateTraverserDelegationUses extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('traverser_delegation_uses', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('sso_id')->nullable(false);
            $table->integer('issuer_id')->nullable(false);
            $table->timestamp('traverse_time')->nullable(false);
            $table->decimal('price')->nullable(false);
            $table->integer('gateway_serial');
            $table->timestamps();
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
        Schema::dropIfExists('traverser_delegation_uses');
    }
}
