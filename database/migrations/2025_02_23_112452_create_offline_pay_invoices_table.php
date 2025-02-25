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
        Schema::connection('coreless')->create('offline_pay_invoices', function (Blueprint $table) {
            $table->id();
            $table->string('client_id');
            $table->bigInteger('business_id');
            $table->string('bill_number')->unique();
            $table->json('rad_request_body');
            $table->json('rad_request_headers');
            $table->string('status');
            $table->integer('max_retry_count');
            $table->integer('retry_count')->default(0);
            $table->json('error_log')->nullable();
            $table->json('pod_body');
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
        Schema::connection('coreless')->dropIfExists('offline_pay_invoices');
    }
};
