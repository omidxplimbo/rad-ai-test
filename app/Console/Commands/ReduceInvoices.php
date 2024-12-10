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

        $invoices = $this->getInvoices($records);

        foreach ($records as $record) {

            if (!empty($record->cancel_ticket_log_id)) {
                $ticketCancelRecord = CancelTicketLog::find($record->cancel_ticket_log_id);
                if (!$ticketCancelRecord->done) continue;
            }

            $apiToken = DB::table('pivot_businesses')
                ->where('client_id', $record->clientId)
                ->first('api_token')
                ->api_token;

            config(['oauth.api_token' => $apiToken]);
            config(['oauth.client_id' => $record->clientId]);

            $data = [
                'itemUniqueId'=> $record->itemUniqueId,
                'quantity'=> $record->quantity,
                'barCode'=> $record->barCode,
            ];

            if (!empty($invoices[$record->billNumber])) {

                try {
                    Invoices::_()->reduceInvoice($data, $invoices[$record->billNumber], $record);

                } catch (\Exception $exception) {
                    $record->update(['last_retry_error' => $exception->getMessage()]);

                }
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

    private function getInvoices($records)
    {
        if ($records->isEmpty()) return [];

        $invoiceBillNumbers = [];
        foreach ($records as $record) {
            $invoiceBillNumbers[] = $record->billNumber;
        }

        $invoices = [];

        $promises = [];
        foreach ($invoiceBillNumbers as $billNumber) {
            $promises[] = [
                'data' => ['size' => 1, 'offset' => 0, 'billNumber' => $billNumber],
                'url' => 'getInvoiceListBrief',
            ];
        }
        $responsePromise = ApiRepository::_()
            ->post(ApiRepository::_()->_threadApi . '/multi-url', ['threads' => $promises]);

        if (!empty($responsePromise)) {
            foreach ($responsePromise as $item) {
                if (!empty($item->result)) {

                    $invoices[$item->result[0]->billNumber] = $item->result[0];
                }
            }
        }

        return $invoices;
    }
}
