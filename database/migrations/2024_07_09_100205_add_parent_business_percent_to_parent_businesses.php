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
        Schema::table('parent_businesses', function (Blueprint $table) {
            $table->bigInteger('parent_share_price')->nullable();
            $table->float('sub_business_percent')->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('parent_businesses', function (Blueprint $table) {
            $table->dropColumn('parent_share_price');
            $table->integer('sub_business_percent')->nullable()->change();
        });
    }
};
