<?php

namespace App\Console\Commands;

use Core\Packages\sub_business\PivotBusinesses;
use Core\Packages\temporary_business\TemporaryBusinesses;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class TempNotifUpdate extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'tempNotifUpdate:start';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        try {
            DB::beginTransaction();
            $getPivot = $this->getPivotBusiness();
            if (!empty($getPivot)) {
                foreach ($getPivot as $pivot) {
                    $this->updateTemp($pivot);
                }
            }

            DB::commit();
            $this->info("process successful");
        } catch (\Exception $exception) {
            $this->error("process unsuccessful");
            DB::rollBack();

        }
    }

    private function getPivotBusiness()
    {
        return PivotBusinesses::from('pivot_businesses as pivot')
            ->where('pivot.business_notif_sent', true)
            ->join('sub_businesses as sub', 'sub.id', '=', 'pivot.sub_business_id')
            ->join('parent_businesses as parent', 'parent.id', '=', 'pivot.parent_business_id')
            ->select([
                'parent.business_id as parentId',
                'sub.business_id as subId',
                'business_notif_sent',
                'sent_notif_at',
                'sender_notif_username'
            ])->get();

    }

    private function updateTemp($pivot)
    {
        $getTemp = TemporaryBusinesses::where('business_id', $pivot->subId)
            ->where('creator_business_id', $pivot->parentId)
            ->where('registered', true)
            ->first();
        if ($getTemp) {
            $getTemp->business_notif_sent = 1;
            $getTemp->sent_notif_at = $pivot->sent_notif_at;
            $getTemp->sender_notif_username = $pivot->sender_notif_username;
            $getTemp->save();
        }
    }
}
