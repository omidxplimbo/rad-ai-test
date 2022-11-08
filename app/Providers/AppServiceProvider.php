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
        $serverIpSeperateArray = explode('.', request()->server('SERVER_ADDR'));
        $id = end($serverIpSeperateArray) . uniqid();
        $_SERVER["parentId"] = $id;
        Schema::defaultStringLength(191);
    }
}
