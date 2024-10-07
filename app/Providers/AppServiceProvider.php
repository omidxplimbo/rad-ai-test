<?php

namespace App\Providers;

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
    }
}
