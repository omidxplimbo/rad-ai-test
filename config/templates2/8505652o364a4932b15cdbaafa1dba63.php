<?php
/**
 * Created by PhpStorm.
 * User: behzad
 * Date: 7/8/18
 * Time: 12:03 PM
 */

$client_id = "8505652o364a4932b15cdbaafa1dba63";
$config = [
  'business_id' => '5664',
  'tree' => [
    'root' => '361',
    'business' => '1042',
    'product' => '1041',
  ],
  "elasticIndex" => "bank_etc_index",
  "elasticNode" => "bank_etc_node",
 // "service" => "http://sandbox.pod.land:8080/",
  "service" => "http://sandbox.pod.land/srv/basic-platform/",
 // "sso" => "http://91.208.165.82/oauth2/",
 // "sso_service" => "https://91.208.165.82/",
    "sso" => "https://accounts2.pod.land/oauth2/",
    "sso_service" => "https://accounts2.pod.land/",
  "client_id" => $client_id,
  "client_secret" => "3124aef8",
  "api_token" => "980b80a08f8241029055fd2260f1ad7c",
  "full_access_users" => [
      90628 ,
      /// 2191, // saeedrnjbr
      17188 , // omid
      147, /// haeri
      2051, // javad
      90939,
      1861,
      11925098,
      18070, //amirian
      14742793, //amir ghadimi 
	  8505652
  ]
];
