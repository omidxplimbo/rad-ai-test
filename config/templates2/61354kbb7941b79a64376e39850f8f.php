<?php
/**
 * Created by PhpStorm.
 * User: saeed
 * Date: 7/8/18
 * Time: 12:03 PM
 */

$baseUrl = 'http://api.qc.attres.test' ;
$config = [
    'business_id' => '3061',
    'tree' => [
        'root' => '221' ,
        'business' => '582' ,
        'product' => '589',
        'service' => '588',
        'content' => '586'
    ],
    "service" => "http://sandbox.pod.land:8080/",
    "sso" => "https://accounts.pod.land/oauth2/",
    'elasticIndex' => 'sample_tourism_qc_index',
    'elasticNode' => 'sample_tourism_qc_node',
    "sso_service" => "https://accounts.pod.land/",
    "client_id" => "61354kbb7941b79a64376e39850f8f",
    "client_secret" => "4ce72cb4",
    "api_token" => "297545895c6c4b0985ba8501e548234e",
    "home" => $baseUrl."/logged",
    "continue_url" => $baseUrl,
    'full_access_users' =>[
        5964, //maghool
        1960,
	1861, //bagheri
	2051 , //khodadadi
        2191 // mohandes Ranjbar	
    ],
    'templates' => [
        'logo' => '/avand/images/logo/oil.png',
        'logoLink' => 'http://www.oict.ir',
        'customCss' => '/avand/css/custom/oipf.css' ,
        'title' => 'ﺱیﺲﺘﻣ ﺝﺍﺬﺒﻫ',
        'description' => 'ﺱیﺲﺘﻣ ﺝﺍﺬﺒﻫ',
        'keywords' => 'ﺱیﺲﺘﻣ ﺝﺍﺬﺒﻫ',
        'hasTouca' => false,
        'hasEfanap' => false
    ]
];

