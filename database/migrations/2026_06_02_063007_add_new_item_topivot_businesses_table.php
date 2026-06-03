<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('pivot_businesses', function (Blueprint $table) {
            $table->string('support_ticket_documents_hash')->nullable();
            $table->string('foreign_tourist_documents_hash')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('pivot_businesses', function (Blueprint $table) {
            $table->dropColumn('support_ticket_documents_hash');
            $table->dropColumn('foreign_tourist_documents_hash');
        });
    }
};
