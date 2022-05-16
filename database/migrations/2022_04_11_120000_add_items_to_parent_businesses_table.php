<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddItemsToParentBusinessesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('parent_businesses', function (Blueprint $table) {
            $table->string('creator_username')->nullable();
            $table->string('creator_sso_id')->nullable();
            $table->string('updater_username')->nullable();
            $table->string('updater_sso_id')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('parent_businesses', function (Blueprint $table) {
            //
        });
    }
}
