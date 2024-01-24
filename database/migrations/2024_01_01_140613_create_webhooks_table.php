<?php

use Core\Packages\webhook\src\enums\WebhookQueueStatusEnum;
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
        Schema::connection('webhook')->create('webhooks', function (Blueprint $table) {
            $table->id();
            $table->string('service')->nullable();
            $table->string('tracker_id')->index();
            $table->string('subject_type_unique_id')->nullable();
            $table->string('url')->nullable();
            $table->boolean('enable')->nullable();
            $table->unsignedInteger('duration')->default(0);
            $table->json('params')->nullable();
            $table->enum(
                'queue_status',
                [WebhookQueueStatusEnum::PENDING->value, WebhookQueueStatusEnum::SENT->value, WebhookQueueStatusEnum::COMPLETED->value]
            );
            $table->mediumInteger('response_status')->nullable();
            $table->text('response_result')->nullable();
            $table->string('client_id')->index()->nullable();
            $table->timestamp('execution_time')->nullable();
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
