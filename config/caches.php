<?php

return [
	'path_set_cache' => [
        '/api/core/contents/enable' => [
            'type' => 'redis',
            'ttl' => 180
        ],
        '/api/cms/businesses/sub/enable' => [
            'type' => 'redis',
            'ttl' => 180
        ],
        '/api/core/services/market/enable' => [
            'type' => 'redis',
            'ttl' => 180
        ],

        
        /*

    // '/api/cms/tag-categories' => [
    //     'type' => 'redis',
    //     'ttl' => 28800
    // ],

    // '/api/cms/tag-categories/tree/{category_id}' => [
    //     'type' => 'redis',
    //     'ttl' => 28800
    // ],

/*
 *
 *
        '/api/cms/tickets/issuing' => [
            'type' => 'redis',
            'ttl' => 28800
        ],
        '/api/cms/services' => [
            'type' => 'redis',
            'ttl' => 28800
        ],
        '/api/cms/tag-categories/tree/service' => [
            'type' => 'redis',
            'ttl' => 28800
         ],
//        '/api/cms/my-businesses/2202' => [
//            'type' => 'redis',
//            'ttl' => 28800
//        ],
//        '/api/cms/tickets/templates' => [
//            'type' => 'redis',
//            'ttl' => 28800
//        ],
*/
    ],
    'path_del_cache' => [
/*
         '/api/core/contents/enable' => [
             '/api/cms/tag-categories/tree'
         ],

/*
        '/api/cms/services' => [
            '/api/cms/services' ,
            '/api/cms/tickets/issuing',
            '/api/cms/tag-categories/tree/service'
        ],
        '/api/cms/service_sets' => [
            '/api/cms/tickets/issuing',
            '/api/cms/tag-categories/tree/service'
        ],
//        '/api/cms/tickets/multi_factor_issuer' => [
//            '/api/cms/tickets/issuing'
//        ],
//        '/api/cms/tickets/templates' => [
//            '/api/cms/tickets/templates'
//        ],
//        '/api/cms/tickets/cancel' => [
//            '/api/cms/tickets/issuing'
//        ] ,
//        'api/cms/tickets/invoice/cancel' => [
//            '/api/cms/tickets/issuing'
//        ]
*/
    ],

    'ignore_del_cache' => [
        '/api/cms/universals/current-date',
        '/api/cms/users/currents',
        '/api/cms/users/handshake',
        '/api/cms/users/authorize',
        '/api/cms/users/authorize/verify',
        '/api/cms/users/authorize/token',
        '/api/cms/users/refresh_token',
        '/api​/core​/invoices​',
        '/api/core/invoices/cancel',
        '/api/cms/tickets/reception_aggregate',
        '/api/core/invoices/reduce',
        '/api/cms/tickets/cancel',
        '/api/core/invoices/multi-issuer',
        '/api/cms/tickets/reception_aggregate',
        '/api/core/carts',
        '/api/core/carts/destroy'
    ],

    'unlimited_ttl' => 8640000
];
