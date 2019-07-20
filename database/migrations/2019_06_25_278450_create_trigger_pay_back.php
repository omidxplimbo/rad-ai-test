<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateTriggerPayBack extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        $prefix = config('database.connections.oracle.prefix');
        \Illuminate\Support\Facades\DB::unprepared("create or replace trigger update_pay_back
before update on ".$prefix."pay_back
     for each row
        begin
         insert into ".$prefix."pay_back_versions (id,license,amount,version,created_at,updated_at)  
         values (:old.id,:old.license,:old.amount,:old.version,:old.created_at,:old.updated_at) ;
         :new.version := :old.version + 1;
         :new.updated_at := SYSTIMESTAMP;
    end;");
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        \Illuminate\Support\Facades\DB::unprepared("DROP trigger update_pay_back");
    }
}
