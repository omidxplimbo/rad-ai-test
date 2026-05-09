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

use GuzzleHttp\Client;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Route;


Route::get("/", function () {
    return response(["result" => "CoreCms Api Services"]);
});


Route::group(['prefix' => '/jobs/'], function () {

//    Route::get('close-invoices', function () {
//        Artisan::call('closeInvoices:start');
//    });
//
//    Route::get('expire_tickets', function () {
//        Artisan::call('expireTickets:start');
//    });
//
//    Route::get('run_unused_ticket_expire', function () {
//        Artisan::call('expireUnusedTickets:start');
//    });
//
//    Route::get('pivot-custom', function () {
//        Artisan::call('pivotCustom:start');
//    });
//
//    Route::get('sub-custom', function () {
//        Artisan::call('subCustom:start');
//    });
//    Route::get('parent-custom', function () {
//        Artisan::call('parentCustom:start');
//    });
//
//    Route::get('assign-multi-invoice-shares-to-post', function () {
//        Artisan::call('assignMultiInvoiceSharesToPost:start');
//    });
//
//    Route::get('/schedule', function () {
//        Artisan::call('schedule:start');
//    });
//
//    Route::get('cancel-invoices', function () {
//        Artisan::call('cancelInvoices:start');
//    });
//
//    Route::get('cancel-tickets', function () {
//        Artisan::call('cancelTickets:start');
//    });
//
//    Route::get('issue-offline-invoices', function () {
//        Artisan::call('issueOfflineInvoices:start');
//    });
//
//    Route::get('issue-offline-tickets', function () {
//        Artisan::call('issueOfflineTickets:start');
//    });
//
//    Route::get('pay-offline-invoices', function () {
//        Artisan::call('payOfflineInvoices:start');
//    });
//
//    Route::get('pos-sync-retry', function () {
//        Artisan::call('PosSyncRetry:start');
//    });
//
//    Route::get('reduce-invoices', function () {
//        Artisan::call('reduceInvoices:start');
//    });
//
//    Route::get('temp-businesses-update-name', function () {
//        Artisan::call('tempBusinesses:updateName');
//    });
//
//    Route::get('temp-notif-update', function () {
//        Artisan::call('tempNotifUpdate:start');
//    });
//
//    Route::get('sub-name', function () {
//        Artisan::call('sub:name');
//    });
//
//
//    Route::group(['prefix' => 'dumps'], function () {
//        Route::get('/import/contents', function () {
//            Artisan::call('podImportContents:start');
//        });
//
//        Route::get('/import/contents/status', function () {
//            Artisan::call('podImportContentsStatus:start');
//        });
//    });

    //    Route::get('/temp/sub/custom', function () {
//
//        Artisan::call('subCustomTemp:start');
//
//        return (object)[
//            'hasError' => false,
//            'count' => 0,
//            'result' => 'All custom posts has been updated!'
//
//        ];
//
//    });

//    Route::get('sms_classification', function (\Illuminate\Http\Request $request) {
//        Artisan::call('smsClassification:start', [
//            'counter' => $request->get('counter')
//        ]);
//    });

//     Route::get('no_self_declaration', function () {
//        Artisan::call('traverser:noSelfDeclaration');
//    });

//    Route::get('self_declaration', function () {
//        Artisan::call('traverser:selfDeclaration');
//    });

//    Route::get('repair_invoice', function () {
//        Artisan::call('repair:invoice');
//    });
//    Route::get('add_things', function () {
//        Artisan::call('addThings:start', [
//            'apiToken' => '1752efd76f184713a477ad9437369e97'
//        ]);
//    });
//    Route::get('check_operates', function () {
//        Artisan::call('checkOperate:start');
//    });
//    Route::get('pod_invoices', function () {
//        Artisan::call('podInvoice:start');
//    });
//    Route::get('send_sms', function () {
//        Artisan::call('sendSms:start');
//    });
//    Route::get('unassigned_tags', function () {
//        Artisan::call('unassignedTag:start');
//    });
//    Route::get('black_traverse_invoices', function () {
//        Artisan::call('podInvoice:start');
//    });
//    Route::get('pay_back', function () {
//        Artisan::call('payBack:start');
//    });
//    Route::get('check_operate_classification', function (\Illuminate\Http\Request $request) {
//        Artisan::call('checkOperateClassification:start', [
//            'counter' => $request->get('counter')
//        ]);
//    });
//    Route::get('assgined_to_classification', function (\Illuminate\Http\Request $request) {
//        Artisan::call('assginedToClassification:start', [
//            'counter' => $request->get('counter')
//        ]);
//    });
//    Route::get('assgined_to_classification_status', function (\Illuminate\Http\Request $request) {
//        Artisan::call('assginedToClassificationStatus:start', [
//            'counter' => $request->get('counter')
//        ]);
//    });
//    Route::get('self_declaration_to_pay_back', function (\Illuminate\Http\Request $request) {
//        Artisan::call('selfDeclarationToPayBack:start', [
//            'counter' => $request->get('counter')
//        ]);
//    });

    //    Route::get('/redis/igs/set', function () {
//
//        set_time_limit(0);
//        Artisan::call('setHomatFieldsInRedis:start');
//
//        return (object)[
//            'hasError' => false,
//            'count' => 0,
//            'result' => 'Set homat fields in redis'
//        ];
//
//    });
//
//    Route::get('/redis/igs/delete', function () {
//
//        Fanapium::_()->delCache('igFields');
//
//        return (object)[
//            'hasError' => false,
//            'count' => 0,
//            'result' => 'Delete homat fields in redis'
//
//        ];
//
//    });
//    Route::get('/redis/igs', function () {
//
//        $cache = Fanapium::_()->getCache('igFields');
//        $igs = json_decode($cache);
//
//        return (object)[
//            'hasError' => false,
//            'count' => count((array)$igs),
//            'result' => $igs
//        ];
//
//    });
});

