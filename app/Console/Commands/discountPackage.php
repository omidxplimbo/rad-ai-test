<?php

namespace App\Console\Commands;

use Cms\Packages\traverser\TraverserLicense;
use Fanap\Platform\Fanapium;
use Illuminate\Console\Command;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class discountPackage extends Command
{

    const LIMITED = 5000 ;


    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'discountPackage:start';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'php artisan discountPackage:start';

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

    }


}
