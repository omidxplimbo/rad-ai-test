<?php

namespace App\Console\Commands;

use App\BaseModel;
use Cms\Packages\gateway_share\GatewayShare;
use Cms\Packages\issuer\Issuer;
use Cms\Packages\pod_business\PodBusiness;
use Cms\Packages\traverse_ocr\TraverseOcr;
use Cms\Packages\traverser\TraverserDelegationUse;
use Cms\Packages\gateway\Gateway;
use Fanap\Platform\Fanapium;
use Illuminate\Console\Command;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class noSelfDeclaration extends Command
{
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

    /**
     * Execute the console command.
     *
     * @return mixed
     */
    public function handle()
    {
        $time = time();
        $log = "\n[" . date("Y/m/d H:i:s") . "] - ";
        $selects = [
            'traverse_ocrs.id',
            'traverse_ocrs.status',
            'traverse_ocrs.event_id',
            'traverse_ocrs.license',
            'pod_businesses.api_token',
            'traverse_ocrs.id as ocr_id',
            'traverse_ocrs.vehicle_class',
            'traverse_ocrs.traverse_time as ocr_traverse_time',
            'traverse_ocrs.orginal_traverse_time as ocr_orginal_traverse_time',
            DB::raw('p.product_id'),
            DB::raw('p.price as gateway_price'),
            DB::raw('p.gateway_serial as gateway'),
            DB::raw('l.delegation'),
            DB::raw('l.state'),
            DB::raw('l.issuer_id'),
            DB::raw('l.issuer_user_id'),
            'traverser_licenses.sso_id',
            'traverse_ocrs.version',
            DB::raw('du.used'),
            DB::raw('l.tl as index_issuer'),
        ];

        $prefix = config('database.connections.oracle.prefix');
        $traverserDelegationUses = DB::table('traverser_delegation_uses')->select('sso_id','issuer_id', DB::raw('SUM(price) as used'))->groupBy(['sso_id','issuer_id']);
        $tollPrices = "select GATEWAY_SERIAL, VEHICLE_CLASS, START_DATE,PRICE,PRODUCT_ID, row_number() over (partition by GATEWAY_SERIAL,VEHICLE_CLASS order by START_DATE desc ) as rn
                       from {$prefix}TOLL_PRICES aa where TO_CHAR(start_date , 'YYYYMMDD') <= TO_CHAR(SYSDATE, 'YYYYMMDD')";

        $traverserStates = "select sso_id,issuer_id, issuer_user_id, delegation,state,updated_at, row_number() over (partition by sso_id  order by   case 
                             when state = 'green' then 1 when state = 'yellow' then 2 when state = 'red' then 3 else 4 end,updated_at asc) as tl  from {$prefix}traverser_states ";

        $rows = DB::table('traverse_ocrs')
            ->select($selects)
            ->join(DB::raw("({$tollPrices}) p"),
                function ($join) {
                    $join->on('traverse_ocrs.gateway_serial', '=', DB::raw('p.gateway_serial'));
                    $join->on('traverse_ocrs.vehicle_class', '=', DB::raw('p.vehicle_class'));
                }
            )
            ->join('traverser_licenses', 'traverse_ocrs.license', '=', 'traverser_licenses.license')
            ->join('gateway_shares', function ($join) {
                $join->on('gateway_shares.gateway_serial', '=', 'traverse_ocrs.gateway_serial');
                $join->on('gateway_shares.vehicle_class', '=', 'traverse_ocrs.vehicle_class');
            })
            ->join('pod_businesses', function ($join) {
                $join->on('gateway_shares.business_id', '=', 'pod_businesses.business_id');
                $join->where('pod_businesses.type', 'sepandar');
            })
            ->leftJoin('self_declarations', function ($join) use ($prefix) {
                $join->on('self_declarations.license', '=', 'traverse_ocrs.license');
                $join->on('self_declarations.gateway_serial', '=', 'traverse_ocrs.gateway_serial');
                $join->on('self_declarations.vehicle_class', '=', 'traverse_ocrs.vehicle_class');
                /*
                *deadline self declaration =>  10 days before traverse until 2 days later
                */
                $join->on('self_declarations.traverse_time', '<=', DB::raw($prefix . 'traverse_ocrs.traverse_time + ' . master::SELF_DECLARATION_DEADLINE_AFTER_DAY));
                $join->on('self_declarations.traverse_time', '>=', DB::raw($prefix . 'traverse_ocrs.traverse_time - ' . master::SELF_DECLARATION_DEADLINE_BEFORE_DAY));
                $join->whereNull('self_declarations.ocr_id');
            })
            ->leftJoin('pay_back', 'pay_back.license', '=', 'traverse_ocrs.license')
            ->leftJoin(DB::raw("({$traverserStates}) l"),
                function ($join) {
                    $join->on('traverser_licenses.sso_id', '=', DB::raw('l.sso_id'));
                }
            )
            ->leftJoin(DB::raw('(' . $traverserDelegationUses->toSql() . ') du'),
                function ($join) {
                    $join->on(DB::raw('l.sso_id'), '=', DB::raw('du.sso_id'));
                    $join->on(DB::raw('l.issuer_id'), '=', DB::raw('du.issuer_id'));
                }
            )
            ->whereNull('self_declarations.traverse_time')
            ->where('traverse_ocrs.state', master::OCR_SELECT_TYPE)
            ->where(DB::raw('p.rn'), 1)
            ->limit(master::LIMITED)
            ->where(function ($q) {
                $q->whereNull('traverse_ocrs.status');
                $q->orWhereIn('traverse_ocrs.status', ['gray', 'purple', 'pink', 'brown']);
            })
            ->orderBy('traverse_ocrs.status', 'DESC')
            ->orderBy('traverse_ocrs.traverse_time', 'ASC')
            ->get();
        if ($rows->isNotEmpty()) {
            $usedAmount = [];
            $ocrs = [];
//           $ocrs3 = [];
//            $rows=  $rows->sortBy('index_issuer');
//            foreach ($rows as $row) {
//                $f = false;
//                if (in_array($row->id, $ocrs)) {
//                    continue;
//                }
//                if ($row->state == 'green') {
//                    foreach ($rows as $rowGreen) {
//                        if ($row->id == $rowGreen->id) {
//                            if ($rowGreen->index_issuer == 1) {
//                                $row->issuer_user_id = $rowGreen->issuer_user_id;
//                                $row->issuer_id = $rowGreen->issuer_id;
//                                $row->delegation = $rowGreen->delegation;
//                                $row->state = $rowGreen->state;
//                                $row->used = $rowGreen->used;
//                                $f = true;
//                                break;
//                            }
//                        }
//                    }
//                }
//                if ($f == false) {
//                    if ($row->state == 'yellow') {
//                        foreach ($rows as $rowYellow) {
//                            if ($rowYellow->id == $row->id) {
//                                if ($rowYellow->state == 'yellow' and ($rowYellow->delegation >= ($rowYellow->gateway_price + $rowYellow->used))) {
//                                    $row->issuer_user_id = $rowYellow->issuer_user_id;
//                                    $row->issuer_id = $rowYellow->issuer_id;
//                                    $row->delegation = $rowYellow->delegation;
//                                    $row->state = $rowYellow->state;
//                                    $row->used = $rowYellow->used;
//                                    $f = true;
//                                    break;
//                                }
//                            }
//                        }
//                    }
//                }
//                if ($f == false) {
//                    if ($row->state == 'red') {
//                        foreach ($rows as $rowRed) {
//                            if ($row->id == $rowRed->id) {
//                                if ($rowRed->index_issuer == 1) {
//                                    $row->issuer_user_id = $rowRed->issuer_user_id;
//                                    $row->issuer_id = $rowRed->issuer_id;
//                                    $row->delegation = $rowRed->delegation;
//                                    $row->state = $rowRed->state;
//                                    $row->used = $rowRed->used;
//                                    //   $f = true;
//                                    break;
//                                }
//                            }
//                        }
//                    }
//                }
//
//                $ocrs[] = $row->id;
//                $ocrs3[] = $row;
//            }
//            dd($ocrs3);
            $rows=  $rows->sortBy('index_issuer');
            foreach ($rows as $row) {
                $f = false;
                if (in_array($row->id, $ocrs)) {
                    continue;
                }
                if ($row->state == 'green') {
                    foreach ($rows as $rowGreen) {
                        if ($row->id == $rowGreen->id) {
                            if ($rowGreen->index_issuer == 1) {
                                $row->issuer_user_id = $rowGreen->issuer_user_id;
                                $row->issuer_id = $rowGreen->issuer_id;
                                $row->delegation = $rowGreen->delegation;
                                $row->state = $rowGreen->state;
                                $row->used = $rowGreen->used;
                                $f = true;
                                break;
                            }
                        }
                    }
                }
                if ($f == false) {
                    if ($row->state == 'yellow') {
                        foreach ($rows as $rowYellow) {
                            if ($rowYellow->id == $row->id) {
                                if ($rowYellow->state == 'yellow' and ($rowYellow->delegation >= ($rowYellow->gateway_price + $rowYellow->used))) {
                                    $row->issuer_user_id = $rowYellow->issuer_user_id;
                                    $row->issuer_id = $rowYellow->issuer_id;
                                    $row->delegation = $rowYellow->delegation;
                                    $row->state = $rowYellow->state;
                                    $row->used = $rowYellow->used;
                                    $f = true;
                                    break;
                                }
                            }
                        }
                    }
                }
                if ($f == false) {
                    if ($row->state == 'red') {
                        foreach ($rows as $rowRed) {
                            if ($row->id == $rowRed->id) {
                                if ($rowRed->index_issuer == 1) {
                                    $row->issuer_user_id = $rowRed->issuer_user_id;
                                    $row->issuer_id = $rowRed->issuer_id;
                                    $row->delegation = $rowRed->delegation;
                                    $row->state = $rowRed->state;
                                    $row->used = $rowRed->used;
                                    //   $f = true;
                                    break;
                                }
                            }
                        }
                    }
                }
                $ocrs[] = $row->id;
                $discounts = master::_()->listAvailableDiscountPackages($row);
                $row->discounts = $discounts;
                $calculateDiscount = master::_()->calculateDiscount((array)$row);
                $invoiceLog = master::_()->issueInvoice((array)$row);

                $invoiceLogs = DB::table('invoice_logs')->where('ocr_id', $row->id)->first();
                if (empty($invoiceLogs)) {
                    DB::table('invoice_logs')->insert($invoiceLog);
                } else {
                        DB::table('invoice_logs')->where('ocr_id', $row->id)->update([
                            'user_id' => $invoiceLog['user_id'],
                            'api_token' => $invoiceLog['api_token'],
                            'share' => $invoiceLog['share']
                        ]);
                }
                if (count($calculateDiscount)) {
                    $traverserDelegationUse = DB::table('discount_package_uses')->where('ocr_id', $row->id)->first();
                    if (empty($traverserDelegationUse)) {
                        master::_()->usesDiscountPackages($calculateDiscount['usesPackages']);
                    }
                }
                switch ($row->state) {
                    case 'green' :
                        master::_()->ocrChangeStatus($row->id, 'white');
                        break;
                    case 'red' :
                        master::_()->blackGrayStatus($row);
                        break;
                    case 'yellow' :
                        if (!isset($usedAmount[$row->sso_id])) {
                            @$usedAmount[$row->sso_id] = $row->used;
                        }

                        if ($row->delegation < ($row->gateway_price + (int)$usedAmount[$row->sso_id])) {
                            master::_()->blackGrayStatus($row);
                        } else {
                            master::_()->ocrChangeStatus($row->id, 'white');
                            $haveTollExemption = master::_()->haveTollExemption($row->license);
                            TraverserDelegationUse::_()->insertRow([
                                'ocr_id' => $row->id,
                                'sso_id' => $row->sso_id,
                                'issuer_id' => $row->issuer_id,
                                'traverse_time' => $row->ocr_traverse_time,
                                'price' => $haveTollExemption == true ? 0 : $invoiceLog['price'] - $invoiceLog['price_discount'],
                                'gateway_serial' => $row->gateway,
                            ]);
                            @$usedAmount[$row->sso_id] += $row->gateway_price;
                        }
                        break;
                    default :
                        master::_()->blackGrayStatus($row);
                }
            }

        }
        echo $log . count($rows) . " time : " . (time() - $time) . " s";
    }
}

