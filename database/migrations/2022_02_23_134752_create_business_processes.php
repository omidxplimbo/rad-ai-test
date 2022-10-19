<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateBusinessProcesses extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('business_processes', function (Blueprint $table) {
            
            $table->bigIncrements('id');

            $table->bigInteger('business_id')->unsigned();
            $table->bigInteger('process_id')->unsigned();

            $table->integer("response")->nullable();
            $table->integer("error")->nullable();
            $table->integer("orders")->default(0);
            
            $table->integer("repetitive_id")->default(0);
            $table->integer("index_value")->default(0);
            
            $table->foreign('business_id')->references('id')->on('businesses');

            $table->foreign('process_id')->references('id')->on('processes');

            $table->enum("status", ["pending", "processing", "ended", "failed"])->default("pending");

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
        Schema::dropIfExists('business_processes');
    }
}
