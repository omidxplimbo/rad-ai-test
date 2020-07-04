<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateCreateTriggerTraverseOcr extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        $prefix = config('database.connections.oracle.prefix');
        \Illuminate\Support\Facades\DB::unprepared("create or replace trigger update_traverse_ocrs
before update on ".$prefix."traverse_ocrs
     for each row
        begin
         insert into ".$prefix."traverse_ocrs_versions (id,tag_serial,camera_serial_back,camera_serial_front,license,license_validate,traverse_time,orginal_traverse_time,gateway_serial,event_id,accuracy_front_license,version,accuracy_back_license,vehicle_class,accuracy_vehicle_class,tsp_serial,license_text_image,license_type_front,license_type_back,state,status,check_operate_sso_id,description,created_at,updated_at)  
         values (:old.id,:old.tag_serial,:old.camera_serial_back,:old.camera_serial_front,:old.license,:old.license_validate,:old.traverse_time,:old.orginal_traverse_time,:old.gateway_serial,:old.event_id,:old.accuracy_front_license,:old.version,:old.accuracy_back_license,:old.vehicle_class,:old.accuracy_vehicle_class,:old.tsp_serial,:old.license_text_image,:old.license_type_front,:old.license_type_back,:old.state,:old.status,:old.check_operate_sso_id,:old.description,:old.created_at,:old.updated_at) ;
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
        Schema::dropIfExists('create_trigger_traverse_ocr');
    }
}
