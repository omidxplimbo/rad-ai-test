<?php
/**
 * Created by PhpStorm.
 * User: saeed
 * Date: 7/8/18
 * Time: 12:03 PM
 */

$baseUrl = 'http:/avand.oipf.ir';
$client_id = "5933b485487cae42e97a27787638";
$config = [
  'business_id' => '1154',
  'tree' => [
    'root' => '101',
    'business' => '142',
    'product' => '141',
  ],
  "elasticIndex" => "bank_oipf_index",
  "elasticNode" => "bank_oipf_node",
  //  "service" => "http://10.20.17.23:8080/",
  "service" => "http://10.20.17.15:8003/srv/core/",
  "sso" => "http://10.20.17.12:8080/oauth2/",
  "sso_service" => "http://10.20.17.12:8080/",
  "client_id" => $client_id,
  "client_secret" => "7d47a6d9",
  "api_token" => "f1dfa6187cb0459b8f5e96d4d23c8158",
  "home" => $baseUrl . "/logged",
  "continue_url" => $baseUrl,
  "full_access_users" =>[
//      2051,	// khodadadi
      5964,	// maghool
      4612,	// r.firouz
      1825,	// barzegar
      2191,	// ranjbar
      1861	// bagheri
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