Route::get('swagger', function () {
    die(file_get_contents(storage_path('api-docs/api-docs.json')));
})->middleware('limitedIp');

Route::get("refactor-swagger-new", function () {
    $notBody = [];
    try {
        $data = json_decode(file_get_contents(storage_path('api-docs/api-docs.json')), true, 512, JSON_THROW_ON_ERROR);
    } catch (\Exception $exception) {
        return response()->json();
    }

    if (!empty($data['paths'])) {

        foreach ($data['paths'] as $key => &$path) {

            foreach ($path as $method => &$endpoint) {

                if (isset($endpoint['parameters'])) {
                    if ($method == 'get') {
                        foreach ($endpoint["parameters"] as $pm => $parameter) {
                            if (!empty($parameter['schema']['type']) && $parameter['schema']['type'] === 'array') {
                                if (!str_ends_with($parameter['name'], '[]')) {
                                    $parameter['name'] .= '[]';
                                }
                            }
                            if (!isset($parameter["required"])) {
                                $parameter["required"] = false;
                            }
                            $endpoint['parameters'][$pm] = $parameter;
                        }
                    } else {
                        $beforeRequestBody = $endpoint['requestBody'] ?? [];

                        $requestBody = [
                            'required' => true,
                            'content' => [
                                'application/json' => [
                                    'schema' => [
                                        'properties' => [],
                                    ],
                                ],
                            ],
                        ];

                        foreach ($endpoint['parameters'] as $p => $parameter) {
                            if ($parameter['in'] === 'query') {
                                $name = $parameter['name'];
                                $type = $parameter['schema']['type'] ?? "";

                                if (isset($parameter['schema']['enum'])) {
                                    $requestBody['content']['application/json']['schema']['properties'][$name] = [
                                        'type' => 'string',
                                        'enum' => $parameter['schema']['enum'],
                                    ];
                                } elseif ($type === 'array') {
                                    if (!str_ends_with($name, '[]')) {
                                        $name .= '[]';
                                    }
                                    $requestBody['content']['application/json']['schema']['properties'][$name] = [
                                        'type' => 'array',
                                        'items' => [
                                            'type' => $parameter['schema']['items']['type'] ?? null,
                                        ],
                                    ];
                                } else {
                                    $requestBody['content']['application/json']['schema']['properties'][$name] = [
                                        'type' => $type,
                                    ];
                                }

                                unset($endpoint['parameters'][$p]);
                            } else {
                                if (!isset($parameter['required'])) {
                                    $parameter['required'] = false;
                                }
                                $notBody[] = $parameter;
                            }
                        }

                        if (!empty($notBody)) {
                            $endpoint['parameters'] = $notBody;
                        } else {
                            unset($endpoint['parameters']);
                        }

                        if (!empty($requestBody['content']['application/json']['schema']['properties']) || !empty($beforeRequestBody['content']['application/json']['schema']['properties'] ?? [])) {
                            if (!empty($beforeRequestBody)) {
                                if (empty($beforeRequestBody['content']['application/json'] ?? [])) {
                                    $key = array_key_first($beforeRequestBody['content']);
                                    $beforeRequestBody['content']['application/json']['schema']['properties'] = $beforeRequestBody['content'][$key]['schema']['properties'];
                                }
                                $requestBody['content']['application/json']['schema']['properties'] = array_merge(
                                    $requestBody['content']['application/json']['schema']['properties'],
                                    $beforeRequestBody['content']['application/json']['schema']['properties']
                                );
                            }
                            $endpoint['requestBody'] = $requestBody;
                        }
                        $notBody = [];
                    }
                }

                if (isset($endpoint['requestBody']) && !empty($endpoint['requestBody']['content'])) {
                    foreach ($endpoint['requestBody']['content'] as $contentKey => &$contentType) {
                        $updatedProperties = [];
                        foreach ($contentType['schema']['properties'] as $item => $properties) {
                            if (!empty($properties['type']) && $properties['type'] === 'array') {
                                if (!str_ends_with($item, '[]')) {
                                    $item .= '[]';
                                }
                            }
                            $updatedProperties[$item] = $properties;
                        }
                        $contentType['schema']['properties'] = $updatedProperties;
                    }
                }
            }
        }
    }

    return response()->json($data);
})->middleware('limitedIp');

