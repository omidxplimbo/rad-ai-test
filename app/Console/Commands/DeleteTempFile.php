<?php

namespace App\Console\Commands;

use Exception;
use Illuminate\Console\Command;
use Carbon\Carbon;
class DeleteTempFile extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'deleteTempFile:start';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    protected $deleteMinutes  = 30;
    protected $tempFolder  = 'temp';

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
        if (\Storage::exists($this->tempFolder)) {
            $files = \Storage::allDirectories($this->tempFolder);
            foreach ($files as $value) {
                $route = explode('/', $value);
                if (isset($route[1])) {
                    $fileName = explode('-', $route[1]);
                    if (isset($fileName[0])) {
                        $foderCreateTime = Carbon::createFromTimestamp(strtotime("+{$this->deleteMinutes} minutes", $fileName[0]))->format('Y-m-d H:i:s');
                        $nowTime = Carbon::createFromTimestamp( strtotime(now()))->format('Y-m-d H:i:s');
                        if($foderCreateTime<$nowTime){
                            \Storage::deleteDirectory($value);
                            $this->info('delete file => '.$value);
                        }
                    }
                }
            }
        }
    }
}
