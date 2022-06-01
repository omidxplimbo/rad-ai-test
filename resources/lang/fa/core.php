<?php

return [
    /*
     * ---------------------------------------------GLOBAL---------------------------------------------
     */
    'ssoNotFound' => 'شناسه کاربر یافت نشد',

    'tagsArray' => ' تگ می بایست به صورت آرایه باشد',
    'tagsRequired' => 'مقدار تگ ها نباید خالی باشد',

    'tagTreeArray' => ' تگ درختی می بایست به صورت آرایه باشد',
    'tagTreeNameArray' => ' نام تگ درختی می بایست به صورت آرایه باشد',
    'tagTreeNotFound' => 'تگ تری یافت نشد',
    'tagTreeHasChild' => ' دسته بندی ارسال شده با نام :tagTreeName  دارای فرزند می باشد ',
    'tagTreeInvalid' => 'شناسه دسته بندی معتبر نمی باشد',

    'uniqueIdNotFound' => 'اطلاعاتی برای شناسه یکتا :uniqueId یافت نشد',

    'idNotFound' => 'شناسه :id یافت نشد',

    'postIdArchived' => 'پست :postId قبلا آرشیو شده است',
    'postIdNotArchived' => 'پست :postId قبلا آرشیو شده است',

    'inputBoolean' => 'لطفا ورودی را به شکل صحیح true یا false وارد نمایید.',

    'fieldDuplicate' => "فیلد :field  تکراری می باشد",

    'fieldNotFound' => 'فیلد یافت نشد',

    'fieldCodeValuesSame' => 'تعداد فیلدها و مقادیر باید یکسان باشد',

    'businessIsNotSeller' => ' کسب و کار مورد نظر از نوع فروشنده نمی باشد ',
    'yourBusinessIsNotSeller' => ' کسب و کار شما فروشنده نمی باشد ',

    'BusinessIdNotFound' => ' شناسه بیزینس یافت نشد ',
    'BusinessNotFound' => ' کسب و کار مورد نظر یافت نشد ',
    'itemNumeric' => ':item باید عددی باشد.',
    'itemPercent' => ':item باید عددی بین 0 تا 100 باشد.',
    'timeNotValid' => 'تاریخ شروع نمی‌تواند بعد از تاریخ اتمام باشد.',
    'timeNotValidDay' => 'تاریخ شروع باید از روز جاری به بعد انتخاب شود.',
    'itemBiggerThanZero' => ':item باید بیشتر از صفر باشد.',
    'userNotFound' => 'اطلاعات کاربر مورد نظر یافت نشد.',
    /*
     * ---------------------------------------------CONTENT---------------------------------------------
     */
    'entityIdNotNullOrZero' => 'مقدار شناسه موجودیت نمی تواند خالی یا صفر باشد',
    'entityIdArray' => ' شناسه موجودیت باید به صورت آرایه باشد',
    'entityIdRequired' => 'مقادیر شناسه موجودیت را وارد نمایید',
    'entityIdNotFound' => 'اطلاعاتی برای شناسه موجودیت :entityId یافت نشد',
    'entityIdInvalid' => 'شناسه :entityId معتبر نمی باشد',
    'entityIdNotContent' => 'شناسه موجودیت از نوع محتوا نیست',
    'entityIdNotMatchUniqueId' => 'شناسه موجودیت  :entityId با نوع محتوای :uniqueId مطابقت ندارد ',

    'postIdNotNullOrZero' => 'مقدار شناسه پست نمی تواند خالی یا صفر باشد',
    'postIdArray' => ' شناسه پست باید به صورت آرایه باشد',
    'postIdNotContent' => 'پست :postId مربوط به محتوا نمی باشد',
    'postIdNotMatchUniqueId' => 'شناسه پست  :postId با نوع محتوای :uniqueId مطابقت ندارد ',
    'postIdInvalid' => 'شناسه پست :postIdمعتبر نمی باشد',

    'publishStatusInvalid' => 'مقدار فیلد وضعیت انتشار معتبر نمی باشد',
    'publishNotDraft' => 'انتشار برای پیش نویس ها امکان پذیر نمی باشد ',

    'fieldCodeArray' => ' فیلد کد باید به صورت آرایه باشد',
    'fieldCodeValueNotMatch' => 'مقدار وارد شده برای فیلد :fieldCode با کد فیلد :fieldTitle صحیح نیست',
    'fieldValueNotFound' => ' شناسه :fieldValue یافت نشد',
    'fieldsNotHave' => 'هیچ فیلدی برای نوع محتوای مذکور تعریف نشده است.',
    'fieldInvalid' => 'فیلد :fieldCodeمعتبر نمی باشد',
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

    'operationHasIs' => 'عبارت شرطی فقط میتواند has یا is باشد',
    'operationAndOr' => 'عبارت شرطی فقط میتواند and یا or باشد',

    'tagTreesCodeArray' => ' کد تگ های درختی می بایست به صورت آرایه باشد',

    'relatedContentEntityIdInvalid' => 'شناسه محتوای مرتبط معتبر نمی باشد',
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

    'draftNotAbility' => 'این امکان برای پیش نویس ها امکان پذیر نمی باشد ',
    'draftNotEdit' => ' کاربر اجازه ویرایش پیش‌نویس محتوا با شناسه :entityId را ندارد. ',

    'uniqueIdNotContent' => 'شناسه یکتا :uniqueId از نوع محتوا نیست',
    'uniqueIdNotArray' => 'مقدار شناسه یکتا نمی تواند آرایه باشد',

    'fieldCodePeriodInvalid' => 'مقدار بازه فیلد :fieldCode نامعتبر است',

    'contentIsNotPossible' => 'امکان :service وجود ندارد.',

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

    'productTypeUsed' => 'از این نوع محصول در برخی محتواها استفاده شده است و امکان حذف یا ویرایش آن وجود ندارد.',
    'productTypeUsed2' => 'برای نوع محصول :postId چندین محصول ثبت شده است',

    'postIdNotContentType' => 'پست :postId مربوط به نوع محتوا نمی باشد',


    'productCustomNotRegister' => 'نوع محصول سفارشی نمی توان ثبت کرد',

    'productNotPublic' => 'امکان عمومی کردن محصول وجود ندارد',

    'igNotChange' => 'به دلیل وجود محصول با فیلد غیر مشترک، امکان تغییر نسخه قالب مشخصه محصول (ig) وجود ندارد.',

    'accessContentOrProduct' => 'لطفا برای نوع دسترسی ها ورودی product یا content وارد نمایید',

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

    'fieldNotOptional' => "فیلد :title را نمی توان اختیاری کرد.",

    'sizeMinMax' => " مقدار حداقل برای کد :code نباید از مقدار حداکثر بزرگتر باشد",

    'checkSize' => " مقدار برای کد :code نباید از :count بزرگتر باشد",

    'homatError' => 'خطا در دریافت اطلاعات از هومت',
    'homatRequired' => 'شناسه هومت را وارد نمایید',
    'homatArray' => 'شناسه هومت را به صورت آرایه وارد نمایید',

    'formatInvalid' => 'فرمت درخواست صحیح نمی باشد',

    'contentTypeFieldNoDelete' => 'فیلد الزامی نوع محتوا قابلیت حذف ندارد.',

    'fieldNoDelete' => "فیلد :code با عنوان :title قابلیت حذف ندارد.",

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

    'contentTypeNotFound' => 'نوع محتوا وارد شده وجود ندارد.',
    'contentTypeNotContent' => ":code  :نوع محتوای ارسال شده از نوع محتوا نمی باشد",
    'contentTypeNotProduct' => ":code  :نوع محتوای ارسال شده از نوع محصول نمی باشد",
    'templateInvalid' => 'کد یکتا قالب را صحیح وارد نمایید',

    'productTypeNotExist' => 'نوع محصول وارد شده وجود ندارد.',


    /*
    * ---------------------------------------------service---------------------------------------------
    */

    'notPossibleToSearch-1' => ' امکان جستجو همزمان روی کد و نام تگ تری وجود ندارد ',

    /*
    * ---------------------------------------------agents---------------------------------------------
    */
    'agentNotFound' => '  نماینده کسب‌وکار با شناسه :entityId یافت نشد ',
    'agentStored' => '  نماینده ذخیره شد و به کاربر پادی با کد ملی :nationalId متصل شد ',
    'agentNotStored' => '  نماینده ذخیره شد. ولی به دلیل عدم وجود کاربری با کد ملی :nationalId به کاربر پادی متصل نشد ',
    'inputBooleanEnable' => 'لطفا ورودی enable را به شکل صحیح true یا false وارد نمایید.',


    /*
     * ---------------------------------------------Role---------------------------------------------
     */
    'actionNotFound' => 'اکشن :action جز لیست دسترسی‌ها نمی‌باشد.',
    'roleNotAccessGet' => 'کاربر مجاز به دریافت نقش با شناسه :role نمی‌باشد.',
    'roleNotAccessUpdate' => 'کاربر مجاز به ویرایش نقش با شناسه :role نمی‌باشد.',
    'roleNotFound' => 'شناسه وارد شده جز نقش‌ها نمی‌باشد.',
    'roleNotFoundWithPostId' => 'پست با شناسه :id جزو نقش‌ها نمی‌باشد.',
    'actionNotFoundInRole' => 'دسترسی با نام :action در لیست دسترسی‌های نقش با شناسه :roleId وجود ندارد.',
    'notPermissionUpdateRole' => 'کاربر مجاز به کاهش دسترسی نقش‌های خود نیست.',
    'notPermissionRoleArchive' => 'امکان آرشیو کردن نقش‌هایی که به کاربران اختصاص داده شده است, وجود ندارد.',
    'permissionRoleArchive' => 'کاربر اجازه آرشیو نقش با شناسه :roleId را ندارد.',
    'permissionRoleUnArchive' => 'کاربر اجازه بازیابی نقش با شناسه :roleId را ندارد.',
    'roleNotFoundWithId' => 'نقش با شناسه :id یافت نشد.',

    /*
     * ---------------------------------------------InvoiceType User Limited---------------------------------------------
     */

    'invoiceUserLimitedUsePercent' => 'هنگامی که نوع تخفیف درصدی می‌باشد, فیلد درصد تخفیف الزامی است.',

    'tagTreeNameValidate' => 'استفاده از کاما در نام تگ مجاز نیست',
    'tagNotValid' => 'شناسه :input وارد شده یافت نشد.',
    'tagTreeParentInput' => 'لطفابرای وضعیت نمایش والد ورودی صحیح وارد نمایید.',
    'tagTreeCodeNotValid' => 'استفاده از نام‌های رزرو شده برای کد برچسب درختی مجاز نیست.',
    'userHasNotScope' => 'کاربر اسکوپ wallet_balance را ندارد.',
    'userNotAllowedVerifyInvoice' => 'شماره قبض وارد شده متعلق به کاربر نیست.',
    'userHasNotScopes' => 'کاربر اسکوپ :scope را ندارد.',
    'tagTreeDisable' => 'برچسب درختی غیرفعال می‌باشد.',
    'invalidSignature' => 'امضاء شناسه مشتری وارد شده نامعتبر است.',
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
    'billNumberNotStartSansCancel' => 'زمان درخواست نمی‌تواند بعد از زمان شروع سانس باشد. زمان شروع سانس :serviceName در تاریخ :serviceDate ساعت :serviceTime و قبل از زمان جاری است، در نتیجه امکان استرداد فاکتور وجود ندارد.',
    'billNumberNotPayedCancel' => 'فقط امکان استرداد فاکتورهای پرداخت‌ شده وجود دارد. فاکتور با شماره قبض :input پرداخت نشده است.',
    'billNumberNotFoundTicket' => 'برای فاکتور با شماره قبض :input هیچ بلیتی یافت نشد.',
    'parentNotValidGlobal' => 'کسب‌وکار درخواست‌دهنده والد نیست.',
    'operatorNotValid' => 'عملگر وارد شده برای :input معتبر نمی‌باشد.'
];
