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
        Schema::create('reduce_invoice_log', function (Blueprint $table) {
            $table->id();
            $table->string('bill_number');
            $table->bigInteger("invoice_id")->unique();
            $table->json('item_unique_id');
            $table->json('quantity');
            $table->json('barcode');
            $table->string('client_id');
            $table->bigInteger('business_id');
            $table->boolean('invoice_reduced')->default(0);
            $table->integer('invoice_reduced_max_retry_count')->default(0);
            $table->integer('invoice_reduced_retry_count')->default(0);
            $table->boolean('new_invoice_metadata_updated')->default(0);
            $table->integer('new_invoice_metadata_updated_max_retry_count')->default(0);
            $table->integer('new_invoice_metadata_updated_retry_count')->default(0);
            $table->text('last_retry_error')->nullable();
            $table->bigInteger('cancel_ticket_log_id')->nullable();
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
        Schema::dropIfExists('reduce_invoice_log');
    }
};
