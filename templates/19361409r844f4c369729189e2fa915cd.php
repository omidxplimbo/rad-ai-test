<?php

/**
 * Created by PhpStorm.
 * User: saeed
 * Date: 7/8/18
 * Time: 12:03 PM
 */

$client_id = "19361409r844f4c369729189e2fa915cd";
$config = [
    'business_id' => 344940,

    'tree' => [
        'root' => '',
        'rootName' => '',
        'business' => '',
        'product' => '-',
        'service' => '-',
        'entertainment' => '-',
        'collection' => '-',
        'competition' => '-',
        'movie' => '-'
    ],

    "ticketTemplate" => 0,

    "elasticIndex" => "bank_qc_index",
    "elasticNode" => "bank_qc_node",

    'core' => 'https://sandbox.pod.ir/srv/basic-platform/',
    //  'core' => 'http://sandbox.pod.ir:8080/',
    "service" => "https://sandbox.pod.ir/srv/basic-platform/",
    //  "service" => "http://sandbox.pod.ir:8080/",
    "sso" => "https://accounts.pod.ir/oauth2/",

    "homat" => "http://85.133.232.226:12540/homat-api-test/",

    
    "podspace" => "https://podspace.pod.ir/api/",
    "podspaceFile" => "https://podspace.pod.ir/file/",

    "sso" => "https://accounts.pod.ir/oauth2/",
    "sso_service" => "https://accounts.pod.ir/",
    "client_id" => $client_id,
    "client_secret" => "6c87b90a158a438a",
    "api_token" => "a81d3c83451c418fa09b48dcfe9e244f"
];
