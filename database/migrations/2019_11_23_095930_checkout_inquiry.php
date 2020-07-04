<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CheckoutInquiry extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('checkout_inquiries', function (Blueprint $table) {
            $table->increments('id');
            $table->decimal('total_inquiry_price');
            $table->integer('business_id');
            $table->integer('check_amount')->default(0);
            $table->timestamp('from_date');
            $table->timestamp('to_date');
            $table->string('status')->default('pending');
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
        Schema::dropIfExists('checkout_inquiries');
    }
}
