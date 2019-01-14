<?php
if(!empty($_SERVER['HTTP_HOST'])){
    $getHttpHost = $_SERVER['HTTP_HOST'];
    include 'templates/'.$getHttpHost.'.php';
    return $config;
}