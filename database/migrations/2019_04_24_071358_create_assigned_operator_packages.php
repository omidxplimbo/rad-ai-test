<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateAssignedOperatorPackages extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('assigned_operator_packages', function (Blueprint $table) {
            $table->increments('id');
            $table->string('license');
            $table->integer('operator_package_id');
            $table->integer('operator_id');
            $table->integer('confirmed_by')->nullable();
            $table->integer('confirmed_date')->nullable();
            $table->enum('status',['unknown','accept','reject']);
            $table->integer('traverse_ocr_id')->unsigned()->unique();
            $table->foreign('traverse_ocr_id')->references('id')->on('traverse_ocrs');
            $table->foreign('operator_package_id')->references('id')->on('operator_packages');
            $table->foreign('operator_id')->references('id')->on('operators');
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
        Schema::dropIfExists('assigned_operator_packages');
    }
}
