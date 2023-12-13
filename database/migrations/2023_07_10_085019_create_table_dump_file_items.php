<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTableDumpFileItems extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::connection('content')->create('dump_file_items', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->integer('dump_file_id')->unsigned();
            $table->string('url');
            $table->text('inputs')->nullable();
            $table->string('try_count')->default(0);
            $table->string('status')->default('waiting');
            $table->binary('response_success')->nullable();
            $table->timestamp('response_date')->nullable();
            $table->text('response_error')->nullable();
            $table->string('elastic_ref')->nullable();
            $table->timestamps();
            $table->foreign('dump_file_id')->references('id')->on('dump_files');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::connection('content')->dropIfExists('dump_file_items');
    }
}
