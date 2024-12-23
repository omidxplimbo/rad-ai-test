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
        Schema::create('cancel_ticket_log', function (Blueprint $table) {
            $table->id();
            $table->json('barcodes');
            $table->boolean('done')->default(0);
            $table->integer('max_retry_count')->default(0);
            $table->integer('retry_count')->default(0);
            $table->string('client_id');
            $table->bigInteger('business_id');
            $table->text('last_retry_error')->nullable();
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
        Schema::dropIfExists('cancel_ticket_log');
    }
};
