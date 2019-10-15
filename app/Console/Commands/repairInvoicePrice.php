<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class repairInvoicePrice extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'repair:invoice';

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
        $prefix = config('database.connections.oracle.prefix');

        $tollPrices = "select GATEWAY_SERIAL, VEHICLE_CLASS, START_DATE,PRICE,PRODUCT_ID, row_number() over (partition by GATEWAY_SERIAL,VEHICLE_CLASS order by START_DATE desc ) as rn
                    from {$prefix}TOLL_PRICES where TO_CHAR(start_date , 'YYYYMMDD') <= TO_CHAR(SYSDATE, 'YYYYMMDD')";
        $invoiceLogs = DB::table('invoice_logs')
            ->select([
                'invoice_logs.*',
                DB::raw('p.price')
            ])
            ->join('traverse_ocrs', 'traverse_ocrs.id', '=', 'invoice_logs.ocr_id')
            ->join(DB::raw("({$tollPrices}) p"),
                function ($join) {
                    $join->on('traverse_ocrs.gateway_serial', '=', DB::raw('p.gateway_serial'));
                    $join->on('traverse_ocrs.vehicle_class', '=', DB::raw('p.vehicle_class'));
                }
            )
            ->where(DB::raw('p.rn'), 1)
            ->get();
        foreach ($invoiceLogs as $il => $invoiceLog) {
            $sharing = json_decode($invoiceLog->share);
            $sharing->customerInvoiceItemVOs[0]->price = $invoiceLog->price;
            $sharing->subInvoices[0]->invoiceItemVOs[0]->price = $invoiceLog->price;
            $invoiceLog->share = json_encode($sharing);
            $updateId = $invoiceLog->id;
            unset($invoiceLog->id);
            DB::table('invoice_logs')->where('id', $updateId)->update((array)$invoiceLog);
        }
    }
}
