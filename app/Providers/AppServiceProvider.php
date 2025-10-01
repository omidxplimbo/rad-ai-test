<?php

namespace App\Providers;

use Carbon\Carbon;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\URL;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        //
    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {

        if (env('APP_ENV') != 'local') {
            URL::forceScheme('https');
        }

        $hostname = gethostname();
        $serverIp = gethostbyname($hostname);
        $serverIpSeperateArray = explode('.', $serverIp);
        $id = end($serverIpSeperateArray) . uniqid();
        $_SERVER["parentId"] = $id;
        Schema::defaultStringLength(191);

        \DB::listen(function ($query) use ($id) {

            $dbQueryLog = [
                'uniqeId' => uniqid(),
                'responseTime' => $query->time / 1000,
                'userId' => null,
                'ssoId' => null,
                'id' => $id,
                'parentId' => $id,
                'type' => 'dbQueryLog',
                'data' => json_encode($query->sql, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE),
                'headers' => null,
                'client_id' => urlencode(request()->header('client-id')),
                'access_token' => "",
                'requestUrl' => request()->getPathInfo(),
                'date' => Carbon::now("Asia/Tehran")->format("Y/m/d H:i:s.u"),
                'ip' => request()->ip(),
                'real_ip' => @$_SERVER['HTTP_X_REAL_IP'],
                'method' => !empty(request()->method()) ? request()->method() : '',
                'timestamp' => Carbon::now("Asia/Tehran")->format("Y/m/d H:i:s"),
            ];

            try {
                if (!empty($query->time)) {
                    $requestLogFile = storage_path('logs/requestLogger.log');
                }

                file_put_contents($requestLogFile, json_encode($dbQueryLog, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) . "\n", FILE_APPEND);
            } catch (\Exception $exception) {
            }
        });
    }
}
