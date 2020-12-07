<?php

return [
    'is' => [
        'rule' => 'is',
        'name' => 'برابر بودن مقدار فیلد',
        'type' => 'operators'
    ],
    'has' => [
        'rule' => 'has',
        'name' => 'شامل بودن',
        'type' => 'operators'
    ],
    'exist' => [
        'rule' => 'exist',
        'name' => 'وجود دارد',
        'type' => 'operators'
    ],
    'gt' => [
        'rule' => 'gt',
        'name' => 'بزرگتر',
        'type' => 'operators'
    ],
    'gte' => [
        'rule' => 'gte',
        'name' => 'بزرگتر مساوی',
        'type' => 'operators'
    ],
    'lt' => [
        'rule' => 'lt',
        'name' => 'کوچکتر',
        'type' => 'operators'
    ],
    'lte' => [
        'rule' => 'lte',
        'name' => 'کوچکتر مساوی',
        'type' => 'operators'
    ],
    'and' => [
        'rule' => 'and',
        'name' => 'می شوند  AND  می تواند حاوی لیستی از شرط ها باشد که با شرط جاری',
        'type' => 'comparison_operators'
    ],
    'or' => [
        'rule' => 'or',
        'name' => 'می شوند  OR  می تواند حاوی لیستی از شرط ها باشد که با شرط جاری',
        'type' => 'comparison_operators'
    ],
    'not' => [
        'rule' => 'not',
        'name' => 'می شوند  NOT  می تواند حاوی لیستی از شرط ها باشد که با شرط جاری',
        'type' => 'comparison_operators'
    ],
    'true' => [
        'rule' => 'true',
        'name' => 'درست',
        'type' => 'values'
    ],
    'false' => [
        'rule' => 'false',
        'name' => 'نادرست',
        'type' => 'values'
    ],
    'field' => [
        'rule' => 'field',
        'name' => 'فیلد مورد جستجو در متادیتا',
        'type' => 'fields'
    ],
    '_tag' => [
        'rule' => '_tag',
        'name' => 'جستجو در تگ',
        'type' => 'fields'
    ],
    '_tagtree' => [
        'rule' => '_tagtree',
        'name' => 'جستجو در تگ تری',
        'type' => 'fields'
    ],
    '_item.attribute_name' => [
        'rule' => '_item.attribute_name',
        'name' => 'attributeValues جستجو در ',
        'type' => 'fields'
    ],
    'obj1.obj2.obj3' => [
        'rule' => 'obj1.obj2.obj3',
        'name' => 'جستجو در بدنه متادیتا',
        'type' => 'fields'
    ],
    '_item.content' => [
        'rule' => '_item.content',
        'name' => 'جستجو در بخش توضیحات محتوا',
        'type' => 'fields'
    ],
    '_item.description' => [
        'rule' => '_item.description',
        'name' => 'جستجو در بخش توضیحات محصول',
        'type' => 'fields'
    ],
    '_item.enable' => [
        'rule' => '_item.enable',
        'name' => 'جستجو بر اساس وضعیت انتشار',
        'type' => 'fields'
    ],
    '_item.price' => [
        'rule' => '_item.price',
        'name' => 'جستجو بر اساس قیمت محصول',
        'type' => 'fields'
    ],
    '_item. discount' => [
        'rule' => '_item. discount',
        'name' => 'جستجو بر اساس تخفیف محصول',
        'type' => 'fields'
    ],
    '_item.canComment' => [
        'rule' => '_item.canComment',
        'name' => 'جستجو بر اساس وضعیت ایجاد کامنت',
        'type' => 'fields'
    ],
    '_item.canLike' => [
        'rule' => '_item.canLike',
        'name' => 'جستجو بر اساس وضعیت ایجاد لایک',
        'type' => 'fields'
    ],
    '_item.canRate' => [
        'rule' => '_item.canRate',
        'name' => 'جستجو بر اساس وضعیت امتیازدهی',
        'type' => 'fields'
    ],
];
