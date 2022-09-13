<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateParentVouchersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('parent_vouchers', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('voucher_hash');
            $table->string('hash');
            $table->string('name');
            $table->string('amount');
            $table->bigInteger('business_id')->unsigned();
            $table->foreign('business_id')->references('id')->on('businesses');
            $table->enum('voucher_type',["percent","amount"]);
            $table->boolean('used')->default(false);
            $table->integer('allowed_times')->nullable();
            $table->integer('creator_sso_id');
            $table->timestamp('create_date');
            $table->integer('updater_sso_id')->nullable();
            $table->timestamp('update_date')->nullable();
            $table->json('voucher_info')->nullable();
            $table->unique(array('business_id', 'amount'));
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
        Schema::dropIfExists('parent_vouchers');
    }
}
