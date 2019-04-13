<?php
/**
 * Created by PhpStorm.
 * User: saeed
 * Date: 7/8/18
 * Time: 12:03 PM
 */

$config = [
    'business_id' => '2401',
    'tree' => [
        'root' => '201',
        'business' => '325',
        'product' => '323',
        'service' => '322',
        'content' => '421',
        'collection' => '681',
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
    'full_access_users' => [
        2051,
        2191,
        277,
        185,
        209,
        165,
        140,
        6279,
        5964,
        140,
        17141,
        186,
        17159,
        18070 //amirian
    ],
    'templates' => [
        'logo' => '/avand/images/logo/oil.png',
        'logoLink' => 'http://www.oict.ir',
        'customCss' => '/avand/css/custom/oipf.css',
        'title' => 'ﺱیﺲﺘﻣ ﺝﺍﺬﺒﻫ',
        'description' => 'ﺱیﺲﺘﻣ ﺝﺍﺬﺒﻫ',
        'keywords' => 'ﺱیﺲﺘﻣ ﺝﺍﺬﺒﻫ',
        'hasTouca' => false,
        'hasEfanap' => false,
    ],
    'public_key' => '-----BEGIN PUBLIC KEY-----
    MIGfMA0GCSqGSIb3DQEBAQUAA4GNADCBiQKBgQCgIQEDry5ppnYg8bCXAvHZaGfQ
    ++ga4pmtDv/7lOMb9GOOdryepeQFJetFCfQwL7pm+/1+R5OsyvXd9JkXbKwNOaec
    9y7wKJAoFv8cx7PLJ5YQyYnu8FYyKRUW/51O224qv0hrTgL4a+lFOfwTfNiJXfVG
    5WjDZf2wYWeyrQnLHwIDAQAB
    -----END PUBLIC KEY-----'
];
