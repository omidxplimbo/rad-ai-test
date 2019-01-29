<?php

return [
    'oracle' => [
        'driver' => 'oracle',
        'host' => env('DB_HOST', 'orgnrfpspsd0201.fns'),
        'port' => env('DB_PORT', '1525'),
        'database' => env('DB_DATABASE', 'PDB_FPSPS_DETC'),
        'service_name' => 'PDB_FPSPS_DETC',
        'username' => env('DB_USERNAME', 'FPSPS_ETC'),
        'password' => env('DB_PASSWORD', strtolower('FPSPS_ETC')),
        'charset' => env('DB_CHARSET', 'UTF8'),
        'prefix' => env('DB_PREFIX', ''),
        'prefix_schema' => env('DB_SCHEMA_PREFIX', ''),
    ],
];
