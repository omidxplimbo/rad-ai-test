<?php

namespace App\Console\Commands;


use Carbon\Carbon;
use Core\Packages\invoice\Invoices;
use Core\Packages\invoice\OfflineInvoice;
use Core\Packages\sub_business\PivotBusinesses;
use Illuminate\Console\Command;
use Illuminate\Contracts\Queue\ShouldBeUnique;
use Illuminate\Support\Facades\DB;

class IssueOfflineInvoices extends Command implements ShouldBeUnique
{
    protected $signature = 'issueOfflineInvoices:start';

    public function handle()
    {
        $records = OfflineInvoice::where('status', 'waiting')->whereRaw('retry_count < max_retry_count')->limit(10)->get();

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

            $podResponse = Invoices::_()->issueMultiInvoice($record->pod_body);

            $record->response = $podResponse;
            $record->retry_count = $record->retry_count + 1;

            $errorLogs = $record->error_log ?? [];

            if (empty($podResponse->hasError)) {
                $record->invoice_id = $podResponse->result->id;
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
