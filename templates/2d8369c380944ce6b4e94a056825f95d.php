<?php
/**
 * Created by PhpStorm.
 * User: saeed
 * Date: 7/8/18
 * Time: 12:03 PM
 */

$baseUrl = 'http://radapi.test' ;
$config = [
    'business_id' => '2401',
    'tree' => [
        'root' => '201' ,
        'business' => '325' ,
        'product' => '323',
        'service' => '322',
        'content' => '421',
        'collection' => '681' ,
        'competition' => '607'
    ],
    "podspace" => "http://sandbox.podspace.ir:8080/api/",
    "service" => "http://sandbox.pod.ir/srv/basic-platform/",
    "sso" => "https://accounts.pod.ir/oauth2/",
    "sso_service" => "https://accounts.pod.ir/",
    'elasticIndex' => 'sample_tourism_index',
    'elasticNode' => 'sample_tourism_node',
    "client_id" => "17141p05c848c0b1b1ea4f14043dc6",
    "client_secret" => "3d46fac8",
    "api_token" => "2d8369c380944ce6b4e94a056825f95d",
    "home" => $baseUrl."/logged",
    "continue_url" => $baseUrl,
    'templates' => [
        'logo' => '/avand/images/logo/oil.png',
        'logoLink' => 'http://www.oict.ir',
        'customCss' => '/avand/css/custom/oipf.css' ,
        'title' => 'ﺱیﺲﺘﻣ ﺝﺍﺬﺒﻫ',
        'description' => 'ﺱیﺲﺘﻣ ﺝﺍﺬﺒﻫ',
        'keywords' => 'ﺱیﺲﺘﻣ ﺝﺍﺬﺒﻫ',
        'hasTouca' => false,
        'hasEfanap' => false,
        'ios' => [
            "maintenance" => [
                "status" => "0",
                "image_url" => ""
            ],
            "version" => [
                "version" => 100,
                "image_url" => "",
                "url" => ""
            ]
        ],
    ]
];


