<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateTriggerTspConfig extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        $prefix = config('database.connections.oracle.prefix');
        \Illuminate\Support\Facades\DB::unprepared("create or replace trigger update_tsp_config 
after update on ".$prefix."tsp_configs 
     for each row
        begin
         insert into ".$prefix."tsp_config_versions (id,camera_serial,tsp_serial,gateway_serial,accuracy_license,version,author_id,created_at,updated_at)  
         values (:old.id,:old.camera_serial,:old.tsp_serial,:old.gateway_serial,:old.accuracy_license,:old.version,:old.author_id,:old.created_at,:old.updated_at) ;
    end;");
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        \Illuminate\Support\Facades\DB::unprepared("DROP trigger update_tsp_config");
    }
}
