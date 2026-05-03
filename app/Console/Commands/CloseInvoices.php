<?php

namespace App\Console\Commands;

use Core\Packages\invoice\Invoices;
use Core\Packages\sub_business\PivotBusinesses;
use Fanap\Platform\Fanapium;
use Illuminate\Bus\Queueable;
use Illuminate\Console\Command;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\DB;

class CloseInvoices extends Command
{
    use Dispatchable, Queueable, SerializesModels;

    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'closeInvoices:start';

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
        try {
            $apiTokens = PivotBusinesses::get('api_token');
        } catch (\Exception $exception) {
            return;
        }

        if (empty($apiTokens)) {
            return;
        }

        foreach ($apiTokens as $apiToken) {
            $data = [
                'metaQuery' => json_encode([
                    'field' => 'canCloseAfter',
                    'lte' => strtotime(now()),
                    'and' => [
                        [
                            'field' => 'autoClose',
                            'exist' => 'true',
                            'and' => [
                                [
                                    'field' => 'autoClose',
                                    'is' => 'true',
                                    'and' => [
                                        [
                                            'field' => 'isCloseAllowed',
                                            'exist' => 'true',
                                            'and' => [
                                                [
                                                    'field' => 'isCloseAllowed',
                                                    'is' => 'true',
                                                ]
                                            ]
                                        ]
                                    ]
                                ]
                            ]
                        ]
                    ]
                ]),
                'isClosed' => 'false',
                'isCanceled' => 'false',
                'isPayed' => 'true',
                'size' => 50,
                '_token_' => $apiToken->api_token
            ];

            $invoices = Fanapium::_()->getInvoiceListByMetadata($data);

            if (!empty($invoices->result)) {
                foreach ($invoices->result as $invoice) {

                    try {
                        Invoices::_()->checkCloseInvoiceConditions($invoice);
                    } catch (\Exception $exception) {
                        continue;
                    }

                    Fanapium::_()->closeInvoice([
                        'invoice_id' => $invoice->id,
                        '_token_' => $apiToken->api_token
                    ]);
                }
            }
        }

    }
}
