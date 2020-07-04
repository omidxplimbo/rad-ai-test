<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateDiscountPackageAssigned extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('discount_package_assigned', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('discount_package_id');
            $table->integer('issuer_id');
            $table->unique(['discount_package_id','issuer_id']);
//            $table->foreign('issuer_id')->references('sso_id')->on('pod_businesses');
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
        Schema::dropIfExists('discount_package_assigned');
    }
}
