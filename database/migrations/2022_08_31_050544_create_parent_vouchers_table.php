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
            $table->string('hash');
            $table->string('voucher_hash');
            $table->string('name');
            $table->integer('amount')->nullable();
            $table->integer('allowed_times')->nullable();
            $table->bigInteger('business_id');
            $table->enum('voucher_type',["percent","amount"]);
            $table->enum('type',[4,8,16])->nullable();
            $table->boolean('used')->default(false);
            $table->boolean('active')->default(true);
            $table->boolean('use_count_limit')->nullable();
            $table->string('guild_code')->nullable();
            $table->string('product_id')->nullable();
            $table->string('limited_consumer_id')->nullable();
            $table->string('currency_code')->nullable();
            $table->string('per_user_usage_limit_count')->nullable();
            $table->string('att_template_code')->nullable();
            $table->string('att_code')->nullable();
            $table->string('att_value')->nullable();
            $table->integer('count')->nullable();
            $table->integer('min_invoice_item_count')->nullable();
            $table->integer('min_invoice_amount')->nullable();
            $table->integer('discount_percentage')->nullable();
            $table->timestamp('expire_date')->nullable();
            $table->timestamp('effective_dates')->nullable();
            $table->string('description')->nullable();
            $table->string('creator_sso_id');
            $table->string('creator_username');
            $table->string('updater_sso_id')->nullable();
            $table->string('updater_username')->nullable();
            $table->json('voucher_info')->nullable();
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
