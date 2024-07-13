<?php

$contentParams = [
    // pod key => local config key
    'entityId' => 'entityId',
    'content_type_id' => 'contentTypeUniqueId'
];
$productsParams = [
    // pod key => local config key
    'entityId' => 'entityId',
    'product_type_id' => 'contentTypeUniqueId',
    'price' => 'price'
];
// EX: customerInvoiceId.invoiceId
// از این نوع ایندکس گذاری جهت آرایه ها یا آبجکت های تو در تو استفاده میشود.
$multiInvoiceParams = [
    // pod key => local config key
    'mainInvoiceId.invoiceId' => 'invoiceId',
    'mainInvoiceId.status' => 'mainInvoiceIdStatus',
    'billNumber' => 'billNumber',
    'customerInvoiceId.invoiceId' => 'customerInvoiceId',
    'customerInvoiceId.status' => 'customerInvoiceIdStatus',
    'invoiceTypeUniqueId' => 'invoiceTypeUniqueId',
    'metadata.totalAmountWithoutDiscount' => 'totalAmountWithoutDiscount'
];

$contentCategory = ['name' => 'content', 'title' => 'محتوا'];
$productCategory = ['name' => 'product', 'title' => 'محصول'];
$multiInvoiceCategory = ['name' => 'multi_invoice', 'title' => 'فاکتور تسهیمی'];

$contentTypeUniqueId = 'contentTypeUniqueId';
$productTypeUniqueId = 'contentTypeUniqueId';
$invoiceTypeUniqueId = 'invoiceTypeUniqueId';


