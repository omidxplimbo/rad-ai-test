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
        Schema::connection('content')->table('schedules', function (Blueprint $table) {
            $table->string('post_id')->after('client_id');
            $table->string('entity_id')->after('client_id');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::connection('content')->table('schedules', function (Blueprint $table) {
            $table->dropColumn('post_id');
            $table->dropColumn('entity_id');
        });
    }
};
