<?php

return [
    'operators' => [
        'is' => [
            'rule' => 'is',
            'name' => 'برابر بودن مقدار فیلد',
        ],
        'has' => [
            'rule' => 'has',
            'name' => 'شامل بودن',
        ],
        'exist' => [
            'rule' => 'exist',
            'name' => 'وجود دارد',
        ],
        'gt' => [
            'rule' => 'gt',
            'name' => 'بزرگتر',
        ],
        'gte' => [
            'rule' => 'gte',
            'name' => 'بزرگتر مساوی',
        ],
        'lt' => [
            'rule' => 'lt',
            'name' => 'کوچکتر',
        ],
        'lte' => [
            'rule' => 'lte',
            'name' => 'کوچکتر مساوی',
        ],
    ],
    'comparison_operators' => [
        'and' => [
            'rule' => 'and',
            'name' => 'می شوند  AND  می تواند حاوی لیستی از شرط ها باشد که با شرط جاری',
        ],
        'or' => [
            'rule' => 'or',
            'name' => 'می شوند  OR  می تواند حاوی لیستی از شرط ها باشد که با شرط جاری',
        ],
        'not' => [
            'rule' => 'not',
            'name' => 'می شوند  NOT  می تواند حاوی لیستی از شرط ها باشد که با شرط جاری',
        ],
    ],
    'values' => [
        'true' => [
            'rule' => 'true',
            'name' => 'درست',
        ],
        'false' => [
            'rule' => 'false',
            'name' => 'نادرست',
        ],
    ],
    'fields' => [
        'field' => [
            'rule' => 'field',
            'name' => 'فیلد مورد جستجو در متادیتا',
        ],
        '_tag' => [
            'rule' => '_tag',
            'name' => 'جستجو در تگ',
        ],
        '_tagtree' => [
            'rule' => '_tagtree',
            'name' => 'جستجو در تگ تری',
        ],
        '_item.attribute_name' => [
            'rule' => '_item.attribute_name',
            'name' => 'attributeValues جستجو در ',
        ],
        'obj1.obj2.obj3' => [
            'rule' => 'obj1.obj2.obj3',
            'name' => 'جستجو در بدنه متادیتا',
        ],
        '_item.content' => [
            'rule' => '_item.content',
            'name' => 'جستجو در بخش توضیحات محتوا',
        ],
        '_item.description' => [
            'rule' => '_item.description',
            'name' => 'جستجو در بخش توضیحات محصول',
        ],
        '_item.enable' => [
            'rule' => '_item.enable',
            'name' => 'جستجو بر اساس وضعیت انتشار',
        ],
        '_item.price' => [
            'rule' => '_item.price',
            'name' => 'جستجو بر اساس قیمت محصول',
        ],
        '_item. discount' => [
            'rule' => '_item. discount',
            'name' => 'جستجو بر اساس تخفیف محصول',
        ],
        '_item.canComment' => [
            'rule' => '_item.canComment',
            'name' => 'جستجو بر اساس وضعیت ایجاد کامنت',
        ],
        '_item.canLike' => [
            'rule' => '_item.canLike',
            'name' => 'جستجو بر اساس وضعیت ایجاد لایک',
        ],
        '_item.canRate' => [
            'rule' => '_item.canRate',
            'name' => 'جستجو بر اساس وضعیت امتیازدهی',
        ],

    ],
];
