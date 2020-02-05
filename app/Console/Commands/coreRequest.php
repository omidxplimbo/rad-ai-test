<?php

namespace App\Console\Commands;

use Fanap\Platform\shared\Police;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

use Fanap\Platform\Fanapium;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Input;

class coreRequest extends Command
{

    const LIMITED = 1000;


    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'coreRequest:start';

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
	for ($x = 1; $x <= 5; $x++) {
		$requestUrl = "http://91.208.165.80/srv/core/nzh/getUserProfile/";
		$ch = curl_init($requestUrl);
		//curl_setopt($ch, CURLOPT_CUSTOMREQUEST, "PUT");
		curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
		curl_setopt($ch, CURLOPT_TIMEOUT_MS, 20000);
		//curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($thing));
		//curl_setopt($ch, CURLOPT_HTTPHEADER, ["Authorization:Bearer {$this->argument('apiToken')}"]);
		curl_setopt($ch, CURLOPT_HTTPAUTH, CURLAUTH_BASIC);
		$response = curl_exec($ch);
		$err = curl_error($ch);
		curl_close($ch);
		if ($err) {
		    echo "[" . date("Y/m/d H:i:s") . "] $err\n";
		} else {
		    echo "[" . date("Y/m/d H:i:s") . "] $response\n";
		}
		if ($x < 5){
			sleep(12);
		}
	}
    }
}
