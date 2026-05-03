<?php

namespace App\Console\Commands\deprecated;

use Illuminate\Console\Command;
use function request;

class PasswordLimitation extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:password-limitation';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    /**
     * Execute the console command.
     */
    public function handle()
    {

        $username = request()->header("username");

        $password = request()->header("password");

        if(empty($username) || empty($password)){
            return (object)[
                'hasError' => true,
                "message" => ["لطفا نام کاربری و رمز را وارد نمایید"],
                'result' => [],
            ];
        }

        if($username != "pod.headless.cms"){
            return (object)[
                'hasError' => true,
                "message" => ["نام کاربری ارسال شده صحیح نمی‌باشد"],
                'result' => [],
            ];
        }


        if($password != "Cms-AttRes@#$1404"){
            return (object)[
                'hasError' => true,
                "message" => ["رمز عبور ارسال شده صحیح نمی‌باشد"],
                'result' => [],
            ];
        }

    }
}
