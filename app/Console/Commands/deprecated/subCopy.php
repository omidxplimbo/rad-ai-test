<?php

namespace App\Console\Commands\deprecated;

use Core\Packages\sub_business\PivotBusinesses;
use Core\Packages\sub_business\SubBusinesses;
use Illuminate\Console\Command;

class subCopy extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'sub:start';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Copy name and description from sub table to pivot table';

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
        $getAllSub = SubBusinesses::all()->toArray();

        if (!empty($getAllSub)) {
            try {
                foreach ($getAllSub as $item) {
                    PivotBusinesses::where('sub_business_id', $item['id'])
                        ->update(['alternative_name' => $item['name'], 'alternative_description' => $item['description']]);
                }
                $this->info('Successful Copy');
            } catch (\Exception $exception) {
                $this->error('Unsuccessful Copy');
            }

        }
    }
}
