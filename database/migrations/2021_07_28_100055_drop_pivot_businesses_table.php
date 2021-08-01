<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class DropPivotBusinessesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('pivot_businesses', function (Blueprint $table) {
            $table->dropColumn([
                'sso', 'service', 'sso_service', 'podspaceViewer', 'homat', 'podspace', 'notification', 'core'
            ]);
        });
        Schema::table('pivot_businesses', function (Blueprint $table) {
            $table->enum('environment', ['sandbox', 'production']);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        //
    }
}
