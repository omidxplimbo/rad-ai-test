<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddItemsToTemporaryBusinessesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('temporary_businesses', function (Blueprint $table) {
            $table->enum('confirmation_request', ['pending', 'confirmed', 'registered', 'canceled'])->nullable();
            $table->bigInteger('confirmation_request_id')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('temporary_businesses', function (Blueprint $table) {
            //
        });
    }
}
