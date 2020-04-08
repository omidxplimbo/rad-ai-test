<?php
$client_id = "8154786q41894ec7af7239230e92a65c";
$config = [
    'business_id' => '4139',
    'tree' => [
        'root' => '261',
	'rootName' => 'دسته بندی پیش فرض',

        'business' => '521',
        'product' => '524',
        'service' => '525',
        'content' => '526'
    ],
    "elasticIndex" => "bank_eram_index",
    "elasticNode" => "bank_eram_node",
    "service" => "http://91.208.165.80/srv/core/",
    /// "service" => "http://10.20.17.15:8003/srv/core/",
    "sso" => "http://10.20.17.12:8080/oauth2/",
    "sso_service" => "http://10.20.17.12:8080/",
    "client_id" => $client_id,
    "client_secret" => "63eac53e",
    "api_token" => "b0f35ea79cae4938bcd112c4ca57b335",
    "ticketTemplate" => 18784,
    "home" => $baseUrl . "/logged",
    "continue_url" => $baseUrl,
    "full_access_users" =>[
        2191,1960, 2051, 1861
    ],
    'templates' => [
        "client_id" => $client_id,
        //'logo' => '/images/logo/oil.png',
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
