<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateSmsMessageQueues extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('sms_message_queues', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('sso_id')->nullable();
            $table->integer('license')->nullable();
            $table->integer('ocr_id');
            $table->string('message');
            $table->string('status')->default(0);
            $table->string('type');
            $table->integer('provider_id');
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
        Schema::dropIfExists('sms_message_queues');
    }
}
