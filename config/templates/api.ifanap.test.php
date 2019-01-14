<?php
/**
 * Created by PhpStorm.
 * User: saeed
 * Date: 7/8/18
 * Time: 12:03 PM
 */

$baseUrl = 'http://api.ifanap.test';
$client_id = "2051121e4348af52664cf7de0bda";
$config = [
    'business_id' => '414',
    'tree' => [
        'root' => '81',
        'business' => '81',
        'product' => '82',
        'competition' => '165'
    ],
    "elasticIndex" => "sample_avand_index",
    "elasticNode" => "sample_avand_node",
    "service" => "http://sandbox.fanapium.com:8080/",
    "sso" => "https://accounts.pod.land/oauth2/",
    "sso_service" => "https://accounts.pod.land/",
    "client_id" => $client_id,
    "client_secret" => "6afed34f",
    "api_token" => "ccc21f1fe143424a94cf855c9495a7c1",
    "home" => $baseUrl . "/logged",
    "full_access_users" => [
        2051,
        5964 /*behnam maghoul*/,
        2191,
        78348,
        209,
        186,
        165,
        83194,
        140,
        277,
        185,
        18070,
        //880, /*sh.shahmir*/
        // 209, /*a.avatefi*/
        //165 /*m.taghvaei*/
        6057 //ssoId omid salmani
    ],
    "continue_url" => $baseUrl,
    'templates' => [
        "client_id" => $client_id,
        'logo' => '/images/logo/fanap.png',
        'logoLink' => 'https://fanap.ir',
        'supportNumber' => '021-89514142',
        'customCss' => '',
        'title' => 'آوند',
        'description' => 'آوند',
        'keywords' => 'آوند',
        'icons' => [
            'icon1' => [
                'name' => "پست الکترونیک فناپ",
                'icon' => "icon_opened-email-envelope",
                'url' => "https://accounts.pod.land/oauth2/authorize/?response_type=code&redirect_uri=https%3A%2F%2Fmail.fanap.ir%2Fpublic%2Fpreauth.jsp&client_id=1d796d4286ac4c84aec7abv0&prompt=none",
            ],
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
            'icon4' => [
                'name' => "سامانه یکپارچه فناپ",
                'icon' => "icon_fanap",
                'url' => "https://e.fanap.ir",
            ],
        ],
    ]
];