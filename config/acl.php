<?php
$clientId = $_SERVER['HTTP_CLIENT_ID'];
if(!empty($clientId)){
    include 'templates/'.$clientId.'.php';
    if(!isset($config)){
        die('HTTP_CLIENT_ID Not Authorized');
    }
    return $config['full_access_users'];
}