<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateInvoiceLogsVersions extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('invoice_logs_versions', function (Blueprint $table) {
            $table->integer('id');
            $table->integer('invoice_id')->nullable();
            $table->integer('ocr_id')->unique();
            $table->integer('user_id');
            $table->string('bill_number')->nullable();
            $table->integer('payed')->nullable();
            $table->integer('price');
            $table->integer('price_discount')->default(0);
            $table->text('payed_error_description')->nullable();
            $table->text('share');
            $table->integer('issuing')->default(0);
            $table->string('api_token');
            $table->integer('deleted')->default(0);
            $table->integer('version')->default(0);
            $table->unique(['id','version']);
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
        Schema::dropIfExists('invoice_logs_versions');
    }
}
