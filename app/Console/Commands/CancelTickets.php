<?php

namespace App\Console\Commands;


use Core\Packages\tickets\CancelTicketLog;
use Core\Packages\tickets\Tickets;
use Illuminate\Console\Command;

class CancelTickets extends Command
{
    protected $signature = 'cancelTickets:start';

    public function handle()
    {
        $records = CancelTicketLog::where('done', false)
            ->whereColumn('retry_count', '<', 'max_retry_count')
            ->get();

        foreach ($records as $record) {
            $success = true;
            try {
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

            }

            if ($success) {
                $record->update(['done' => true]);

            }

        }
    }
}
