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
        Schema::table('reduce_invoice_log', function (Blueprint $table) {
            $table->bigInteger("invoiceId")->unique()->after('billNumber');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('reduce_invoice_log', function (Blueprint $table) {
            $table->dropColumn('invoiceId');
        });
    }
};
