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
            $table->integer('traverse_ocr_id')->unsigned();
            $table->string('license');
            $table->integer('operator_package_id');
            $table->integer('operator_id');
            $table->integer('author_id')->nullable();
            $table->bigInteger('period_time')->nullable();
            $table->integer('end_of_work')->nullable()->default(0);
            $table->enum('status',['unknown','accept','reject']);
            $table->integer('updated')->default(0);
            $table->integer('admin_check')->default(0);
            $table->enum('admin_state',['accept','referral'])->nullable();
            $table->integer('referral_operator_id')->nullable();//set if admin_state='referral'
            $table->integer('send')->nullable()->default(0);
            $table->foreign('traverse_ocr_id')->references('id')->on('traverse_ocrs');
            $table->foreign('operator_package_id')->references('id')->on('operator_packages');
            $table->foreign('operator_id')->references('sso_id')->on('operators');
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
