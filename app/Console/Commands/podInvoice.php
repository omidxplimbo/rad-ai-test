<?php

namespace App\Console\Commands;

use Carbon\Carbon;
use Fanap\Platform\Fanapium;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class podInvoice extends Command
{

    const LIMITED = 60;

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


        /*
            $selects = [
                "invoice_logs.invoice_id"
            ];

            $rows = DB::table('traverse_ocrs')
            ->select($selects)
            ->join('invoice_logs', 'invoice_logs.ocr_id', '=', 'traverse_ocrs.id')
            ->where('traverse_ocrs.status','reject')
            ->get();
            //dd(count($rows));
            $num = 0;
                if ($rows->isNotEmpty()) {
                    foreach ($rows as $row) {
                $num++;
                $attributes['invoice_id'] = $row->invoice_id;
                $res = Fanapium::_()->cancelInvoice($attributes);
                echo "\n num : $num ";
                if($res->hasError){
                    echo "errorCode : " . $res->errorCode . " invoiceId : " . $row->invoice_id . json_encode($res);
                }
                }
            }

            $tmpArray = file_get_contents("nspay.txt");
            $tmpArray = json_decode($tmpArray);
            $invoiceArray = [];
            foreach($tmpArray as $invoiceId => $v){
                $invoiceArray[] = $invoiceId;
            }

            foreach($invoiceArray as $v){
                $attributes['invoice_id'] = $v;
                $res = Fanapium::_()->cancelInvoice($attributes);
                if($res->hasError){
                    echo "\nerrorCode : " . $res->errorCode . " invoiceId : $v " . json_encode($res);
                }
            }

            /*
            $invoiceIdArray = [];
            $time = time();
            for($i=0;$i<1000;$i++){
                echo "\n $i \n";
                $filter['offset'] = $i * 50 ;
                $filter['size'] = 50 ;
                $rows = Fanapium::_()->getInvoiceList($filter);
                if(empty($rows->result)){
                    break;
                }
                foreach ($rows->result as $r => $row){
                    $invoiceIdArray[$row->id] = 1;
                }
            }
            $time = time() - $time;
            echo "\n $time \n";

            echo "\n " . json_encode($invoiceIdArray) . " \n";

            dd(count($invoiceIdArray));
            */


        $podInvoices = DB::table('invoice_logs')
            ->where('issuing', 0)
            ->orWhereNotNull('payed_error_description')
//			->WhereNotNull('payed_error_description')
            ->limit(self::LIMITED)
            ->get();

        if ($podInvoices->isNotEmpty()) {
            $log = "\n[" . date("Y/m/d H:i:s") . "] - ";
            $count = count($podInvoices);
            $startTime = microtime(true);
            $invoiceTime = 0;
            $payTime = 0;
            $invoiceCount = 0;
            $payCount = 0;
            foreach ($podInvoices as $podInvoice) {
//		dd(isset($podInvoice->invoice_id));
//		dd($podInvoice->invoice_id);
                $invoiceId = 0;
                $bill_number = 0;
                if (!isset($podInvoice->invoice_id)) {
                    $invoiceStartTime = microtime(true);
                    $invoice = Fanapium::_()->issueMultiInvoice(json_decode($podInvoice->share));
                    $invoiceTime += microtime(true) - $invoiceStartTime;
                    if ($invoice->hasError == false) {
                        $invoiceId = $invoice->result->customerInvoice->id;
                        $bill_number = $invoice->result->paymentBillNumber;
                    }
                    $invoiceCount++;
                } else {
                    $invoiceId = $podInvoice->invoice_id;
                    $bill_number = $podInvoice->bill_number;
                }
                if ($invoiceId) {
                    $payStartTime = microtime(true);
                    $payCredit = Fanapium::_()->payCredit([
                        'created_at' => Carbon::now(),
                        'updated_at' => Carbon::now(),
                        '_token_' => $podInvoice->api_token,
                        'invoiceId' => $invoiceId,
                        'wallet' => 'SEPANDAR_WALLET'
                    ]);
                    $payTime += microtime(true) - $payStartTime;
                    $payCount++;
                    if ($payCredit->hasError == true && $payCredit->errorCode != 24) {
                        $invoiceLog['payed_error_description'] = $payCredit->message;
                        $invoiceLog['payed'] = 0;
                    } else {
                        $invoiceLog['payed_error_description'] = null;
                        $invoiceLog['payed'] = 1;
                    }
                    $invoiceLog['invoice_id'] = $invoiceId;
                    $invoiceLog['bill_number'] = $bill_number;
                    $invoiceLog['issuing'] = 1;
                    DB::table('invoice_logs')->where('id', $podInvoice->id)->update($invoiceLog);
                } else {
                    var_dump($invoice);
                }
            }
            $time = microtime(true) - $startTime;
            echo $log . "count : $count invoiceCount : $invoiceCount invoiceTime : $invoiceTime payCount : $payCount payTime : $payTime time : $time s\n";
        }
    }
}
