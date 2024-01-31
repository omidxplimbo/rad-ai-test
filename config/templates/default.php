<?php

/**
 * Created by PhpStorm.
 * User: saeed
 * Date: 7/8/18
 * Time: 12:03 PM
 */

$client_id = "19181645k1bb742b1be9af6a9f4c8d79b";
$config = [
    'business_id' => 22140,
    'tree' => [
        'root' => '3653',
        'rootName' => 'دسته‌بندی پیش‌فرض',

        'business' => '7030',
        'product' => '-',
        'service' => '7034',
        'entertainment' => '7037',
        'collection' => '-',
        'competition' => '-',
        'movie' => '7036'
    ],
    "ticketTemplate" => 36701,

    "elasticIndex" => "bank_qc_index",
    "elasticNode" => "bank_qc_node",

    "environment" => "sandbox",

    'notification' => 'http://sandbox.pod.ir/srv/notif-sandbox',

    'core' => 'https://sandbox.pod.ir/srv/basic-platform/',

    "service" => "https://sandbox.pod.ir/srv/basic-platform/",
    'social' => 'https://sandbox.pod.ir/srv/social/',

    'acl' => 'http://sandbox.pod.ir/srv/acl2/',
    'encryption' => 'http://sandbox.pod.ir/srv/encryption/',

    "homat" => "http://85.133.232.226:12540/homat-api-test/",
    "podspace" => "http://sandbox.podspace.ir:8080/api/",
    "serviceCall" => "https://sandbox.pod.ir/srv/sc/",

    #  "sso" => "https://accounts.pod.ir/oauth2/",
    #  "sso_service" => "https://accounts.pod.ir/",

    "sso" => "https://sso-sandbox.pod.ir/oauth2/",
    "sso_service" => "https://sso-sandbox.pod.ir/",
    "client_id" => $client_id,
    "client_secret" => "fd3b3025fe5748bd",
    "api_token" => "d9f7bf3f6ea54bf5902e024b1eba9709.XzIwMjM5",
    "offline_stream" => "https://sandbox-offline-stream.sandpod.ir/",
];
