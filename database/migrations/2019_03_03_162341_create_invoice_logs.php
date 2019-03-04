<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateInvoiceLogs extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('invoice_logs', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('invoice_id');
            $table->integer('ocr_id');
            $table->string('bill_number');
            $table->integer('payed');
            $table->integer('price');
            $table->text('payed_error_description')->nullable();
            $table->text('share');
            $table->integer('share_version')->default(0);
            $table->integer('product_version')->default(0);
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
        Schema::dropIfExists('invoice_logs');
    }
}
