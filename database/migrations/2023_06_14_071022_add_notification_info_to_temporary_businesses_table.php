<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('temporary_businesses', function (Blueprint $table) {
            $table->boolean('business_notif_sent')->default(0);
            $table->timestamp('sent_notif_at')->nullable();
            $table->string('sender_notif_username')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('temporary_businesses', function (Blueprint $table) {
            $table->dropColumn('sent_notif_at');
            $table->dropColumn('business_notif_sent');
            $table->dropColumn('sender_notif_username');
        });
    }
};
