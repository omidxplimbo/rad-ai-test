<?php
$globalPrefix = config('cms.prefix');
$globalPrefix = $globalPrefix . '/operators' ;
Route::group(['prefix' => $globalPrefix , 'middleware' => ['acl_handler'] ], function () {
    Route::get('/', [
        'uses' => 'OperatorPackageController@lists',
        'as' => 'operator_lists'
    ]);
    Route::post('/', [
        'uses' => 'OperatorPackageController@store',
        'as' => 'operator_store'
    ]);
    Route::get('/{id}', [
        'uses' => 'OperatorPackageController@edit',
        'as' => 'operator_edit'
    ]);
    Route::post('/{id}', [
        'uses' => 'OperatorPackageController@update',
        'as' => 'operator_update'
    ]);
});
