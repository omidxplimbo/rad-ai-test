<?php
/**
 * Created by PhpStorm.
 * User: saeed
 * Date: 7/8/18
 * Time: 12:03 PM
 */

$client_id = "90628heebb42cc87fca6637b257d77";
$config = [
  'business_id' => '2949',
  'tree' => [
    'root' => '321',
    'business' => '862',
    'product' => '861',
  ],
  "elasticIndex" => "bank_etc_index",
  "elasticNode" => "bank_etc_node",
  "service" => "https://sandbox.pod.land/srv/basic-platform/",
  "sso" => "https://accounts.pod.land/oauth2/",
  "sso_service" => "https://accounts.pod.land/",
  "client_id" => $client_id,
  "client_secret" => "e71619ea",
  "api_token" => "1752efd76f184713a477ad9437369e97",
  "full_access_users" => [
      90628 ,
      136262,
      2191, // saeedrnjbr
      17188 , //omid
      147, /// haeri
      2051, // javad
      90939, 
      1861
  ],
  'templates' => [
    "client_id" => $client_id,
    'logo' => '/images/logo/oil.png',
    'logoLink' => 'http://www.oict.ir',
    'supportNumber' => '021-89514142',
    'customCss' => '/css/custom/oipf.css',
    'title' => 'آوند - صندوق بازنشستگی نفت',
    'description' => 'آوند - صندوق بازنشستگی نفت',
    'keywords' => 'آوند,صندوق بازنشستگی نفت,خدمات رفاهی,شرکت نفت',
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
