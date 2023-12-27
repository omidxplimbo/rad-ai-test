<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('pos_sync_log', function (Blueprint $table) {
            $table->id();
            $table->bigInteger('requested_at');
            $table->string('client_id');
            $table->bigInteger('terminal_id');
            $table->bigInteger('merchant_code');
            $table->string('rrn');
            $table->bigInteger('reference_number');
            $table->bigInteger('tracking_number');
            $table->string('transaction_date');
            $table->string('card_hash');
            $table->string('card_mask_number');
            $table->bigInteger('price');
            $table->string('failed_step');
            $table->longText('step_error_log')->nullable();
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
        Schema::dropIfExists('pos_sync_log');
    }
};
