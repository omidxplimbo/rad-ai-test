<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('shahkar_inquiries', function (Blueprint $table) {
            $table->dropUnique('shahkar_inquiries_national_code_mobile_unique');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('shahkar_inquiries', function (Blueprint $table) {
            $table->unique(['national_code', 'mobile']);

        });
    }
};
