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

    const OCR_SELECT_TYPE = 'accept';
    const SELF_DECLARATION_DEADLINE_BEFORE_DAY = 10;
    const SELF_DECLARATION_DEADLINE_AFTER_DAY = 2;
    const SELF_DECLARATION_DEADLINE_SECOND = 10;
    const SELF_DECLARATION_DEADLINE_THIRD = 12;
    const SELF_DECLARATION_DEADLINE_FOURTH = 15;
    const LIMITED = 20000;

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


    function ocrChangeStatus($id, $status)
    {
        return TraverseOcr::where('id', $id)->update(['status' => $status]);
    }


    function addUsedTraverse($data)
    {
        TraverserDelegationUse::_()->insertRow($data);
        $this->ocrChangeStatus($data['id'], 'white');
    }


    /**
     * @param $row
     */
    function blackGrayStatus($row)
    {
        $ocrVersion = DB::table('traverse_ocr_versions')
            ->select('id', 'traverse_time')
            ->where('id', $row->id)
            ->where('version', 1)
            ->first();

        $traverseTime = !empty($ocrVersion) ? $ocrVersion->traverse_time : $row->traverse_time;
        $first_time = Carbon::createFromTimestamp(strtotime('+' . self::SELF_DECLARATION_DEADLINE_AFTER_DAY . ' days', strtotime($row->traverse_time)))->format('Y-m-d');
        $second_time = Carbon::createFromTimestamp(strtotime('+' . self::SELF_DECLARATION_DEADLINE_SECOND . ' days', strtotime($row->traverse_time)))->format('Y-m-d');
        $third_time = Carbon::createFromTimestamp(strtotime('+' . self::SELF_DECLARATION_DEADLINE_THIRD . ' days', strtotime($row->traverse_time)))->format('Y-m-d');
        $fourth_time = Carbon::createFromTimestamp(strtotime('+' . self::SELF_DECLARATION_DEADLINE_FOURTH . ' days', strtotime($row->traverse_time)))->format('Y-m-d');
        $checkPassedDate = Carbon::now()->format('Y-m-d');
        $status = '';

        /*
         *  from traverseTime sms1
         * +48 hours sms2  from traverseTime
         * +10 days from traverseTime  sms3
         * +15 days from traverseTime =>black
         */

        $message = [
//            'sso_id' => $row->sso_id ,
            'ocr_id' => $row->id,
            'license' => $row->license,
            'message' => json_encode([
                'license' => $row->license,
                'vehicle_class' => $row->vehicle_class,
                'event_id' => $row->event_id,
                'price' => $row->gateway_price,
                'traverse_time' => $traverseTime,
                'gateway' => $row->gateway
            ]),
        ];
        if (is_null($row->status)) {
            $status = 'gray';
            $message['type'] = 'sepandar1';
        } elseif (in_array($row->status, ['gray', 'purple', 'pink', 'brown']) == true) {
            if ($fourth_time <= $checkPassedDate) {//15 days
                $status = 'black';
            } elseif ($third_time <= $checkPassedDate) {//12 days
                $status = 'purple';
                $message['type'] = 'sepandar4';
            } elseif ($second_time <= $checkPassedDate) {//10 days
                $status = 'pink';
                $message['type'] = 'sepandar3';
            } elseif ($first_time <= $checkPassedDate) {//2 days
                $status = 'brown';
                $message['type'] = 'sepandar2';
            }
        }

        if (!empty($status)) {
            if ($row->status != $status) {
                $this->ocrChangeStatus($row->id, $status);
            }
            if ($row->state !== 'yellow' && isset($message['type'])) {
                $chkSms = DB::table('sms_message_queues')
                    ->where(['ocr_id' => $row->id, 'type' => $message['type']])->first();
                if (empty($chkSms)) {
                    BaseModel::createSmsMessageQueues($message);
                }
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
        $time = time();
        $log = "\n[" . date("Y/m/d H:i:s") . "] - ";
        $gatewayShares = GatewayShare::_()->gatewayShares();
        $gateways = DB::table('gateways')->get();
        $gatewayArray = [];
        foreach ($gateways as $gateway) {
            $gatewayArray[$gateway->serial] = $gateway->name;
        }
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
            'traverse_ocrs.version',
            DB::raw('du.used')
        ];
        $prefix = config('database.connections.oracle.prefix');
        $subQuery = DB::table('traverser_delegation_uses')->select('sso_id', DB::raw('SUM(price) as used'))->groupBy('sso_id');
        $rows = DB::table('traverse_ocrs')
            ->select($selects)
            ->join('toll_prices', function ($join) {
                $join->on('toll_prices.gateway_serial', '=', 'traverse_ocrs.gateway_serial');
                $join->on('toll_prices.vehicle_class', '=', 'traverse_ocrs.vehicle_class');
            })
            ->join('traverser_licenses', 'traverse_ocrs.license', '=', 'traverser_licenses.license')
            ->join('gateway_shares', 'gateway_shares.gateway_serial', '=', 'traverse_ocrs.gateway_serial')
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
                $join->on('self_declarations.traverse_time', '<=', DB::raw($prefix . 'traverse_ocrs.traverse_time + ' . self::SELF_DECLARATION_DEADLINE_AFTER_DAY));
                $join->on('self_declarations.traverse_time', '>=', DB::raw($prefix . 'traverse_ocrs.traverse_time - ' . self::SELF_DECLARATION_DEADLINE_BEFORE_DAY));
                $join->whereNull('self_declarations.ocr_id');
            })
            ->leftJoin('pay_back', 'pay_back.license', '=', 'traverse_ocrs.license')
            ->leftJoin('traverser_states', 'traverser_states.sso_id', '=', 'traverser_licenses.sso_id')
            ->leftJoin(DB::raw('(' . $subQuery->toSql() . ') du'),
                function ($join) use ($subQuery) {
                    $join->on('traverser_states.sso_id', '=', DB::raw('du.sso_id'));
                }
            )
            ->whereNull('self_declarations.traverse_time')
            ->where('traverse_ocrs.state', self::OCR_SELECT_TYPE)
            ->limit(self::LIMITED)
