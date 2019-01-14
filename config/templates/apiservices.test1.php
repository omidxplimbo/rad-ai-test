<?php
/**
 * Created by PhpStorm.
 * User: saeed
 * Date: 7/8/18
 * Time: 12:03 PM
 */

$baseUrl = 'http://172.16.105.17' ;
$config = [
    'business_id' => '1327',
    'tree' => [
        'root' => '141' ,
        'business' => '161' ,
        'product' => '162',
        'service' => '163',
        'content' => '421'
    ],
    "service" => "http://sandbox.fanapium.com/srv/basic-platform/",
    "sso" => "https://accounts.pod.land/oauth2/",
    'elasticIndex' => 'sample_avand_index',
    'elasticNode' => 'sample_avand_node',
    "sso_service" => "https://accounts.pod.land/",
    "client_id" => "61493b9a4f9b9077eb1532df3f5b",
    "client_secret" => "3c4789e8",
    "api_token" => "fa4a55cbb703467c9631a664d693bf37",
    "home" => $baseUrl."/logged",
    "continue_url" => $baseUrl,
    'templates' => [
        'logo' => '/avand/images/logo/oil.png',
        'logoLink' => 'http://www.oict.ir',
        'customCss' => '/avand/css/custom/oipf.css' ,
        'title' => 'آوند',
        'description' => 'آوند',
        'keywords' => 'آوند',
        'hasTouca' => false,
        'hasEfanap' => false,
    ]
];