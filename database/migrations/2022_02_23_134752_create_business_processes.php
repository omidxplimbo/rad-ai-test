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

            $table->bigInteger('deployment_business_id')->unsigned();
            $table->bigInteger('deployment_process_id')->unsigned();

            $table->integer("parent_id")->default(0);

            $table->foreign('deployment_business_id')->references('id')->on('deployment_businesses');
            $table->foreign('deployment_process_id')->references('id')->on('deployment_processes');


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
