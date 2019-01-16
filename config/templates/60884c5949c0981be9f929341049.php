<?php
/**
 * Created by PhpStorm.
 * User: saeed
 * Date: 7/8/18
 * Time: 12:03 PM
 */

$baseUrl = 'http://clubrahbord.com' ;
$config = [
    'business_id' => '1265' ,
	'tree' => [
	    'root' => '81' ,
	    'business' => '101' ,
	    'product' => '102',
	],
	"elasticIndex" => "bank_mobtaker_index" ,
	"elasticNode" => "bank_mobtaker_node" ,
	//  "service" => "http://10.20.17.23:8080/",
	"service" => "http://10.20.17.15:8003/srv/core/",
	"sso" => "http://10.20.17.12:8080/oauth2/",
	"sso_service" => "http://10.20.17.12:8080/",
	"client_id" => "60884c5949c0981be9f929341049",
	"client_secret" => "02180d22",
	"api_token" => "3a14364904694f60b547faf5b67c34ae",
    "home" => $baseUrl."/logged",
    "continue_url" => $baseUrl,
    'templates' => [
        'supportNumber' => '' ,
        'logo' => '',
        'logoLink' => '',
        'customCss' => '' ,
        'title' => 'باشگاه مشتریان راهبرد',
        'description' => 'باشگاه مشتریان راهبرد',
        'keywords' => 'باشگاه مشتریان راهبرد',
        'icons' => [
            'icon2'=>[
                'name'=>"ﺭﻭیﺩﺍﺩ ﻩﺍ",
                'icon'=>"icon_wall-calendar-with-lines",
                'url'=>"/events",
            ],
            'icon3'=>[
                'name'=>"ﻉﻼﻘﻫ ﻢﻧﺩی ﻩﺍ",
                'icon'=>"icon_favorite",
                'url'=>"/favorite",
            ],
        ],
    ]
];
