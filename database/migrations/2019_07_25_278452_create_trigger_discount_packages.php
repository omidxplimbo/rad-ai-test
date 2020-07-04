<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateTriggerDiscountPackages extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        $prefix = config('database.connections.oracle.prefix');
        \Illuminate\Support\Facades\DB::unprepared("create or replace trigger update_discount_packages
before update on ".$prefix."discount_packages
     for each row
        begin
         insert into ".$prefix."discount_packages_versions (id,package_name,vehicle_class,license_letter,license_number,
         voucher_hash,sepandar_share,gateway_share,unlimit,traverse_count,traverse_from_state,traverse_to_state,
         traverse_from_date,traverse_to_date,package_from_date,package_to_date,status
         )  
         
         values (:old.id,:old.package_name,:old.vehicle_class,:old.license_letter,:old.license_number,:old.voucher_hash,
         :old.sepandar_share,:old.gateway_share,:old.unlimit,:old.traverse_count,:old.traverse_from_state,:old.traverse_to_state,
         :old.traverse_from_date,:old.traverse_to_date,:old.package_from_date,:old.package_to_date,:old.status
         
         ) ;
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
        \Illuminate\Support\Facades\DB::unprepared("DROP trigger update_discount_packages");
    }
}
