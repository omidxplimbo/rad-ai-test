<?php

return [
    'inputTicketWrong' => 'فیلد :input به صورت صحیح وارد نشده است.',
    'barcodeNotFound' => 'بلیت با بارکد :input یافت نشد.',
    'barcodeNotExpired' => 'زمان پایان سانسِ بلیت با بارکد :input نگذشته است و امکان تنظیم وضعیت منقضی شده وجود ندارد.',
    'dateNotValidFormat' => 'فرمت فیلد :input صحیح نمی‌باشد.',
    'invoiceNotFound' => 'فاکتور با شماره قبض :input یافت نشد',
    'invoiceNotPayed' => 'فاکتور با شماره قبض :input پرداخت نشده است',
    'barcodeInInvoiceNotFound' => 'بلیت با بارکد :barcode در فاکتور با شماره قبض :billNumber یافت نشد.',
    'barcodeNotRelatedToService' => 'بلیت با بارکد :barcode  مرتبط به خدمتِ :serviceName با شناسه :serviceId نیست',
    'ticketsNotFound' => 'بلیت بااین بارکدها یافت نشده است',
    'ticketsNotFoundForThisBillNumber' => 'بلیتی برای خدمت :input جهت استفاده در سانس جاری یافت نشد.',
    'ticketNotMach' => 'بلیت با سرویس ارسالی هم خوانی ندارد',
    'ticketNotAllowed' => 'بلیت مُجاز برای استفاده یافت نشد.',
    'stepUsedBefore' => 'مرحله :input1 با شناسه یکتای :input2 قبلا استفاده شده است',
    'stepUsedMessage' => 'بلیت مربوط به خدمت :input3 سانس :input2 مرحله :input1 استفاده شد',
    'useStepsUniqueIdIsNotValid' => 'شناسه یکتای مرحله استفاده بلیت :input یافت نشد.',
    'useStepsUniqueIdMustBeSend' => 'خدمت :input دارای مراحل استفاده است و ارسال مرحله استفاده بلیت اجباری است',
    'subInvoiceError' => 'امکان دریافت فاکتور از نوع subInvoice وجود ندارد.',
    'countNotSame' => ' تعداد پارامترهای بارکد و مراحل استفاده بلیت همخوانی ندارد. ',
    'openCancelRequestReissueError' => 'برای فاکتور با شماره قبض :billNumber درخواست استرداد تعیین وضعیت نشده وجود دارد، در نتیجه امکان چاپ مجدد وجود ندارد. برای پیگیری با مدیر سیستم تماس بگیرید.',
    'states' => 'وضعیت‌',
    'invalidNationalCode' => 'کاربری با این کد ملی یافت نشد.',
    'fromDate' => 'تاریخ شروع',
    'toDate' => 'تاریخ پایان',
    'fromStartTime' => 'تاریخ شروع سانس',
    'toStartTime' => 'تاریخ پایان شروع سانس',
    'invalidSellerBarCode' => 'کاربر جاری فروشنده بلیت با بارکد :barCode نیست.',
    'invalidProviderBarCode' => 'کاربر جاری خدمت دهنده بلیت با بارکد :barCode نیست.',
    'invalidTicketBarCode' => 'بلیت با بارکد :barCode یافت نشد.'

];
