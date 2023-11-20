<?php

/**
 * Created by PhpStorm.
 * User: saeed
 * Date: 7/8/18
 * Time: 12:03 PM
 */

$client_id = "21243686da9d04b0db5a86ad7ab54ef0d";
$config = [
    'business_id' => 1036544,

    'tree' => [
        "root"=> "1983",
        "rootName" => "دسته‌بندی پیش‌فرض",
        "business" => "71349"
    ],

    "ticketTemplate" => 0,

    "elasticIndex" => "bank_qc_index",
    "elasticNode" => "bank_qc_node",

    'core' => 'https://api.pod.ir/srv/core/',
    "service" => "https://api.pod.ir/srv/core/",
    "homat" => "http://85.133.232.226:12540/homat-api-prod/",

    "podspace" => "https://podspace.pod.ir/api/",
    "podspaceFile" => "https://podspace.pod.ir/file/",

    "notification" => "https://api.pod.ir/srv/notification/",

    "podspaceViewer" => "http://podspace.pod.ir/api/",

    "sso" => "https://accounts.pod.ir/oauth2/",
    "sso_service" => "https://accounts.pod.ir/",
    "client_id" => $client_id,
    "client_secret" => "169d764bb7854fdd",
    "api_token" => "b0e1c6d502c8499baa38a5b1728cb94a"
];
