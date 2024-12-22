<?php

namespace App\Console\Commands;

use Core\Packages\invoice\src\traits\InvoiceUpdateTrait;
use Fanap\Platform\Fanapium;
use Illuminate\Console\Command;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class ExpireUnusedTickets extends Command
{
    use InvoiceUpdateTrait;
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'expireUnusedTickets:start';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        try {
            $currentTimestamp = Carbon::now()->timezone('Asia/Tehran')->getTimestamp();
            $developTime = strtotime("2024-11-25");
            $apiTokens = DB::table('pivot_businesses')
                ->get('api_token')->toArray();
            foreach ($apiTokens as $apiToken) {
                try {
                    $apiToken = $apiToken->api_token;
                    $data = [
                        'metaQuery' => json_encode([
                            'field' => 'hasService',
                            'is' => true,
                            'and' => [[
                                'field' => 'ticketsExpired',
                                'exist' => false,
                                'and' => [[
                                    'field' => 'date',
                                    'gte' => $developTime
                                ]]
                            ]]
                        ]),
                        'isCustomerInvoice' => 'false',
                        'isClosed' => 'true',
                        '_token_' => $apiToken,
                        'size' => 50,
                    ];

                    $invoices = Fanapium::_()->getInvoiceListByMetadata($data);

                    if (!empty($invoices->result)) {
                        foreach ($invoices->result as $invoice) {
                            $this->info('checking ' . $invoice->id);
                            if ($invoice->subInvoice == false) {
                                $invoice->metadata = json_decode($invoice->metadata);
                                $invoiceMeta = $invoice->metadata;
                                $isAllTicketsExpired = true;
                                $metaQuery = [
                                    'field' => 'ticket.billNumber',
                                    'is' => $invoice->metadata->billNumber,
                                    'and' => [[
                                        'field' => 'ticket.state',
                                        'is' => 'active'
                                    ]]
                                ];
                                $data = ['_token_' => $apiToken];
                                $customPosts = Fanapium::_()->searchTimelineByMetadata(4096, $metaQuery, $data);
                                if ($customPosts->result){
                                    foreach ($customPosts->result as $customPost)
                                    {
                                        $customPost->metadata = json_decode($customPost->metadata);
                                        $ticket = data_get($customPost, 'metadata.ticket');
                                        if ($ticket->unix_endTime < $currentTimestamp) {
                                            $ticket->state = 'expired';
                                            $ticket->statusModifierUserId = 1815607 /* userId */;
                                            $ticket->statusModifierId = 8154786 /* ssoId */;
                                            $ticket->statusModifierDateime = time();
                                            $ticket->expireDate = time();
                                            $data['metadata'] = json_encode([
                                                'ticket' => $ticket
                                            ]);
                                            $data['name'] = $customPost->name;
                                            $data['version'] = $customPost->version;
                                            $data['content'] = $customPost->data;
                                            $data['_token_'] = $apiToken;
                                            Fanapium::_()->createPost($data, $customPost->entityId);
                                        }else{
                                            $isAllTicketsExpired = false;
                                        }
                                    }

                                    if ($isAllTicketsExpired) {
                                        $invoiceMeta->ticketsExpired = true;
                                    }
                                    $invoiceMeta->ticketsChecked = true;
                                    $this->updateInvoiceMetadata($invoice, $invoiceMeta, $apiToken);
                                }

                            }
                            $this->info('invocie: ' . $invoice->id . ' checked');
                        }
                    }
                }catch (\Exception $exception){
                    $this->info($exception->getMessage() . ' Line: ' . $exception->getLine());
                    continue;
                }
            }

        } catch (\Exception $exception) {
            $this->info($exception->getMessage() . " Line: " . $exception->getLine());
        }

    }



    private function updateInvoiceMetadata($invoice, $metadata, $token)
    {
        $url = Fanapium::_()->getFanapiumServices()['updateInvoiceMetadata'];
        $invoiceIds[] = $invoice->id;
        $invoiceIds[] = $invoice->customerInvoice->id;
        foreach ($invoice->subInvoices as $subInvoice) {
            $invoiceIds[] = $subInvoice->id;
        }

        $promises = [];

        foreach ($invoiceIds as $id) {

            $promises[] =  [
                'url' => $url,
                'data' => [
                    'invoiceId' => $id,
                    'metadata' => json_encode($metadata, JSON_UNESCAPED_UNICODE),
                    '_token_' => $token
                ],
            ];
        }
        Fanapium::_()->guzzleRequestsAsync($promises, true);
    }
}
