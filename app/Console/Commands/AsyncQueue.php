<?php

namespace App\Console\Commands;

use App\Http\Helper\AsyncQeueHelper;
use Illuminate\Console\Command;

class AsyncQueue extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'asyncQueue:start';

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

    public function handle()
    {
        $asyncHelper = new AsyncQeueHelper();

        while (true) {

            $asyncHelper->runner();

        }

    }
}
