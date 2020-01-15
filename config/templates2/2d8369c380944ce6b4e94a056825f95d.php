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
    "service" => "http://sandbox.pod.land:8080/",
    "sso" => "https://accounts.pod.land/oauth2/",
    'elasticIndex' => 'sample_tourism_index',
    'elasticNode' => 'sample_tourism_node',
    "sso_service" => "https://accounts.pod.land/",
    "client_id" => "17141p05c848c0b1b1ea4f14043dc6",
    "client_secret" => "3d46fac8",
    "api_token" => "2d8369c380944ce6b4e94a056825f95d",
    "home" => $baseUrl."/logged",
    "continue_url" => $baseUrl,
    "full_access_users" =>[
        2191
    ],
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


