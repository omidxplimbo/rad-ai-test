<?php


$clientId = 'default';
ini_set('error_reporting', ~E_NOTICE);
if(!empty($_SERVER['HTTP_CLIENT_ID'])){
    $clientId = $_SERVER['HTTP_CLIENT_ID'];
}


if(!empty($_GET['client'])){
    $clientId = $_GET['client'];}

if(!empty($clientId)) {
    include 'templates/'.$clientId.'.php';
    // if (empty($config)){
    //     die(" شناسه مشتری$clientId در سیستم تنظیم نشده است. ");
    // }
    return $config;
}
//if(is_null($config)) {
//    die('HTTP_CLIENT_ID Not Authorized');
//}
