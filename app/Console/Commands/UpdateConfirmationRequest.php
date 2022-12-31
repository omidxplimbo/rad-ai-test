<?php

namespace App\Console\Commands;

use Core\Packages\temporary_business\TemporaryBusinesses;
use Fanap\Platform\Fanapium;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class UpdateConfirmationRequest extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'tempBusinessUpdate:start';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Update confirmation request in temporary business';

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
        // init
        $status = [
            'BUSINESS_REQUEST_CONFIRMATION_NEW' => 'pending',
            'BUSINESS_REQUEST_CONFIRMATION_CONFIRMED' => 'confirmed',
            'BUSINESS_REQUEST_CONFIRMATION_CANCELED' => 'canceled',
            'BUSINESS_REQUEST_CONFIRMATION_REJECTED' => 'rejected'
        ];
        try {
            DB::beginTransaction();

            $tempBusinesses = TemporaryBusinesses::where('registered', 0)
                ->where('confirmation_request_id', '!=', null)
                ->where('confirmation_request', '=', 'pending')
                ->get(['id', 'api_token', 'confirmation_request', 'confirmation_request_id'])->toarray();



            if (!empty($tempBusinesses)) {
                $process = [];
                $url = Fanapium::_()->getFanapiumServices()['businessRequestConfirmationList'];

                // create request
                foreach ($tempBusinesses as $tempBusiness) {
                    $process[$tempBusiness['id']] = [
                        'url' => $url,
                        'data' => [
                            'size' => 1,
                            'offset' => 0,
                            '_token_' => $tempBusiness['api_token']
                        ]
                    ];
                }
                $response = Fanapium::_()->guzzleRequestsAsync($process, true);
                $podResponse = [];

                // create response
                foreach ($response as $key => $value) {
                    if ($value->hasError != true) {
                        if (!empty($value->result)) {
                            $podResponse[$key] = [
                                'confirmation_request_id' => $value->result[0]->id,
                                'confirmation_request' => $status[$value->result[0]->status],
                            ];
                        }
                    }
                }

                // update database
                foreach ($podResponse as $key => $value) {
                    TemporaryBusinesses::where('id', $key)
                        ->where('confirmation_request_id', $value['confirmation_request_id'])
                        ->where('confirmation_request', '!=', $value['confirmation_request'])
                        ->update([
                            'confirmation_request_id' => $value['confirmation_request_id'],
                            'confirmation_request' => $value['confirmation_request'],
                        ]);
                }
                DB::commit();

            }

            $this->info('Process successful');

        } catch (\Exception $exception) {
            DB::rollBack();
            $this->error('Process unsuccessful');
        }

    }
}
