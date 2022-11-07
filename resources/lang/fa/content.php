<?php

return [
    'entityIdNotNullOrZero' => 'مقدار شناسه موجودیت نمی تواند خالی یا صفر باشد',
    'entityIdArray' => ' شناسه موجودیت باید به صورت آرایه باشد',
    'entityIdRequired' => 'مقادیر شناسه موجودیت را وارد نمایید',
    'entityIdNotFound' => 'اطلاعاتی برای شناسه موجودیت :entityId یافت نشد',
    'entityIdInvalid' => 'شناسه :entityId معتبر نمی باشد',
    'entityIdNotContent' => 'شناسه موجودیت از نوع محتوا نیست',
    'entityIdNotMatchUniqueId' => 'شناسه موجودیت  :entityId با نوع محتوای :uniqueId مطابقت ندارد ',


    'productArray' => 'لیست محصولات باید به شکل آرایه‌ای وارد شود.',
    'hashValidate' => 'فرمت ورودی هش صحیح نمی‌باشد.',
    'guildCodeValidate' => 'صنف با شناسه :guildCode جز اصناف کسب‌وکار نمی‌باشد.',
    'hashImageNotFound' => 'هش :hash نامعتبر است.',
    'tokenNotFound' => 'توکن وارد شده معتبر نمی‌باشد.',
    'tokenNotBusiness' => 'توکن وارد شده به عنوان سازمان در سیستم تنظیم نشده است.',
    'parentNotFound' => 'شناسه والد یافت نشد.',
    'inputNumber' => 'لطفا ورودی عددی صحیح برای :input وارد نمایید.',
    'paramInput' => ':input را وارد نمایید.',
    'servicePermission' => 'شما به :input دسترسی ندارید.',
    'userGetError' => 'دریافت اطلاعات کاربر با خطا مواجه شد.',
    'archivePostValidate' => 'پست با شناسه :postId یافت نشد یا قبلا آرشیو شده است.',
    'archivePostNotFound' => 'پست با شناسه :postId قبلا آرشیو نشده است.',
    'clientGetError' => 'دریافت اطلاعات کلاینت با خطا مواجه شد.',
    'clientUniqueError' => 'شناسه مشتری :client قبلا انتخاب شده است.',
    'saveRecordError' => 'عملیات ذخیره‌سازی با خطا مواجه شد.',
    'deleteRecordError' => 'عملیات حذف با خطا مواجه شد.',
    'processError' => 'عملیات با خطا مواجه شد.',
    'guildGetError' => 'دریافت لیست اصناف با خطا مواجه شد.',
    'userNotProvider' => 'کاربر خدمت دهنده نمی‌باشد.',
    'productNotFound' => 'محصول مورد نظر یافت نشد.',
    'productCategoryNotFound' => 'دسته‌بندی محصول مورد نظر یافت نشد.',
    'itemArray' => 'لطفا :input را به صورت آرایه وارد نمایید.',
    'itemNotValid' => ':input ارسال شده نامعتبر است.',
    'notValidType' => 'نوع انتخاب شده صحیح نمی‌باشد.',
    'invalidSignature' => 'امضای دیجیتال معتبر نمی‌باشد.',

    'postIdNotNullOrZero' => 'مقدار شناسه پست نمی تواند خالی یا صفر باشد',
    'postIdArray' => ' شناسه پست باید به صورت آرایه باشد',
    'postIdNotContent' => 'پست :postId مربوط به محتوا نمی باشد',
    'postIdNotMatchUniqueId' => 'شناسه پست  :postId با نوع محتوای :uniqueId مطابقت ندارد ',
    'postIdInvalid' => 'شناسه پست :postId معتبر نمی باشد',

    'publishStatusInvalid' => 'مقدار فیلد وضعیت انتشار معتبر نمی باشد',
    'publishNotDraft' => 'انتشار برای پیش نویس ها امکان پذیر نمی باشد ',

    'fieldCodeArray' => ' فیلد کد باید به صورت آرایه باشد',
    'fieldCodeValueNotMatch' => 'مقدار وارد شده برای فیلد :fieldCode با کد فیلد :fieldTitle صحیح نیست',
    'fieldValueNotFound' => ' شناسه :fieldValue یافت نشد',
    'fieldsNotHave' => 'هیچ فیلدی برای نوع محتوای مذکور تعریف نشده است.',
    'fieldInvalid' => 'فیلد :code معتبر نمی باشد',
    'fieldCodeBeArray' => 'مقدار فیلد :fieldTitle باید آرایه باشد. کد فیلد: :fieldCode ',
    'fieldCodeNotArray' => 'مقدار فیلد :fieldTitle باید آرایه باشد. کد فیلد: :fieldCode ',
    'fieldCountMin' => 'حداقل تعداد مقادیر :fieldTitle باید :count تا باشد',
    'fieldCountMax' => 'حداقل تعداد مقادیر :fieldTitle باید :count تا باشد',
    'fieldNotBelongToContentType' => 'شناسه :fieldValue مربوط به نوع محتوای :fieldTitle نمی باشد. کدفیلد :fieldCode',
    'fieldCodeNotDuplicate' => 'کد فیلد تکراری جایز نمی باشد',
    'fieldRequiredLeastOne' => ' حداقل یکی از فیلد های الزامی زیر باید وارد شود : :fields  ',
    'fieldRequiredAll' => ' مقدار همه فیلد های الزامی زیر باید وارد شود : :fields  ',
    'fieldRelatedRequiredAll' => ' مقدار همه فیلد های محتوای مرتبط الزامی زیر باید وارد شود : :fields  ',
    'fieldCharLimit' => 'تعداد کاراکترهای ورودی فیلد :fieldTitle با کد :fieldCode باید کمتر از :limit باشد.',

    'operationHasIs' => 'عبارت شرطی مجاز(is, has, startWith, endWith,lt,lte,gt,gte,exist,notExist)',
    'operationHasIs2' => 'عبارت شرطی مجاز(is, has, startWith, endWith,exist,notExist)',
    'operationAndOr' => 'عبارت شرطی فقط میتواند and یا or باشد',
    'fieldCodeValuesSame' => 'تعداد فیلدها و مقادیر باید یکسان باشد',
    'tagsArray' => ' برچسب باید به صورت آرایه باشد',

    'tagTreesCodeArray' => ' کد برچسب‌های درختی می بایست به صورت آرایه باشد',
    'ssoNotFound' => 'شناسه کاربر یافت نشد',
    'uniqueIdNotFound' => 'اطلاعاتی برای شناسه یکتا :uniqueId یافت نشد',
    'tagTreeNotFound' => 'برچسب درختی یافت نشد.',
    'checkBoolean' => 'مقدار فیلد :field فقط می تواند true یا false باشد',
    'tagTreeHasChild' => 'دسته‌بندی ارسال شده با نام :input دارای فرزند می‌باشد.',
    'relatedContentEntityIdInvalid' => 'شناسه محتوای مرتبط معتبر نمی باشد',
    'relatedContentStructureInvalid' => 'ساختار محتوای مرتبط معتبر نمی باشد',
    'relatedContentPostIdInvalid' => 'شناسه پست :postId محتوای مرتبط یک محتوای دیگر می باشد',
    'relatedContentEntityIdInvalid' => 'شناسه :entityId نمی تواند به عنوان محتوای مرتبط باشد ',
    'notAllowedUseTag' => 'استفاده ازمقدار :input به عنوان برچسب، غیرمجاز است.',
    'relatedProductEntityInvalid' => 'شناسه محتوای مرتبط معتبر نمی باشد',
    'relatedProductStructureInvalid' => 'ساختار محتوای مرتبط معتبر نمی باشد',
    'notValidFilter' => 'فیلتر :input معتبر نمی‌باشد.',
    'uniqueIdContentEntityIdNotMatch' => 'شناسه :entityId مربوط به نوع محتوای :uniqueId نمی باشد',

    'contentNotFound' => 'چنین محتوایی وجود ندارد ',
    'contentEnableNotFound' => 'محتوا با شناسه :fieldValue در محتواهای منتشر شده از نوع :fieldTitle وجود ندارد',
    'contentNotDraft' => 'محتوا نمی تواند از نوع پیش نویس باشد',
    'contentAbility' => 'این امکان فقط برای محتوا امکان پذیر است ',
    'contentNotAccess' => 'دسترسی به محتوا مورد نظر وجود ندارد',
    'contentNotEdit' => 'کاربر اجازه تغییر وضعیت ویرایش محتوا را ندارد.',
    'contentNotAccessEditUser' => ' کاربر اجازه ویرایش محتوا با شناسه :entityId را ندارد. ',
    'contentMustDraft' => 'محتوا از نوع پیش نویس نمی باشد',
    'contentNotEnable' => 'محتوا با شناسه :entityId فعال نمی‌باشد.',

    'draftNotAbility' => 'این امکان برای پیش نویس ها امکان پذیر نمی باشد ',
    'draftNotEdit' => ' کاربر اجازه ویرایش پیش‌نویس محتوا با شناسه :entityId را ندارد. ',

    'uniqueIdNotContent' => 'شناسه یکتا :uniqueId از نوع محتوا نیست',
    'uniqueIdNotArray' => 'مقدار شناسه یکتا نمی تواند آرایه باشد',

    'fieldCodePeriodInvalid' => 'مقدار بازه فیلد :fieldCode نامعتبر است',

    'lngRequired' => 'مقدار طول جغرافیایی الزامی است',
    'lngNotArray' => 'مقدار طول جغرافیایی نمی تواند آرایه باشد',
    'lngInvalid' => 'فیلد طول جغرافیایی معتبر نمی باشد',

    'latRequired' => 'مقدار عرض جغرافیایی الزامی است',
    'latNotArray' => 'مقدار عرض جغرافیایی نمی تواند آرایه باشد',
    'latInvalid' => 'فیلد عرض جغرافیایی معتبر نمی باشد',

    'productEnableNotFound' => 'محصول با شناسه :fieldValue در محصولات منتشر شده از نوع :fieldTitle وجود ندارد',

    'archivedNotPossibleForContentType' => 'امکان ارشیو وجود ندارد زیرا نوع محتوای :uniqueId آرشیو شده است',

    'queryNotEmpty' => 'عبارت جستجو را وارد نمایید',

    'guildCodesArray' => 'کد صنف باید به صورت آرایه باشد',

    'dateFrom' => 'فیلد تاریخ از معتبر نمی باشد',

    'dateTo' => 'فیلد تاریخ تا معتبر نمی باشد',
    'tagsRequired' => 'مقدار برچسب‌ها نباید خالی باشد',
    'codeReservedSystemName' => 'کد :code جز کلمات رزرو شده سیستم می باشد',

    'uploadFolderDontExist' => 'به منظور بارگذاری فایل‌های محتوای کاربر مهمان، ابتدا محل ذخیره فایل در نوع محتوا را تکمیل نمایید.',
    'fieldCodeMustFile' => 'فیلد :fieldCode مورد نظر باید از نوع فایل باشد',
    'fieldCodeMaxFileSize' => 'حداکثر سایز فایل برای فیلد :fieldCode باید 2M باشد',
    'fieldCodeAllowExtensions' => 'فایل آپلود شده برای فیلد :fieldCode معتبر نمی باشد . فایل های مجاز(:allowExtensions)',
    'entityIdNotEnable' => 'شناسه موجودیت  :entityId در حالت منتشر شده است',

    'codeNotRelated' => 'فیلد :code نمیتواند جز فیلد های مرتبط مربوط به این نوع :type باشد.',

    'relatedContentNotInFields' => 'فیلدکد :fieldCode قبلاً با عنوان :fieldTitle به نوع :type اضافه شده است، در نتیجه امکان افزودن نوع محصول مرتبط با کد :fieldCode به نوع :type وجود ندارد.',
    'relatedProductNotInFields' => 'فیلدکد :fieldCode قبلاً با عنوان :fieldTitle به نوع :type اضافه شده است، در نتیجه امکان افزودن نوع محتوای مرتبط با کد :fieldCode به نوع :type وجود ندارد.',

    'fieldCodeTimeInvalid' => 'مقدار زمان فیلد :fieldCode نامعتبر است',
    'contentIsNotPossible' => 'امکان :service وجود ندارد.',
    'contentIsGuestStore' => 'امکان ذخیره محتوای مهمان (isGuest: True) با استفاده از این سرویس وجود ندارد. برای ایجاد این نوع از محتوا، از سرویس مختص ایجاد محتوای مهمان استفاده نمایید.',
    'contentIsGuest' => 'امکان :text وجود ندارد.',
    'contentNotGuest' => 'نوع محتوای ارسالی باید از نوع Guest یا مهمان باشد.',
    'contentTypeNotAccess' => 'دسترسی به نوع محتوا مورد نظر وجود ندارد',
    'tagTreeArray' => ' برچسب درختی باید به صورت آرایه باشد',
    'postIdArchived' => 'پست :postId قبلا آرشیو شده است',
    'entityIdsNotNull'=>'مقدار شناسه موجودیت نمی‌تواند خالی باشد',


];
