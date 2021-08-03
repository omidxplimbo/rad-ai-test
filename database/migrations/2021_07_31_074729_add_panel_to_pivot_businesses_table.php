<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddPanelToPivotBusinessesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('pivot_businesses', function (Blueprint $table) {
            $table->string('domain')->unique()->nullable();
            $table->string('title')->nullable();
            $table->string('cmsTitle')->nullable();
            $table->string('guildCode')->nullable();
            $table->string('apiHost')->nullable();
            $table->boolean('isProduction')->nullable();
            $table->string('siteBackgrounds')->nullable();
            $table->string('logo')->nullable();
            $table->string('neshan_web_api')->nullable();
            $table->string('neshan_service_api')->nullable();
            $table->string('footer')->nullable();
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
            //
        });
    }
}