Route::get("refactor-swagger", function () {

    $httpHelper = new Client();

    $request = $httpHelper->get('http://api.qc.cms.test/docs/api-docs.json');

    $response = json_decode($request->getBody(), true);
    if (!empty($response["paths"])) {

        foreach ($response["paths"] as $p => $methods) {

            foreach ($methods as $m => $method) {

                if (!empty($method["parameters"])) {
                    foreach ($method["parameters"] as $pm => $parameter) {
                        if (!isset($parameter["required"])) {
                            $parameter["required"] = false;
                        }
                        $method["parameters"][$pm] = $parameter;
                    }
                }

                $methods[$m] = $method;
            }

            $response["paths"][$p] = $methods;
        }

    }

    return response()->json($response);

})->middleware('limitedIp');

//
//Route::get('police', function (\Illuminate\Http\Request $request) {
//    Artisan::call('police:start', [
//        'license' => $request->get('license')
//    ]);
//});
//Route::get('text', function (\Illuminate\Http\Request $request) {
//    Artisan::call('text:start', [
//        'license' => $request->get('license')
//    ]);
//});


//Route::get("/deployment", 'BusinessController@starter')->name("starter");

//Route::group(['prefix' => 'businesses'], function () {
//    Route::get('/', [
//        'uses' => 'BusinessController@index',
//        'as' => 'business_deploy_index'
//    ]);
//    Route::get('/create', [
//        'uses' => 'BusinessController@create',
//        'as' => 'business_deploy_create'
//    ]);
//    Route::post('/', [
//        'uses' => 'BusinessController@store',
//        'as' => 'business_deploy_store'
//    ]);
//    Route::get('/{id}', [
//        'uses' => 'BusinessController@view',
//        'as' => 'business_deploy_view'
//    ]);
//    Route::post('/{id}', [
//        'uses' => 'BusinessController@update',
//        'as' => 'business_deploy_update'
//    ]);
//});

