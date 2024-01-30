<?php

$contentParams = [
    // pod key => local config key
    'entityId' => 'entityId',
    'content_type_id' => 'contentTypeUniqueId'
];
$contentUniqueId = 'contentTypeUniqueId';

$productsParams = [
    'entityId' => 'entityId',
    'product_type_id' => 'contentTypeUniqueId',
    'price' => 'price'
];
$productUniqueId = 'contentTypeUniqueId';


return [
    'validServices' => [
        [
            "title" => "ذخیره محتوا",
            "url" => "Core\\Packages\\content\\src\\controllers\\ContentPackageController@store",
            "name" => "content_store",
            "category" => "محتواها",
            'params' => $contentParams,
            'uniqueId' => $contentUniqueId,
        ],
        [
            "title" => "ایجاد و تعیین وضعیت انتشار محتوا",
            "url" => "Core\\Packages\\content\\src\\controllers\\ContentPackageController@add_and_publish",
            "name" => "content_add_publish",
            "category" => "محتواها",
            'params' => $contentParams,
            'uniqueId' => $contentUniqueId,
        ],
        [
            "title" => "ویرایش محتوا",
            "url" => "Core\\Packages\\content\\src\\controllers\\ContentPackageController@update",
            "name" => "content_update",
            "category" => "محتواها",
            'params' => $contentParams,
            'uniqueId' => $contentUniqueId,
        ],
        [
            "title" => "ویرایش و تعیین وضعیت انتشار محتوا",
            "url" => "Core\\Packages\\content\\src\\controllers\\ContentPackageController@edit_and_publish",
            "name" => "content_edit_publish",
            "category" => "محتواها",
            'params' => $contentParams,
            'uniqueId' => $contentUniqueId,
        ],
        [
            "title" => "ویرایش محتوای من",
            "url" => "Core\\Packages\\content\\src\\controllers\\ContentPackageController@update_my",
            "name" => "content_update_my_content",
            "category" => "محتواها",
            'params' => $contentParams,
            'uniqueId' => $contentUniqueId,
        ],
        [
            "title" => "ویرایش محتوا در وضعیت عدم انتشار",
            "url" => "Core\\Packages\\content\\src\\controllers\\ContentPackageController@update_unpublish",
            "name" => "content_update_unpublish",
            "category" => "محتواها",
            'params' => $contentParams,
            'uniqueId' => $contentUniqueId,
        ],
        [
            "title" => "انتشار محتوا",
            "url" => "Core\\Packages\\content\\src\\controllers\\ContentPackageController@publish",
            "name" => "content_publish",
            "category" => "محتواها",
            'params' => $contentParams,
            'uniqueId' => $contentUniqueId,
        ],
        [
            "title" => "انتشار دسته‌ای محتوا",
            "url" => "Core\\Packages\\content\\src\\controllers\\ContentPackageController@publish_manage_batch",
            "name" => "content_batch_publish_manage",
            "category" => "محتواها",
            'params' => $contentParams,
            'uniqueId' => $contentUniqueId,
        ],
        [
            "title" => "انتشار دسته‌ای محتوا با نوع محتوا",
            "url" => "Core\\Packages\\content\\src\\controllers\\ContentPackageController@publish_batch",
            "name" => "content_batch_publish",
            "category" => "محتواها",
            'params' => $contentParams,
            'uniqueId' => $contentUniqueId,
        ],
        [
            "title" => "عدم انتشار دسته‌ای محتوا",
            "url" => "Core\\Packages\\content\\src\\controllers\\ContentPackageController@unpublish_manage_batch",
            "name" => "content_batch_unpublish_manage",
            "category" => "محتواها",
            'params' => $contentParams,
            'uniqueId' => $contentUniqueId,
        ],
        [
            "title" => "عدم انتشار دسته‌ای محتوا با نوع محتوا",
            "url" => "Core\\Packages\\content\\src\\controllers\\ContentPackageController@unpublish_batch",
            "name" => "content_batch_unpublish",
            "category" => "محتواها",
            'params' => $contentParams,
            'uniqueId' => $contentUniqueId,
        ],
        [
            "title" => "عدم انتشار محتوا",
            "url" => "Core\\Packages\\content\\src\\controllers\\ContentPackageController@unpublish",
            "name" => "content_unpublish",
            "category" => "محتواها",
            'params' => $contentParams,
            'uniqueId' => $contentUniqueId,
        ],
        [
            "title" => "ویرایش و تعیین وضعیت انتشار محتوا",
            "url" => "Core\Packages\content\src\controllers\ContentPackageController@edit_and_publish",
            "name" => "content_edit_publish",
            "category" => "محتواها",
            'params' => $contentParams,
            'uniqueId' => $contentUniqueId,
        ],
        [
            "title" => "ذخیره محصولات",
            "url" => "Core\\Packages\\product\\src\\controllers\\ProductController@store",
            "name" => "product_store",
            "category" => "محصولات",
            'params' => $productsParams,
            'uniqueId' => $productUniqueId
        ],
        [
            "title" => "ایجاد و تعیین وضعیت انتشار محصول",
            "url" => "Core\\Packages\\product\\src\\controllers\\ProductController@addAndPublish",
            "name" => "product_add_publish",
            "category" => "محصولات",
            'params' => $productsParams,
            'uniqueId' => $productUniqueId
        ],
        [
            "title" => "ویرایش محصولات",
            "url" => "Core\\Packages\\product\\src\\controllers\\ProductController@update",
            "name" => "product_update",
            "category" => "محصولات",
            'params' => $productsParams,
            'uniqueId' => $productUniqueId
        ],
        [
            "title" => "ویرایش مدیریتی محصول",
            "url" => "Core\\Packages\\product\\src\\controllers\\ProductController@manageUpdate",
            "name" => "product_manage_update",
            "category" => "محصولات",
            'params' => $productsParams,
            'uniqueId' => $productUniqueId
        ],
        [
            "title" => "ویرایش و تعیین وضعیت انتشار محصول",
            "url" => "Core\\Packages\\product\\src\\controllers\\ProductController@addAndPublishUpdate",
            "name" => "product_edit_publish",
            "category" => "محصولات",
            'params' => $productsParams,
            'uniqueId' => $productUniqueId
        ],
        [
            "title" => "انتشار محصول",
            "url" => "Core\\Packages\\product\\src\\controllers\\ProductController@publish",
            "name" => "product_publish",
            "category" => "محصولات",
            'params' => $productsParams,
            'uniqueId' => $productUniqueId
        ],
        [
            "title" => "انتشار دسته‌ای محصولات",
            "url" => "Core\\Packages\\product\\src\\controllers\\ProductController@batchPublishProductType",
            "name" => "product_batch_publish",
            "category" => "محصولات",
            'params' => $productsParams,
            'uniqueId' => $productUniqueId
        ],
        [
            "title" => "انتشار دسته‌ای محصولات توسط خدمت‌دهنده",
            "url" => "Core\\Packages\\product\\src\\controllers\\ProductController@batchPublish",
            "name" => "product_provider_batch_publish",
            "category" => "محصولات",
            'params' => $productsParams,
            'uniqueId' => $productUniqueId
        ],
        [
            "title" => "ویرایش و عدم انتشار محصول",
            "url" => "Core\\Packages\\product\\src\\controllers\\ProductController@updateAndUnpublish",
            "name" => "product_update_unpublish",
            "category" => "محصولات",
            'params' => $productsParams,
            'uniqueId' => $productUniqueId
        ],
        [
            "title" => "عدم انتشار محصول",
            "url" => "Core\\Packages\\product\\src\\controllers\\ProductController@unpublish",
            "name" => "product_unpublish",
            "category" => "محصولات",
            'params' => $productsParams,
            'uniqueId' => $productUniqueId
        ],
        [
            "title" => "عدم انتشار دسته‌ای محصولات توسط خدمت‌دهنده",
            "url" => "Core\\Packages\\product\\src\\controllers\\ProductController@batchUnPublish",
            "name" => "product_provider_batch_unpublish",
            "category" => "محصولات",
            'params' => $productsParams,
            'uniqueId' => $productUniqueId
        ],
        [
            "title" => "عدم انتشار دسته‌ای محصولات",
            "url" => "Core\\Packages\\product\\src\\controllers\\ProductController@batchUnPublishProductType",
            "name" => "product_batch_unpublish",
            "category" => "محصولات",
            'params' => $productsParams,
            'uniqueId' => $productUniqueId
        ],
        [
            "title" => "عدم انتشار دسته‌ای محصولات توسط خدمت‌دهنده",
            "url" => "Core\\Packages\\product\\src\\controllers\\ProductController@batchUnPublish",
            "name" => "product_provider_batch_unpublish",
            "category" => "محصولات",
            'params' => $productsParams,
            'uniqueId' => $productUniqueId
        ],
        [
            "title" => "عدم انتشار دسته‌ای محصولات",
            "url" => "Core\\Packages\\product\\src\\controllers\\ProductController@batchUnPublishManage",
            "name" => "product_manage_batch_unpublish",
            "category" => "محصولات",
            'params' => $productsParams,
            'uniqueId' => $productUniqueId
        ],
        [
            "title" => "انتشار دسته‌ای مدیریتی محصولات",
            "url" => "Core\\Packages\\product\\src\\controllers\\ProductController@batchPublishManage",
            "name" => "product_manage_batch_publish",
            "category" => "محصولات",
            'params' => $productsParams,
            'uniqueId' => $productUniqueId
        ]
    ]
];
