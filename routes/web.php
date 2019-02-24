<?php

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

// selfDeclaration


Route::group(['prefix' => '/jobs/'], function () {
    Route::get('self_declaration', function () {
        \Illuminate\Support\Facades\Artisan::call('traverser:selfDeclaration');
    });
    Route::get('no_self_declaration', function () {
        \Illuminate\Support\Facades\Artisan::call('traverser:noSelfDeclaration');
    });
    Route::get('add_things', function () {
        \Illuminate\Support\Facades\Artisan::call('addThings:start',[
            'apiToken' => '1752efd76f184713a477ad9437369e97'
        ]);
    });
    Route::get('check_operates', function () {
        \Illuminate\Support\Facades\Artisan::call('checkOperate:start');
    });
    Route::get('send_sms', function () {
        \Illuminate\Support\Facades\Artisan::call('sendSms:start');
    });
    Route::get('unassigned_tags', function () {
        \Illuminate\Support\Facades\Artisan::call('unassignedTag:start');
    });
});
