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
            $table->bigInteger('last_retry')->nullable();
            $table->integer('retry_count')->default(0);
            $table->string('client_id');
            $table->bigInteger('tmsRequester');
            $table->bigInteger('terminalId');
            $table->bigInteger('merchantCode');
            $table->string('rrn');
            $table->bigInteger('referenceNumber');
            $table->bigInteger('trackingNumber');
            $table->string('transactionDate');
            $table->string('cardHash');
            $table->string('cardMaskNumber');
            $table->bigInteger('price');
            $table->bigInteger('invoice_id')->nullable();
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