//            ->where(function ($q) {
//                $q->whereNull('traverse_ocrs.status');
//                $q->orWhereIn('traverse_ocrs.status', ['gray', 'purple', 'pink', 'brown']);
//            })
            ->orderBy('traverse_ocrs.status', 'DESC')
            ->orderBy('traverse_ocrs.traverse_time', 'ASC')
            ->get();
        if ($rows->isNotEmpty()) {
            $usedAmount = [];
            foreach ($rows as $row) {
                $totalPrice = 0;
                $invoiceShares = [];
                foreach ($gatewayShares[$row->gateway]['business'] as $share) {
                    if ($share['type'] == 'price') {
                        $invoiceShares[$share['business_id']]['amount'] = $share['amount'];
                        $invoiceShares[$share['business_id']]['type'] = $share['business_type'];
                        $totalPrice += $share['amount'];
                    }
                }
                $totalPercent = $row->gateway_price - $totalPrice;
                foreach ($gatewayShares[$row->gateway]['business'] as $share) {
                    if ($share['type'] == 'percent') {
                        $invoiceShares[$share['business_id']]['amount'] = ($totalPercent * $share['amount']) / 100;
                        $invoiceShares[$share['business_id']]['type'] = $share['business_type'];
                    }
                }
                $description = "قطعه : " . $gatewayArray[$row->gateway] . " - پلاک : " . $row->license;
                $issueInvoice = [
                    'userId' => (int)$row->issuer_user_id,
                    'currencyCode' => 'IRR',
                    'addressId' => '0',
                    'preferredTaxRate' => '0',
                    'verificationNeeded' => 'false',
                    'preview' => 'false',
                    'description' => $description,
                    'customerInvoiceItemVOs' => [
                        [
                            'productId' => $row->product_id,
                            //'price' => (int) $row->gateway_price,
                            'price' => "auto",
                            'quantity' => '1',
                            'description' => $description
                        ]
                    ]
                ];
                foreach ($invoiceShares as $is => $invoiceShare) {
                    if ($invoiceShare['type'] == 'sepandar') {
                        $issueInvoice['mainInvoice'] = [
                            'guildCode' => 'TRANSPORTATION_GUILD',
                            'billNumber' => $row->ocr_id,
                            'description' => $description,
                            'invoiceItemVOs' => [
                                [
                                    'productId' => $row->product_id,
                                    //'price' => $invoiceShare['amount'],
                                    'price' => 0,
                                    'quantity' => '1',
                                    'description' => $description
                                ]
                            ],
                        ];
                    } else {
                        $issueInvoice['subInvoices'][] = [
                            'businessId' => $is,
                            'guildCode' => 'TRANSPORTATION_GUILD',
                            'billNumber' => $row->ocr_id,
                            'description' => $description,
                            'invoiceItemVOs' => [
                                [
                                    'productId' => $row->product_id,
                                    //'price' => $invoiceShare['amount'],
                                    'price' => "auto",
                                    'quantity' => '1',
                                    'description' => $description
                                ]
                            ],
                        ];
                    }
                }
                $invoiceLog['price'] = $row->gateway_price;
                $invoiceLog['ocr_id'] = $row->ocr_id;
                $invoiceLog['user_id'] = $row->issuer_user_id;
                $invoiceLog['created_at'] = Carbon::now();
                $invoiceLog['updated_at'] = Carbon::now();
                $invoiceLog['share'] = json_encode($issueInvoice);
                $issuerToken = PodBusiness::_()->where(['user_id' => $row->issuer_user_id])->first();
                $invoiceLog['api_token'] = !empty($issuerToken->api_token) ? $issuerToken->api_token : '';
                switch ($row->state) {
                    case 'green' :
                        DB::table('invoice_logs')->insert($invoiceLog);
                        $this->ocrChangeStatus($row->id, 'white');
                        break;
                    case 'red' :
                        $this->blackGrayStatus($row);
                        break;
                    case 'yellow' :
                        if (!isset($usedAmount[$row->sso_id])) {
                            @$usedAmount[$row->sso_id] = $row->used;
                        }
                        if ($row->delegation < ($row->gateway_price + (int)$usedAmount[$row->sso_id])) {
                            $this->blackGrayStatus($row);
                        } else {
                            $this->ocrChangeStatus($row->id, 'white');
                            $this->addUsedTraverse([
                                'id' => $row->id,
                                'sso_id' => $row->sso_id,
                                'issuer_id' => $row->issuer_id,
                                'traverse_time' => $row->traverse_time,
                                'price' => $row->gateway_price,
                                'gateway_serial' => $row->gateway,
                            ]);
                            DB::table('invoice_logs')->insert($invoiceLog);
                            @$usedAmount[$row->sso_id] += $row->gateway_price;
                        }
                        break;
                    default :
                        $this->blackGrayStatus($row);
                }
            }
        }
        echo $log . count($rows) . " time : " . (time() - $time) . " s";
    }
}
