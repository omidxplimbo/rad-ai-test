<?php

namespace App\Console\Commands;

use Carbon\Carbon;
use Fanap\Platform\Fanapium;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class podInvoice extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'podInvoice:start';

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
        $podInvoices = DB::table('invoice_logs')->where('issuing',0)->get();
        if($podInvoices->isNotEmpty()){
            foreach ($podInvoices as $podInvoice){
                $podInvoice->share = json_decode($podInvoice->share) ;
                $invoice = Fanapium::_()->issueMultiInvoice(json_decode($podInvoice->share));
                if( $invoice->hasError == false ){
                    $payCredit = Fanapium::_()->payCredit([
                        'created_at' => Carbon::now(),
                        'updated_at' => Carbon::now(),
                        '_token_' => $podInvoice->api_token,
                        'invoiceId' => $invoice->result->customerInvoice->id ,
                        'wallet' => 'SEPANDAR_WALLET'
                    ]);
                    if( $payCredit->hasError == true ){
                        $invoiceLog['payed_error_description'] = $payCredit->message;
                    }
                    $invoiceLog['invoice_id'] = $invoice->result->customerInvoice->id  ;
                    $invoiceLog['payed'] = $invoice->result->payed  ;
                    $invoiceLog['bill_number'] = $invoice->result->paymentBillNumber;
                    $invoiceLog['issuing'] = 1  ;
                    DB::table('invoice_logs')->where('id',$podInvoice->id)->update($invoiceLog);
                }
            }
        }
    }
}
