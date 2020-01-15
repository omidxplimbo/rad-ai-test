<?php
/**
 * Created by PhpStorm.
 * User: saeed
 * Date: 7/8/18
 * Time: 12:03 PM
 */

$client_id = "6965967k28ba4b51a553e452879d2a4c";
$config = [
  'business_id' => '4981',
  'tree' => [
        'root' => '341',
        'business' => '961',
        'product' => '962',
        'service' => '963',
        'content' => '968',
        'collection' => '964',
        'competition' => '969' 
  ],
  "elasticIndex" => "bank_qc_index",
  "elasticNode" => "bank_qc_node",
//  "service" => "http://sandbox.pod.land:8080/",
  "service" => "http://sandbox.pod.land/srv/basic-platform/",
  "sso" => "https://accounts.pod.land/oauth2/",
  "sso_service" => "https://accounts.pod.land/",
  "ticketTemplate" => 10187,
  "client_id" => $client_id,
  "client_secret" => "4d0091e2",
  "api_token" => "7bec3caf7620440c8a79f793d4c34556",
  "full_access_users" => [
      90628 ,
      1960,
      2191, // saeedrnjbr
      17188 , //omid
      147, /// haeri
      2051, // javad
      90939,
      1861,
      17169, //omid khadoom 
      18070, //amirian,
      14742793, /*fanap soft - amir ghadimi*/
  ]
];
