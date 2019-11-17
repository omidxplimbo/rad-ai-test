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
        $multiServicesSameTX = [];
        $podInvoices = DB::table('invoice_logs')->get();
        if($podInvoices->isNotEmpty()){
            foreach($podInvoices as $p => $podInvoice){
                Fanapium::_()->addDealer(['dealerBizId' => $podInvoice->business_id]);
                Fanapium::_()->addDealerProductPermission(['productId' => $podInvoice->product_id, 'dealerBizId' => $podInvoice->business_id]);
                $multiServicesSameTX[$podInvoice->ocr_id][$p] = json_decode($podInvoice->share);
            }
        }
        if(!empty($multiServicesSameTX)){
            foreach($multiServicesSameTX as $issueInvoice){
                $ott = Fanapium::_()->getOtt();
                $curl = curl_init();
                curl_setopt_array($curl, array(
                    CURLOPT_URL => "https://sandbox.pod.land/srv/basic-platform/nzh/multiServicesSameTX",
                    CURLOPT_POSTFIELDS => 'data='. json_encode($issueInvoice),
                    CURLOPT_HTTPHEADER => [
                        "_ott_:".$ott->ott,
                        "_token_: 980b80a08f8241029055fd2260f1ad7c",
                        "_token_issuer_: 1"
                    ]
                ));
                $response = curl_exec($curl);
                dd($response);
            }
        }

    }
}
