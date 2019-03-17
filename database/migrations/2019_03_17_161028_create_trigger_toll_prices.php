<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateTriggerTollPrices extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        $prefix = config('database.connections.oracle.prefix');
        \Illuminate\Support\Facades\DB::unprepared("create or replace trigger update_toll_prices
after update on ".$prefix."toll_prices
     for each row
        begin
         insert into ".$prefix."toll_price_versions (id,price,gateway_serial,vehicle_class,version,product_id)  
         values (:new.id,:new.price,:new.gateway_serial,:new.vehicle_class,:new.version,:new.product_id) ;
    end;");
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        \Illuminate\Support\Facades\DB::unprepared("DROP trigger update_toll_prices");
    }
}
