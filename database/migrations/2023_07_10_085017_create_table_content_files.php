<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTableContentFiles extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::connection('content')->create('content_files', function (Blueprint $table) {
            $table->increments('id');
            $table->text('business_id');
            $table->text('user_id');
            $table->string('hash_file');
            $table->string('type');
            $table->string('status')->default('imported');
            $table->text('description')->nullable();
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
        Schema::connection('content')->dropIfExists('content_files');
    }
}
