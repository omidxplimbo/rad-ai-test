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

$tagTreeParams = [
    'category.id'=>'categoryId',
    'category.name'=>'categoryName',
    'code'=>'code',
    'enable'=>'enable',
    'id'=>'id',
    'name'=>'name'
];

$contentCategory = ['name' => 'content', 'title' => 'محتوا'];
$productCategory = ['name' => 'product', 'title' => 'محصول'];
$multiInvoiceCategory = ['name' => 'multi_invoice', 'title' => 'فاکتور تسهیمی'];
$tagTreeCategory = ['name' => 'tag', 'title' => 'برچسب درختی'];

$contentTypeUniqueId = 'contentTypeUniqueId';
$productTypeUniqueId = 'contentTypeUniqueId';
$invoiceTypeUniqueId = 'invoiceTypeUniqueId';
$tagTreeTypeUniqueId = 'tagTreeTypeUniqueId';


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
            "title" => "آرشیو محتوا (همراه با امکان بازیابی محتوا)",
            "url" => "Core\Packages\content\src\controllers\ContentPackageController@archive_store",
            "name" => "content_archive_store",
            "category" => $contentCategory,
            'params' => $contentParams,
            'uniqueId' => $contentTypeUniqueId,
        ],
        [
            "title" => "آرشیو مدیریتی محتوا(همراه با امکان بازیابی محتوا)",
            "url" => "Core\Packages\content\src\controllers\ContentPackageController@archive_manage",
            "name" => "content_archive_manage",
            "category" => $contentCategory,
            'params' => $contentParams,
            'uniqueId' => $contentTypeUniqueId,
        ],
        [
            "title" => "بازیابی محتوای آرشیو شده",
            "url" => "Core\Packages\content\src\controllers\ContentPackageController@unarchive_store",
            "name" => "content_unarchive",
            "category" => $contentCategory,
            'params' => $contentParams,
            'uniqueId' => $contentTypeUniqueId,
        ],
        [
            "title" => "بازیابی محتوای آرشیو شده مدیریتی",
            "url" => "Core\Packages\content\src\controllers\ContentPackageController@unarchive_manage",
            "name" => "content_unarchive_manage",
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
            "title" => "آرشیو  محصولات ( خدمت‌دهنده)",
            "url" => "Core\Packages\product\src\controllers\ProductController@manageArchiveStore",
            "name" => "product_manage_archive_store",
            "category" => $productCategory,
            'params' => $productsParams,
            'uniqueId' => $productTypeUniqueId
        ],
        [
            "title" => "آرشیو مدیریتی محصولات (مدیریتی)",
            "url" => "Core\Packages\product\src\controllers\ProductController@manageArchive",
            "name" => "product_archive_manage",
            "category" => $productCategory,
            'params' => $productsParams,
            'uniqueId' => $productTypeUniqueId
        ],
        [
            "title" => "(خدمت دهنده بر اساس نوع محصول)آرشیو محصول (همراه با امکان بازیابی محصول) ",
            "url" => "Core\Packages\product\src\controllers\ProductController@archive_store",
            "name" => "product_archive_store",
            "category" => $productCategory,
            'params' => $productsParams,
            'uniqueId' => $productTypeUniqueId
        ],
        [
            "title" => "بازیابی محصولات آرشیو شده ( خدمت‌دهنده)",
            "url" => "Core\Packages\product\src\controllers\ProductController@manageUnArchiveStore",
            "name" => "product_manage_unarchive",
            "category" => $productCategory,
            'params' => $productsParams,
            'uniqueId' => $productTypeUniqueId
        ],
        [
            "title" => "بازیابی  محصولات آرشیو شده (مدیریتی)",
            "url" => "Core\Packages\product\src\controllers\ProductController@manageUnArchive",
            "name" => "product_unarchive_manage",
            "category" => $productCategory,
            'params' => $productsParams,
            'uniqueId' => $productTypeUniqueId
        ],
        [
            "title" => "بازیابی محصولات آرشیو شده (خدمت‌دهنده بر اساس نوع محصول)",
            "url" => "Core\Packages\product\src\controllers\ProductController@unarchive_store",
            "name" => "product_unarchive",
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
        [
            "title" => "ایجاد برچسب درختی جدید در دسته بندی",
            "url" => "Core\Packages\\tag\src\controllers\TagPackageController@tagsStore",
            "name" => "tags_tree_store",
            "category" => $tagTreeCategory,
            'params' => $tagTreeParams,
            'uniqueId' => $tagTreeTypeUniqueId,
        ],
        [
            "title" => "ویرایش یک برچسب درختی از دسته بندی",
            "url" => "Core\Packages\\tag\src\controllers\TagPackageController@tagsUpdate",
            "name" => "tags_tree_update",
            "category" => $tagTreeCategory,
            'params' => $tagTreeParams,
            'uniqueId' => $tagTreeTypeUniqueId,
        ],
        [
            "title" => "فعال کردن یک برچسب درختی از دسته بندی",
            "url" => "Core\Packages\\tag\src\controllers\TagPackageController@tagsPublish",
            "name" => "tags_tree_publish",
            "category" => $tagTreeCategory,
            'params' => $tagTreeParams,
            'uniqueId' => $tagTreeTypeUniqueId,
        ],
        [
            "title" => "غیر فعال کردن یک برچسب درختی از دسته بندی ",
            "url" => "Core\Packages\\tag\src\controllers\TagPackageController@tagsUnpublish",
            "name" => "tags_tree_unpublish",
            "category" => $tagTreeCategory,
            'params' => $tagTreeParams,
            'uniqueId' => $tagTreeTypeUniqueId,
        ],
        [
            "title" => "ویرایش والد برچسب درختی",
            "url" => "Core\Packages\\tag\src\controllers\TagPackageController@tagsParentUpdate",
            "name" => "tags_tree_parent_update",
            "category" => $tagTreeCategory,
            'params' => $tagTreeParams,
            'uniqueId' => $tagTreeTypeUniqueId,
        ],
        [
            "title" => "ویرایش کد برچسب درختی",
            "url" => "Core\Packages\\tag\src\controllers\TagPackageController@tagsCodeUpdate",
            "name" => "tags_tree_code_update",
            "category" => $tagTreeCategory,
            'params' => $tagTreeParams,
            'uniqueId' => $tagTreeTypeUniqueId,
        ]
    ]
];
