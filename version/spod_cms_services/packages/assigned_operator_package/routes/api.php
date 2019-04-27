<?php
$globalPrefix = config('cms.prefix');
$globalPrefix = $globalPrefix . '/assigned_operator_packages' ;
Route::group(['prefix' => $globalPrefix,'middleware' => ['acl_handler']], function () {
    Route::get('/assign_operator_report', [
        'uses' => 'AssignedOperatorPackageController@assignOperatorReport',
        'as' => 'assigned_operator_package_assign_operator_report'
    ]);
    Route::get('/check_operates', [
        'uses' => 'AssignedOperatorPackageController@listCheckOperates',
        'as' => 'assigned_operator_package_list_check_operates'
    ]);
    Route::get('/', [
        'uses' => 'AssignedOperatorPackageController@lists',
        'as' => 'assigned_operator_package_lists'
    ]);
    Route::post('/', [
        'uses' => 'AssignedOperatorPackageController@store',
        'as' => 'assigned_operator_package_store'
    ]);
    Route::post('/status', [
        'uses' => 'AssignedOperatorPackageController@status',
        'as' => 'assigned_operator_package_status'
    ]);
    Route::post('/end_of_work', [
        'uses' => 'AssignedOperatorPackageController@end_of_work',
        'as' => 'assigned_operator_package_end_of_work'
    ]);
    Route::get('/{id}', [
        'uses' => 'AssignedOperatorPackageController@edit',
        'as' => 'assigned_operator_package_edit'
    ]);
    Route::post('/{id}', [
        'uses' => 'AssignedOperatorPackageController@update',
        'as' => 'assigned_operator_package_update'
    ]);

});
