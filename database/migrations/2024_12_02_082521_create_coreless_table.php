<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::connection('coreless')->create('configurations', function (Blueprint $table) {
            $table->id();
            $table->string('client_id')->index()->nullable();
            $table->boolean('is_offline')->nullable();
            $table->unsignedBigInteger('sso_id')->nullable();
            $table->string('user_name')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::connection('coreless')->dropIfExists('configurations');
    }
};
