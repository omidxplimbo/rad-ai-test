<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateGatewayShareVersions extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('gateway_share_versions', function (Blueprint $table) {
            $table->integer('id');
            $table->integer('business_id');
            $table->enum('type',['percent','price']);
            $table->integer('amount');
            $table->integer('gateway_serial');
            $table->integer('freeway_amount');
            $table->integer('version')->default(1);
            $table->integer('author_id');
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
        Schema::dropIfExists('gateway_share_versions');
    }
}
