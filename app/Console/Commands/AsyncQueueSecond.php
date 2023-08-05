<?php

namespace App\Console\Commands;

use App\Http\Helper\AsyncQeueHelper;
use Illuminate\Console\Command;

class AsyncQueueSecond extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'asyncQueueSecond:start';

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
        $asyncHelper = new AsyncQeueHelper();

        $stomp = $asyncHelper->openConnection();

        while (true) {

            $asyncHelper->runner($stomp);

        }

    }
}
