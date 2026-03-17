<?php

$config = config('oauth.tree');
$array = [
    'action',
    'content',
    'product',
    'invoice_types',
    'promotions',
    'tourismServices',
    'content_product_type',
    'product_type',
    'condition',
    'roles',
    'pages',
    'order_status',
    'movie',
    'entertainment',
    'sales_list',
    'business_configuration',
    'attresConfig',
    'business_tags',
    'businessLevel',
    'business',
    'appConfig',
    'business_agent',
    '',
    'content_type',
    'marketServices',
    'manageBundle',
    'providerBundle',
    'seller_business',
    'sub_business',
    'businessType',
    'carts',
    'guest',
    'user_favorite',
    'notifTemplate',
    'service_set',
    'ticketTemplate',
    'forceLog',
    'ticket',
    'section_wrapper',
    'group_sales',
    'socialActionConfig'
];

if (!empty($config)) {
    return array_values(array_unique(array_merge(array_keys($config), $array)));
} else {
    return $array;
}
