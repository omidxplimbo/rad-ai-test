<?php

namespace App\Providers;

use Illuminate\Support\Facades\Schema;
use Illuminate\Support\ServiceProvider;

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
        $hostname = gethostname();
        $serverIp = gethostbyname($hostname);
        $serverIpSeperateArray = explode('.', $serverIp);
        $id = end($serverIpSeperateArray) . uniqid();
        $_SERVER["parentId"] = $id;
        Schema::defaultStringLength(191);
    }
}