return [
    'validServices' => [
        [
            "title" => "ذخیره محتوا",
            "url" => "Core\Packages\content\src\controllers\ContentPackageController@store",
            "name" => "content_store",
            "category" => $contentCategory,
            'params' => $contentParams,
            'uniqueId' => $contentTypeUniqueId,
        ],
        [
            "title" => "ایجاد و تعیین وضعیت انتشار محتوا",
            "url" => "Core\Packages\content\src\controllers\ContentPackageController@add_and_publish",
            "name" => "content_add_publish",
            "category" => $contentCategory,
            'params' => $contentParams,
            'uniqueId' => $contentTypeUniqueId,
        ],
        [
            "title" => "ویرایش محتوا",
            "url" => "Core\Packages\content\src\controllers\ContentPackageController@update",
            "name" => "content_update",
            "category" => $contentCategory,
            'params' => $contentParams,
            'uniqueId' => $contentTypeUniqueId,
        ],
        [
            "title" => "ویرایش و تعیین وضعیت انتشار محتوا",
            "url" => "Core\Packages\content\src\controllers\ContentPackageController@edit_and_publish",
            "name" => "content_edit_publish",
            "category" => $contentCategory,
            'params' => $contentParams,
            'uniqueId' => $contentTypeUniqueId,
        ],
        [
            "title" => "ویرایش محتوای من",
            "url" => "Core\Packages\content\src\controllers\ContentPackageController@update_my",
            "name" => "content_update_my_content",
            "category" => $contentCategory,
            'params' => $contentParams,
            'uniqueId' => $contentTypeUniqueId,
        ],
        [
            "title" => "ویرایش محتوا در وضعیت عدم انتشار",
            "url" => "Core\Packages\content\src\controllers\ContentPackageController@update_unpublish",
            "name" => "content_update_unpublish",
            "category" => $contentCategory,
            'params' => $contentParams,
            'uniqueId' => $contentTypeUniqueId,
        ],
        [
            "title" => "انتشار محتوا",
            "url" => "Core\Packages\content\src\controllers\ContentPackageController@publish",
            "name" => "content_publish",
            "category" => $contentCategory,
            'params' => $contentParams,
            'uniqueId' => $contentTypeUniqueId,
        ],
        [
            "title" => "انتشار دسته‌ای محتوا",
            "url" => "Core\Packages\content\src\controllers\ContentPackageController@publish_manage_batch",
            "name" => "content_batch_publish_manage",
            "category" => $contentCategory,
            'params' => $contentParams,
            'uniqueId' => $contentTypeUniqueId,
        ],
        [
            "title" => "انتشار دسته‌ای محتوا با نوع محتوا",
            "url" => "Core\Packages\content\src\controllers\ContentPackageController@publish_batch",
            "name" => "content_batch_publish",
            "category" => $contentCategory,
            'params' => $contentParams,
            'uniqueId' => $contentTypeUniqueId,
        ],
        [
            "title" => "عدم انتشار دسته‌ای محتوا",
            "url" => "Core\Packages\content\src\controllers\ContentPackageController@unpublish_manage_batch",
            "name" => "content_batch_unpublish_manage",
            "category" => $contentCategory,
            'params' => $contentParams,
            'uniqueId' => $contentTypeUniqueId,
        ],
        [
            "title" => "عدم انتشار دسته‌ای محتوا با نوع محتوا",
            "url" => "Core\Packages\content\src\controllers\ContentPackageController@unpublish_batch",
            "name" => "content_batch_unpublish",
            "category" => $contentCategory,
            'params' => $contentParams,
            'uniqueId' => $contentTypeUniqueId,
        ],
        [
            "title" => "عدم انتشار محتوا",
            "url" => "Core\Packages\content\src\controllers\ContentPackageController@unpublish",
            "name" => "content_unpublish",
            "category" => $contentCategory,
            'params' => $contentParams,
            'uniqueId' => $contentTypeUniqueId,
        ],
        [
            "title" => "ذخیره محصولات",
            "url" => "Core\Packages\product\src\controllers\ProductController@store",
            "name" => "product_store",
            "category" => $productCategory,
            'params' => $productsParams,
            'uniqueId' => $productTypeUniqueId
        ],
        [
            "title" => "ایجاد و تعیین وضعیت انتشار محصول",
            "url" => "Core\Packages\product\src\controllers\ProductController@addAndPublish",
            "name" => "product_add_publish",
            "category" => $productCategory,
            'params' => $productsParams,
            'uniqueId' => $productTypeUniqueId
        ],
        [
            "title" => "ویرایش محصولات",
            "url" => "Core\Packages\product\src\controllers\ProductController@update",
            "name" => "product_update",
            "category" => $productCategory,
            'params' => $productsParams,
            'uniqueId' => $productTypeUniqueId
        ],
        [
            "title" => "ویرایش مدیریتی محصول",
            "url" => "Core\Packages\product\src\controllers\ProductController@manageUpdate",
            "name" => "product_manage_update",
            "category" => $productCategory,
            'params' => $productsParams,
            'uniqueId' => $productTypeUniqueId
        ],
        [
            "title" => "ویرایش و تعیین وضعیت انتشار محصول",
            "url" => "Core\Packages\product\src\controllers\ProductController@addAndPublishUpdate",
            "name" => "product_edit_publish",
            "category" => $productCategory,
            'params' => $productsParams,
            'uniqueId' => $productTypeUniqueId
        ],
        [
            "title" => "انتشار محصول",
            "url" => "Core\Packages\product\src\controllers\ProductController@publish",
            "name" => "product_publish",
            "category" => $productCategory,
            'params' => $productsParams,
            'uniqueId' => $productTypeUniqueId
        ],
        [
            "title" => "انتشار دسته‌ای محصولات",
            "url" => "Core\Packages\product\src\controllers\ProductController@batchPublishProductType",
            "name" => "product_batch_publish",
            "category" => $productCategory,
            'params' => $productsParams,
            'uniqueId' => $productTypeUniqueId
        ],
        [
            "title" => "انتشار دسته‌ای محصولات توسط خدمت‌دهنده",
            "url" => "Core\Packages\product\src\controllers\ProductController@batchPublish",
            "name" => "product_provider_batch_publish",
            "category" => $productCategory,
            'params' => $productsParams,
            'uniqueId' => $productTypeUniqueId
        ],
        [
            "title" => "ویرایش و عدم انتشار محصول",
            "url" => "Core\Packages\product\src\controllers\ProductController@updateAndUnpublish",
            "name" => "product_update_unpublish",
            "category" => $productCategory,
            'params' => $productsParams,
            'uniqueId' => $productTypeUniqueId
        ],
        [
            "title" => "عدم انتشار محصول",
            "url" => "Core\Packages\product\src\controllers\ProductController@unpublish",
            "name" => "product_unpublish",
            "category" => $productCategory,
            'params' => $productsParams,
            'uniqueId' => $productTypeUniqueId
        ],
        [
            "title" => "عدم انتشار دسته‌ای محصولات توسط خدمت‌دهنده",
            "url" => "Core\Packages\product\src\controllers\ProductController@batchUnPublish",
            "name" => "product_provider_batch_unpublish",
            "category" => $productCategory,
            'params' => $productsParams,
            'uniqueId' => $productTypeUniqueId
        ],
        [
            "title" => "عدم انتشار دسته‌ای محصولات",
            "url" => "Core\Packages\product\src\controllers\ProductController@batchUnPublishProductType",
            "name" => "product_batch_unpublish",
            "category" => $productCategory,
            'params' => $productsParams,
            'uniqueId' => $productTypeUniqueId
        ],
        [
            "title" => "عدم انتشار دسته‌ای محصولات توسط خدمت‌دهنده",
            "url" => "Core\Packages\product\src\controllers\ProductController@batchUnPublish",
            "name" => "product_provider_batch_unpublish",
            "category" => $productCategory,
            'params' => $productsParams,
            'uniqueId' => $productTypeUniqueId
        ],
        [
            "title" => "عدم انتشار دسته‌ای محصولات",
            "url" => "Core\Packages\product\src\controllers\ProductController@batchUnPublishManage",
            "name" => "product_manage_batch_unpublish",
            "category" => $productCategory,
            'params' => $productsParams,
            'uniqueId' => $productTypeUniqueId
        ],
        [
            "title" => "انتشار دسته‌ای مدیریتی محصولات",
            "url" => "Core\Packages\product\src\controllers\ProductController@batchPublishManage",
            "name" => "product_manage_batch_publish",
            "category" => $productCategory,
            'params' => $productsParams,
            'uniqueId' => $productTypeUniqueId
        ],
        [
            "title" => "ویرایش فاکتور",
            "url" => "Core\Packages\invoice\src\controllers\InvoicePackageController@update",
            "name" => "invoices_update",
            "category" => $multiInvoiceCategory,
            'params' => $multiInvoiceParams,
            'uniqueId' => $invoiceTypeUniqueId
        ],
        [
            "title" => "ویرایش وضعیت فاکتور",
            "url" => "Core\Packages\invoice\src\controllers\InvoicePackageController@status_update",
            "name" => "invoices_status_update",
            "category" => $multiInvoiceCategory,
            'params' => $multiInvoiceParams,
            'uniqueId' => $invoiceTypeUniqueId
        ],
        [
            "title" => "صدور فاکتور تسهیمی",
            "url" => "Core\Packages\invoice\src\controllers\InvoicePackageController@multiFactorInvoiceType",
            "name" => "invoices_multi_invoice",
            "category" => $multiInvoiceCategory,
            'params' => $multiInvoiceParams,
            'uniqueId' => $invoiceTypeUniqueId
        ],
        [
            "title" => "استرداد فاکتور",
            "url" => "Core\Packages\invoice\src\controllers\InvoicePackageController@cancel",
            "name" => "invoices_cancel",
            "category" => $multiInvoiceCategory,
            'params' => $multiInvoiceParams,
            'uniqueId' => $invoiceTypeUniqueId
        ],
        [
            "title" => "تایید فاکتور",
            "url" => "Core\Packages\invoice\src\controllers\InvoicePackageController@verify",
            "name" => "invoices_verify",
            "category" => $multiInvoiceCategory,
            'params' => $multiInvoiceParams,
            'uniqueId' => $invoiceTypeUniqueId
        ],
        [
            "title" => "ویرایش وضعیت فاکتور",
            "url" => "Core\Packages\invoice\src\controllers\InvoicePackageController@status_update",
            "name" => "invoices_status_update",
            "category" => $multiInvoiceCategory,
            'params' => $multiInvoiceParams,
            'uniqueId' => $invoiceTypeUniqueId
        ],
    ]
];
