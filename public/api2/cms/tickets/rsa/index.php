<?php

include "vendor/autoload.php";

use phpseclib\Crypt\RSA;
if( !isset($_REQUEST['privateKey']) ){
  return "";
}

$privateKey = str_replace(' ','+',$_REQUEST['privateKey']);
$rsa = new RSA();
$rsa->loadKey($privateKey);
echo '<pre>'. $rsa->getPrivateKey(). '</pre>';

