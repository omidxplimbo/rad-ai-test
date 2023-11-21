<?php
/**
 * Created by PhpStorm.
 * User: saeed
 * Date: 7/8/18
 * Time: 12:03 PM
 */
$client_id = "18040482lc5d243dcb467d68c80e8fffd";
$config = [
  'business_id' => '18305',
  'tree' => [
        'root' => '2547',
        'rootName' => 'دسته بندی پیش فرض',
        'business' => 5245,
        'product' => 5246,
        'service' => 5247,
        'movie' => 5250,
        'entertainment' => 5251
  ],
  "elasticIndex" => "bank_qc_index",
  "elasticNode" => "bank_qc_node",
//  "service" => "http://10.56.16.25:8003/srv/basic-platform/",
  'core' => 'http://sandbox.pod.ir:8080/',
//  "service" => "http://sandbox.pod.ir/srv/basic-platform/",
  "service" => "http://sandbox.pod.ir:8080/",
  "sso" => "https://accounts.pod.ir/oauth2/",
  "sso_service" => "https://accounts.pod.ir/",
  "ticketTemplate" => 10187,
  "client_id" => $client_id,
  "client_secret" => "b4e0ded9",
  "api_token" => "d1359e4a3a1c433da024d1454115d561",
  "podspace" => "http://sandbox.podspace.ir:8080/api/",
  "full_access_users" => [
      2191,
      18013
  ],
  'signature' => 'BKEOhNds4tM15b3DF/bTAq9BhXBVFW/fEp/BXlyUIaCDn0v0ZjyYvjhOGvMgaDWyt1YPoJI3G6AOaqEZMQ4sbChlYKjypdQSqYEkfrc1gpbnM83t7CerWpF/COUvG0vpIg0E7xkdTiCAf/Sz2iAu8xAI5Ek1bS7of5aRaF3Jhgc='
];
