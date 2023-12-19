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
            $table->string('pod_name')->nullable();
            $table->text('pod_description')->nullable();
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
            $table->dropColumn(['pod_name', 'pod_description']);
        });
    }
};
