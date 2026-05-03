<?php

namespace App\Console\Commands;

use Carbon\Carbon;
use Core\Packages\sub_business\PivotBusinesses;
use Core\Packages\tms\PosSync;
use Core\Packages\tms\PosSyncLog;
use Illuminate\Bus\Queueable;
use Illuminate\Console\Command;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\DB;

class PosSyncRetry extends Command
{
    use Dispatchable, Queueable, SerializesModels;

    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'PosSyncRetry:start';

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
        $start = Carbon::parse(date('Y-m-d') . ' 00:00:00', 'Asia/Tehran')->timestamp;
        $end = Carbon::parse(date('Y-m-d') . ' 23:59:59', 'Asia/Tehran')->timestamp;
        $records = PosSyncLog::where('requested_at', '>=', $start)
            ->where('requested_at', '<', $end)
            ->get();

        foreach ($records as $record) {
            try {
                $apiToken = PivotBusinesses::where('client_id', $record->client_id)
                    ->first('api_token')
                    ->api_token;

                config(['oauth.api_token' => $apiToken]);
                config(['oauth.client_id' => $record->client_id]);

                PosSync::_()->store($record->toArray(), $record);
            } catch (\Exception $exception) {

            }

        }
    }
}
