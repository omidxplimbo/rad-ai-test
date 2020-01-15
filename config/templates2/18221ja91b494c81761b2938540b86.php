<?php
$client_id = "18221ja91b494c81761b2938540b86";
$config = [
    'business_id' => '2202',
    'tree' => [
        'root' => '121',
        'business' => '161',
        'product' => '162',
        'service' => '163',
        'content' => '164' ,
    ],
    "elasticIndex" => "bank_eram_attres_index",
    "elasticNode" => "bank_eram_attres_node",
//  "service" => "http://10.20.17.23:8080/",
    "service" => "http://api.pod.land/srv/core/",
    "sso" => "https://accounts.pod.land/oauth2/",
    "sso_service" => "https://accounts.pod.land/",
    "client_id" => "18221ja91b494c81761b2938540b86",
    "client_secret" => "a0e63e9b",
    "api_token" => "26823d0ecd5b4b56aff88c54b660dc92",
    "ticketTemplate" => 2116,
    "home" => $baseUrl . "/logged",
    "continue_url" => $baseUrl,
    "full_access_users" =>[
        1960,
        1861,
	5149,
        2191,
        5964,
        75,
	14742793
    ],
    'templates' => [
        "client_id" => $client_id,
        'logo' => '/images/logo/oil.png',
        'logoLink' => 'http://www.oict.ir',
        'supportNumber' => '021-89514142',
        'customCss' => '/css/custom/oipf.css',
        'title' => 'پارک ارم ',
        'description' => '',
        'keywords' => '',
        'icons' => [
            'icon2' => [
                'name' => "رویداد ها",
                'icon' => "icon_wall-calendar-with-lines",
                'url' => "/events",
            ],
            'icon3' => [
                'name' => "علاقه مندی ها",
                'icon' => "icon_favorite",
                'url' => "/favorite",
            ],
        ],
    ],
    'public_key' => '-----BEGIN PUBLIC KEY-----
    MIGfMA0GCSqGSIb3DQEBAQUAA4GNADCBiQKBgQCgIQEDry5ppnYg8bCXAvHZaGfQ
    ++ga4pmtDv/7lOMb9GOOdryepeQFJetFCfQwL7pm+/1+R5OsyvXd9JkXbKwNOaec
    9y7wKJAoFv8cx7PLJ5YQyYnu8FYyKRUW/51O224qv0hrTgL4a+lFOfwTfNiJXfVG
    5WjDZf2wYWeyrQnLHwIDAQAB
    -----END PUBLIC KEY-----'
];

