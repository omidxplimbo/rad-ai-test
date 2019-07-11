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
            $table->string('license_letter');
            $table->integer('license_number');
            $table->string('voucher_hash')->unique();
            $table->float('sepandar_share',4,2);
            $table->float('gateway_share',4,2);
            $table->integer('no_limit')->default(0);
            $table->integer('traverse_count')->default(0);
            $table->enum('traverse_from_date',['no_limit','first_traverse','from_date'])->nullable();
            $table->enum('traverse_to_date',['no_limit','day_count','to_date'])->nullable();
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
