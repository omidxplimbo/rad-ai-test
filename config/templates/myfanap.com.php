<?php
/**
 * Created by PhpStorm.
 * User: saeed
 * Date: 7/8/18
 * Time: 12:03 PM
 */

$baseUrl = 'https://myfanap.com';
$client_id = "84994fec93b1402825b650db";

$config = [
  'business_id' => '125',
  'tree' => [
    'root' => '61',
    'business' => '61',
    'product' => '62',
  ],
  "elasticIndex" => "bank_avand_index",
  "elasticNode" => "bank_avand_node",
//  "service" => "http://10.20.17.23:8080/",
  "service" => "http://10.20.17.15:8003/srv/core/",
  "sso" => "http://10.20.17.12:8080/oauth2/",
  "sso_service" => "http://10.20.17.12:8080/",
  "client_id" => $client_id,
  "client_secret" => "faf31924",
  "api_token" => "758f7be0eb3e4df19b527d1c09b995c5",
  "home" => $baseUrl . "/logged",
  "continue_url" => $baseUrl,
  "full_access_users" =>[
      2051,
      5964 ,
      2191,
      1861,
      830 // nasir zade
  ],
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
