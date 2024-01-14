<?php

use Core\Packages\webhook\src\enums\WebhookQueueStatusEnum;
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
        Schema::connection('webhook')->create('webhooks', function (Blueprint $table) {
            $table->id();
            $table->string('service')->nullable();
            $table->string('subjectTypeUniqueId')->nullable();
            $table->string('url')->nullable();
            $table->boolean('enable')->nullable()->index();
            $table->unsignedInteger('duration')->default(0);
            $table->json('params')->nullable();
            $table->boolean('queue_status')->nullable()->default(WebhookQueueStatusEnum::UNPREPARED->value);
            $table->unsignedTinyInteger('queue_retry')->default(0);
            $table->boolean('response_status')->nullable()->index();
            $table->text('response_result')->nullable();
            $table->timestamp('execution_time')->nullable()->index();
            $table->timestamps();
            $table->index(['enable', 'execution_time', 'queue_status']);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::connection('webhook')->dropIfExists('webhooks');
    }
};
