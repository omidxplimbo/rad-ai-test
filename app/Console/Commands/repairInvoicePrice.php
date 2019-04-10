<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class repairInvoicePrice extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'repair:invoice';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    /**
     * Create a new command instance.
     *
     * @return void
     */
    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Execute the console command.
     *
     * @return mixed
     */
    public function handle()
    {
        $invoiceLogs = DB::table('invoice_logs')
            ->select([
                'invoice_logs.*',
                'toll_prices.price'
            ])
            ->join('traverse_ocrs','traverse_ocrs.id','=','invoice_logs.ocr_id')
            ->join('toll_prices','traverse_ocrs.gateway_serial','=','toll_prices.gateway_serial')
            ->get();
        foreach ($invoiceLogs->toArray() as $il => $invoiceLog){
            $sharing = json_decode($invoiceLog->share);
            $sharing->customerInvoiceItemVOs[0]->price = $invoiceLog->price;
            $sharing->subInvoices[0]->invoiceItemVOs[0]->price = $invoiceLog->price;
            $invoiceLog->share = json_encode($sharing) ;
            $updateId = $invoiceLog->id ;
            unset($invoiceLog->id);
            DB::table('invoice_logs')->where('id',$updateId)->update((array)$invoiceLog);
        }
    }
}
