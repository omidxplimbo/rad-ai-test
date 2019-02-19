<?php
/**
 * Created by PhpStorm.
 * User: saeed
 * Date: 7/8/18
 * Time: 12:03 PM
 */

$baseUrl = 'http://api.app.attres.test' ;
$config = [
    'business_id' => '3021',
    'tree' => [
        'root' => '222' ,
        'business' => '592' ,
        'product' => '593',
        'service' => '594',
        'content' => '595'
    ],
    "service" => "http://sandbox.pod.land:8080/",
    "sso" => "https://accounts.pod.land/oauth2/",
    'elasticIndex' => 'sample_tourism_app_index',
    'elasticNode' => 'sample_tourism_app_node',
    "sso_service" => "https://accounts.pod.land/",
    "client_id" => "24737me6e4490a9bdf134abc9ccc2a",
    "client_secret" => "ed0bfcdf",
    "api_token" => "ef524e1e58fc49338fbbb4110a8c545b",
    "home" => $baseUrl."/logged",
    "continue_url" => $baseUrl,
    'full_access_users' =>[
        5964, //maghool
        1861, //bagheri
        2191,
        2051,  //khodadadi
        17443, //hosein farahani
        17452, //babak hamidpour
        1960 //bazazan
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
        "ios" => [
            "maintenance" => [
                "status" => "0",
                "image_url" => ""
            ],
            "version" => [
                "version" => 100,
                "image_url" => "",
                "url" => ""
            ]
        ]
    ]
];
