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

use App\Http\Controllers\DeploymentBusinessController;
use App\Http\Controllers\DeploymentProcessController;

use Illuminate\Routing\Router;
use Illuminate\Support\Facades\Artisan;

Route::group(['prefix' => '/jobs/'], function () {
    Route::get('expire_tickets', function () {
        Artisan::call('expireTickets:start');
    });
    Route::get('self_declaration', function () {
        Artisan::call('traverser:selfDeclaration');
    });
    Route::get('sms_classification', function (\Illuminate\Http\Request $request) {
        Artisan::call('smsClassification:start', [
            'counter' => $request->get('counter')
        ]);
    });
    Route::get('no_self_declaration', function () {
        Artisan::call('traverser:noSelfDeclaration');
    });

    Route::get('repair_invoice', function () {
        Artisan::call('repair:invoice');
    });
    Route::get('add_things', function () {
        Artisan::call('addThings:start', [
            'apiToken' => '1752efd76f184713a477ad9437369e97'
        ]);
    });
    Route::get('check_operates', function () {
        Artisan::call('checkOperate:start');
    });
    Route::get('pod_invoices', function () {
        Artisan::call('podInvoice:start');
    });
    Route::get('send_sms', function () {
        Artisan::call('sendSms:start');
    });
    Route::get('unassigned_tags', function () {
        Artisan::call('unassignedTag:start');
    });
    Route::get('black_traverse_invoices', function () {
        Artisan::call('blackTraverseInvoice:start');
    });
    Route::get('pay_back', function () {
        Artisan::call('payBack:start');
    });
    Route::get('check_operate_classification', function (\Illuminate\Http\Request $request) {
        Artisan::call('checkOperateClassification:start', [
            'counter' => $request->get('counter')
        ]);
    });
    Route::get('assgined_to_classification', function (\Illuminate\Http\Request $request) {
        Artisan::call('assginedToClassification:start', [
            'counter' => $request->get('counter')
        ]);
    });
    Route::get('assgined_to_classification_status', function (\Illuminate\Http\Request $request) {
        Artisan::call('assginedToClassificationStatus:start', [
            'counter' => $request->get('counter')
        ]);
    });
    Route::get('self_declaration_to_pay_back', function (\Illuminate\Http\Request $request) {
        Artisan::call('selfDeclarationToPayBack:start', [
            'counter' => $request->get('counter')
        ]);
    });

});
Route::get('swagger', function () {
die(file_get_contents(storage_path('api-docs/api-docs.json')));
});


Route::get('police', function (\Illuminate\Http\Request $request) {
    Artisan::call('police:start', [
        'license' => $request->get('license')
    ]);
});
Route::get('text', function (\Illuminate\Http\Request $request) {
    Artisan::call('text:start', [
        'license' => $request->get('license')
    ]);
});


Route::get("/deployment" , 'DeploymentBusinessController@starter')->name("deployment_starter");


Route::group(['prefix' => 'deployment-business'], function () {
    Route::get('/', [
        'uses' => 'DeploymentBusinessController@index',
        'as' => 'deployment_business_index'
    ]);
    Route::get('/create', [
        'uses' => 'DeploymentBusinessController@create',
        'as' => 'deployment_business_create'
    ]);
    Route::post('/', [
        'uses' => 'DeploymentBusinessController@store',
        'as' => 'deployment_business_store'
    ]);
    Route::get('/{id}', [
        'uses' => 'DeploymentBusinessController@view',
        'as' => 'deployment_business_view'
    ]);
    Route::post('/{id}', [
        'uses' => 'DeploymentBusinessController@update',
        'as' => 'deployment_business_update'
    ]);
});


Route::group(['prefix' => 'deployment-process'], function () {
    Route::get('/', [
        'uses' => 'DeploymentProcessController@index',
        'as' => 'deployment_process_index'
    ]);
    Route::get('/create', [
        'uses' => 'DeploymentProcessController@create',
        'as' => 'deployment_process_create'
    ]);
    Route::post('/', [
        'uses' => 'DeploymentProcessController@store',
        'as' => 'deployment_process_store'
    ]);

    Route::get('/running', [
        'uses' => 'DeploymentProcessController@running',
        'as' => 'deployment_process_running'
    ]);


    Route::get('/variables/create/{id}', [
        'uses' => 'DeploymentProcessController@create_variables',
        'as' => 'deployment_process_create_variables'
    ]);
    Route::get('/variables/delete/{id}', [
        'uses' => 'DeploymentProcessController@remove',
        'as' => 'deployment_process_variables_delete'
    ]);
    Route::get('/variables/{id}', [
        'uses' => 'DeploymentProcessController@variables',
        'as' => 'deployment_process_variables'
    ]);

    Route::post('/variables/{id}', [
        'uses' => 'DeploymentProcessController@variables_store',
        'as' => 'deployment_process_variables_store'
    ]);

    Route::get('/{id}', [
        'uses' => 'DeploymentProcessController@view',
        'as' => 'deployment_process_view'
    ]);
    Route::post('/{id}', [
        'uses' => 'DeploymentProcessController@update',
        'as' => 'deployment_process_update'
    ]);
});


