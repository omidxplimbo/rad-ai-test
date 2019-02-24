<?php

namespace App\Console\Commands;

use App\BaseModel;
use Cms\Packages\issuer\TraverserDelegationUse;
use Cms\Packages\traverse_ocr\TraverseOcr;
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
            ->leftJoin('self_declarations', function ($join) use($prefix) {
                $join->on('self_declarations.license', '=', 'traverse_ocrs.license');
                $join->on('self_declarations.gateway_serial', '=', 'traverse_ocrs.gateway_serial');
                $join->on('self_declarations.vehicle_class', '=', 'traverse_ocrs.vehicle_class');
                $join->on('traverse_ocrs.traverse_time', '<=', 'self_declarations.traverse_time');
                $join->on(DB::raw($prefix.'traverse_ocrs.traverse_time + '.self::SELF_DECLARATION_DEADLINE_DAY), '>=','self_declarations.traverse_time');
            })
            ->whereNotNull('self_declarations.traverse_time')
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
                $ocrRecords[$row->ocr_id]['self_declarations'][$row->self_id] = (array) $row;
            }
        }
        if(!empty($ocrRecords)){
            foreach ($ocrRecords as $ocrRecord){
                // invoice
                foreach ($ocrRecord['self_declarations'] as $self){
                    try{
                        DB::table('self_declarations')->where('id',$self['self_id'])->update(['ocr_id' => $ocrRecord['ocr_id']]);
                    }catch (\Exception $e){

                    }
                }
//                $this->addUsedTraverse([
//                    'id' => $ocrRecord['ocr_id'] ,
//                    'sso_id' => $row->sso_id,
//                    'issuer_id' => $row->issuer_id,
//                    'traverse_time' => strtotime(date('Y-m-d',$row->traverse_time)),
//                    'price' => $row->gatewayprice,
//                    'gateway_serial' => $row->gateway,
//                ]);
            }
        }

    }
}