//Route::group(['prefix' => 'collections'], function () {
//    Route::get('/', [
//        'uses' => 'CollectionController@index',
//        'as' => 'collection_deploy_index'
//    ]);
//    Route::get('/create', [
//        'uses' => 'CollectionController@create',
//        'as' => 'collection_deploy_create'
//    ]);
//    Route::post('/', [
//        'uses' => 'CollectionController@store',
//        'as' => 'collection_deploy_store'
//    ]);
//    Route::get('/{id}', [
//        'uses' => 'CollectionController@view',
//        'as' => 'collection_deploy_view'
//    ]);
//    Route::post('/{id}', [
//        'uses' => 'CollectionController@update',
//        'as' => 'collection_deploy_update'
//    ]);
//});

//Route::group(['prefix' => 'processes'], function () {
//
//    Route::get('/running', [
//        'uses' => 'ProcessController@running',
//        'as' => 'process_running'
//    ]);
//
//    Route::get('/', [
//        'uses' => 'ProcessController@index',
//        'as' => 'process_index'
//    ]);
//    Route::get('/create', [
//        'uses' => 'ProcessController@create',
//        'as' => 'process_create'
//    ]);
//
//    Route::get('/multiple', [
//        'uses' => 'ProcessController@multiple',
//        'as' => 'process_multiple'
//    ]);
//
//    Route::post('/', [
//        'uses' => 'ProcessController@store',
//        'as' => 'process_store'
//    ]);
//
//    Route::get('/{id}', [
//        'uses' => 'ProcessController@view',
//        'as' => 'process_view'
//    ]);
//
//    Route::post('/{id}', [
//        'uses' => 'ProcessController@update',
//        'as' => 'process_update'
//    ]);
//});

//Route::group(['prefix' => 'variables'], function () {
//
//    Route::get('/', [
//        'uses' => 'VariableController@index',
//        'as' => 'variables_index'
//    ]);
//
//    Route::get('/create', [
//        'uses' => 'VariableController@create',
//        'as' => 'variables_create'
//    ]);
//
//    Route::get('/create/bulk', [
//        'uses' => 'VariableController@bulk',
//        'as' => 'variables_bulk'
//    ]);
//
//    Route::get('/delete/{id}', [
//        'uses' => 'VariableController@remove',
//        'as' => 'variables_delete'
//    ]);
//
//
//    Route::get('/reset/{id}/{status}', [
//        'uses' => 'VariableController@resetStatus',
//        'as' => 'variables_reset'
//    ]);
//
//    Route::post('/bulk-success/{status}', [
//        'uses' => 'VariableController@bulkUpdate',
//        'as' => 'variables_bulk_update'
//    ]);
//
//
//    Route::get('/argument/{id}', [
//        'uses' => 'VariableController@arguments',
//        'as' => 'variables_argument'
//    ]);
//
//    Route::get('/{id}', [
//        'uses' => 'VariableController@view',
//        'as' => 'variables_view'
//    ]);
//
//    Route::post('/', [
//        'uses' => 'VariableController@store',
//        'as' => 'variables_store'
//    ]);
//
//    Route::post('/{id}', [
//        'uses' => 'VariableController@update',
//        'as' => 'variables_update'
//    ]);
//});

//Route::group(['prefix' => 'drives_package'], function(){
//    Route::put('stream_callback', "DrivesController@staticLink");
//});


