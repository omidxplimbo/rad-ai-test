<?php

namespace App\Console\Commands;


use Core\Packages\tickets\CancelTicketLog;
use Core\Packages\tickets\Tickets;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class CancelTickets extends Command
{
    protected $signature = 'cancelTickets:start';

    public function handle()
    {
        $records = CancelTicketLog::where('done', false)
            ->whereColumn('retry_count', '<', 'max_retry_count')
            ->get();

        $apiTokens = DB::table('pivot_businesses')
            ->get(['client_id', 'api_token']);

        foreach ($records as $record) {
            $success = true;
            try {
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

                $record->update(['retry_count' => $record->retry_count+1]);
                $tickets = Tickets::_()->getTicketByTag($record->barcodes, 'barcode');
                if (!empty($tickets->hasError)) {
                    $record->update(['last_retry_error' => json_encode($tickets, JSON_UNESCAPED_UNICODE)]);
                }

                $cancelTicketsResult = Tickets::_()->ticketChangeStatus($tickets, 'canceled');
                if (!empty($cancelTicketsResult->hasError)) {
                    $record->update(['last_retry_error' => json_encode($cancelTicketsResult, JSON_UNESCAPED_UNICODE)]);
                }

                foreach ($cancelTicketsResult as $result) {
                    if ($result['status'] !== 'success') {
                        $success = false;
                    }
                }

            } catch (\Exception $exception) {
                $record->update(['last_retry_error' => $exception->getMessage()]);
                $record->update(['retry_count' => $record->retry_count+1]);
                Log::error($exception);
                $success = false;
            }

            if ($success) {
                $record->update(['done' => true]);

            }

        }
    }
}
