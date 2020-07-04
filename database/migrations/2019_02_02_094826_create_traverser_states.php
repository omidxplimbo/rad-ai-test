<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateTraverserStates extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('traverser_states', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('sso_id')->unique();
            $table->integer('issuer_id');
            $table->integer('issuer_user_id');
            $table->string('state');
            $table->integer('version')->default(1);
            $table->decimal('delegation')->nullable();
            $table->unique(['sso_id','issuer_id'])->nullable();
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
        Schema::dropIfExists('traverser_states');
    }
}
