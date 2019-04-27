<?php
return [
    'controllers' => [
        'namespace' => 'Cms\\System\\Http\\Controllers'
    ],
    'packages_controllers' => [
        'namespace' => 'Cms\\Packages'
    ],
    'local' => 'fa',
    'packages' => [
        \Cms\Packages\self_declaration\SelfDeclarationServiceProvider::class,
        \Cms\Packages\gateway\GatewayServiceProvider::class,
        \Cms\Packages\vehicle\VehicleServiceProvider::class,
        \Cms\Packages\issuer\IssuerServiceProvider::class,
        \Cms\Packages\tsp_config\TspConfigServiceProvider::class,
        \Cms\Packages\traverser_state\TraverserStateServiceProvider::class,
        \Cms\Packages\toll_price\TollPriceServiceProvider::class,
        \Cms\Packages\traverse_ocr\TraverseOcrServiceProvider::class,
        \Cms\Packages\license_tag\LicenseTagServiceProvider::class,
        \Cms\Packages\call_check_operate\CallCheckOperateServiceProvider::class,
        \Cms\Packages\gateway_vehicle\GatewayVehicleServiceProvider::class,
        \Cms\Packages\gateway_share\GatewayShareServiceProvider::class,
        \Cms\Packages\traverser\TraverserServiceProvider::class,
        \Cms\Packages\pod_business\PodBusinessServiceProvider::class,
        \Cms\Packages\operator_package\OperatorPackageServiceProvider::class ,
        \Cms\Packages\assigned_operator_package\AssignedOperatorPackageServiceProvider::class ,
        \Cms\Packages\operator\OperatorServiceProvider::class
    ],
    'prefix' => 'cms'
];
