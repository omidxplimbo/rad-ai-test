<?php
ini_set('error_reporting', ~E_NOTICE);
$clientId = $_SERVER['HTTP_CLIENT_ID'];
if(!empty($_GET['client'])){$clientId = $_GET['client'] ;}
$uri = explode('?',$_SERVER['REQUEST_URI']);
if(!empty($clientId)) {
    include 'templates/'.$clientId.'.php';
    return $config['full_access_users'];
}
if(is_null($config) && $uri[0] != "/api/cms/universals/images") {
    //die('HTTP_CLIENT_ID Not Authorized');
}
