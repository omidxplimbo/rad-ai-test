<?php

namespace App\Console\Commands;

use Carbon\Carbon;
use Cms\Packages\gateway_share\GatewayShare;
use Cms\Packages\pod_business\PodBusiness;
use Cms\Packages\traverser\TraverserDelegationUse;
use Cms\Packages\traverse_ocr\TraverseOcr;
use Cms\Packages\discount_package\DiscountPackage;
use Cms\Packages\gateway\Gateway;
use Fanap\Platform\Fanapium;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class selfDeclaration extends Command
{

    const SELF_DECLARATION_DEADLINE_BEFORE_DAY = 10;
    const SELF_DECLARATION_DEADLINE_AFTER_DAY = 2;
    const ORC_SELECT_TYPE = 'accept';
    const LIMITED = 1000;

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
     * Execute the console command.
     *
     * @return mixed
     */
    public function handle()
    {
        $gatewayArray = Gateway::all()->pluck('name', 'serial')->toArray();;

        $selects = [
            'self_declarations.traverse_time as self_traverse_time',
            'self_declarations.id as self_id',
            'self_declarations.provider_id',
            'self_declarations.bill_number',
            'toll_prices.product_id',
            'pod_businesses.api_token',
            'traverse_ocrs.id as ocr_id',
            'traverse_ocrs.license',
            'traverse_ocrs.vehicle_class',
            'traverse_ocrs.traverse_time as ocr_traverse_time',
            'toll_prices.price as gateway_price',
            'toll_prices.gateway_serial as gateway'
        ];
        $prefix = config('database.connections.oracle.prefix');
        $rows = DB::table('traverse_ocrs')
            ->select($selects)
            ->join('toll_prices', function ($join) {
                $join->on('toll_prices.gateway_serial', '=', 'traverse_ocrs.gateway_serial');
                $join->on('toll_prices.vehicle_class', '=', 'traverse_ocrs.vehicle_class');
            })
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
            ->whereNotNull('self_declarations.traverse_time')
            ->where('traverse_ocrs.state', self::ORC_SELECT_TYPE)
            ->where('self_declarations.charged', 1)
            ->limit(self::LIMITED)
            ->where(function ($q) {
                $q->whereNull('traverse_ocrs.status');
                $q->orWhereIn('traverse_ocrs.status', ['gray', 'purple', 'pink', 'brown']);
                $q->orWhere('traverse_ocrs.status', 'black');
            })
            ->orderBy('self_declarations.traverse_time', 'ASC')
            ->orderBy('traverse_ocrs.traverse_time', 'ASC')
            ->get();

        $gatewayShares = GatewayShare::_()->gatewayShares();

        $discountPackages = [];
        $gatewaysPackages = DB::table('discount_package_gateways')->get();
        $pakages = DiscountPackage::where('status',1)->get();
        foreach ($pakages as $package) {
            $gw = [];
            foreach ($gatewaysPackages as $gatewaysPackage) {
                if ($gatewaysPackage->discount_package_id == $package->id) {
                    $gw[] = [
                        'id' => $gatewaysPackage->gateway_serial,
                        'name' => $gatewayArray[$gatewaysPackage->gateway_serial]
                    ];
                }
            }
            $package->gateways = [];
            if (count($gw)) {
                $package->gateways = $gw;
            }
            $discountPackages[] = $package->toArray();
        }
        $ocrRecords = [];
        $previewFactor = Fanapium::_()->issueInvoice([
            'products' => [[
                'id' => 0,
                'price' => 10000,
                'count' => 1,
                'description' => 'توضیحات'
            ]],
            'userId' => 9224,
            'verifyNeeded' => 'false',
            'guild_code' => 'TRANSPORTATION_GUILD',
            'voucherHash' => 'BIZILI2',
            'preferredTaxRate' => '0.0'
        ]);
        if ($previewFactor->hasError == true) {
            return $previewFactor;
        }
        if (!empty($previewFactor->result)) {
            $totalVoucher = $previewFactor->result->payableAmount;
        }
        if ($rows->isNotEmpty()) {
            foreach ($rows as $row) {
                if ($row->ocr_id == 687) {
                    //discount
                    foreach ($discountPackages as $discountPackage) {
                        $discountType = [];
                        if ($row->ocr_traverse_time >= $discountPackage['package_from_date'] && $row->ocr_traverse_time <= $discountPackage['package_to_date']) {
                            if (count($discountPackage['gateways'])) {
                                foreach ($discountPackage['gateways'] as $discountPackageGateway) {
                                    if ($row->gateway == $discountPackageGateway['id']) {
                                        if (substr($row->license, -2) == $discountPackage['license_number']) {
                                            $discountType [] = 'license_number';
                                        }
                                        if (substr($row->license, 2, 2) == $discountPackage['license_letter']) {
                                            $discountType [] = 'license_letter';
                                        }
                                        if ($row->vehicle_class == $discountPackage['vehicle_class']) {
                                            $discountType [] = 'vehicle_class';
                                        }
                                        if (count($discountType)) {
                                            $discounts[$discountPackage['id']] = [
                                                'gatewaySerial' => $discountPackageGateway['id'],
                                                'voucherHash' => $discountPackage['voucher_hash'],
                                                'sepandarDiscount' => $discountPackage['sepandar_share'],
                                                'gatewayDiscount' => $discountPackage['gateway_share']
                                            ];
                                        }
                                    }
                                }
                            }
                        }
                    }
                    //
                    $ocrRecords[$row->ocr_id]['ocr_traverse_time'] = $row->ocr_traverse_time;
                    $ocrRecords[$row->ocr_id]['ocr_id'] = $row->ocr_id;
                    $ocrRecords[$row->ocr_id]['api_token'] = $row->api_token;
                    $ocrRecords[$row->ocr_id]['gateway'] = $row->gateway;
                    $ocrRecords[$row->ocr_id]['product_id'] = $row->product_id;
                    $ocrRecords[$row->ocr_id]['bill_number'] = $row->bill_number;
                    $ocrRecords[$row->ocr_id]['provider_id'] = $row->provider_id;
                    $ocrRecords[$row->ocr_id]['gateway_price'] = $row->gateway_price;
                    $ocrRecords[$row->ocr_id]['self_declarations'][$row->self_id] = (array)$row;
                    $ocrRecords[$row->ocr_id]['discounts'] = $discounts;
                }
            }
            if (!empty($ocrRecords)) {
                foreach ($ocrRecords as $oc => $ocrRecord) {

                    $totalPrice = 0;
                    $invoiceShares = [];
                    $providerToken = PodBusiness::_()->where(['user_id' => $ocrRecord['provider_id']])->first();
                    foreach ($gatewayShares[$ocrRecord['gateway']]['business'] as $share) {
                        if ($share['type'] == 'price') {
                            $invoiceShares[$share['business_id']]['amount'] = $share['amount'];
                            $invoiceShares[$share['business_id']]['type'] = $share['business_type'];
                            $totalPrice += $share['amount'];
                        }
                    }
                    $totalPercent = $ocrRecord['gateway_price'] - $totalPrice;
                    foreach ($gatewayShares[$ocrRecord['gateway']]['business'] as $share) {
                        if ($share['type'] == 'percent') {
                            $invoiceShares[$share['business_id']]['amount'] = ($totalPercent * $share['amount']) / 100;
                            $invoiceShares[$share['business_id']]['type'] = $share['business_type'];
                        }
                    }

                    //discount
                    $discountBulkArray = [];

                    $sepandarAmount = 0;
                    $gatewayAmount = 0;
                    foreach ($ocrRecord['discounts'] as $package_id => $discount) {
                        $discountBulkArray[] = [
                            'ocr_id' => $ocrRecord['ocr_id'],
                            'discount_package_id' => $package_id,
                            'updated_at' => Carbon::now(),
                            'updated_at' => Carbon::now()
                        ];

                        $previewFactor = Fanapium::_()->issueInvoice([
                            'products' => [[
                                'id' => 0,
                                'price' => $totalPrice,
                                'count' => 1,
                                'description' => 'تردد ' . $ocrRecord['ocr_id']
                            ]],
                            'userId' => $ocrRecord['provider_id'],
                            'verifyNeeded' => 'false',
                            'guild_code' => 'TRANSPORTATION_GUILD',
                            'voucherHash' => $discount['voucherHash'],
                            'preferredTaxRate' => '0.0',
                        ]);
                        if ($previewFactor->hasError == true) {
                            dd('previewFactor result hasError true', $discount['voucherHash'], $previewFactor);
                        }
                        if (empty($previewFactor->result)) {
                            dd('previewFactor dosent result', $discount['voucherHash'], $previewFactor);
                        }
                        if ($discount['sepandarDiscount'] > 0 && $discount['gatewayDiscount'] > 0) {
                            $sepandarAmount += ($totalPrice - $previewFactor->result->payableAmount) / 2;
                            $gatewayAmount += ($totalPrice - $previewFactor->result->payableAmount) / 2;
                        } else {
                            if ($discount['sepandarDiscount'] > 0) {
                                $sepandarAmount += $totalPrice - $previewFactor->result->payableAmount;
                            }
                            if ($discount['gatewayDiscount'] > 0) {
                                $gatewayAmount += $totalPrice - $previewFactor->result->payableAmount;
                            }
                        }
                    }
                    //
                    $description = "قطعه : " . $gatewayArray[$row->gateway] . " - پلاک : " . $row->license;
                    $issueInvoice = [
                        'userId' => (int)$ocrRecord['provider_id'],
                        'currencyCode' => 'IRR',
                        'addressId' => '0',
                        'preferredTaxRate' => '0',
                        'verificationNeeded' => 'false',
                        'preview' => 'false',
                        'description' => $description,
                        'customerInvoiceItemVOs' => [
                            [
                                'productId' => $ocrRecord['product_id'],
                                'price' => (int)$ocrRecord['gateway_price'],
                                'quantity' => '1',
                                'description' => $description
                            ]
                        ]
                    ];
                    foreach ($invoiceShares as $is => $invoiceShare) {
                        if ($invoiceShare['type'] == 'sepandar') {
                            $issueInvoice['mainInvoice'] = [
                                'guildCode' => 'TRANSPORTATION_GUILD',
                                'billNumber' => $ocrRecord['ocr_id'],
                                'description' => $description,
                                'invoiceItemVOs' => [
                                    [
                                        'productId' => $ocrRecord['product_id'],
                                        'price' => $invoiceShare['amount']-$sepandarAmount,
                                        'quantity' => '1',
                                        'description' => $description
                                    ]
                                ],
                            ];
                        } else {
                            $issueInvoice['subInvoices'][] = [
                                'businessId' => $is,
                                'guildCode' => 'TRANSPORTATION_GUILD',
                                'billNumber' => $ocrRecord['ocr_id'],
                                'description' => $description,
                                'invoiceItemVOs' => [
                                    [
                                        'productId' => $ocrRecord['product_id'],
                                        'price' => $invoiceShare['amount']-$gatewayAmount,
                                        'quantity' => '1',
                                        'description' => $description
                                    ]
                                ],
                            ];
                        }
                    }
                    dd('no no no');
                    $usedSelf[$ocrRecord['ocr_id']] = false;
                    foreach ($ocrRecord['self_declarations'] as $self) {
                        try {
                            $usedSelf[$ocrRecord['ocr_id']] = DB::table('self_declarations')->where(['id' => $self['self_id'], 'ocr_id' => null])->update(['ocr_id' => $ocrRecord['ocr_id']]);
                        } catch (\Exception $e) {
                        }
                    }


                    if ($usedSelf[$ocrRecord['ocr_id']] == true) {
                        $invoiceLog['user_id'] = $ocrRecord['provider_id'];
                        $invoiceLog['price'] = $ocrRecord['gateway_price'];
                        $invoiceLog['ocr_id'] = $ocrRecord['ocr_id'];
                        $invoiceLog['api_token'] = $providerToken->api_token;
                        $invoiceLog['created_at'] = Carbon::now();
                        $invoiceLog['updated_at'] = Carbon::now();
                        $invoiceLog['share'] = json_encode($issueInvoice);
                        DB::table('invoice_logs')->insert($invoiceLog);
                        $this->ocrChangeStatus($ocrRecord['ocr_id'], 'white');
                        //discount
                        DB::table('discount_package_gateways')->insert($discountBulkArray);
                        //
                    }
                }
            }
        }
    }
}
