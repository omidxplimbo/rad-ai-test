<?php
$globalPrefix = config('cms.prefix');
$globalPrefix = $globalPrefix . '/operator_packages' ;
Route::group(['prefix' => $globalPrefix,'middleware' => ['acl_handler']], function () {
    Route::get('/', [
        'uses' => 'OperatorPackagePackageController@lists',
        'as' => 'operator_package_lists'
    ]);
    Route::post('/', [
        'uses' => 'OperatorPackagePackageController@store',
        'as' => 'operator_package_store'
    ]);
    Route::get('/{id}', [
        'uses' => 'OperatorPackagePackageController@edit',
        'as' => 'operator_package_edit'
    ]);
    Route::post('/{id}', [
        'uses' => 'OperatorPackagePackageController@update',
        'as' => 'operator_package_update'
    ]);
});
