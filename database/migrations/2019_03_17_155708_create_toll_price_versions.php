<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateTollPriceVersions extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('toll_price_versions', function (Blueprint $table) {
            $table->integer('id');
            $table->decimal('price');
            $table->integer('gateway_serial');
            $table->integer('vehicle_class');
            $table->integer('weight')->nullable()->default(0);
            $table->integer('version')->default(0);
            $table->integer('product_id');
            $table->integer('freeway_amount')->default(0);
            $table->timestamp('start_date');
            $table->timestamps();
            $table->unique(['id','version']);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('toll_price_versions');
    }
}
