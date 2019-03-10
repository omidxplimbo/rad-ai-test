<?php

namespace App\Console\Commands;

use Fanap\Platform\shared\Police;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class sendSms extends Command
{

    const LIMITED = 100 ;


    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'sendSms:start';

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
        $rows = DB::table('sms_message_queues')
            ->where('status',0)
            ->limit(self::LIMITED)
            ->get();
        if($rows->isNotEmpty()){
            foreach ($rows as $row){
                if($row->type == 'police' ){
                    try {
                        $sessionResponse = Police::_()->generateSessionId();
                        if(!empty($sessionResponse->AuthenticateResult) && !empty($sessionResponse->AuthenticateResult->SessionID)){
                            $sessionId = $sessionResponse->AuthenticateResult->SessionID ;
                            Police::_()->sendEventInvoiceBatch([
                                'invoices' => [
                                    'EventID' => '' ,
                                    'Fee' => '' ,
                                    'PaymentStatus' => '' ,
                                    'Balance' => ''
                                ] ,
                                'sessionID' => $sessionId
                            ]);
                        }
                    } catch ( \Exception $e) {

                    }
                }else{

                }
            }
        }
    }
}
