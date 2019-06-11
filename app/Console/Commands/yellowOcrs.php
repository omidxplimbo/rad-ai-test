<?php

namespace App\Console\Commands;

use Fanap\Platform\Fanapium;
use Illuminate\Console\Command;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Cms\Packages\yellow_ocr\YellowOcr;
use Cms\Packages\traverse_ocr\TraverseOcr;

class yellowOcrs extends Command
{

    const LIMITED = 10;
    const LIMITDAY = 3;

    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'yellowOcrs:start';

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

    function traverseOcrStatus($id, $status)
    {
        return TraverseOcr::where('id', $id)->update(['status' => $status]);
    }

    function traverseOcrState($id, $status)
    {
        return TraverseOcr::where('id', $id)->update(['state' => $status]);
    }

    function yellowOcrStatus($ocr_id, $status)
    {
        return YellowOcr::where('ocr_id', $ocr_id)->update(['status' => $status]);
    }

    /**
     * Execute the console command.
     *
     * @return mixed
     */
    public function handle()
    {

        $yelowOcrs = TraverseOcr::where('state', 'pending')
            ->limit(self::LIMITED)
            ->get();
        foreach ($yelowOcrs as $row) {
            //call api
            $callApi = '';
            DB::beginTransaction();
            try {
                if ($callApi == 'ok') {
                    //its mean this license has cash and then  must Lower the money
                    $this->traverseOcrState($row->id, 'accept');
                    $this->traverseOcrStatus($row->id, 'white');
                    $this->yellowOcrStatus($row->id, 'accept');
                } elseif ($callApi == 'pending') {
                    $first_time = strtotime('+' . self::LIMITDAY . ' days', strtotime($yelowOcrs->created_at));
                    $checkPassedDate = Carbon::now()->timestamp;
                    if ($first_time < $checkPassedDate) {
                        $this->traverseOcrStatus($row->id, 'gray');
                        $this->yellowOcrStatus($row->id, 'reject');
                    }
                } elseif ($callApi == 'nok') {
                    $this->traverseOcrStatus($row->id, 'gray');
                    $this->yellowOcrStatus($row->id, 'reject');
                }
                DB::commit();
            } catch (\Exception $e) {
                DB::rollback();
            }
        }

    }
}
