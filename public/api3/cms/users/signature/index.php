<?php

ini_set('display_errors', true);
include "vendor/autoload.php";
use phpseclib\Crypt\RSA;

if(!$_REQUEST['businessClientId']){
  return;
}

$clientId = $_REQUEST['businessClientId'];
$accessToken = $_SERVER['HTTP_ACCESS_TOKEN'];
$timestamp = time();
$parseQuery = [
  'keyAlgorithm' => 'RSA',
  'keyFormat' => 'pem',
  'keySize' => '2048',
  'renew' => 'true'
];

$ch = curl_init('https://accounts.pod.ir/handshake/users');
curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($parseQuery));
curl_setopt($ch, CURLOPT_HTTPHEADER, array(
  "Authorization:Bearer {$accessToken}",
  'Content-Type: application/x-www-form-urlencoded; charset=UTF-8;'
));
curl_setopt($ch, CURLOPT_CUSTOMREQUEST, "POST");
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_HTTPAUTH, CURLAUTH_BASIC);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
$apiResponse = curl_exec($ch);
curl_close($ch);

$handShake = json_decode($apiResponse);

$data = "access_token: " . $accessToken . "\n" . "key_id: " .  $handShake->keyId . "\n" . "timestamp: " . $timestamp;

// $rsa = new RSA();
// $rsa->loadKey($handShake->privateKey);
// $rsa->setSignatureMode(RSA::SIGNATURE_PKCS1);
// $rsa->setHash('sha256');
// $signature = $rsa->sign($data);

openssl_sign($data, $signature, $handShake->privateKey);


echo "https://sandbox.pod.ir:1033/v1/pbc/payinvoice?invoiceId=477184&access_token=". $accessToken ."&key_id=". $handShake->keyId . "&timestamp=" . $timestamp . "&signature=". urlencode(base64_encode($signature));

