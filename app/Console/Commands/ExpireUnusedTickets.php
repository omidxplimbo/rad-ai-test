<?php

namespace App\Console\Commands;

use Core\Packages\invoice\src\traits\InvoiceUpdateTrait;
use Core\Packages\sub_business\PivotBusinesses;
use Core\Packages\tickets\Tickets;
use Core\System\Helper\ApiRepository;
use Fanap\Platform\Fanapium;
use Illuminate\Console\Command;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use function Siler\Encoder\Json\encode;
use function Siler\Http\Request\is_json;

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

            $apiTokens = PivotBusinesses::query()
                ->leftJoin('sub_businesses as s_b', 'pivot_businesses.sub_business_id', '=', 's_b.id')
                ->select('pivot_businesses.api_token', 's_b.user_id', 's_b.sso_id')
                ->get()
                ->toArray();

            foreach ($apiTokens as $apiTokenObject) {
                try {
                    $apiToken = $apiTokenObject->api_token;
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
                                $invoiceMeta = json_decode($invoice->metadata);
                                $isAllTicketsExpired = true;
                                $isTicketUpdated = false;
                                $metaQuery = [
                                    'field' => 'ticket.billNumber',
                                    'is' => $invoiceMeta->billNumber,
                                    'and' => [[
                                        'field' => 'ticket.state',
                                        'is' => 'active'
                                    ]]
                                ];
                                $data = ['_token_' => $apiToken];

                                // tickets
                                $customPosts = Fanapium::_()->searchTimelineByMetadata(4096, $metaQuery, $data);

                                $services = $serviceIds = [];
                                if ($customPosts->result ?? false) {
                                    foreach ($customPosts->result as $ticket) {
                                        $metadata = json_decode($ticket->metadata);
                                        $serviceIds[] = $metadata->ticket->service_id;
                                    }
                                    $servicesResult = Fanapium::_()->getMultiplePost(['postIds' => array_unique($serviceIds), '_token_' => $apiToken]);
                                    foreach ($servicesResult->result ?? [] as $item) {
                                        $services[$item->entityId] = $item;
                                    }
                                }

                                if ($customPosts->result) {
                                    foreach ($customPosts->result as $customPost) {
                                        $customPost->metadata = json_decode($customPost->metadata);
                                        $ticket = data_get($customPost, 'metadata.ticket');
                                        $result = Tickets::_()->checkExpiredOrNotAllowedTime($customPost, $services[$ticket->service_id], checkExpired: true);
                                        if ($result == 'expired') {
                                            $ticket->state = 'expired';
                                            $ticket->statusModifierUserId = $apiTokenObject->user_id; /* userId */
                                            $ticket->statusModifierId = $apiTokenObject->sso_id; /* ssoId */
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
                                            $isTicketUpdated = true;
                                        } else {
                                            $isAllTicketsExpired = false;
                                        }
                                    }

                                    if ($isTicketUpdated) {
                                        $invoiceMeta->ticketsChecked = true;
                                    }
                                    if ($isAllTicketsExpired) {
                                        $invoiceMeta->ticketsExpired = true;
                                    }
                                    $this->updateInvoiceMetadata($invoice, $invoiceMeta, $apiToken);
                                }else{
                                    $invoiceMeta->ticketsChecked = true;
                                    $invoiceMeta->ticketsExpired = true;
                                    $this->updateInvoiceMetadata($invoice, $invoiceMeta, $apiToken);
                                }

                            }
                            $this->info('invocie: ' . $invoice->id . ' checked');
                        }
                    }
                } catch (\Exception $exception) {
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
        try {
            $multiService = config('multi_service');
            $invoiceIds[] = $invoice->id;
            $invoiceIds[] = $invoice->customerInvoice->id;
            foreach ($invoice->subInvoices as $subInvoice) {
                $invoiceIds[] = $subInvoice->id;
            }

            $promises = [
                '_token_' => $token,
                'data' => [],
                'transactional' => 'true',
            ];

            foreach ($invoiceIds as $id) {
                $promises['data'][] = [
                    'uri' => $multiService['updateInvoiceMetadata'],
                    'parameters' => [
                        'invoiceId' => [$id],
                        'metadata' => [json_encode($metadata, JSON_UNESCAPED_UNICODE)],
                    ]
                ];
            }

            Fanapium::_()->multiServices($promises);

//            ApiRepository::_()->post(ApiRepository::_()->_threadApi . '/multi-services', $promises);
        }catch (\Exception $exception) {
            $this->info("Error invoiceId: $invoice->id= " . $exception->getMessage());
        }
    }
}
