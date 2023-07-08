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
            $table->text('guilds')->nullable();
            $table->text('address')->nullable();
            $table->string('city')->nullable();
            $table->string('state')->nullable();
            $table->boolean('active')->nullable();
            $table->string('owner_name')->nullable();
            $table->string('owner_username')->nullable();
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
            $table->dropColumn('guilds');
            $table->dropColumn('address');
            $table->dropColumn('city');
            $table->dropColumn('state');
            $table->dropColumn('active');
            $table->dropColumn('owner_name');
            $table->dropColumn('owner_username');
        });
    }
};
