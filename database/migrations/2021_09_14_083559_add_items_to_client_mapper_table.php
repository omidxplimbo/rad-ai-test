<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;


class AddItemsToClientMapperTable extends Migration
{

    public function up()
    {
        Schema::table('client_mapper', function (Blueprint $table) {
            $table->string('creator_username')->nullable();
            $table->string('sso_id')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        //
    }

}
