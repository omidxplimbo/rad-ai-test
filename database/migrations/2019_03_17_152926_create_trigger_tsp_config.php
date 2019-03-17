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
         insert into ".$prefix."tsp_config_versions (id,camera_serial,tsp_serial,gateway_serial,accuracy_license,version,author_id)  
         values (:new.id,:new.camera_serial,:new.tsp_serial,:new.gateway_serial,:new.accuracy_license,:new.version,:new.author_id) ;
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
