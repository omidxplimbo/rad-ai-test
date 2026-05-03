<?php

require_once __DIR__ . '/vendor/autoload.php';
$jobby = new \Jobby\Jobby();

//$outputLog = '/home/mbagheri/api.sepandar/public/156423Fanap.html';
//$outputLog = 'logs/addThings.log';

//$jobby->add('addThingsArtisan_1', [
//    'command' => 'php artisan addThings:start 1752efd76f184713a477ad9437369e97 0 5000',
//    'schedule' => '* * * * *',
//    'output' => $outputLog,
//    'enabled' => true
//]);
//$jobby->add('addThingsArtisan_2', [
//    'command' => 'php artisan addThings:start 1752efd76f184713a477ad9437369e97 5000 5000',
//    'schedule' => '* * * * *',
//    'output' => $outputLog,
//    'enabled' => true
//]);
//
//$jobby->add('checkOperateArtisan', [
//    'command' => 'php artisan checkOperate:start',
//    'schedule' => '* * * * *',
//    'output' => 'logs/checkOperate.log',
//    'enabled' => true
//]);
//
//$jobby->add('noSelfDeclarationArtisan',		 [
//    'command' => 'php artisan traverser:selfDeclaration && php artisan traverser:noSelfDeclaration',
//    'schedule' => '* * * * *',
//    'output' => 'logs/noSelfDeclaration.log',
//    'enabled' => true
//]);

/*
$jobby->add('selfDeclarationArtisan', [
    'command' => 'php artisan traverser:selfDeclaration',
    'schedule' => '* * * * *',
    'output' => 'logs/selfDeclaration.log',
    'enabled' => true
]);
*/
/*
$jobby->add('podInvoiceArtisan', [
    'command' => 'php artisan podInvoice:start',
    'schedule' => '* * * * *',
    'output' => 'logs/podInvoice.log',
    'enabled' => true
]);
*/
/*
$jobby->add('unassignedTagArtisan', [
    'command' => 'php artisan unassignedTag:start',
    'schedule' => '* * * * *',
    'output' => 'logs/unassignedTag.log',
    'enabled' => true
]);
*/

//$jobby->add('sendSmsArtisan', [
//    'command' => 'php artisan sendSms:start',
//    'schedule' => '* * * * *',
//    'output' => 'logs/sendSms.log',
//    'enabled' => true
//]);
//
//
//$jobby->add('checkOperateClassification', [
//    'command' => 'php artisan checkOperateClassification:start 1000',
//    'schedule' => '* * * * *',
//    'output' => 'logs/checkOperateClassification.log',
//    'enabled' => true
//]);
//
//$jobby->add('assginedToClassification', [
//    'command' => 'php artisan assginedToClassification:start 1000',
//    'schedule' => '* * * * *',
//    'output' => 'logs/assginedToClassification.log',
//    'enabled' => true
//]);
//
//$jobby->add('assginedToClassificationStatus', [
//    'command' => 'php artisan assginedToClassificationStatus:start 1000',
//    'schedule' => '* * * * *',
//    'output' => 'logs/assginedToClassificationStatus.log',
//    'enabled' => true
//]);

$jobby->run();
