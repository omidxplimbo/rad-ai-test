<?php

return [
    /*
     * ---------------------------------------------GLOBAL---------------------------------------------
     */
    'ssoNotFound' => 'شناسه کاربر یافت نشد',

    'tagsArray' => ' تگ می بایست به صورت آرایه باشد',
    'tagsRequired' => 'مقدار تگ ها نباید خالی باشد',

    'tagTreeArray' => ' تگ درختی می بایست به صورت آرایه باشد',
    'tagTreeNotFound' => 'تگ تری یافت نشد',
    'tagTreeHasChild' => ' دسته بندی ارسال شده با نام :tagTreeName  دارای فرزند می باشد ',
    'tagTreeInvalid' => 'شناسه دسته بندی معتبر نمی باشد',

    'uniqueIdNotFound' => 'اطلاعاتی برای شناسه یکتا :uniqueId یافت نشد',

    'idNotFound' => 'شناسه :id یافت نشد',

    'postIdArchived' => 'پست :postId قبلا آرشیو شده است',
    'postIdNotArchived' => 'پست :postId قبلا آرشیو شده است',

    'inputBoolean' => 'لطفا ورودی را به شکل صحیح true یا false وارد نمایید.',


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
    'fieldCodeValuesSame' => 'تعداد فیلدها و مقادیر باید یکسان باشد',
    'fieldCodeValueNotMatch' => 'مقدار وارد شده برای فیلد :fieldCode با کد فیلد :fieldTitle صحیح نیست',
    'fieldsNotHave' => 'هیچ فیلدی برای نوع محتوای مذکور تعریف نشده است.',
    'fieldsInvalid' => 'فیلد :fieldCodeمعتبر نمی باشد',
    'fieldNotFound' => ' شناسه :fieldValue یافت نشد',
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
    'contentTypeUsed' =>'از این نوع محتوا در برخی محتواها استفاده شده است و امکان حذف یا ویرایش آن وجود ندارد.',
    'contentTypeUsed2' =>'برای نوع محتوای :uniqueId چندین محتوا ثبت شده است',
    'contentTypeUsed3' =>' نوع :type مورد نظر در جایی دیگر بعنوان نوع :type مرتیط تعریف شده است',
    'contentTypeHaveArchive' =>'برای نوع محتوای :uniqueId چندین :typeName آرشیو شده وجود دارد',
    'contentTypeHaveDraft' =>'برای نوع محتوای :uniqueId چندین محتوای پیش نویس وجود دارد',

    'productTypeUsed' =>'از این نوع محصول در برخی محتواها استفاده شده است و امکان حذف یا ویرایش آن وجود ندارد.',
    'productTypeUsed2' =>'برای نوع محصول :postId چندین محصول ثبت شده است',

    'postIdNotContentType'=>'پست :postId مربوط به نوع محتوا نمی باشد',

    'codeReservedSystemName'=>'کد :code جز کلمات رزرو شده سیستم می باشد',

    'productCustomNotRegister'=>'نوع محصول سفارشی نمی توان ثبت کرد',

    'productNotPublic'=>'امکان عمومی کردن محصول وجود ندارد',

    'igNotChange'=>'به دلیل وجود محصول با فیلد غیر مشترک، امکان تغییر نسخه قالب مشخصه محصول (ig) وجود ندارد.',

    'accessContentOrProduct'=>'لطفا برای نوع دسترسی ها ورودی product یا content وارد نمایید',

];
