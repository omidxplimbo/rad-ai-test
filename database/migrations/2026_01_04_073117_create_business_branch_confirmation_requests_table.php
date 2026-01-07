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
        Schema::create('business_branch_confirmation_requests', function (Blueprint $table) {
            $table->id(); // ستون آیدی
            $table->unsignedBigInteger('business_id');
            $table->text('description')->nullable();
            $table->json('business_documents');
            $table->integer('creator_user_sso_id');
            $table->integer('creator_business_id');
            $table->string('admin_note')->nullable();
            $table->string('request_id');
            $table->enum('confirmation_request_status', ['pending', 'confirmed', 'rejected']); // فیلد وضعیت درخواست تایید
            $table->timestamps();

            $table->index('business_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('business_branch_confirmation_requests');
    }
};
