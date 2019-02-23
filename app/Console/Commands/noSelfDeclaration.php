<?php

namespace App\Console\Commands;

use App\BaseModel;
use Cms\Packages\issuer\Issuer;
use Cms\Packages\issuer\TraverserDelegationUse;
use Cms\Packages\traverse_ocr\TraverseOcr;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class noSelfDeclaration extends Command
{

    const ORC_SELECT_TYPE = 'accept' ;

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


    /**
     * Execute the console command.
     *
     * @return mixed
     */
    public function handle()
    {
        $selects = [
            'traverse_ocrs.id',
            'traverse_ocrs.license',
            'traverser_licenses.issuer_id',
            'traverse_ocrs.traverse_time',
            'toll_prices.price as gatewayPrice',
            'toll_prices.gateway_serial as gateway',
            'traverser_states.delegation',
            'traverser_states.state',
            'traverser_licenses.sso_id',
            DB::raw('du.used')
        ];
        $subQuery = DB::table('traverser_delegation_uses')->select('sso_id',DB::raw('SUM(price) as used'))->groupBy('sso_id');
        $rows = DB::table('traverse_ocrs')
            ->select($selects)
            ->join('toll_prices', function ($join) {
                $join->on('toll_prices.gateway_serial', '=', 'traverse_ocrs.gateway_serial');
                $join->on('toll_prices.vehicle_class', '=', 'traverse_ocrs.vehicle_class');
            })
            ->join('traverser_licenses', 'traverse_ocrs.license', '=', 'traverser_licenses.license')
            ->leftJoin('self_declarations', function ($join) {
                $join->on('self_declarations.license', '=', 'traverse_ocrs.license');
                $join->on('self_declarations.traverse_time', '=', 'traverse_ocrs.traverse_time');
            })
            ->leftJoin('traverser_states', 'traverser_states.sso_id', '=', 'traverser_licenses.sso_id')
            ->leftJoin(DB::raw('(' . $subQuery->toSql(). ') du'),
                function($join) use ($subQuery) {
                    $join->on('traverser_states.sso_id','=',DB::raw('du.sso_id'));
                }
            )
            ->whereNull('self_declarations.traverse_time')
            ->whereNull('traverse_ocrs.status')
            ->where('traverse_ocrs.state',self::ORC_SELECT_TYPE)
            ->get();


        if ($rows->isNotEmpty()) {
            foreach ($rows as $row) {
                if(!empty($row->state)){
                    switch ($row->state) {
                        case 'green' :
                                // invoice
                            $this->ocrChangeStatus($row->id,'white');
                            break;
                        case 'red' :
                            $this->ocrChangeStatus($row->id,'gray');
                            BaseModel::createSmsMessageQueues([
                                'sso_id' => $row->sso_id ,
                                'message' => 'Sepandar',
                                'type' => 'sepandar'
                            ]);
                            break;
                        case 'yellow' :
                            if( $row->delegation < ($row->gatewayprice + (int) $row->used ) ){
                                $this->ocrChangeStatus($row->id,'gray');
                            }else{
                                // invoice
                                $this->addUsedTraverse([
                                    'id' => $row->id ,
                                    'sso_id' => $row->sso_id,
                                    'issuer_id' => $row->issuer_id,
                                    'traverse_time' => strtotime(date('Y-m-d',$row->traverse_time)),
                                    'price' => $row->gatewayprice,
                                    'gateway_serial' => $row->gateway,
                                ]);
                            }
                            break;
                        default :
                            $this->ocrChangeStatus($row->id,'gray');
                            BaseModel::createSmsMessageQueues([
                                'license' => $row->license ,
                                'message' => 'Police',
                                'type' => 'police'
                            ]);
                    }
                }
            }
        }
    }
}
