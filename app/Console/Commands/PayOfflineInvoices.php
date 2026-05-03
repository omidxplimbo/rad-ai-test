<?php

namespace App\Console\Commands;


use Carbon\Carbon;
use Core\Packages\invoice\Invoices;
use Core\Packages\invoice\OfflinePayInvoice;
use Core\Packages\sub_business\PivotBusinesses;
use Illuminate\Console\Command;
use Illuminate\Contracts\Queue\ShouldBeUnique;
use Illuminate\Support\Facades\DB;

class PayOfflineInvoices extends Command implements ShouldBeUnique
{
    protected $signature = 'payOfflineInvoices:start';

    public function handle()
    {
        $records = OfflinePayInvoice::where('offline_pay_invoices.status', 'waiting')
            ->whereRaw('offline_pay_invoices.retry_count < offline_pay_invoices.max_retry_count')
            ->whereHas('offlineInvoice', function ($q) {
                $q->where('status', 'success');
            })
            ->with('offlineInvoice')
            ->limit(10)
            ->get();

        if (empty($records->toArray())) return true;

        $apiTokens = PivotBusinesses::get(['client_id', 'api_token']);

        foreach ($records as $record) {
            $apiToken = $apiTokens
                ->where('client_id', $record->client_id)
                ->first()->api_token;

            if (config('oauth.api_token') !== $apiToken) {
                config(['oauth.api_token' => $apiToken]);
                request()->headers->set('access-token', $apiToken);
            }

            if (config('oauth.client_id') !== $record->client_id) {
                config(['oauth.client_id' => $record->client_id]);
                request()->headers->set('client-id', $record->client_id);
            }

            $isOffline = Invoices::_()->checkIsOffline();

            if ($isOffline) continue;

            $podResponse = Invoices::_()->payInvoiceByPos(array_merge($record->pod_body, [
                'invoiceId' => $record->offlineInvoice->invoice_id
            ]));

            $record->response = $podResponse;
            $record->retry_count = $record->retry_count + 1;

            $errorLogs = $record->error_log ?? [];

            if (empty($podResponse->hasError)) {
                $record->status = 'success';
                $record->error_code = null;
                $record->last_error = null;
                $record->response = $podResponse;
                $record->save();
            } else {
                $record->error_code = $podResponse->errorCode ?? null;
                $record->last_error = $podResponse->message ?? null;

                $errorLogs[] = [
                    'date' => Carbon::now()->timezone('Asia/Tehran')->format('Y/m/d H:i:s.u'),
                    'errorCode' => $podResponse->errorCode ?? null,
                    'errorMessage' => $podResponse->message ?? null,
                    'response' => $podResponse ?? null
                ];
                $record->error_log = $errorLogs;
                $record->save();
            }
        }

        return true;
    }


}
