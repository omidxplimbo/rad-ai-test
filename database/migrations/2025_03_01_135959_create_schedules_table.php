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
        Schema::connection('content')->create('schedules', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('client_id');
            $table->string('business_id');
            $table->string('user_id');
            $table->string('sso_id');
            $table->string('username');
            $table->string('package');
            $table->string('action');
            $table->string('date');
            $table->text('inputs')->nullable();
            $table->string('try_count')->default(0);
            $table->string('status')->default('waiting');
            $table->binary('response_success')->nullable();
            $table->timestamp('response_date')->nullable();
            $table->text('response_error')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::connection('content')->dropIfExists('schedules');
    }
};
