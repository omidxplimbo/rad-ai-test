<?php
/**
 * Created by PhpStorm.
 * User: saeed
 * Date: 7/8/18
 * Time: 12:03 PM
 */

$client_id = "2051121e4348af52664cf7de0bda";
$config = [
    'business_id' => '414',
    'tree' => [
        'root' => '81',
        'business' => '81',
        'product' => '82',
    ],
    "full_access_users" => [
        2051,
        5964 /*behnam maghoul*/,
        2191,
        209,
        186,
        165,
        140,
        277,
        185,
        18070 //amirian
    ],
    "elasticIndex" => "sample7_avand_index",
    "elasticNode" => "sample7_avand_node",
    "service" => "http://sandbox.fanapium.com:8080/",
    "sso" => "https://accounts.pod.land/oauth2/",
    "sso_service" => "https://accounts.pod.land/",
    "client_id" => $client_id,
    "client_secret" => "6afed34f",
    "api_token" => "ccc21f1fe143424a94cf855c9495a7c1",
    'templates' => [
        "client_id" => $client_id,
        "api_token" => "ccc21f1fe143424a94cf855c9495a7c1",
        'logo' => '/avand/images/logo/oil.png',
        'logoLink' => 'http://www.oict.ir',
        'supportNumber' => '021-89514142',
        'customCss' => '/avand/css/custom/oipf.css',
        'title' => 'آوند - صندوق بازنشستگی نفت',
        'description' => 'آوند - صندوق بازنشستگی نفت',
        'keywords' => 'آوند,صندوق بازنشستگی نفت,خدمات رفاهی,شرکت نفت',
        'intro' => '/avand/intro/oipf.test.json',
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
