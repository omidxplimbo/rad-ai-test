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
         insert into ".$prefix."toll_price_versions (id,price,gateway_serial,vehicle_class,weight,version,product_id,freeway_amount,start_date,created_at,updated_at)  
         values (:old.id,:old.price,:old.gateway_serial,:old.vehicle_class,:old.version,:old.weight,:old.product_id,freeway_amount,:old.start_date,:old.created_at,:old.updated_at) ;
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
