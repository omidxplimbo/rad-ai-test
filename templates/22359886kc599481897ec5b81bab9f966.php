<?php

/**
 * Created by PhpStorm.
 * User: saeed
 * Date: 7/8/18
 * Time: 12:03 PM
 */

$client_id = "22359886kc599481897ec5b81bab9f966";
$config = [

    'business_id' => 1252626,

    'tree' => [
        "root" => "1983",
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
    "client_secret" => "19fc761338ad4066",
    "api_token" => "156abddf7bc6452a8a29a2503d5560da"
];
