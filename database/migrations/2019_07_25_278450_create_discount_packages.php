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
            $table->integer('vehicle_class')->nullable();
            $table->string('license_letter')->nullable();
            $table->integer('license_number')->nullable();
            $table->string('voucher_hash');
            $table->float('sepandar_share',4,2);
            $table->float('gateway_share',4,2);
            $table->integer('unlimit')->nullable()->default(0);
            $table->integer('traverse_count')->nullable()->default(0);
            $table->integer('traverse_count')->nullable()->default(0);
            $table->enum('traverse_from_state',['no_limit','from_date'])->nullable();
            $table->enum('traverse_to_state',['no_limit','to_date'])->nullable();
            $table->timestamp('traverse_from_date')->nullable();
            $table->timestamp('traverse_to_date')->nullable();
            $table->timestamp('package_from_date')->nullable();
            $table->timestamp('package_to_date')->nullable();
            $table->enum('status',['active','deactive'])->default('active');
            $table->integer('issuers_all')->default(0);
            $table->integer('version')->default(0);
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
