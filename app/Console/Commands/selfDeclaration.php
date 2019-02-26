<?php

namespace App\Console\Commands;

use Cms\Packages\traverser\TraverserDelegationUse;
use Cms\Packages\traverse_ocr\TraverseOcr;
use Fanap\Platform\Fanapium;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class selfDeclaration extends Command
{

    const SELF_DECLARATION_DEADLINE_DAY = 10 ;
    const ORC_SELECT_TYPE = 'accept' ;

    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'traverser:selfDeclaration';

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

    /**
     * Execute the console command.
     *
     * @return mixed
     */
    public function handle()
    {
        $selects = [
            'self_declarations.traverse_time as self_traverse_time',
            'self_declarations.id as self_id',
            'self_declarations.provider_id',
            'gateways.product_id',
            'self_declarations.delegation_hash',
            'traverse_ocrs.id as ocr_id',
            'traverse_ocrs.license',
            'traverser_licenses.issuer_id',
            'traverse_ocrs.traverse_time as ocr_traverse_time',
            'toll_prices.price as gatewayPrice',
            'toll_prices.gateway_serial as gateway',
            'traverser_licenses.sso_id'
        ];
        $prefix = config('database.connections.oracle.prefix');
        $rows = DB::table('traverse_ocrs')
            ->select($selects)
            ->join('toll_prices', function ($join) {
                $join->on('toll_prices.gateway_serial', '=', 'traverse_ocrs.gateway_serial');
                $join->on('toll_prices.vehicle_class', '=', 'traverse_ocrs.vehicle_class');
            })
            ->join('traverser_licenses', 'traverse_ocrs.license', '=', 'traverser_licenses.license')
            ->join('gateways', 'traverse_ocrs.gateway_serial', '=', 'gateways.serial')
            ->leftJoin('self_declarations', function ($join) use($prefix) {
                $join->on('self_declarations.license', '=', 'traverse_ocrs.license');
                $join->on('self_declarations.gateway_serial', '=', 'traverse_ocrs.gateway_serial');
                $join->on('self_declarations.vehicle_class', '=', 'traverse_ocrs.vehicle_class');
                $join->on('traverse_ocrs.traverse_time', '<=', 'self_declarations.traverse_time');
                $join->on(DB::raw($prefix.'traverse_ocrs.traverse_time + '.self::SELF_DECLARATION_DEADLINE_DAY), '>=','self_declarations.traverse_time');
            })
            ->whereNotNull('self_declarations.traverse_time')
            ->whereNotNull('self_declarations.delegation_hash')
            ->where('traverse_ocrs.state',self::ORC_SELECT_TYPE)
            ->whereNull('self_declarations.ocr_id')
            ->where(function($q){
                $q->whereNull('traverse_ocrs.status');
                $q->orWhere('traverse_ocrs.status','gray');
            })
            ->orderBy('self_declarations.traverse_time','ASC')
            ->orderBy('traverse_ocrs.traverse_time','ASC')
            ->get();
        $ocrRecords = [] ;
        if ($rows->isNotEmpty()) {
            foreach ($rows as $row) {
                $ocrRecords[$row->ocr_id]['ocr_traverse_time'] = $row->ocr_traverse_time;
                $ocrRecords[$row->ocr_id]['ocr_id'] = $row->ocr_id;
                $ocrRecords[$row->ocr_id]['product_id'] = $row->product_id;
                $ocrRecords[$row->ocr_id]['provider_id'] = $row->provider_id;
                $ocrRecords[$row->ocr_id]['gatewayPrice'] = $row->gatewayPrice;
                $ocrRecords[$row->ocr_id]['delegation_hash'] = $row->delegation_hash;
                $ocrRecords[$row->ocr_id]['self_declarations'][$row->self_id] = (array) $row;
            }
        }
        if(!empty($ocrRecords)){
            foreach ($ocrRecords as $oc => $ocrRecord){
                $product = [
                    'productId' => $ocrRecord['product_id'],
                    'price' => $ocrRecord['gatewayPrice'],
                    'quantity' => 1,
                    'description' => 'description of item'
                ];
                $issueInvoice = [
                    'userId' => $ocrRecord['provider_id'] ,
                    'currencyCode' => 'IRR',
                    'addressId' => 0,
                    'preferredTaxRate' => 0 ,
                    'verificationNeeded' => 'false',
                    'preview' => 'false',
                    'mainInvoice' => [
                        'guildCode' => 'TOURISM_GUILD' ,
                        'invoiceItemVOs' => [$product],
                    ],
                    'subInvoices' => [
                        [
                            'businessId' => config('oauth.business_id'),
                            'guildCode' => 'TOURISM_GUILD',
                            'invoiceItemVOs' => [$product],
                        ]
                    ] ,
                    'customerInvoiceItemVOs' => [$product]
                ];

                $invoice = Fanapium::_()->issueMultiInvoice($issueInvoice);
                if( $invoice->hasError == false ){
                    $payCredit = Fanapium::_()->payCredit([
                        'invoiceId' => $invoice->result->id ,
                        'delegatorId' =>  $ocrRecord['provider_id'],
                        'delegationHash' =>  $ocrRecord['delegation_hash'] ,
                        'forceDelegation' => true
                    ]);
                    if( $payCredit->hasError == false){
                        foreach ($ocrRecord['self_declarations'] as $self){
                            try{
                                DB::table('self_declarations')->where('id',$self['self_id'])->update(['ocr_id' => $ocrRecord['ocr_id']]);
                            }catch (\Exception $e){

                            }
                        }
                        $this->ocrChangeStatus($ocrRecord['ocr_id'],'white');
                    }
                    if( $payCredit->hasError == true ){
                        Fanapium::_()->cancelInvoice(['invoice_id' => $invoice->result->id]);
                    }
                }
            }
        }
    }
}
