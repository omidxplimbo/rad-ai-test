<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateFreeways extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('freeways', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('serial')->unique();
            $table->string('name')->unique();
            $table->string('tsp_sso_id');
            $table->string('company_sso_id');
            $table->string('status')->nullable()->default(1);
            $table->timestamps();
            $table->foreign('tsp')->references('sso_id')->on('pod_businesses');
            $table->foreign('company')->references('sso_id')->on('pod_businesses');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('freeways');
    }
}
