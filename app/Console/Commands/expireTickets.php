<?php

namespace App\Console\Commands;

use Core\Packages\sub_business\PivotBusinesses;
use Fanap\Platform\Fanapium;
use Illuminate\Console\Command;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class expireTickets extends Command
{
    use Dispatchable;
    private $maxLimits = 50 ;

    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'expireTickets:start';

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
            return false;
        }

        if (empty($apiTokens)) {
            return false;
        }

        foreach ($apiTokens as $apiToken){
            $time = microtime(true);
            $compareDateTime = Carbon::now()->timezone('Asia/Tehran')->getTimestamp() ;
            $rows = Fanapium::_()->searchTimelineByMetadata(4096,[
                'field' => 'ticket.state' ,
                'is' => 'active' ,
                'and' => [
                    [
                        'field' => 'ticket.unix_endTime',
                        'lt' => $compareDateTime
                    ]
                ]
            ],['offset' => 0 , 'size' => $this->maxLimits, '_token_' => $apiToken->api_token]);

            if( $rows->hasError == true ){
                return $rows;
            }
            if(!empty($rows->result)){
                foreach ($rows->result as $row){
                    $data['tags'] = $row->tags;
                    if(!empty($row->metadata)){
                        $metaData = json_decode($row->metadata);
                        if(!empty($metaData->ticket)){
                            $metaData->ticket->state = 'expired' ;
                            $metaData->ticket->statusModifierUserId = 1815607 /* userId */;
                            $metaData->ticket->statusModifierId = 8154786 /* ssoId */;
                            $metaData->ticket->statusModifierDateime = time();
                            $data['metadata'] = json_encode([
                                'ticket' => $metaData->ticket
                            ]);
                            $data['name'] = $row->name;
                            $data['version'] = $row->version;
                            $data['content'] = $row->data;
                            $data['_token_'] = $apiToken->api_token;
                            $response = Fanapium::_()->createPost($data, $row->entityId);
                            if ($response->hasError == true) {
                                echo "Ticket EntityId : " . $row->entityId . "Ignore \n" ;
                                return $response;
                            }
                            echo "Ticket EntityId : " . $row->entityId . " Expired \n"  ;
                        }
                    }
                }
            }
//            echo " time : " . (microtime(true) - $time) . " s";
        }
    }
}
