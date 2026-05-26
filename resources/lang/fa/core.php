<?php

return [


    /*
     * ---------------------------------------------GLOBAL---------------------------------------------
     */
    'ssoNotFound' => 'شناسه کاربر یافت نشد',

    'tagsArray' => ' تگ می بایست به صورت آرایه باشد',
    'tagsRequired' => 'مقدار تگ ها نباید خالی باشد',

    'tagTreeArray' => ' برچسب درختی می بایست به صورت آرایه باشد',
    'tagTreeNameArray' => ' نام برچسب درختی می بایست به صورت آرایه باشد',
    'tagTreeNotFound' => 'تگ تری یافت نشد',
    'tagTreeHasChild' => ' دسته بندی ارسال شده با نام :tagTreeName  دارای فرزند می باشد ',
    'tagTreeInvalid' => 'شناسه دسته بندی معتبر نمی باشد',

    'uniqueIdNotFound' => 'اطلاعاتی برای شناسه یکتا :uniqueId یافت نشد',

    'invalidPaginationBool' => 'نوع ورودی حذف صفحه‌بندی نادرست است',
    'ignorePaginationSize' => 'حذف صفحه‌بندی و سایز و افست نمی‌تواند همزمان ارسال شود',

    'idNotFound' => 'شناسه :id یافت نشد',
    'invalidPaginationBool' => 'نوع ورودی حذف صفحه‌بندی نادرست است',
    'ignorePaginationSize' => 'حذف صفحه‌بندی و سایز و افست نمی‌تواند همزمان ارسال شود',


    'postIdArchived' => 'پست :postId قبلا آرشیو شده است',
    'postIdNotArchived' => 'پست :postId آرشیو نشده است',

    'inputBoolean' => 'لطفا ورودی را به شکل صحیح true یا false وارد نمایید.',

    'fieldDuplicate' => "فیلد :field تکراری است",

    'fieldNotFound' => 'فیلد یافت نشد',

    'fieldCodeValuesSame' => 'تعداد فیلدها و مقادیر باید یکسان باشد',

    'tagTreesCategoryValuesSame' => 'تعداد تگ تری ها و گروه تگ تری باید یکسان باشد',

    'businessIsNotSeller' => ' کسب و کار مورد نظر از نوع فروشنده نمی باشد ',
    'yourBusinessIsNotSeller' => ' کسب و کار شما فروشنده نمی باشد ',

    'BusinessIdNotFound' => ' شناسه بیزینس یافت نشد ',
    'BusinessNotFound' => ' کسب‌وکار مورد نظر یافت نشد ',
    'itemNumeric' => ':item باید عددی باشد.',
    'itemPercent' => ':item باید عددی بین 0 تا 100 باشد.',
    'timeNotValid' => 'تاریخ شروع نمی‌تواند بعد از تاریخ اتمام باشد.',
    'timeNotValidDay' => 'تاریخ شروع باید از روز جاری به بعد انتخاب شود.',
    'itemBiggerThanZero' => ':item باید بیشتر از صفر باشد.',
    'userNotFound' => 'اطلاعات کاربر مورد نظر یافت نشد.',
    'parentNotFound' => 'والد در سیستم یافت نشد.',
    /*
       * ---------------------------------------------CONTENT---------------------------------------------
       */
    'entityIdNotNullOrZero' => 'مقدار شناسه موجودیت نمی تواند خالی یا صفر باشد',
    'entityIdArray' => ' شناسه موجودیت باید به صورت آرایه باشد',
    'entityIdRequired' => 'مقادیر شناسه موجودیت را وارد نمایید',
    'entityIdNotFound' => 'اطلاعاتی برای شناسه موجودیت :entityId یافت نشد',
    'entityIdWithVersionIdNotFound' => 'اطلاعاتی برای شناسه موجودیت :entityId با شناسه نسخه :versionId نشد',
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
    'userNotProvider' => 'کاربر خدمت‌دهنده نمی‌باشد.',
    'productNotFound' => 'محصول مورد نظر یافت نشد.',
    'productCategoryNotFound' => 'دسته‌بندی محصول مورد نظر یافت نشد.',
    'itemArray' => 'لطفا :input را به صورت آرایه وارد نمایید.',
    'itemNotValid' => ':input ارسال شده نامعتبر است.',
    'notValidType' => 'نوع انتخاب شده صحیح نمی‌باشد.',
    'invalidSignature' => 'امضای دیجیتال معتبر نمی‌باشد.',

    'postIdNotNullOrZero' => 'مقدار شناسه پست نمی تواند خالی یا صفر باشد',
    'postIdArray' => ' شناسه پست باید به صورت آرایه باشد',
    'notPostIdArray' => ' فیلتر عدم نمایش پست باید به صورت آرایه باشد',
    'postIdNotContent' => 'پست :postId مربوط به محتوا نمی باشد',
    'postIdNotMatchUniqueId' => 'شناسه پست  :postId با نوع محتوای :uniqueId مطابقت ندارد ',
    'postIdInvalid' => 'شناسه پست :postIdمعتبر نمی باشد',

    'publishStatusInvalid' => 'مقدار فیلد وضعیت انتشار معتبر نمی باشد',
    'publishNotDraft' => 'انتشار برای پیش نویس ها امکان پذیر نمی باشد ',

    'fieldCodeArray' => ' فیلد کد باید به صورت آرایه باشد',
    'fieldCodeValueNotMatch' => 'مقدار وارد شده برای فیلد :fieldCode با کد فیلد :fieldTitle صحیح نیست',
    'fieldValueNotFound' => ' شناسه :fieldValue یافت نشد',
    'fieldsNotHave' => 'هیچ فیلدی برای نوع محتوای مذکور تعریف نشده است.',
    'fieldInvalid' => 'فیلد :codeمعتبر نمی باشد',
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
    'fieldValueMustBoolean' => 'مقدار :fieldCode می بایست true یا false باشد.',

    'operationHasIs' => 'عبارت شرطی مجاز(is, has, startWith, endWith,lt,lte,gt,gte,exist,notExist)',
    'operationHasIs2' => 'عبارت شرطی مجاز(is, has, startWith, endWith)',
    'operationAndOr' => 'عبارت شرطی فقط میتواند and یا or باشد',

    'tagTreesCodeArray' => ' کد برچسب‌های درختی می بایست به صورت آرایه باشد',

    'checkBoolean' => 'مقدار فیلد :field فقط می تواند true یا false باشد',

    'relatedContentStructureInvalid' => 'ساختار محتوای مرتبط معتبر نمی باشد',
    'relatedContentPostIdInvalid' => 'شناسه پست :postIdمحتوای مرتبط یک محتوای دیگر می باشد',
    'relatedContentEntityIdInvalid' => 'شناسه :entityId نمی تواند به عنوان محتوای مرتبط باشد ',

    'relatedProductEntityInvalid' => 'شناسه محتوای مرتبط معتبر نمی باشد',
    'relatedProductStructureInvalid' => 'ساختار محتوای مرتبط معتبر نمی باشد',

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

    'codeReservedSystemName' => 'کد :code جز کلمات رزرو شده سیستم می باشد',

    'uploadFolderDontExist' => 'به منظور بارگذاری فایل‌های محتوای کاربر مهمان، ابتدا محل ذخیره فایل در نوع محتوا را تکمیل نمایید.',
    'fieldCodeMustFile' => 'فیلد :fieldCode مورد نظر باید از نوع فایل باشد',
    'fieldCodeMaxFileSize' => 'حداکثر سایز فایل برای فیلد :fieldCode باید 2M باشد',
    'fieldCodeAllowExtensions' => 'فایل آپلود شده برای فیلد :fieldCode معتبر نمی باشد . فایل های مجاز(:allowExtensions)',
    /*
          * ---------------------------------------------CONTENT TYPES---------------------------------------------
          */
    'contentTypeNotAccess' => 'دسترسی به نوع محتوا مورد نظر وجود ندارد',
    'contentTypeNotStore' => 'به دلیل وجود فیلد از نوع غیر مجاز در فیلدهای اجباری پیش‌فرض، امکان ایجاد نوع :typeName وجود ندارد',
    'contentTypeInvalid' => ' فیلد نوع  معتبر نمی باشد',
    'contentTypeOwnerInvalid' => 'شناسه مالک نوع محتوا معتبر نمی باشد',
    'contentTypeUniqueIdNotFound' => 'نوع محتوای :uniqueId یافت نشد',
    'contentTypePostIdNotFound' => 'نوع محتوای :postId یافت نشد',
    'contentTypeAbility' => 'این امکان فقط برای نوع محتوا امکان پذیر است ',
    'contentTypeUsed' => 'از این نوع محتوا در برخی محتواها استفاده شده است و امکان حذف یا ویرایش آن وجود ندارد.',
    'contentTypeUsed2' => 'برای نوع محتوای :uniqueId چندین محتوا ثبت شده است',
    'contentTypeUsed3' => ' نوع :type مورد نظر در جایی دیگر بعنوان نوع :type مرتیط تعریف شده است',
    'contentTypeHaveArchive' => 'برای نوع محتوای :uniqueId چندین :typeName آرشیو شده وجود دارد',
    'contentTypeHaveDraft' => 'برای نوع محتوای :uniqueId چندین محتوای پیش نویس وجود دارد',

    'showEndUserPublicOrGuest' => 'در نوع محتوای مهمان یا عمومی، در صورتی که فیلد اجباری باشد، نمی‌توان فیلد نمایش به کاربر نهایی (showEndUser) را برابر با false قرار داد.',

    'excludeItemsNotArray' => 'فیلد عدم نمایش (excludeItems) باید آرایه باشد.',

    'excludeItemsInvalid' => ' مقدار :item برای فیلتر امکان عدم نمایش (excludeItems) معتبر نمی باشد.',

    /*
       * ---------------------------------------------CONTENT---------------------------------------------
       */
    'entityIdNotEnable' => 'شناسه موجودیت  :entityId در حالت منتشر شده است',

    'codeNotRelated' => 'فیلد :code نمیتواند جز فیلد های مرتبط مربوط به این نوع :type باشد.',

    'relatedContentNotInFields' => 'فیلدکد :fieldCode قبلاً با عنوان :fieldTitle به نوع :type اضافه شده است، در نتیجه امکان افزودن نوع محصول مرتبط با کد :fieldCode به نوع :type وجود ندارد.',
    'relatedProductNotInFields' => 'فیلدکد :fieldCode قبلاً با عنوان :fieldTitle به نوع :type اضافه شده است، در نتیجه امکان افزودن نوع محتوای مرتبط با کد :fieldCode به نوع :type وجود ندارد.',

    'fieldCodeTimeInvalid' => 'مقدار زمان فیلد :fieldCode نامعتبر است',

    'contentNotGuest' => 'نوع محتوای ارسالی باید از نوع Guest یا مهمان باشد.',

    /*
    * ---------------------------------------------CONTENT TYPES---------------------------------------------
    */

    'contentIsNotPossible' => 'امکان :service وجود ندارد.',


    'productTypeUsed' => 'از این نوع محصول در برخی محصول ها استفاده شده است و امکان حذف یا ویرایش آن وجود ندارد.',
    'productTypeUsed2' => 'برای نوع محصول :postId چندین محصول ثبت شده است',


    'postIdNotContentType' => 'پست :postId مربوط به نوع محتوا نمی باشد',

    'productCustomNotRegister' => 'نوع محصول سفارشی نمی توان ثبت کرد',

    'productNotPublic' => 'امکان عمومی کردن محصول وجود ندارد',

    'permissionTypeNotWithGuestPublic' => 'فیلد مجوز دسترسی  نمی‌تواند با فیلد حالت عمومی (public) یا مهمان (guest) ارسال شود.',
    'permissionTypeNotValid' => 'فیلد مجوز دسترسی معتبر نمی باشد(member,guest,private)',

    /*
              * ---------------------------------------------CONTENT TYPES---------------------------------------------
              */
    'accessContentOrProduct' => 'لطفا برای نوع دسترسی ها ورودی product یا content وارد نمایید',

    'requireFieldNotOptional' => 'فیلد اجباری پیش‌فرض را نمی توان اختیاری کرد.',

    'singleValueNotMultiValue' => "امکان تغییر مشخصه تک مقداری به چندمقداری، برای فیلد :title با کد :code وجود ندارد.",

    'haveManyCPNoChangeMultiValueField' => "برای نوع :typeName :uniqueId چندین :typeName ثبت شده است" .
        " امکان تغییر فیلد چند مقداری وجود ندارد ",

    'noCommon' => "فیلد های نوع محتوا نمی توانند مشترک یا غیر مشترک باشند.",
    'fieldNoCommon' => "فیلد :title نمی تواند مشترک باشد.",
    'fieldNoNotCommon' => "فیلد :title نمی تواند غیر مشترک باشد.",
    'haveManyProductNoChangeCommonField' => " امکان تغییر فیلد :code غیر مشترک به  مشترک در نوع محصول داری محصول وجود ندارد",
    'haveManyProductNoChangeCommonField2' => "از روی نوع محصول :uniqueId محصول ایجاد شده است. امکان حذف فیلدِ غیرمشترک :title با کد :code از نوع محصول وجود ندارد.",
    'productFieldNoNotCommon' => "فیلد سفارشی نوع محصول نمی تواند غیر مشترک باشد.",

    'productNotGuest' => 'امکان تعریف نوع محصول در حالت مهمان وجود ندارد.',

    'igNotChange' => 'به دلیل وجود محصول با فیلد غیر مشترک، امکان تغییر نسخه قالب مشخصه محصول (ig) وجود ندارد.',


    'isPublicIsGuest' => 'نوع محتوا در عین واحد نمی‌تواند حالت عمومی (public) و مهمان (guest) باشد.',


    /*
              * ---------------------------------------------CONTENT TYPES---------------------------------------------
              */
    'fieldNotOptional' => "فیلد :title را نمی توان اختیاری کرد.",

    'sizeMinMax' => " مقدار حداقل برای کد :code نباید از مقدار حداکثر بزرگتر باشد",

    'checkSize' => " مقدار برای کد :code نباید از :count بزرگتر باشد",

    'homatError' => 'خطا در دریافت اطلاعات از هومت',
    'homatRequired' => 'شناسه هومت را وارد نمایید',
    'homatArray' => 'شناسه هومت را به صورت آرایه وارد نمایید',

    'formatInvalid' => 'فرمت درخواست صحیح نمی باشد',

    'contentTypeFieldNoDelete' => 'امکانن حذف فیلد اجباری وجود ندارد.',

    'fieldNoDelete' => "امکان حذف فیلد :title با کد :code وجود ندارد.",


    'createCustomFieldNotAllow' => " افزودن فیلد سفارشی با کد :code مجاز نیست",
    'updateCustomFieldNotAllow' => " ویرایش فیلد سفارشی با کد :code مجاز نیست",

    'fieldNoCustomNotEdit' => "فیلد :code سفارشی نمی باشد و از این طریق نمی توان آنرا ویرایش کرد.",

    'fieldNoChange' => "نوع این فیلد :code قابل تغییر نمی‌باشد.",

    'fieldNoEdit' => "فیلد :fieldName قابل ویرایش نمی باشد زیرا :desc ",

    'fieldNoDuplicate' => "مقادیر فیلد نباید کد تکراری داشته باشند.",

    'haveManyContentNoEditField' => "قادر به ویرایش مقدار  :code از فیلد کد :type نمی باشید، چون برای آن محتوا تعریف شده است ",

    'fieldNotValues' => "این نوع فیلد نمی تواند مقادیر داشته باشد.",

    'fieldNotCommonNoDelete' => "فیلد :code سفارشی نمی باشد و از این طریق نمی توان آنرا حذف کرد.",

    'uiTypeFieldNotMatch' => "نوع فیلد :uiType صحیح نمی باشد. کد فیلد :code.",

    'fieldNotExistMultiple' => "سایز نوع فیلد  :uiTypeبصورت multiple موجود نمی باشد.",
    'fieldNotExistSingle' => "سایز نوع فیلد  :uiTypeبصورت single موجود نمی باشد.",

    'fieldNotCustomCode' => "کد :customCode نمی تواند به عنوان کد سفارشی استفاده شود.",

    'contentTypeNotFound' => 'نوع محتوای موردنظر یافت نشد.',
    'contentTypeNotContent' => "نوع محتوای مرتبط :uniqueId باید از نوع محتوا باشد",
    'contentTypeNotProduct' => "نوع محتوای مرتبط :uniqueId باید از نوع محصول باشد",
    'templateInvalid' => 'کد یکتای قالب صحیح نیست',

    'productTypeNotExist' => 'نوع محصول :uniqueId یافت نشد.',

    /*
           * ---------------------------------------------Voucher---------------------------------------------
           */
    'excludeVoucherProduct' => 'مقدار ورودی :exclude صحیح نمی‌باشد.',
    'hashValidateCount' => 'تعداد کاراکترهای مجاز برای هش 50 کاراکتر می‌باشد.',
    'voucherValidate' => 'شناسه کد تخفیف صحیح نمی‌باشد.',
    'voucherBlackListValidate' => 'محصول با شناسه :productId در لیست کدتخفیف قرار دارد.',

    'voucherParentCanNotBeDeleted' => 'کد تخفیف والد به علت استفاده، قابل حذف شدن نیست.',
    'voucherParentNotFound' => 'کد تخفیف والد وجود ندارد.',
    'voucherParentCanNotBeEdited' => 'کد تخفیف والد به علت استفاده، قابل ویرایش نیست.',
    'userNotManager' => 'کاربر درخواستی اجازه دسترسی به لیست مدیریتی تخفیف والد را ندارد.',
    'voucherParentCanNotBeFind' => 'کدتخفیف وارد شده وجود ندارد.',
    'voucherParentHashExists' => 'هش وارد شده تکراری است.',


    /*
          * ---------------------------------------------service---------------------------------------------
          */
    'notPossibleToSearch-1' => ' امکان جستجو همزمان روی کد و نام تگ تری وجود ندارد ',
    'notPossibleToSearch-2' => ' امکان جستجو همزمان روی کلمه کلیدی و نام وجود ندارد ',
    'notPossibleToSearch-3' => ' امکان جستجو همزمان روی کلمه کلیدی و وضعیت سرویس وجود ندارد ',
    'notPossibleToSearch-4' => ' امکان فیلتر هم‌زمان عبارت کلیدی، شناسه کسب‌وکار خدمت‌دهنده و وضعیت سرویس وجود ندارد ',
    'notPossibleToSearch-5' => ' امکان جستجو همزمان روی شناسه و نام تگ تری وجود ندارد ',
    'notPossibleToSearch-6' => ' امکان جستجو همزمان روی کلمه کلیدی و شناسه کسب و کار خدمت‌دهنده وجود ندارد ',
    'serviceNotFound' => ' سرویس یافت نشد ',
    'serviceNotActive' => ' سرویس فعال نمیباشد ',
    'PercentageSharing' => ' درصد تسهیم باید ۱۰۰ باشد ',
    'businessOwnerCannotBeDuplicated' => ' مالک کسب و کار نمی تواند تکراری باشد ',
    'RefundPercentageCannotBeMoreThan100' => ' درصد استرداد نباید بیشتر از ۱۰۰ باشد ',
    'ForThisLevelDivisionAlreadyDone' => ' برای این سطح قبلا تسهیم انجام شده است ',
    'sectionHasSaledProduct' => ' امکان حذف جایگاه :sectionName به دلیل فروش خدمات از این جایگاه وجود ندارد ',
    'sansHasSaledProduct' => ' امکان حذف سانس :sans به دلیل فروش خدمات از این سانس وجود ندارد ',
    'multiInvoicePercentNotAllowed' => ' مجموع درصد ارسال شده باید برابر 100 باشد ',


    /*
            * ---------------------------------------------product start---------------------------------------------
           */
    'operationIsHasStartWithEndWith' => "عبارت شرطی :fieldName فقط میتواند has|is|startWith|endWith باشد",
    'cannotLoadIg' => 'عدم امکان دریافت قالب مشخصه :igCode',
    'relatedPostIdIsNotValid' => "شناسه محتوای مرتبط صحیح نمی باشد",
    'relatedProductIdIsNotValid' => "شناسه محصول مرتبط صحیح نمی باشد",
    'relatedPostFormatIsNotValid' => "ساختار محتوای مرتبط معتبر نمی باشد",
    'relatedProductFormatIsNotValid' => "ساختار محصول مرتبط معتبر نمی باشد",

    'priceFieldMostBeNumeric' => "فیلدِ قیمت از باید بصورت عدد وارد شود",
    'priceToFieldMostBeNumeric' => "فیلدِ قیمت تا باید بصورت عدد وارد شود",
    'priceFromFieldMostBeNumeric' => "فیلد قیمت از نباید بزرگتر از فیلد قیمت تا باشد",
    'priceFromAndPriceToFieldValidate' => "فیلد قیمت تا نباید کوچکتر از فیلد قیمت از باشد",

    'discountFieldMostBeNumeric' => "فیلدِ تخفیف از باید بصورت عدد وارد شود",
    'discountToFieldMostBeNumeric' => "فیلدِ تخفیف تا باید بصورت عدد وارد شود",
    'discountFromFieldMostBeNumeric' => "فیلد تخفیف از نباید بزرگتر از فیلد تخفیف تا باشد",
    'discountFromAndDiscountToFieldValidate' => "فیلد تخفیف تا نباید کوچکتر از فیلد تخفیف از باشد",

    'fieldValueIsNotValid' => "مقدار وارد شده برای فیلد :fieldTitle با کد :filedCode صحیح نمی باشد",
    'fieldValueIsNotValidWithValue' => "محتوای ':fieldValue' که برای فیلدِِ ':fieldTitle' با شناسه‌ی ':filedCode'وارد شده معتبر نیست",

    'businessNotAllowedToCreateProduct' => 'کسب و کار دسترسی ایجاد محصول ندارد.',
    'businessNotAllowedToUpdateProduct' => 'کسب و کار دسترسی ویرایش محصول ندارد.',
    'userNotAllowedToUpdateProduct' => 'کاربر اجازه تغییر وضعیت ویرایش محصول را ندارد.',
    'businessNotAllowedToArchiveProduct' => 'کسب و کار دسترسی آرشیو محصول ندارد.',
    'businessNotAllowedToUnArchiveProduct' => 'کسب و کار دسترسی بازگردانی محصول ندارد.',
    'businessNotAllowedToUpdateSubProduct' => 'کسب و کار دسترسی ویرایش زیر محصول ندارد.',
    'businessNotAllowedToPublishProduct' => 'کسب و کار دسترسی انتشار محصول ندارد.',
    'youNotAllowedToThisProduct' => "شما به این محصول دسترسی ندارید.",
    'youNotAllowedToThisProductEntityId' => "کاربر اجازه ویرایش محصول با شناسه :entityId را ندارد.",
    'productStructureIsNotValid' => "ساختار محصول صحیح نمی باشد.",
    'cannotCreateSubProductForThisProduct' => "این محصول امکان ایجاد زیر محصول ندارد.",
    'codeFieldMostBeArray' => " فیلدِ کد می بایست به صورت آرایه باشد",
    'tagFieldMostBeArray' => " تگ می بایست به صورت آرایه باشد",
    'guildFieldMostBeArray' => "کد صنف باید به صورت آرایه باشد",
    'tagTreesFieldMostBeArray' => "نام تگ های درختی باید به صورت آرایه باشد",
    'tagTreeCodesFieldMostBeArray' => "کد تگ های درختی باید به صورت آرایه باشد",
    'entityIdFieldMostBeArray' => " شناسه موجودیت باید به صورت آرایه باشد",
    'thisProductTypeIsNotExists' => 'نوع محصول :uniqueId وجود ندارد.',
    'thisContentTypeIsNotProductType' => 'نوع کانتنت تایپ :uniqueId محصول نمی باشد.',
    'providerIsNotActive' => 'خدمت‌دهنده فعال نمی باشد.',
    'noInfoForThisUniqueId' => 'اطلاعاتی برای شناسه یکتا :uniqueId یافت نشد.',
    'noInfoForThisEntityId' => 'اطلاعاتی برای شناسه موجودیت :entityId یافت نشد.',
    'entityIdAndUniqueIdAreNotRelated' => ' شناسه :entityId با شناسه یکتا محصول :uniqueId همخوانی ندارد. ',
    'productIsNotActive' => "محصول فعال نمی باشد.",
    'productUniqueIdError' => "محصول از نوع :uniqueId نمی باشد.",
    'youAreNotProvider' => "ایجاد، ویرایش و دریافت لیست محصول فقط توسط خدمت‌دهنده امکان‌پذیر است.",
    'entityIdIsNotProduct' => "شناسه وارد شده از نوع محصول نمی باشد.",
    'entityIdIsNotProductWithId' => "پست :id مربوط به محصول نمی باشد",
    'productArchiveNotPossibleForContentType' => 'امکان آرشیو وجود ندارد زیرا نوع محصول :uniqueId آرشیو شده است',
    'productAtLeastFieldError' => "کاربر گرامی، علاوه بر فیلدهای تعداد موجودی، قیمت، نام و توضیحات محصول، ورود اطلاعات حداقل یکی از فیلدهای دیگر الزامی است.",
    'productAtLeastHomatFieldError' => "کاربر گرامی، علاوه بر فیلدِهای تعداد موجودی، قیمت، نام و توضیحات محصول، حداقل یک فیلدِ از مشخصه های (هومتی) محصول باید به نوع محصول اضافه و مقداردهی شود.",
    'fieldIsNotInProductType' => "فیلدی با کد :fieldCode در نوع محصول یافت نشد.",
    'fieldIsCommonCantChange' => "فیلدِ :fieldCode مشترک می باشد و امکان تغییر آن در زیر محصول وجود ندارد.",
    'unlimitedProductError' => "محصول نامحدود نمی تواند موجودی محدود داشته باشد.",
    'fieldValueMostBeArray' => "مقدار فیلدِ :fieldTitle با کد :codeMsg باید از نوع آرایه باشد.",
    'fieldValueMostNotBeArray' => "مقدار فیلدِ :fieldTitle با کد :codeMsg نمی تواند از نوع آرایه باشد.",
    'productFieldMultiValueMinError' => "تعداد مقادیر فیلدِ :fieldTitle با کد :fieldCode نمی تواند کمتر از :fieldMultiValueMin باشد.",
    'productFieldMultiValueMaxError' => "تعداد مقادیر فیلدِ :fieldTitle با کد :fieldCode نمی تواند بیشتر از :fieldMultiValueMax باشد.",
    'productFieldSizeLimitError' => "مقدار فیلدِ :fieldTitle با کد :fieldCode باید کمتر از :limit بایت باشد.",
    'productDiscountFieldRangeError' => "فیلدِ تخفیف باید بین ۰ تا ۱۰۰ باشد.",
    'productTagTreeIsNotValid' => "تگ تری نوع محصول صحیح نمی باشد.",
    'productHomatIgsInvalid' => "شناسه طبقه بندی اشتباه است.",
    'productHasNoSubProduct' => "این محصول زیر محصول ندارد.",
    'productEntityIdInvalid' => "شناسه وارد شده صحیح نمی باشد.",
    'userIsNotProvider' => "کاربر خدمت‌دهنده نیست.",
    'productGroupInvalid' => "گروه محصول مورد نظر یافت نشد",
    'relatedProductIsNotActive' => "محصول با شناسه :entityId فعال نمی باشد و نمی توان از آن بعنوان محصول مرتبط استفاده کرد.",
    'relatedContentIsNotActive' => "محتوا با شناسه :entityId فعال نمی باشد و نمی توان از آن بعنوان محتوای مرتبط استفاده کرد.",
    'relatedProductUniqueIdIsNotSame' => ":productName مربوط به نوع محصول :relatedProductTypeTitle نمی باشد. شناسه محصول :entityId",
    'relatedContentUniqueIdIsNotSame' => ":contentName مربوط به نوع محتوا :relatedContentTypeTitle نمی باشد. شناسه محتوای :entityId",
    'productTypeNotFound' => "نوع محصول با کد :productTypeUniqueId پیدا نشد.",
    'contentTypeNotFoundP' => "نوع محتوا با کد :contentTypeUniqueId پیدا نشد.",
    'createSubProductAccessError' => "شما به ذخیره زیرمحصول از نوع :productTypeMetadataName با شناسه :productTypeUniqueId دسترسی ندارید.",
    'listSubProductAccessError' => "شما به نمایش لیست زیرمحصولات از نوع :productTypeMetadataName با شناسه :productTypeUniqueId دسترسی ندارید.",
    'editSubProductAccessError' => "شما به ویرایش زیرمحصول از نوع :productTypeMetadataName با شناسه :productTypeUniqueId دسترسی ندارید.",

    /*
          * ---------------------------------------------Movie---------------------------------------------
          */

    'movieNotFound' => 'پست با شناسه وارد شده برای محتوای فیلم یافت نشد.',
    'actorArray' => 'لطفا لیست بازیگران را به صورت آرایه‌ وارد نمایید.',
    'factorsArray' => 'لطفا لیست عوامل را به صورت آرایه‌ وارد نمایید.',
    'hashArray' => 'لطفا هش تصاویر را به صورت آرایه‌ وارد نمایید.',
    'filmNotFound' => 'محتوای فیلم با شناسه :id یافت نشد.',


    /*
        * ---------------------------------------------agents---------------------------------------------
        */
    'agentNotFound' => '  نماینده کسب‌وکار با شناسه :entityId یافت نشد ',
    'agentStored' => '  نماینده ذخیره شد و به کاربر پادی با کد ملی :nationalId متصل شد ',
    'agentNotStored' => '  نماینده ذخیره شد. ولی به دلیل عدم وجود کاربری با کد ملی :nationalId به کاربر پادی متصل نشد ',
    'inputBooleanEnable' => 'لطفا ورودی enable را به شکل صحیح true یا false وارد نمایید.',
    'agentNotAllowdToDisable' => ' این نماینده روی سرویس :name تعریف شده است. در صورت نیاز به غیرفعال کردن نماینده، ابتدا نماینده سرویس را تغییر دهید ',

    'excludeFieldNotMandatory' => 'فیلدکد code: جزء فیلدهای اجباری پیش‌فرض است. امکان جلوگیری از اضافه شدن فیلد اجباری پیش‌فرض وجود ندارد.',


    /* ---------------------------------------------Tag---------------------------------------------

                */

    'tagCategoryNotFound' => 'دسته‌بندی برچسب درختی یافت نشد.',
    'tagCategoryValidate' => 'دسته‌بندی برچسب درختی وارد شده وجود ندارد یا شناسه برچسب درختی وارد شده متعلق به این دسته‌بندی نیست.',
    'tagTreeValidate' => 'شناسه برچسب درختی وارد شده وجود ندارد یا متعلق به این دسته‌بندی نیست.',
    'tagTreePermissionUpdate' => 'امکان ویرایش دسته‌بندی پیش‌فرض وجود ندارد.',
    'tagTreeParentInput' => 'لطفابرای وضعیت نمایش والد ورودی صحیح وارد نمایید.',
    'tagTreeCreateNotPermission' => 'امکان ایجاد برچسب‌های مربوط به کسب‌وکار وجود ندارد',
    'tagTreeUpdateNotPermission' => 'امکان ویرایش برچسب‌های مربوط به کسب‌وکار وجود ندارد',
    'tagTreeUpdateParentNotPermission' => 'امکان ویرایش والد برچسب‌های کسب‌وکار وجود ندارد',
    'tagTreeHandleExclude' => 'در صورت وارد کردن پارامترها نمایش درختی باید غیرفعال باشد',
    'tagTreeNotPublish' => 'برچسب درختی ارسالی منتشر شده نیست و امکان دریافت برچسب منتشر نشده وجود ندارد.',
    'tagTreeNameValidate' => 'استفاده از کاما در نام برچسب درختی مجاز نیست',
    'tagTreeCodeValidate' => 'کد برچسب درختی وارد شده مجاز نیست.',
    'tagNotValid' => 'شناسه :input وارد شده یافت نشد.',
    'tagTreeCodeNotValid' => 'استفاده از نام‌های رزرو شده برای کد برچسب درختی مجاز نیست.',


    /*
              * ---------------------------------------------Role---------------------------------------------
              */
    'actionNotFound' => 'اکشن :action جز لیست دسترسی‌ها نمی‌باشد.',
    'roleNotAccessGet' => 'کاربر مجاز به دریافت نقش با شناسه :role نمی‌باشد.',
    'roleNotAccessUpdate' => 'کاربر مجاز به ویرایش نقش با شناسه :role نمی‌باشد.',
    'roleNotFound' => 'شناسه وارد شده جز نقش‌ها نمی‌باشد.',
    'actionNotFoundInRole' => 'دسترسی با نام :action در لیست دسترسی‌های نقش با شناسه :roleId وجود ندارد.',
    'notPermissionUpdateRole' => 'کاربر مجاز به کاهش دسترسی نقش‌های خود نیست.',
    'notPermissionRoleArchive' => 'امکان آرشیو کردن نقش‌هایی که به کاربران اختصاص داده شده است, وجود ندارد.',
    'permissionRoleArchive' => 'کاربر اجازه آرشیو نقش با شناسه :roleId را ندارد.',
    'permissionRoleUnArchive' => 'کاربر اجازه بازیابی نقش با شناسه :roleId را ندارد.',
    'roleNotFoundWithId' => 'نقش با شناسه :id یافت نشد.',
    'roleNotFoundWithPostId' => 'پست با شناسه :id جزو نقش‌ها نمی‌باشد.',

    /*
         * ---------------------------------------------Business Tag---------------------------------------------
         */

    'businessTagCountFieldValidate' => 'تعداد فیلد‌های برچسب و وضعیت انتشار آن باهم برابر نیستند.',
    'notSetTagBusiness' => 'برای سازمان برچسب ثبت نشده است.',
    'checkBusinessTagExist' => 'برچسب با نام :tagName در لیست برچسب‌های کسب‌وکار یافت نشد.',
    'checkEnableBusinessTag' => 'برچسب با نام :tagName در حال حاضر در وضعیت فعال قرار دارد.',
    'checkDisableBusinessTag' => 'برچسب با نام :tagName در حال حاضر در وضعیت غیرفعال قرار دارد.',
    'tagCantDelete' => 'امکان حذف برچسب :tagName به دلیل استفاده در :type با نام :typeName و شناسه :id وجود ندارد.',

    /*
             * ---------------------------------------------Client Mapper---------------------------------------------
             */


    'dealerCreateError' => 'ایجاد دسترسی فروشندگی با خطا مواجه شد.',
    'dealerRemoveError' => 'حذف دسترسی فروشندگی با خطا مواجه شد.',
    'clientValidate' => 'شناسه کسب‌وکار :client معتبر نمی‌باشد یا متعلق به سازمان وارد شده نیست.',


    /*
        * ---------------------------------------------OTP---------------------------------------------
        */
    'clientUniqueOtp' => 'شناسه مشتری (Client-Id) مربوط به کسب‌وکار :businessName با شناسه :businessId قبلا تنظیم شده است. از شناسه مشتری جدید استفاده نمایید.',
    'OtpCreateUnique' => 'تنظیمات ورود با رمز یکبار مصرف برای کسب‌وکار :businessName با شناسه :businessId قبلا تنظیم شده است.',
    'uniqueErrorOtp' => 'تنظیمات وارد شده برای رمز یکبار مصرف تکراری می‌باشد.',
    'otpExistError' => 'تنظیمات رمز یکبار مصرف با شناسه کسب‌وکار :businessId برای سازمان یافت نشد.',
    'optNotFound' => 'تنظیمات رمز یک‌بار مصرف با شناسه :id برای سازمان وارد شده یافت نشد.',
    'optEnableValidate' => 'تنظیمات رمز یک‌بار مصرف در حال حاضر فعال می‌باشد.',
    'optDisableValidate' => 'تنظیمات رمز یک‌بار مصرف در حال حاضر غیرفعال می‌باشد.',
    'otpTokenError' => 'توکن ارائه شده برای تنظیم ورود با رمز یکبار مصرف (OTP) معتبر نیست.',
    'otpTokenPodError' => 'کسب‌وکار :businessName با شناسه :client وارد شده جهت تنظیم ورود با رمز یکبار مصرف (OTP) در پاد غیرفعال است',

    /*
        * ---------------------------------------------Parent Business---------------------------------------------
        */

    'parentHasSub' => 'والد وارد شده دارای کسب‌وکار فرزند می‌باشد.',
    'parentEnableValidate' => 'والد در حال حاضر فعال می‌باشد.',
    'parentDisableValidate' => 'والد در حال حاضر غیرفعال می‌باشد.',
    'parentNotValidate' => 'کسب‌وکار والد معتبر نمی‌باشد.',
    'parentTokenPodError' => 'کسب‌وکار :businessName با شناسه :client وارد شده جهت تنظیم والد در پاد غیرفعال است',


    /* ---------------------------------------------Sub Business---------------------------------------------
             */

    'subErrorParentDisable' => 'کسب‌وکار والد غیرفعال می‌باشد.',
    'subCheckNotParent' => 'کسب‌وکار والد نمی تواند خود را به عنوان فرزند ثبت نماید.',
    'subUnique' => 'کسب‌وکار وارد شده تکراری می‌باشد.',
    'subDealerError' => 'عملیات دیلر کردن سازمان با خطا مواجه شد.',
    'subCreateError' => 'ایجاد کسب‌وکار با خطا مواجه شد.',
    'subNotFound' => 'شناسه کسب‌وکار وارد شده در سیستم یافت نشد.',
    'subNotChild' => 'برای کسب‌وکار والد وارد شده فرزندی ثبت نشده است.',
    'subTokenError' => 'توکن ارائه شده برای کسب‌وکار سازمان معتبر نیست.',
    'subTokenNotEnable' => 'کسب‌وکار سازمان با شناسه مشتری :client در پاد فعال نیست.',
    'subError' => 'اطلاعات وارد شده برای سازمان معتبر نمی‌باشد.',
    'subNotFoundWithId' => 'کسب‌وکار با شناسه :businessId یافت نشد.',
    'subNotFoundWithClient' => 'کسب‌وکار با شناسه :businessId و شناسه مشتری وارد شده برای والد یافت نشد.',
    'subEnableValidate' => 'کسب‌وکار در حال حاضر فعال می‌باشد.',
    'subDisableValidate' => 'کسب‌وکار در حال حاضر غیرفعال می‌باشد.',
    'subTagNotFound' => 'برچسب (TagTree) کسب‌وکار معرفی شده معتبر نیست یا وجود ندارد',
    'subTagCountError' => 'برچسب‌های (TagTree) زیرمجموعه کسب‌وکار بیشتر از تعداد مجاز است.فقط برچسب‌های سازمان، خدمت‌دهنده و فروشنده مورد قبول هستند.',
    'subTagStructError' => 'ساختار نام‌گذاری برچسب‌های (TagTree) زیرمجموعه کسب‌وکار مورد قبول نیست. نام‌گذاری باید به ترتیب سازمان، خدمت‌دهنده و فروشنده باشد.',
    'subTagRootNotFound' => 'دسته‌بندی پیش‌فرض یافت نشد.',
    'subTagRootError' => 'ایجاد دسته‌بندی پیش‌فرض با خطا مواجه شد.',
    'subTagError' => 'ایجاد برچسب درختی :name با خطا مواجه شد.',
    'subRoleError' => 'ایجاد نقش برای سازمان با خطا مواجه شد.',
    'subUserNotFound' => 'کاربری با شناسه :username یافت نشد.',
    'subRoleToUserError' => 'تخصیص نقش به کاربر با خطا مواجه شد.',
    'subTagCreatedWithError' => 'برچسب درختی :name از قبل ایجاد شده است اما زیرمجموعه محتوای سرویس‌ها نیست.',
    'subConfigPanelError' => 'کانفیگ قالب برای سازمان با خطا مواجه شد.',
    'subSearchUserError' => 'کسب‌وکار با نام کاربری :username یافت نشد.',
    'subSearchClientError' => 'کسب‌وکار با شناسه مشتری :client یافت نشد.',
    'subSearchPodNameError' => 'کسب‌وکار با نام پاد :name یافت نشد.',
    'subSearchNameError' => 'کسب‌وکار با نام :name یافت نشد.',
    'subImageError' => 'ذخیره :input برای سازمان با خطا مواجه شد.',
    'subGetImageError' => 'دریافت لیست تصاویر سازمان با خطا مواجه شد.',
    'subImageHashNotFound' => 'هش با شناسه :hash به عنوان تصویر یا لوگو برای سازمان ثبت نشده است.',
    'subImageHashUses' => 'هش با شناسه :hash در تنظیمات پنل سازمان استفاده شده است.',
    'subImageHashDeleteError' => 'حذف هش :hash با خطا مواجه شد.',
    'subDomainUnique' => 'نام دامنه تکراری می‌باشد.',
    'guildNotFound' => 'صنف وارد شده یافت نشد.',
    'subBackgroundHashNotFound' => 'هش با شناسه :hash به عنوان تصویر برای سازمان ثبت نشده است.',
    'subLogoHashNotFound' => 'هش با شناسه :hash به عنوان لوگو برای سازمان ثبت نشده است.',
    'subDomainNotFound' => 'تنظیمات پنل با دامنه :domain یافت نشد.',
    'subFilterError' => 'امکان جستجوی همزمان شناسه کسب‌وکار , شناسه مشتری و نام کاربری وجود ندارد.',
    'subFiltersError' => 'امکان جستجوی همزمان نام پادی و نام کسب‌وکار وجود ندارد.',
    'subFilterUsernameWithParentError' => 'کسب‌وکار با نام کاربری :username و شناسه والد :parent یافت نشد.',
    'subFilterClientWithParentError' => 'کسب‌وکار با شناسه مشتری :client و شناسه والد :parent یافت نشد.',
    'subFilterPodNameWithParentError' => 'کسب‌وکار با نام پاد :name و شناسه والد :parent یافت نشد.',
    'subFilterNameWithParentError' => 'کسب‌وکار با نام :name و شناسه والد :parent یافت نشد.',
    'subFilterBusinessWithParentError' => 'کسب‌وکار با شناسه :businessId و شناسه والد :parent یافت نشد.',
    'businessIdArray' => 'لطفا شناسه کسب‌وکار را به صورت آرایه وارد نمایید.',
    'subTagValidate' => 'برچسب (TagTree) با شناسه :id در دسته‌بندی پیش‌فرض وارد شده وجود ندارد.',
    'subTokenNotValidate' => 'شناسه کسب‌وکار توکن وارد شده با شناسه کسب‌وکار سازمان همخوانی ندارد.',
    'subBusinessNotValid' => 'شناسه کسب‌وکار وارد شده  معتبر نمی‌باشد یا با شناسه والد هم‌خوانی ندارد.',
    'subTagValidateControl' => 'در صورتی می‌توانید نام دسته‌بندی را ارسال کنید که ایجاد دسته‌بندی پیش‌فرض به صورت true ارسال شود.',
    'subTagValidateBusinessControl' => 'در صورتی می‌توانید ایجاد برچسب کسب‌وکار را ارسال کنید که ایجاد دسته‌بندی پیش‌فرض به صورت true ارسال شود.',
    'clientUniqueForParentError' => 'کسب‌وکار با شناسه مشتری :clientId قبلا توسط والد تنظیم شده است.',
    /*
             * ---------------------------------------------Promotion---------------------------------------------
             */

    'promotionTagValidate' => 'برای دسته‌بندی :name هیچ محصولی ثبت نشده است.',
    'promotionTimeValidate' => 'زمان پایان نمی تواند از زمان شروع کمتر باشد.',
    'promotionDiscountValidate' => 'درصد تخفیف نمی‌تواند از حداقل کمتر باشد.',
    'promotionDisable' => 'پروموشن ارسال شده غیرفعال می‌باشد.',
    'promotionNotReserved' => 'شما در این پروموشن شرکت نکرده‌اید.',
    'promotionNotValidWithCategory' => 'دسته‌بندی محصول با پروموشن تطابق ندارد.',

    'entertainmentNotFound' => 'محتوای سرگرمی با شناسه :id یافت نشد.',

    /*
       * ---------------------------------------------User---------------------------------------------
       */

    'lockDevice' => 'دستگاه مورد نظر قفل شده است.',
    'notPermissionToUser' => 'امکان تخصیص نقش به کاربر وجود ندارد.',
    'userCantReduceRoles' => 'کاربر اجازه کاهش نقش‌های خود را ندارد.',
    'userCantRemoveHisPermission' => 'کاربر امکان حذف دسترسی‌های خود را ندارد.',
    'userPhoneNotValid' => 'تلفن همراه کاربر تایید نشده است.',
    'userHaveNotRole' => 'کاربر هیچ نقشی ندارد.',
    'userHaveNotPermissionContentType' => 'کاربر یه هیچ نوع محتوا/محصول دسترسی ندارد.',

    'userNotAllowToConfirmUpdateProfile' => 'کاربر جاری اجازه تایید ویرایش پروفایل را ندارد.',


    /*
       * ---------------------------------------------File Manager---------------------------------------------
       */
    'formatIncorrect' => 'فرمت فایل با هش :hash صحیح نمی‌باشد.',
    /*
           * ---------------------------------------------InvoiceType User Limited---------------------------------------------
           */

    'invoiceUserLimitedUsePercent' => 'هنگامی که نوع تخفیف درصدی می‌باشد, فیلد درصد تخفیف الزامی است.',


    'cannotChangeNationalId' => '  به دلیل اتصال نماینده کسب‌وکار به کاربر پادی، امکان ویرایش کد ملی وجود ندارد ',

    'userHasNotScope' => 'کاربر اسکوپ wallet_balance را ندارد.',
    'userNotAllowedVerifyInvoice' => 'شماره قبض وارد شده متعلق به کاربر نیست.',
    'userHasNotScopes' => 'کاربر اسکوپ :scope را ندارد.',
    'tagTreeDisable' => 'برچسب درختی غیرفعال می‌باشد.',
    'refreshTokenInvalid' => 'رفرش توکن وارد شده نامعتبر یا منقضی شده است.',
    'invalidCode' => 'کد وارد شده منقضی شده یا اشتباه است.',
    'invalidClient' => 'شناسه مشتری در سیستم تنظیم نشده است.',
    'billNumberNotFound' => 'فاکتور با شماره قبض :input یافت نشد.',
    'billNumberNotForSub' => 'کسب‌وکار :businessName فرزند کسب‌وکار والد نیست، در نتیجه امکان بستن فاکتور وجود ندارد.',
    'billNumberNotStartSans' => 'زمان شروع سانس نمی‌تواند بعد از زمان جاری باشد. سانس :serviceName در تاریخ :serviceDate ساعت :serviceTime و بعد از زمان جاری است، در نتیجه امکان بستن فاکتور وجود ندارد.',
    'parentNotValid' => 'کسب‌وکار درخواست‌دهنده والد نیست، در نتیجه امکان بستن فاکتور وجود ندارد.',
    'parentHasNotChild' => 'برای والد وارد شده کسب‌وکار فرزندی یافت نشد.',
    'billNumberNotPayed' => 'فقط امکان بستن فاکتورهای پرداخت‌ شده وجود دارد. فاکتور با شماره قبض :input پرداخت نشده است.',
    'billNumberNotForSubCancel' => 'کسب‌وکار :businessName فرزند کسب‌وکار والد نیست، در نتیجه امکان استرداد فاکتور وجود ندارد.',
    'billNumberNotPayedCancel' => 'فقط امکان استرداد فاکتورهای پرداخت‌ شده وجود دارد. فاکتور با شماره قبض :input پرداخت نشده است.',
    'billNumberNotStartSansCancel' => 'زمان درخواست نمی‌تواند بعد از زمان شروع سانس باشد. زمان شروع سانس :serviceName در تاریخ :serviceDate ساعت :serviceTime و قبل از زمان جاری است، در نتیجه امکان استرداد فاکتور وجود ندارد.',
    'invoiceCancelTimeExpire' => 'زمان مجاز برای استرداد این فاکتور به پایان رسیده است.',
    'billNumberNotFoundTicket' => 'برای فاکتور با شماره قبض :input هیچ بلیتی یافت نشد.',
    'parentNotValidForCancel' => 'کسب‌وکار درخواست‌دهنده والد نیست، در نتیجه امکان استرداد وجود ندارد.',
    'dateNotValidTickets' => 'تاریخ وارد شده با الگوی Y/m/d H:i مطابقت ندارد.',
    'inputTicketWrong' => 'فیلد :input به صورت صحیح وارد نشده است.',
    'parentNotValidGlobal' => 'کسب‌وکار درخواست‌دهنده والد نیست.',
    'operatorNotValid' => 'عملگر وارد شده برای :input معتبر نمی‌باشد.',
    'appNotFoundWithUniqueId' => 'اپلیکیشن با شناسه یکتا :input یافت نشد.',
    'appNotEnableWithUniqueId' => 'اپلیکیشن با شناسه یکتا :input فعال نمی‌باشد.',
    'websiteUnique' => 'وب‌سایت وارد شده تکراری می‌باشد.',

    /*
       * ---------------------------------------------Service Set---------------------------------------------
       */

    'tokenInvalid' => 'توکن وارد شده معتبر نیست ',
    'sellerNotSet' => 'کسب‌وکار ایجاد کننده روز-سانس سرویس به عنوان نماینده فروش (clientMappers) در سیستم تنظیم نشده است. ',
    'serviceNotFound-1' => ' سرویس با شناسه :serviceId یافت نشد ',
    'justEnable' => 'ذخیره ساعت سانس‌ فقط برای سرویس‌های فعال امکان‌پذیر است. ',
    'notFoundPrices' => ' برای سرویس  :serviceName ساختار قیمت وجود ندارد',
    'notFoundThisPrice' => 'برای قیمت :priceName در سرویس :serviceName مقدار قیمت ثبت نشده است ',
    'notFoundMaxCapacity' => 'فیلد حداکثر ظرفیت (تعداد موجودی ) برای سرویس :serviceName تنظیم نشده است',
    'notFoundContentId' => 'فیلد محتوای مرتبط سرویس ست برای سرویس :serviceName تنظیم نشده است',
    'notFoundDate' => 'بازه زمانی مجاز ایجاد محصول (تعریف روز-سانس) روی سرویس :serviceName تنظیم نشده است',
    'notFoundSans' => 'برای سرویس :serviceName ساختار سانس وجود ندارد',
    'notFoundThisSans' => 'ساعت سانس ارسالی در سرویس :serviceName یافت نشد، یا فعال نمیباشد',
    'notFoundSection' => 'برای سرویس :serviceName ساختار جایگاه وجود ندارد',
    'notFoundThisSection' => 'جایگاه ارسالی در سرویس :serviceName یافت نشد',
    'justOneSection' => 'برای ایجاد محصول (تعریف روز-سانس)، فقط یک جایگاه میتواند تنظیم شده باشد.',
    'notSectionSize' => 'برای جایگاه های صندلی دار نمی توان از این  سرویس استفاده کرد',
    'notAllowedDate' => 'تاریخ ارسالی در بازه زمانی مجاز نمیباشد',
    'notFoundServiceSetDate' => 'برای سرویس :serviceName زمان مجاز سرویس ست تنظیم نشده است',
    'notAllowedToSetData' => 'شما دسترسی مجاز برای ثبت اطلاعات را ندارید',
    'pageNotFoundWithUniqueId' => 'صفحه با شناسه یکتا :input برای اپلیکیشن با شناسه :appUniqueId  یافت نشد.',
    'pageNotEnableWithUniqueId' => 'صفحه با شناسه یکتا :input فعال نمی‌باشد.',
    'isOnOffDatesList' => 'امکان فروش در روزهای تعطیل وجود ندارد',
    'isOnOffDatesCreate' => 'امکان ایجاد محصول در روزهای تعطیل وجود ندارد',

    /*
       * ---------------------------------------------Services---------------------------------------------
       */

    'serviceIdMustBeSend' => 'در صورت ارسال پارامتر بر پایه  سرویس (serviceBase)، فیلد شناسه سرویس اجباری است',
    'toDateMustBeSend' => 'در صورت ارسال پارامتر بر پایه  سرویس (serviceBase)، فیلد تا تاریخ اجباری است',
    'timeMustBeOneDay' => 'در صورت ارسال پارامتر بر پایه  سرویس (serviceBase)، بازه زمانی فقط میتواند یک روزه باشد',

    'pathNotFound' => 'صفحه با مسیر :input یافت نشد.',
    'pathUnpublish' => 'صفحه با مسیر :input غیرفعال می‌باشد.',
    'notPermissionToUpdatePrePercent' => 'شمابه ویرایش والد دسترسی ندارید.',
    'updatePrePercentHasError' => 'ویرایش درصد علی‌الحساب والد با خطا مواجه شد.',
    'parentNotFoundWithBusinessId' => 'والد با شناسه کسب‌وکار :input یافت نشد.',

    'dateNotValidFormat' => 'فرمت فیلد :input صحیح نمی‌باشد.',
    'userAuthorizeValidate' => 'ارسال همزمان پارامترهای لاگین به عنوان شناسه کاربر و لاگین به عنوان نام کاربری فرزند مقدور نمی‌باشد.',
    'barcodeNotFound' => 'بلیت با بارکد :input یافت نشد.',
    'validateTempBusinessStore' => 'ایجاد کسب‌وکار موقت با خطا مواجه شد.',
    'validateTempBusinessUpdate' => 'ویرایش کسب‌وکار موقت با خطا مواجه شد.',
    'validateTempBusinessToken' => 'شناسه کسب‌وکار توکن ارسال شده با شناسه کسب‌وکار موقت ذخیره شده مغایرت دارد.',
    'validateTempBusinessRegister' => 'اجازه ویرایش کسب‌وکار ثبت شده به عنوان سازمان را ندارید.',
    'tempBusinessToken' => 'توکن ارائه شده برای کسب‌وکار موقت معتبر نمی‌باشد.',
    'notFoundBusinessInfo' => 'اطلاعات کسب‌وکار درخواست‌دهنده یافت نشد.',
    'tempBusinessNotFound' => 'کسب‌وکار موقت با شناسه :input یافت نشد.',
    'uniqueTempBusinessForSub' => 'شناسه کسب‌وکار موقت درخواست دهنده تکراری می‌باشد.',
    'agentNotValid' => 'کسب‌وکار وارد شده به عنوان نماینده ثبت نشده است.',
    'notAllowedTwoParams' => 'پارامترهای زمان مجاز قبل از شروع سانس و زمان مجاز قبل از پایان سانس نمیتوانند همزمان باپارامترهای زمان مجاز استفاده بلیت نسبت به شروع سانس و زمان مجاز استفاده بلیت نسبت به پایان سانس ارسال شوند',
    'wrongAllowedUseTime' => 'یکی از زمان‌های مجاز استفاده‌ی ارسال شده مجاز نمی باشد. شروع زمان مجاز استفاده در سانس :startTime نمی‌تواند بزرگتر از پایان زمان مجاز استفاده باشد',

    /** ---------------------------------------------COMMENT---------------------------------------------*/
    'userIdShouldBeInt' => 'شناسه کاربر باید از نوع عدد باشد.',
    'postTypeInCommentList' => 'نوع پست فقط میتواند محصول، پست سفارشی و پست کاربر باشد.',

    'tempNotValidParent' => 'والد کسب‌وکار درخواست دهنده یافت نشد.',
    'tempSubNotActive' => 'کسب‌وکار درخواست شده برای ثبت به عنوان سازمان در پاد فعال نمی‌باشد.',
    'tempSubNotFoundPod' => 'کسب‌وکار درخواست شده در پاد یافت نشد.',
    'tempClientIdRequired' => 'شناسه مشتری الزامی است.',
    'tempClientSecretRequired' => 'رمز مشتری الزامی است.',
    'tempSubHasRegistered' => 'کسب‌وکار موقت درخواست شده قبلا به عنوان سازمان ثبت شده است.',
    'tempSubNotFound' => 'کسب‌وکار موقت با توکن درخواست شده یافت نشد.',
    'userBusinessNotFound' => 'کاربر جاری از نوع کسب‌وکار نیست.',
    'tempNotFoundWithBizId' => 'کسب‌وکار موقت با شناسه :input یافت نشد.',
    'tempUploadError' => 'آپلود فایل برای کسب‌وکار موقت با خطا مواجه شد.',
    'notEqualNameAndHash' => 'تعداد پارامترهای نام و هش ارسال شده باهم برابر نیستند.',
    'hashNotFound' => 'هش با شناسه :input یافت نشد.',
    'temporaryConformationRequestNotFound' => 'درخواست تایید با شناسه :input یافت نشد.',
    'getTempBizErrorFromPod' => 'دریافت اطلاعات کسب‌وکارهای موقت با خطا مواجه شد.',
    'getClientMapperWithError' => 'دریافت اطلاعات نماینده کسب‌وکار با خطا مواجه شد.',
    'subBusinessPercentNotSet' => 'درصد سهم والد برای کسب‌وکارهای سازمان ثبت نشده است.',
    'getUserInfoError' => 'دریافت اطلاعات کسب‌وکار کاربر جاری با خطا مواجه شد.',
    'userHasNotClientScope' => 'کاربر وارد شده اسکوپ‌های client و client:write را ندارد.',
    'redirectUrlRequired' => 'آدرس بازگشت الزامی است.',
    'redirectUrlArray' => 'آدرس بازگشت باید آرایه باشد.',
    'createSubFromTempError' => 'تبدیل کسب‌وکار موقت به سازمان با خطا مواجه شد.',
    'notValidTwoParamRefreshToken' => 'ارسال همزمان کد تایید کننده و شناسه کلید امکان پذیر نمی‌باشد.',

    /** ---------------------------------------------Drive---------------------------------------------*/
    'fileCantBeDeleted' => 'فایل قابل حذف شدن نیست',

    'cantUpdatePost' => 'امکان ویرایش پست با این سرویس وجود ندارد.',
    'businessDisable' => 'کسب‌وکار مورد نظر فعال نمی‌باشد.',
    'businessNotValidOrDisable' => 'شناسه کسب‌وکار در پاد موجود نیست یا فعال نشده است.',
    'tagTreeNotFoundInput' => 'برچسب درختی :input معتبر نمی‌باشد.',
    'notAllowedUseTag' => 'استفاده ازمقدار :input به عنوان برچسب، غیرمجاز است.',
    'providerNotEnableFound' => 'خدمت‌دهنده فعال با شناسه کسب‌وکار :input یافت نشد.',
    'sellerNotEnableFound' => 'فروشنده فعال با شناسه کسب‌وکار :input یافت نشد.',
    'tagTreeNameNotValid' => 'نام انتخاب شده برای برچسب درختی معتبر نمی‌باشد.',
    'userClientMetaNotFoundInEnv' => 'اطلاعات متادیتای کاربر در محیط :input یافت نشد.',


    /** ---------------------------------------------BUNDLE---------------------------------------------*/
    'notEnableEntityId' => 'شناسه موجودیت  :entityId فعال نمی باشد ',
    'expireDate' => ' شناسه موجودیت  :entityId در بازه زمانی مجاز نمیباشد',
    'tagTreesCategory' => 'دسته‌بندی برچسب درختی باید آرایه باشد',

    'oneOfPostIdOrEntityId' => "ارسال یکی از پارامتر های شناسه پست یا شناسه موجودیت مجاز است.",
    'postNotFound' => "پست مورد نظر یافت نشد.",
    'postAlreadyFavorite' => "این پست قبلا به علاقه مندی های شما اضافه شده است.",
    'validateInputBoolean' => 'فیلد :input فقط می‌تواند true یا false وارد شود.',
    'errorClientIdAndClientSecret' => 'اطلاعات وارد شده برای شناسه و رمز مشتری معتبر نمی‌باشد',
    'contentTypeUniqueIdOrContentTypeUniqueIds'=>'همزمان نمی توانید از فیلتر های contentTypeUniqueId و contentTypeUniqueIds  استفاده کنید',
    'productTypeUniqueIdOrProductTypeUniqueIds'=>'همزمان نمی توانید از فیلتر های productTypeUniqueId و productTypeUniqueIds  استفاده کنید',
    'contentTypeUniqueIdsMustArray'=>'فیلتر contentTypeUniqueIds باید آرایه باشد',
    'productTypeUniqueIdsMustArray'=>'فیلتر productTypeUniqueIds باید آرایه باشد',
    'orderByArray' => 'فیلتر مرتب سازی باید به صورت آرایه باشد.',
    'distanceInvalid' => 'فیلتر مسافت از باید عددی بالاتر از صفر باشد',
    'latLngDistanceRequired' => 'در صورت وارد کردن هر یک از فیلتر های طول جغرافیایی و عرض جغرافیایی و مسافت از باقی پارامتر ها نیز اجباری می باشند ',
    'fieldMustJson' => 'فیلد :field باید یک رشته از نوع JSON باشد.',
    'metaQueryNotAllowSomeFilters' => 'درصورت وارد کردن فیلتر عبارت جستجو در متادیتا فیلتر :field را نمیتوان استفاده کرد',
    'multiInvoicePercentAdded' => ' درصد تسهیم بدون فیلد طبقه‌بندی فروشنده از قبل ثبت شده است، در صورت نیاز میتوانید آن را ویرایش نمایید ',
    'multiInvoicePercentAddedWithThisLevel' => ' درصد تسهیم با این طبقه‌بندی فروشنده از قبل ثبت شده است، در صورت نیاز میتوانید آن را ویرایش نمایید ',
    'multiInvoicePercentAddedWithThisLevelAndPriceUniqueId' => ' درصد تسهیم با این طبقه‌بندی فروشنده و شناسه یکتا قیمت از قبل ثبت شده است، در صورت نیاز میتوانید آن را ویرایش نمایید ',
    'uniqueIdIsDuplicate' => ' فیلد شناسه یکتا :uniqueId نمیتواند تکراری باشد ',
    'multiInvoicePercentNotAdded' => ' برای سرویس :serviceName ساختار درصد تسهیم وجود ندارد ',
    'priceUniqueIdRequired' => ' فیلد شناسه یکتاقیمت الزامی است ',
    'businessLevelRequired' => ' فیلد طبقه‌بندی فروشنده الزامی است ',
    'notFoundConfigMultiInvoice' => 'تنظیمات تسهیم یافت نشد',
    'notFoundUniqueIdMultiInvoiceForDelete' => 'تنظیمات تسهیم با شناسه :uniqueId یافت نشد',
    'notExistPercentError' => 'حداقل یکی از فیلدهای سهم در نوع فاکتور باید درصدی باشد',
    'tokenNotValid' => 'توکن کاربر معتبر نمی‌باشد.',
    'keywordsArray' => 'کلمه کلیدی به صورت آرایه باشد',
    'notConfigMultiInvoiceForUpdate' => 'تنظیمات تسهیم یافت نشد!',
    'excludeTagsArray' => 'فیلتر مثتثنی برچسب باید به صورت آرایه باشد',
    'unpublishDateNotValidDay' => 'تاریخ عدم انتشار باید از زمان جاری به بعد انتخاب شود.',
    'publishDateNotValidDay' => 'تاریخ انتشار باید از روز جاری به بعد انتخاب شود.',
    'publishDateNotValid' => 'تاریخ انتشار نمی‌تواند بعد از تاریخ عدم انتشار باشد باشد.',
    'userIdNotFound' =>  'شناسه کاربر یافت نشد',
    'charLimitContentAndMetaDescription'=>'حداکثر تعداد کاراکتر :fieldTitle :limit کاراکتر می باشد.(تعداد کاراکتر وارد شده :fieldCountChar)',
    'notValidFilterDate' => 'فیلتر :input معتبر نمی‌باشد.',
    'getFileDetailError' => 'خطا در دریافت اطلاعات فایل : :message',
    'showFileMetadataDetail'=>'نمایش متادیتای فایل',
    'folderForContentFilesInvalid'=>'فایل انتخاب شده زیر مجموعه پوشه مجاز تنظیم شده در نوع :type نیست',
    'integerDiscountOnly'=>'درصد تخفیف باید عدد صحیح باشد و مقدار اعشاری مجاز نیست.',
    'tokenIsNotIssuedByTheCurrentBusiness'=>'توکن ارسالی الزاما باید توسط کسب کار جاری صادر شده باشد',
    'accessFinancialLevel' =>'ایجاد و ویرایش :type تنها برای کاربران با سطح مالی :Level یا بالاتر ممکن است.',
    'requiredAccessToken' => 'هدر Access-Token الزامی است',
    'uniqueIdNotFound' => 'نوع :type با شناسه یکتای :uniqueId یافت نشد',
    'queryIsJson' => 'مقدار وارد شده برای query باید JSON باشد.',
    'queryNotAllowedContent' => 'امکان ایجاد مقدار query برای :code وجود ندارد زیرا این فیلد در محتوا، از نوع :type تعریف شده است.',
    'queryNotAllowedProduct' => 'امکان ایجاد مقدار query برای :code وجود ندارد زیرا این فیلد در محصول، از نوع :type تعریف شده است.',
    'checkControlledValueDisable' =>   'مقدار :fieldValue برای فیلد :fieldTitle با کد :fieldCode در نوع :type :contentTypeUniqueId غیر فعال است و امکان استفاده از این مقدار وجود ندارد.',
    'invalidCaptcha' =>  'کد امنیتی وارد شده اشتباه می باشد',
    'versionHistoryIdMustNumeric' => "فیلتر شناسه نسخه باید بصورت عدد وارد شود",
    'valueMustNotEmptyContent' => 'در صورت ارسال فیلد :fieldTitle با کد :fieldCode ، مقدار فیلد باید به صورت الزامی وارد شود و نمی‌تواند به صورت خالی یا null ارسال شود.',
    'valueMustNotEmptyProduct' => 'در صورت ارسال کد فیلد :fieldCode ، مقدار فیلد باید به صورت الزامی وارد شود و نمی‌تواند به صورت خالی یا null ارسال شود.',
];
