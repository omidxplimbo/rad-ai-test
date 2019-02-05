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
            $table->integer('provider_id')->nullable(false);
            $table->integer('gateway_serial')->nullable(false);
            $table->decimal('price')->nullable(false);
            $table->integer('traverse_time')->nullable(false);
            $table->integer('license')->nullable(false);
            $table->string('payment_id')->nullable(false);
            $table->integer('sso_id');
            $table->integer('vehicle_class')->nullable(false);
            $table->string('type')->nullable(false);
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
