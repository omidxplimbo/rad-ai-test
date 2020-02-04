<?php
require_once __DIR__ . '/vendor/autoload.php';
$jobby = new \Jobby\Jobby();

$jobby->add('coreRequestArtisan', [
    'command' => 'php artisan coreRequest:start',
    'schedule' => '* * * * *',
    'output' => 'logs/coreRequest.log',
    'enabled' => true
]);

$jobby->run();
