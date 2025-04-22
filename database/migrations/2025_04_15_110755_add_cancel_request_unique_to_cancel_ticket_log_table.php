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
        Schema::table('cancel_ticket_log', function (Blueprint $table) {
            $table->string('cancel_request_unique_id')->after('last_retry_error')->nullable();

        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('cancel_ticket_log', function (Blueprint $table) {
            $table->dropColumn('cancel_request_unique_id');
        });
    }
};
