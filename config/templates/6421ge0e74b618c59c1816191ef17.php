<?php

/**
 * Created by PhpStorm.
 * User: saeed
 * Date: 7/8/18
 * Time: 12:03 PM
 */

$baseUrl = 'http://radapi.test';
$config = [
    'business_id' => 1350,
    'tree' => [
        "root" =>  "1849",
        "rootName" =>  "دسته‌بندی پیش‌فرض",
        "business" =>  "70822"
    ],
    "sso" => "https://accounts.pod.ir/oauth2/",
    "service" => "https://api.pod.ir/srv/core/",
    "sso_service" => "https://accounts.pod.ir/",
    "homat" => "http://85.133.232.226:12540/homat-api-prod/",
    "podspace" => "https://podspace.pod.ir/api/",
    "notification" => "https://api.pod.ir/srv/notification",
    "podspaceViewer" => "http://podspace.pod.ir/api/",
    "core" => "https://core.pod.ir/",

    "client_id" => "6421ge0e74b618c59c1816191ef17",
    "client_secret" => "93377d6aea4d4154",
    "api_token" => "0b69aad138db4881bcd53d55695ff311",
    "home" => $baseUrl . "/logged",
    "continue_url" => $baseUrl
];
