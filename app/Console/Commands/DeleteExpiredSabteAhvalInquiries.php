<?php

namespace App\Console\Commands;

use Carbon\Carbon;
use Core\Packages\inquiry\src\Models\SabteAhvalInquiry;
use Core\Packages\inquiry\src\Models\ShahkarInquiry;
use Illuminate\Console\Command;

class DeleteExpiredSabteAhvalInquiries extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'deleteExpiredSabteAhvalInquiries:start';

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
        SabteAhvalInquiry::where('created_at', '<', now()->subHours(72))
            ->chunkById(100, function ($records) {
                foreach ($records as $record) {
                    $record->delete();
                }
            });


    }
}
