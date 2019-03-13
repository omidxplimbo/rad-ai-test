<?php

namespace App\Console\Commands;

use App\BaseModel;
use Cms\Packages\gateway_share\GatewayShare;
use Cms\Packages\issuer\Issuer;
use Cms\Packages\pod_business\PodBusiness;
use Cms\Packages\traverse_ocr\TraverseOcr;
use Cms\Packages\traverser\TraverserDelegationUse;
use Fanap\Platform\Fanapium;
use Illuminate\Console\Command;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class noSelfDeclaration extends Command
{

    const ORC_SELECT_TYPE = 'accept' ;
    const SELF_DECLARATION_DEADLINE_BEFORE_DAY = 10 ;
    const SELF_DECLARATION_DEADLINE_AFTER_DAY = 3 ;
    const LIMITED = 100 ;

    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'traverser:noSelfDeclaration';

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



    function ocrChangeStatus($id,$status){
        return TraverseOcr::where('id',$id)->update(['status' => $status]);
    }


    function addUsedTraverse($data){
        TraverserDelegationUse::_()->insertRow($data);
        $this->ocrChangeStatus($data['id'],'white');
    }


    function blackGrayStatus($row){
        $checkPassedDate = Carbon::now()->timestamp ;
        $threeDayPassed = strtotime('+3 days',strtotime($row->traverse_time)) ;
        $message = [] ;
        $status = '' ;
        if(is_null($row->status)){
            $status = 'gray' ;
            $message = [
                'sso_id' => $row->sso_id ,
                'message' => 'Sepandar',
                'type' => 'sepandar'
            ];
        }elseif( $row->status == 'gray' ){
            if( $threeDayPassed <= $checkPassedDate ){
                $status = 'black' ;
                $message = [
                    'sso_id' => $row->sso_id ,
                    'message' => json_encode([
                        'license' => $row->license ,
                        'vehicle_class' => $row->vehicle_class ,
                        'event_id' => $row->event_id ,
                        'price' => $row->gateway_price ,
                        'traverse_time' => strtotime($row->traverse_time) ,
                        'gateway' =>  $row->gateway
                    ]),
                    'type' => 'police'
                ];
            }
        }

        if(!empty($status)){
            $this->ocrChangeStatus($row->id,$status);
            if( $row->state !== 'yellow'  && count($message) > 0 ){
                BaseModel::createSmsMessageQueues($message);
            }
        }
    }




    /**
     * Execute the console command.
     *
     * @return mixed
     */
    public function handle()
    {

        $gatewayShares = GatewayShare::_()->gatewayShares();
        $selects = [
            'traverse_ocrs.id',
            'traverse_ocrs.status',
            'traverse_ocrs.event_id',
            'toll_prices.product_id',
            'traverse_ocrs.license',
            'pod_businesses.api_token',
            'traverse_ocrs.id as ocr_id',
            'traverse_ocrs.vehicle_class',
            'traverser_states.issuer_id',
            'traverser_states.issuer_user_id',
            'traverse_ocrs.traverse_time',
            'toll_prices.price as gateway_price',
            'toll_prices.gateway_serial as gateway',
            'traverser_states.delegation',
            'traverser_states.state',
            'traverser_licenses.sso_id',
            DB::raw('du.used')
        ];
        $prefix = config('database.connections.oracle.prefix');
        $subQuery = DB::table('traverser_delegation_uses')->select('sso_id',DB::raw('SUM(price) as used'))->groupBy('sso_id');
        $rows = DB::table('traverse_ocrs')
            ->select($selects)
            ->join('toll_prices', function ($join) {
                $join->on('toll_prices.gateway_serial', '=', 'traverse_ocrs.gateway_serial');
                $join->on('toll_prices.vehicle_class', '=', 'traverse_ocrs.vehicle_class');
            })
            ->join('traverser_licenses', 'traverse_ocrs.license', '=', 'traverser_licenses.license')
            ->join('gateway_shares', 'gateway_shares.gateway_serial', '=', 'traverse_ocrs.gateway_serial')
            ->join('pod_businesses', function($join){
                $join->on('gateway_shares.business_id', '=', 'pod_businesses.business_id');
                $join->where('pod_businesses.type','sepandar');
            })
            ->leftJoin('self_declarations', function ($join) use($prefix) {
                $join->on('self_declarations.license', '=', 'traverse_ocrs.license');
                $join->on('self_declarations.gateway_serial', '=', 'traverse_ocrs.gateway_serial');
                $join->on('self_declarations.vehicle_class', '=', 'traverse_ocrs.vehicle_class');
                $join->on('self_declarations.traverse_time', '<=', DB::raw($prefix.'traverse_ocrs.traverse_time + '.self::SELF_DECLARATION_DEADLINE_AFTER_DAY));
                $join->on('self_declarations.traverse_time', '>=',DB::raw($prefix.'traverse_ocrs.traverse_time - '.self::SELF_DECLARATION_DEADLINE_BEFORE_DAY));
                $join->whereNull('self_declarations.ocr_id');
            })
            ->leftJoin('traverser_states', 'traverser_states.sso_id', '=', 'traverser_licenses.sso_id')
            ->leftJoin(DB::raw('(' . $subQuery->toSql(). ') du'),
                function($join) use ($subQuery) {
                    $join->on('traverser_states.sso_id','=',DB::raw('du.sso_id'));
                }
            )
            ->whereNull('self_declarations.traverse_time')
            ->where('traverse_ocrs.state',self::ORC_SELECT_TYPE)
            ->limit(self::LIMITED)
            ->where(function($q){
                $q->whereNull('traverse_ocrs.status');
                $q->orWhere('traverse_ocrs.status','gray');
            })
            ->get();



        if ($rows->isNotEmpty()) {
            $usedAmount = [] ;
            foreach ($rows as $row) {
                $totalPrice = 0 ;
                $invoiceShares = [] ;
                foreach ($gatewayShares[$row->gateway]['business'] as $share){
                    if( $share['type'] == 'price' ){
                        $invoiceShares[$share['business_id']]['amount'] = $share['amount'] ;
                        $invoiceShares[$share['business_id']]['type'] = $share['business_type'] ;
                        $totalPrice += $share['amount'];
                    }
                }
                $totalPercent = $row->gateway_price - $totalPrice ;
                foreach ($gatewayShares[$row->gateway]['business'] as $share){
                    if( $share['type'] == 'percent' ){
                        $invoiceShares[$share['business_id']]['amount'] = ( $totalPercent*$share['amount'] ) / 100 ;
                        $invoiceShares[$share['business_id']]['type'] = $share['business_type'] ;
                    }
                }
                $issueInvoice = [
                    'userId' => (int) $row->issuer_user_id ,
                    'currencyCode' => 'IRR',
                    'addressId' => '0',
                    'preferredTaxRate' => '0' ,
                    'verificationNeeded' => 'false',
                    'preview' => 'false',
                    'customerInvoiceItemVOs' => [
                        [
                            'productId' => $row->product_id,
                            'price' => (int) $row->gateway_price,
                            'quantity' => '1',
                            'description' =>  'ocrId:' . $row->ocr_id
                        ]
                    ]
                ];
                foreach ($invoiceShares as $is => $invoiceShare){
                    if($invoiceShare['type'] == 'sepandar'){
                        $issueInvoice['mainInvoice'] = [
                            'guildCode' => 'TRANSPORTATION_GUILD' ,
                            'invoiceItemVOs' => [
                                [
                                    'productId' => $row->product_id,
                                    'price' => $invoiceShare['amount'],
                                    'quantity' => '1',
                                    'description' => 'ocrId:' . $row->ocr_id
                                ]
                            ],
                        ];
                    }else{
                        $issueInvoice['subInvoices'][] = [
                            'businessId' => $is,
                            'guildCode' => 'TRANSPORTATION_GUILD',
                            'invoiceItemVOs' => [
                                [
                                    'productId' => $row->product_id,
                                    'price' => $invoiceShare['amount'],
                                    'quantity' => '1',
                                    'description' => 'ocrId:' . $row->ocr_id
                                ]
                            ],
                        ];
                    }
                }

                $issuerToken = PodBusiness::_()->where(['user_id' => $row->issuer_user_id])->first();
                switch ($row->state) {
                    case 'green' :
                        $invoice = Fanapium::_()->issueMultiInvoice($issueInvoice);
                        if($invoice->hasError == false){
                            $this->ocrChangeStatus($row->id,'white');
                            $invoiceLog['bill_number'] = $invoice->result->paymentBillNumber;
                            $invoiceLog['price'] = $row->gateway_price;
                            $invoiceLog['ocr_id'] = $row->ocr_id;
                            $invoiceLog['created_at'] = Carbon::now();
                            $invoiceLog['updated_at'] = Carbon::now();
                            $invoiceLog['share'] = json_encode($invoiceShares);
                            $invoiceLog['invoice_id'] = $invoice->result->customerInvoice->id  ;
                            $invoiceLog['payed'] = $invoice->result->payed  ;
                            $payCredit = Fanapium::_()->payCredit([
                                'created_at' => Carbon::now(),
                                'updated_at' => Carbon::now(),
                                '_token_' => $issuerToken->api_token,
                                'invoiceId' => $invoice->result->customerInvoice->id ,
                                'wallet' => 'SEPANDAR_WALLET'
                            ]);
                            if( $payCredit->hasError == true ){
                                $invoiceLog['payed_error_description'] = $payCredit->message;
                            }
                            try{
                                DB::table('invoice_logs')->insert($invoiceLog);
                            }catch (\Exception $e){

                            }
                        }
                        break;
                    case 'red' :
                        $this->blackGrayStatus($row);
                        break;
                    case 'yellow' :
                        if(!isset($usedAmount[$row->sso_id])){
                            @$usedAmount[$row->sso_id] = $row->used ;
                        }
                        if( $row->delegation < ($row->gateway_price + (int) $usedAmount[$row->sso_id] ) ){
                            $this->blackGrayStatus($row);
                        }else{
                            $invoice = Fanapium::_()->issueMultiInvoice($issueInvoice);
                            if( $invoice->hasError == false ){
                                $this->ocrChangeStatus($row->id,'white');
                                $this->addUsedTraverse([
                                    'id' => $row->id ,
                                    'sso_id' => $row->sso_id,
                                    'issuer_id' => $row->issuer_id,
                                    'traverse_time' => $row->traverse_time,
                                    'price' => $row->gateway_price,
                                    'gateway_serial' => $row->gateway,
                                ]);
                                $invoiceLog['bill_number'] = $invoice->result->paymentBillNumber;
                                $invoiceLog['price'] = $row->gateway_price;
                                $invoiceLog['ocr_id'] = $row->ocr_id;
                                $invoiceLog['created_at'] = Carbon::now();
                                $invoiceLog['updated_at'] = Carbon::now();
                                $invoiceLog['share'] = json_encode($invoiceShares);
                                $invoiceLog['invoice_id'] = $invoice->result->customerInvoice->id  ;
                                $invoiceLog['payed'] = $invoice->result->payed  ;
                                $payCredit = Fanapium::_()->payCredit([
                                    'created_at' => Carbon::now(),
                                    'updated_at' => Carbon::now(),
                                    '_token_' => $issuerToken->api_token,
                                    'invoiceId' => $invoice->result->customerInvoice->id ,
                                    'wallet' => 'SEPANDAR_WALLET'
                                ]);
                                if( $payCredit->hasError == true ){
                                    $invoiceLog['payed_error_description'] = $payCredit->message;
                                }
                                try{
                                    DB::table('invoice_logs')->insert($invoiceLog);
                                }catch (\Exception $e){

                                }

                            }
                            @$usedAmount[$row->sso_id] += $row->gateway_price;
                        }
                        break;
                    default :
                        $this->blackGrayStatus($row);
                }
            }
        }
    }
}
