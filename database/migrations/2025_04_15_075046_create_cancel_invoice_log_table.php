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
        Schema::create('cancel_invoice_log', function (Blueprint $table) {
            $table->id();
            $table->string('bill_number');
            $table->bigInteger("invoice_id")->unique();
            $table->string('client_id');
            $table->bigInteger('business_id');
            $table->boolean('done')->default(0);
            $table->integer('max_retry_count')->default(0);
            $table->integer('retry_count')->default(0);
            $table->text('last_retry_error')->nullable();
            $table->bigInteger('cancel_ticket_log_id')->nullable();
            $table->string('cancel_request_unique_id')->nullable();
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
        Schema::dropIfExists('cancel_invoice_log');
    }
};
