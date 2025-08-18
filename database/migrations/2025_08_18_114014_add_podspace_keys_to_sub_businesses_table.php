<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('sub_businesses', function (Blueprint $table) {
            $table->string('podspace_key_id', 256)->nullable();
            $table->text("podspace_private_key")->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('sub_businesses', function (Blueprint $table) {
            $table->dropColumn(['podspace_key_id', 'podspace_private_key']);
        });
    }
};
