<?php

namespace App\Console\Commands;


use Carbon\Carbon;
use Core\Packages\invoice\Invoices;
use Core\Packages\invoice\OfflinePayInvoice;
use Core\Packages\sub_business\PivotBusinesses;
use Core\Packages\ticket\OfflineTicket;
use Core\Packages\ticket\Tickets;
use Illuminate\Console\Command;
use Illuminate\Contracts\Queue\ShouldBeUnique;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;

class IssueOfflineTickets extends Command implements ShouldBeUnique
{
    protected $signature = 'issueOfflineTickets:start';

    public function handle()
    {
        $records = OfflineTicket::where('offline_tickets.status', 'waiting')
            ->whereRaw('offline_tickets.retry_count < offline_tickets.max_retry_count')
            ->whereHas('offlinePayInvoice', function ($q) {
                $q->where('status', 'success');
            })
            ->with('offlinePayInvoice')
            ->limit(10)
            ->get();

        if (empty($records->toArray())) return true;

        $apiTokens = PivotBusinesses::get(['client_id', 'api_token']);

        $errorLogs = $record->error_log ?? [];
        $error = false;
        $errorCode = null;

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

            try {

                $response = Tickets::_()->receptionAggregate([
                    'billNumber' => $record->bill_number,
                    'ignoreOffline' => true
                ]);

                $record->response = $response;

                if (!empty($response->hasError)) {
                    $error = $response->message;
                    $errorCode = $response->errorCode;
                }

            } catch (\Exception $exception) {
                $error = $exception->getMessage();
                $errorCode = 500;
            }

            $record->retry_count = $record->retry_count + 1;

            if (!$error) {
                $record->status = 'success';
                $record->error_code = null;
                $record->last_error = null;
                $record->save();
            } else {
                $record->error_code = $errorCode;
                $record->last_error = $error;

                $errorLogs[] = [
                    'date' => Carbon::now()->timezone('Asia/Tehran')->format('Y/m/d H:i:s.u'),
                    'errorCode' => $errorCode,
                    'errorMessage' => $error,

                ];
                $record->error_log = $errorLogs;
                $record->save();
            }
        }

        return true;
    }


}
