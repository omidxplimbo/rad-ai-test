<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('notification_queue', function (Blueprint $table) {
            $table->id();
            $table->string('unique_id')->nullable();
            $table->json('notification_payload');
            $table->string('client_id')->nullable();
            $table->integer('business_id')->nullable();
            $table->integer('creator_user_sso_id')->nullable();
            $table->integer('updater_user_sso_id')->nullable();
            $table->integer('max_retry_count')->nullable();
            $table->integer('retry_count')->default(0);
            $table->boolean('is_sent')->default(false);
            $table->boolean('has_error')->default(false);
            $table->string('type');
            $table->timestamp('sent_at')->nullable();
            $table->text('error_message')->nullable();
            $table->text('result')->nullable();
            $table->enum('order', [1, 2, 3, 4, 5]);
            $table->boolean('is_locked')->default(false);
            $table->timestamp('locked_at')->nullable();
            $table->string('parent_method')->nullable();
            $table->index([
                'is_sent',
                'is_locked',
                'order',
                'created_at',
                'locked_at'
            ], 'notification_queue_worker_index');
            $table->index(['is_sent', 'sent_at'], 'notification_queue_cleanup_sent_index');
            $table->index(['created_at', 'retry_count', 'max_retry_count'], 'notification_queue_cleanup_retry_index');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('notification_queue');
    }
};
