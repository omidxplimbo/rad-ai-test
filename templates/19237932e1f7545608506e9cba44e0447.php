<?php
/**
 * Created by PhpStorm.
 * User: saeed
 * Date: 7/8/18
 * Time: 12:03 PM
 */
$client_id = "19237932e1f7545608506e9cba44e0447";
$config = [
  'business_id' => '22271',
  'tree' => [
        'root' => '3713',
	'rootName' => '	دسته‌بندی پیش‌فرض',

        'business' => '7218',
        'product' => '-',
        'service' => '-',
        'entertainment' => '-',
        'collection' => '-',
        'competition' => '-',
        'movie' => '-'
  ],
  "elasticIndex" => "bank_qc_index",
  "elasticNode" => "bank_qc_node",
  'core' => 'http://sandbox.pod.ir:8080/',
  "service" => "http://sandbox.pod.ir:8080/",
  "sso" => "https://accounts.pod.ir/oauth2/",
  "sso_service" => "https://accounts.pod.ir/",
  "ticketTemplate" => 38160,
  "client_id" => $client_id,
  "client_secret" => "5adca784e41143fe",
  "api_token" => "e2a54ae837614c169d57c9d1a1022dc4",

  "notification" => "",

  "podspace" => "http://sandbox.podspace.ir:8080/api/",
  "podspaceFile" => "https://sandbox.podspace.ir/file/",

  "full_access_users" => [
      2191,
      18013
  ],
];
