<?php

namespace App\Console\Commands;


use Core\Packages\invoice\Invoices;
use Core\Packages\invoice\ReduceInvoiceLog;
use Core\Packages\tickets\CancelTicketLog;
use Core\System\Helper\ApiRepository;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class ReduceInvoices extends Command
{
    protected $signature = 'reduceInvoices:start';

    public function handle()
    {
        $records = $this->getRecords();

        $apiTokens = DB::table('pivot_businesses')
            ->get(['client_id', 'api_token']);

        foreach ($records as $record) {

            if (!empty($record->cancel_ticket_log_id)) {
                $ticketCancelRecord = CancelTicketLog::find($record->cancel_ticket_log_id);
                if (!$ticketCancelRecord->done) continue;
            }

            $record->update(['retry_count' => $record->retry_count+1]);

            $data = [
                'itemUniqueId'=> $record->item_unique_id,
                'quantity'=> $record->quantity,
                'barCode'=> $record->barcode,
            ];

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

                $invoice = Invoices::_()->trackingInvoiceById($record->invoice_id);

                if ($invoice->hasError == true) {
                    $record->update(['last_retry_error' => $invoice->message]);
                    continue;
                }

                $invoice = $invoice->result[0];

                Invoices::_()->reduceInvoice($data, $invoice, $record);

            } catch (\Exception $exception) {
                $record->update(['last_retry_error' => $exception->getMessage()]);
                Log::error($exception);

            }
        }

    }

    private function getRecords()
    {
        return ReduceInvoiceLog::where(function ($q) {
            $q->where('invoice_reduced', false)
                ->orWhere('new_invoice_metadata_updated', false);
            })->whereColumn('invoice_reduced_retry_count', '<', 'invoice_reduced_max_retry_count')
            ->whereColumn('new_invoice_metadata_updated_retry_count', '<', 'new_invoice_metadata_updated_max_retry_count')
            ->get();
    }

}
