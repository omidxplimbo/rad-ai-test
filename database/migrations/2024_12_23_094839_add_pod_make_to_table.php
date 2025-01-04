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
        Schema::table('pivot_businesses', function (Blueprint $table) {
            $table->boolean('pod_make')->nullable()->default(false);
        });
        Schema::table('sub_businesses', function (Blueprint $table) {
            $table->boolean('pod_make')->nullable()->default(false);
        });
        Schema::table('parent_businesses', function (Blueprint $table) {
            $table->boolean('pod_make')->nullable()->default(false);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('pivot_businesses', function (Blueprint $table) {
            $table->dropColumn('pod_make');
        });
        Schema::table('sub_businesses', function (Blueprint $table) {
            $table->dropColumn('pod_make');
        });
        Schema::table('parent_businesses', function (Blueprint $table) {
            $table->dropColumn('pod_make');
        });
    }
};
