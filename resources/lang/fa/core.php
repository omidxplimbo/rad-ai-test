<?php

return [
    'entityIdNotNullOrZero' => 'مقدار شناسه موجودیت نمی تواند خالی یا صفر باشد',
    'entityIdArray' => " شناسه موجودیت باید به صورت آرایه باشد",
    'entityIdsNotNull' => "مقادیر شناسه موجودیت را وارد نمایید",
    'entityIdNotFound' =>'اطلاعاتی برای شناسه موجودیت :entityIds یافت نشد',
    'entityIdNotValid' =>"شناسه :entityIds معتبر نمی باشد",
    'entityIdNotContent' => "شناسه موجودیت از نوع محتوا نیست",

    'postIdNotNullOrZero' => 'مقدار شناسه پست نمی تواند خالی یا صفر باشد',
    'postIdArray' => " شناسه پست باید به صورت آرایه باشد",
    'postIdNotContent' => "پست :postId مربوط به محتوا نمی باشد",
    'postIdNotMatchUniqueId' => "شناسه پست  :postId با نوع محتوای :uniqueId مطابقت ندارد ",
    'postIdNotValid' => "شناسه پست :postIdمعتبر نمی باشد",

    'publishStatusNotValid' => "مقدار فیلد وضعیت انتشار معتبر نمی باشد",
    'publishNotDraft' => "انتشار برای پیش نویس ها امکان پذیر نمی باشد ",

    'fieldCodeArray' => " فیلد کد باید به صورت آرایه باشد",
    'fieldCodeValuesSame' => "تعداد فیلدها و مقادیر باید یکسان باشد",
    'fieldCodeValueNotMatch' =>"مقدار وارد شده برای فیلد :fieldCode با کد فیلد :fieldTitle صحیح نیست",
    'fieldsNotHave' =>"هیچ فیلدی برای نوع محتوای مذکور تعریف نشده است.",
    'fieldsNotValid' =>"فیلد :fieldCodeمعتبر نمی باشد",
    'fieldNotFound' =>   " شناسه :fieldValue یافت نشد",
    'fieldCodeBeArray' =>  "مقدار فیلد :fieldTitle باید آرایه باشد. کد فیلد: :fieldCode ",
    'fieldCodeNotArray' =>  "مقدار فیلد :fieldTitle باید آرایه باشد. کد فیلد: :fieldCode ",
    'fieldCountMin' =>  "حداقل تعداد مقادیر :fieldTitle باید :count تا باشد",
    'fieldCountMax' =>  "حداقل تعداد مقادیر :fieldTitle باید :count تا باشد",
    'fieldNotBelongToContentType' =>  "شناسه :fieldValue مربوط به نوع محتوای :fieldTitle نمی باشد. کدفیلد :fieldCode",
    'fieldCodeNotDuplicate' =>  "کد فیلد تکراری جایز نمی باشد",
    'fieldRequiredLeastOne' =>  " حداقل یکی از فیلد های الزامی زیر باید وارد شود : :fields  ",
    'fieldRequiredAll' =>  " مقدار همه فیلد های الزامی زیر باید وارد شود : :fields  ",
    'fieldRelatedRequiredAll' =>  " مقدار همه فیلد های محتوای مرتبط الزامی زیر باید وارد شود : :fields  ",
    'fieldCharLimit' =>  "تعداد کاراکترهای ورودی فیلد :fieldTitle با کد :fieldCode باید کمتر از :limit باشد.",

    'operationHasIs' => "عبارت شرطی فقط میتواند has یا is باشد",
    'operationAndOr' => "عبارت شرطی فقط میتواند and یا or باشد",

    'tagsArray' => " تگ می بایست به صورت آرایه باشد",

    'tagTreesArray' => " تگ می بایست به صورت آرایه باشد",
    'tagTreeNotFound' => 'تگ تری یافت نشد',
    'tagTreeHasChild' => ' دسته بندی ارسال شده با نام :tagTreeName  دارای فرزند می باشد ',

    'tagTreesCodeArray' => " تگ می بایست به صورت آرایه باشد",

    'ssoNotFound' => 'شناسه کاربر یافت نشد',

    'relatedContentEntityNotValid' => "شناسه محتوای مرتبط معتبر نمی باشد",
    'relatedContentStructureNotValid' => "ساختار محتوای مرتبط معتبر نمی باشد",

    'relatedProductEntityNotValid' => "شناسه محتوای مرتبط معتبر نمی باشد",
    'relatedProductStructureNotValid' => "ساختار محتوای مرتبط معتبر نمی باشد",

    'uniqueIdContentEntityIdNotMatch'=> "شناسه :entityId مربوط به نوع محتوای :uniqueId نمی باشد",

    'contentNotFound'=>"چنین محتوایی وجود ندارد ",
    'contentEnableNotFound'=>"محتوا با شناسه :fieldValue در محتواهای منتشر شده از نوع :fieldTitle وجود ندارد",
    'contentNotDraft'=>"محتوا نمی تواند از نوع پیش نویس باشد",
    'contentAbility'=>"این امکان فقط برای محتوا امکان پذیر است ",
    'contentNotAccess'=>"دسترسی به محتوا مورد نظر وجود ندارد",
    'contentTypeNotAccess'=>"دسترسی به نوع محتوا مورد نظر وجود ندارد",
    'contentNotAccessEditUser'=>' کاربر اجازه ویرایش محتوا با شناسه :entityId را ندارد. ',

    'draftNotAbility'=>"این امکان برای پیش نویس ها امکان پذیر نمی باشد ",

    'uniqueIdNotContent'=>"شناسه یکتا :uniqueId از نوع محتوا نیست",
    'uniqueIdNotArray'=>"مقدار شناسه یکتا نمی تواند آرایه باشد",
    'uniqueIdNotFound'=>"اطلاعاتی برای شناسه یکتا :uniqueId یافت نشد",

    'fieldCodePeriodNotValid'=> "مقدار بازه فیلد :fieldCode نامعتبر است",

    'lngRequired'=>"مقدار طول جغرافیایی الزامی است",
    'lngNotArray'=>"مقدار طول جغرافیایی نمی تواند آرایه باشد",
    'lngNotValid'=>"فیلد طول جغرافیایی معتبر نمی باشد",

    'latRequired'=>"مقدار عرض جغرافیایی الزامی است",
    'latNotArray'=>"مقدار عرض جغرافیایی نمی تواند آرایه باشد",
    'latNotValid'=>"فیلد عرض جغرافیایی معتبر نمی باشد",

    'productEnableNotFound'=>"محصول با شناسه :fieldValue در محصولات منتشر شده از نوع :fieldTitle وجود ندارد",


];
