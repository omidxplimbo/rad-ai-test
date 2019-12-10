<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateTollExemptions extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('toll_exemptions', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('operator_sso_id');
            $table->integer('admin_sso_id')->nullable();
            $table->integer('license')->unique();
            $table->enum('status',['pending','accept','reject'])->nullable()->default('pending');
            $table->text('comments')->nullable();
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
        Schema::dropIfExists('toll_exemptions');
    }
}
