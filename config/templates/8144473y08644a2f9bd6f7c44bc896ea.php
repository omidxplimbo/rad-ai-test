<?php
$client_id = "8144473y08644a2f9bd6f7c44bc896ea";
$config = [
    'business_id' => '5621',
    'tree' => [
        'root' => '121',
        'business' => '161',
        'product' => '162',
        'service' => '163',
        'content' => '164'
    ],
    "elasticIndex" => "bank_eram_test_index",
    "elasticNode" => "bank_eram_test_index",
    "service" => "http://core.pod.land/",
    "sso" => "https://accounts.pod.land/oauth2/",
    "sso_service" => "https://accounts.pod.land/",
    "client_id" => "8144473y08644a2f9bd6f7c44bc896ea",
    "client_secret" => "cc78a8c5",
    "api_token" => "31d407869339465caedbebaf6e1f3ee4",
    "home" => $baseUrl . "/logged",
    "continue_url" => $baseUrl,
    "full_access_users" =>[
        1960,
        1861,
        2051,
        5964,
        2191,
        75
    ],
    'templates' => [
        "client_id" => $client_id,
        'supportNumber' => '021-89514142',
        'title' => 'پارک ارم',
        'description' => 'پارک ارم',
        'keywords' => 'پارک ارم',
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
    ]
];
