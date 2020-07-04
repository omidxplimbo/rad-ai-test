<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateTriggerInvoiceLogs extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        $prefix = config('database.connections.oracle.prefix');
        \Illuminate\Support\Facades\DB::unprepared("create or replace trigger update_invoice_logs
before update on ".$prefix."invoice_logs
     for each row
        begin
         insert into ".$prefix."invoice_logs_versions (id,invoice_id,ocr_id,user_id,bill_number,
         payed,price,price_discount,payed_error_description,share,issuing,api_token,deleted
         )  
         
         values (:old.id,:old.invoice_id,:old.ocr_id,:old.user_id,:old.bill_number,:old.payed,
         :old.price,:old.price_discount,:old.payed_error_description,:old.share,:old.issuing,:old.api_token ,:old.deleted        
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
        \Illuminate\Support\Facades\DB::unprepared("DROP trigger update_invoice_logs");
    }
}
