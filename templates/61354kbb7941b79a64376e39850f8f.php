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
    "service" => "http://sandbox.pod.ir/srv/basic-platform/",
    "sso" => "https://accounts.pod.ir/oauth2/",
    'elasticIndex' => 'sample_tourism_qc_index',
    'elasticNode' => 'sample_tourism_qc_node',
    "sso_service" => "https://accounts.pod.ir/",
    "client_id" => "61354kbb7941b79a64376e39850f8f",
    "client_secret" => "4ce72cb4",
    
    "podspace" => "http://sandbox.podspace.ir:8080/api/",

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
    ],
    'signature' => 'V5mYuH4d3mLZoTtIEHI9Z9UTvS36uSEBebhHvDPY1rqc5wK+8OYhfqZATrbOgIbddKBBOCy0jz/HIiVtjQ5nUoUqv9gENt4qYY+dh0ceVccMKnLGx5N3hEYBaTqUKLbRdqCIbfE9ZEyZlp51IskilXTt7q/6+BnbAdzp/T1u0J4='
];

