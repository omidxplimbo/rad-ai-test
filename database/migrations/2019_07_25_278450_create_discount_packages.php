<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateDiscountPackages extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('discount_packages', function (Blueprint $table) {
            $table->increments('id');
            $table->string('package_name')->unique();
            $table->integer('vehicle_class');
            $table->integer('license_letter');
            $table->integer('license_number');
            $table->integer('sepandar_share');
            $table->integer('gateway_share');
            $table->integer('traverse_count')->default(0);
            $table->timestamp('traverse_from_date')->nullable();
            $table->timestamp('traverse_to_date')->nullable();
            $table->timestamp('package_from_date');
            $table->timestamp('package_to_date');
            $table->integer('status')->default(0);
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
        Schema::dropIfExists('discount_packages');
    }
}
