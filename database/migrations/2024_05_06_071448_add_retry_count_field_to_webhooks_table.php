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
        Schema::connection('webhook')->table('webhooks', function (Blueprint $table) {
            $table->unsignedTinyInteger('retry_count')->default(0)->after('id');
            $table->string('business_id')->nullable()->default(null)->after('retry_count');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::connection('webhook')->table('webhooks', function (Blueprint $table) {
            $table->dropColumn(['retry_count', 'business_id']);
        });
    }
};
