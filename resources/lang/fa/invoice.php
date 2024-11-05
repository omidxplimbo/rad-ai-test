<?php

return [
    'parentNotValid' => 'کسب‌وکار درخواست‌دهنده والد نیست، در نتیجه امکان بستن فاکتور وجود ندارد.',
    'billNumberNotFoundTicket' => 'برای فاکتور با شماره قبض :input هیچ بلیتی یافت نشد.',
    'billNumberNotForSub' => 'کسب‌وکار :businessName فرزند کسب‌وکار والد نیست، در نتیجه امکان بستن فاکتور وجود ندارد.',
    'billNumberNotPayed' => 'فقط امکان بستن فاکتورهای پرداخت‌ شده وجود دارد. فاکتور با شماره قبض :input پرداخت نشده است.',
    'billNumberNotStartSans' => 'سانس :serviceName در تاریخ :serviceDate ساعت :serviceTime و بعد از زمان جاری است، در نتیجه امکان بستن فاکتور وجود ندارد.',
    'billNumberNotFound' => 'فاکتور با شماره قبض :input یافت نشد.',
    'canCancelAfterError' => 'بستن فاکتور در تاریخ :date بعد از ساعت :time مجاز است.',
    'parentNotValidForCancel' => 'کسب‌وکار درخواست‌دهنده والد نیست، در نتیجه امکان استرداد وجود ندارد.',
    'notAllInvoiceForParent'=>'هیچ کدام از فاکتورهای وارد شده برای والد نمی‌باشد.',
    'billNumberNotPayedCancel' => 'فقط امکان استرداد فاکتورهای پرداخت‌ شده وجود دارد. فاکتور با شماره قبض :input پرداخت نشده است.',
    'billNumberNotStartSansCancel' => 'زمان درخواست نمی‌تواند بعد از زمان شروع سانس باشد. زمان شروع سانس :serviceName در تاریخ :serviceDate ساعت :serviceTime و قبل از زمان جاری است، در نتیجه امکان استرداد فاکتور وجود ندارد.',
    'invoiceCancelTimeExpire' => 'زمان مجاز برای استرداد این فاکتور به پایان رسیده است.',
    'parentHasNotChild' => 'برای والد وارد شده کسب‌وکار فرزندی یافت نشد.',
    'verifyInvoiceLockError' => "درخواست تایید پرداخت در حال پردازش است. لطفا چند لحظه دیگر تلاش کنید.",
    'invoiceIdInvalid' => "شناسه فاکتور وارد شده صحیح نیست.",
    'invoiceNotFound' => "فاکتور مورد نظر یافت نشد",
    'invoiceUserNotFound' => "فاکتور با شماره قبض :billNumber مشتری ندارد و امکان ارسال پیامک وجود ندارد.",
    'billNumberNotForSubCancel' => 'کسب‌وکار :businessName فرزند کسب‌وکار والد نیست، در نتیجه امکان استرداد فاکتور وجود ندارد.',
    'cancelInvoiceHasUsedTicketError' => 'فاکتور دارای بلیت استفاده شده است و امکان استرداد وجود ندارد.',
    'invoiceIdNotCorrect' => 'شناسه فاکتور ارسال شده معتبر نیست.',
    'invalidToken' => 'توکن ارسال شده معتبر نیست.',
    'paramsRequiredWithToken' => 'ورودی‌های امضا، زمان امضا و شناسه کلید اجباری است.',
    'invalidPaymentType' => 'روش پرداخت فاکتور با شناسه :invoiceId از نوع کیف‌پول کسب‌وکار نیست.',

];
