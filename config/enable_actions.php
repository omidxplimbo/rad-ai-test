<?php

/*
 *
 * Using of this feature depended on:
 *  - add enable_acl_handler middleware to their api route
 *  - add route action to actions array
 *  - add name if not exist to route name
 *  - translate name in role config
 *  - remove both role name and role actions if exist in access deny in role config
 *
 *
 * To remove action from this config and validate in role permissions in user roles and user current:
 *    - remove action from actions array Or remove enable_acl_handler middleware from their api route
 *    - add action to disableActions array
 *
 * If you want to remove all actions from specific client, you should remove client id from clients array
*/
return [

    'clients' => [
        '676ccqa26c4dd390c6dbf690c42626'
    ],
    'actions' => [
        'Core\Packages\services\src\controllers\ServicePackageController@enable_lists',
        'Core\Packages\services\src\controllers\ServicePackageController@edit_enable',
        'Core\Packages\services\src\controllers\ServicePackageController@product_list',
        'Core\Packages\tag\src\controllers\TagPackageController@tagsEnableLists',
        'Core\Packages\tickets\src\controllers\TicketPackageController@getTicketUser',

    ],
    'disableActions' => [
    ]
];
