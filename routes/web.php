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

use Illuminate\Support\Facades\Artisan;

Route::group(['prefix' => '/jobs/'], function () {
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
    $process = new Process(['ls', '-lsa']);
    $process->start();

    foreach ($process as $type => $data) {
        if ($process::OUT === $type) {
            echo "\nRead from stdout: ".$data;
        } else { // $process::ERR === $type
            echo "\nRead from stderr: ".$data;
        }
    }
//    dd(exec('vendor/zircote/swagger-php/bin/swagger spod_cms_services/'));
//    exec("vendor/zircote/swagger-php/bin/swagger spod_cms_services/");
//    file_get_contents("vendor/zircote/swagger-php/bin/swagger spod_cms_services/");
//    return file_get_contents(base_path('spod_cms_services/swagger.json'));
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
