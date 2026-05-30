<?php

// each type have added to this config . we must add those to notification template request form

return [
    'businessConfirmationRequestForBusiness' => [
        'name' => 'قالب ارسال اعلان به نماینده کسب‌وکار والد برای عملیات درخواست تایید کسب‌وکار',
        'ssoIdConfigurable' => true,
        'ssoIdRequired' => false,
        'type' => 'business',
        'defaultEmailTitle' => 'اعلان درخواست تایید کسب‌وکار',
        'defaultSmsMessage' => ' درخواست تایید کسب‌وکار #businessName با شناسه #businessId در تاریخ #date ساعت #time توسط کاربر ارسال شد. ',
        'defaultEmailMessage' => '<div style="direction: rtl"><p>درخواست تایید کسب‌وکار #businessName با شناسه #businessId در تاریخ #date ساعت #time توسط کاربر ارسال شد. می‌توانید وضعیت درخواست تایید کسب‌وکار را از طریق لینک زیر بررسی نمایید.</p>
<p>لینک پنل مدیریت: https://#parentBusinessPanelDomain/cms/business/temporary-business</p></div>',
        'variables' => [
            [
                'key' => 'businessName',
                'value' => 'نام کسب‌وکار'
            ],
            [
                'key' => 'businessId',
                'value' => 'شناسه کسب‌وکار'
            ],
            [
                'key' => 'date',
                'value' => ' تاریخ ارسال درخواست'
            ],
            [
                'key' => 'time',
                'value' => ' ساعت ارسال درخواست'
            ],
            [
                'key' => ' parentBusinessPanelDomain',
                'value' => 'دامنه پنل کسب‌وکار والد'
            ]
        ]

    ],
    'businessConfirmationResponseForBusiness' => [
        'name' => 'قالب ارسال اعلان به نماینده کسب‌وکار والد برای عملیات تاییدِ درخواست تایید کسب‌وکار',
        'ssoIdConfigurable' => true,
        'ssoIdRequired' => false,
        'type' => 'business',
        'defaultSmsMessage' => '',
        'defaultEmailMessage' => '',
        'defaultEmailTitle' => '',
        'variables' => [
            [
                'key' => 'businessName',
                'value' => 'نام کسب‌وکار درخواست‌دهنده'
            ],
            [
                'key' => 'businessId',
                'value' => 'شناسه کسب‌وکار درخواست‌دهنده'
            ],
            [
                'key' => 'date',
                'value' => 'تاریخ تایید درخواست'
            ],
            [
                'key' => 'time',
                'value' => 'ساعت تایید درخواست'
            ],

        ]

    ],
    'businessConfirmationRequestForUser' => [
        'name' => 'قالب ارسال اعلان به کاربر درخواست‌دهنده برای عملیات درخواست تایید کسب‌وکار',
        'ssoIdConfigurable' => false,
        'ssoIdRequired' => false,
        'type' => 'user',
        'defaultEmailTitle' => 'اعلان درخواست تایید کسب‌وکار',
        'defaultSmsMessage' => 'کاربر گرامی، درخواست تایید کسب‌وکار #businessName با شناسه #businessId در تاریخ #date ساعت #time ارسال شد. درخواست شما تا یک روز کاری آینده بررسی شده و نتیجه از طریق پیامک به شما اطلاع‌رسانی می‌گردد.',
        'defaultEmailMessage' => '<div style="direction: rtl"><p>کاربر گرامی، درخواست تایید کسب‌وکار #businessName با شناسه #businessId در تاریخ #date ساعت #time ارسال شد. درخواست شما تا یک روز کاری آینده بررسی شده و نتیجه از طریق پیامک به شما اطلاع‌رسانی می‌گردد.</p></div>',
        'variables' => [
            [
                'key' => 'businessName',
                'value' => 'نام کسب‌وکار درخواست‌دهنده '
            ],
            [
                'key' => 'businessId',
                'value' => 'شناسه کسب‌وکار درخواست‌دهنده '
            ],
            [
                'key' => 'date',
                'value' => ' تاریخ ارسال درخواست'
            ],
            [
                'key' => 'time',
                'value' => ' ساعت ارسال درخواست'
            ],

        ]

    ],
    'businessRejectResponseForUser' => [
        'name' => ' قالب ارسال اعلان به کاربر درخواست‌دهنده برای عملیات رد درخواست تایید کسب‌وکار',
        'ssoIdConfigurable' => false,
        'ssoIdRequired' => false,
        'type' => 'user',
        'defaultEmailTitle' => 'اعلان رد درخواست تایید کسب‌وکار',
        'defaultSmsMessage' => 'کاربر گرامی، درخواست تایید کسب‌وکار #businessName با شناسه #businessId در تاریخ #date ساعت #time رد شد.
برای مشاهده علت رد درخواست و ارسال درخواست جدید به سایت مراجعه فرمایید.',
        'defaultEmailMessage' => '<div style="direction: rtl">
<p>کاربر گرامی، درخواست تایید کسب‌وکار #businessName با شناسه #businessId در تاریخ #date ساعت #time رد شد.</p>
<p>علت رد درخواست:</p>
<p>#confirmerDescription</p>
<p>برای مشاهده جزییات درخواست و ارسال درخواست جدید به سایت مراجعه فرمایید.</p>
</div>',

        'variables' => [
            [
                'key' => 'businessName',
                'value' => 'نام کسب‌وکار درخواست‌دهنده'
            ],
            [
                'key' => 'businessId',
                'value' => 'شناسه کسب‌وکار درخواست‌دهنده'
            ],
            [
                'key' => 'date',
                'value' => 'تاریخ رد درخواست'
            ],
            [
                'key' => 'time',
                'value' => 'ساعت رد درخواست'
            ],
            [
                'key' => 'confirmerDescription',
                'value' => 'علت رد درخواست'
            ],


        ]

    ],
    'businessRejectResponseForBusiness' => [
        'name' => ' قالب ارسال اعلان به نماینده کسب‌وکار والد برای عملیات رد درخواست تایید کسب‌وکار',
        'ssoIdConfigurable' => true,
        'ssoIdRequired' => false,
        'type' => 'business',
        'defaultEmailTitle' => '',
        'defaultSmsMessage' => '',
        'defaultEmailMessage' => '',
        'variables' => [
            [
                'key' => 'businessName',
                'value' => 'نام کسب‌وکار درخواست‌دهنده'
            ],
            [
                'key' => 'businessId',
                'value' => 'شناسه کسب‌وکار درخواست‌دهنده'
            ],
            [
                'key' => 'date',
                'value' => 'تاریخ رد درخواست'
            ],
            [
                'key' => 'time',
                'value' => 'ساعت رد درخواست'
            ],
            [
                'key' => 'confirmerDescription',
                'value' => 'علت رد درخواست'
            ],


        ]

    ],
    'businessConfirmationResponseForUser' => [
        'name' => 'قالب ارسال اعلان به کاربر درخواست‌دهنده برای عملیات تاییدِ درخواست تایید کسب‌وکار',
        'ssoIdConfigurable' => false,
        'ssoIdRequired' => false,
        'type' => 'user',
        'defaultEmailTitle' => 'اعلان تایید درخواست تایید کسب‌وکار',
        'defaultSmsMessage' => 'کاربر گرامی، کسب‌وکار #businessName با شناسه #businessId در تاریخ #date ساعت #time تایید شد.',
        'defaultEmailMessage' => '<div style="direction: rtl"><p>کاربر گرامی، کسب‌وکار #businessName با شناسه #businessId در تاریخ #date ساعت #time تایید شد.</p></div>',
        'variables' => [
            [
                'key' => 'businessName',
                'value' => 'نام کسب‌وکار درخواست‌دهنده'
            ],
            [
                'key' => 'businessId',
                'value' => 'شناسه کسب‌وکار درخواست‌دهنده'
            ],
            [
                'key' => 'date',
                'value' => 'تاریخ تایید درخواست'
            ],
            [
                'key' => 'time',
                'value' => 'ساعت تایید درخواست'
            ],

        ]

    ],
    'subBusinessConfirmationForUser' => [
        'name' => 'قالب ارسال اعلان به کاربرنماینده کسب‌وکار سازمان برای عملیات تحویل کسب‌وکار سازمان توسط والد',
        'ssoIdConfigurable' => false,
        'ssoIdRequired' => false,
        'type' => 'user',
        'defaultEmailTitle' => 'اعلان تحویل کسب‌وکار',
        'defaultSmsMessage' => ' کسب‌وکار #businessName با شناسه #businessId در تاریخ #date ساعت #time تحویل گردید. آدرس پنل مدیریتی: #panelDomain ',
        'defaultEmailMessage' => '<div style="direction: rtl"><p>کسب‌وکار #businessName با شناسه #businessId در تاریخ #date ساعت #time تحویل گردید.</p>
<p>آدرس پنل مدیریتی: #panelDomain</p></div>',
        'variables' => [
            [
                'key' => 'businessName',
                'value' => 'نام کسب‌وکار'
            ],
            [
                'key' => 'businessId',
                'value' => 'شناسه کسب‌وکار'
            ],
            [
                'key' => 'date',
                'value' => 'تاریخ تحویل'
            ],
            [
                'key' => 'time',
                'value' => 'ساعت تحویل'
            ],
            [
                'key' => 'panelDomain',
                'value' => 'دامنه پنل کسب‌وکار سازمان'
            ],
            [
                'key' => 'websiteDomain',
                'value' => 'دامنه وب‌سایت کسب‌وکار سازمان'
            ]

        ]

    ],
    'addUserAndBusinessForBusiness' => [
        'name' => 'قالب ارسال اعلان به کسب‌وکار والد برای عملیات ایجاد کسب‌وکار موقت',
        'ssoIdConfigurable' => true,
        'ssoIdRequired' => false,
        'type' => 'business',
        'defaultEmailTitle' => '',
        'defaultSmsMessage' => '',
        'defaultEmailMessage' => '',
        'variables' => [
            [
                'key' => 'businessName',
                'value' => 'نام کسب‌وکار'
            ],
            [
                'key' => 'businessId',
                'value' => 'شناسه کسب‌وکار'
            ],
            [
                'key' => 'date',
                'value' => 'تاریخ تحویل'
            ],
            [
                'key' => 'time',
                'value' => 'ساعت تحویل'
            ],
            [
                'key' => 'username',
                'value' => 'نام کاربری'
            ]
        ]
    ],
    'addUserAndBusinessForUser' => [
        'name' => 'قالب ارسال اعلان به کاربرنماینده کسب‌وکار برای عملیات ایجاد کسب‌وکار موقت',
        'ssoIdConfigurable' => false,
        'ssoIdRequired' => false,
        'type' => 'user',
        'defaultEmailTitle' => '',
        'defaultSmsMessage' => '',
        'defaultEmailMessage' => '',
        'variables' => [
            [
                'key' => 'businessName',
                'value' => 'نام کسب‌وکار'
            ],
            [
                'key' => 'businessId',
                'value' => 'شناسه کسب‌وکار'
            ],
            [
                'key' => 'date',
                'value' => 'تاریخ تحویل'
            ],
            [
                'key' => 'time',
                'value' => 'ساعت تحویل'
            ],
            [
                'key' => 'username',
                'value' => 'نام کاربری'
            ]
        ]
    ],
    'addClientForTemporaryBusinessForUser' => [
        'name' => 'قالب ارسال اعلان به کاربرنماینده کسب‌وکار برای عملیات ایجاد کلاینت برای کسب‌وکار موقت',
        'ssoIdConfigurable' => false,
        'ssoIdRequired' => false,
        'type' => 'user',
        'defaultEmailTitle' => '',
        'defaultSmsMessage' => '',
        'defaultEmailMessage' => '',
        'variables' => [
            [
                'key' => 'businessName',
                'value' => 'نام کسب‌وکار'
            ],
            [
                'key' => 'businessId',
                'value' => 'شناسه کسب‌وکار'
            ],
            [
                'key' => 'date',
                'value' => 'تاریخ تحویل'
            ],
            [
                'key' => 'time',
                'value' => 'ساعت تحویل'
            ],
            [
                'key' => 'username',
                'value' => 'نام کاربری'
            ]
        ]
    ],
    'addClientForTemporaryBusiness' => [
        'name' => 'قالب ارسال اعلان به کسب‌وکار والد برای عملیات ایجاد کلاینت برای کسب‌وکار موقت',
        'ssoIdConfigurable' => true,
        'ssoIdRequired' => false,
        'type' => 'business',
        'defaultEmailTitle' => '',
        'defaultSmsMessage' => '',
        'defaultEmailMessage' => '',
        'variables' => [
            [
                'key' => 'businessName',
                'value' => 'نام کسب‌وکار'
            ],
            [
                'key' => 'businessId',
                'value' => 'شناسه کسب‌وکار'
            ],
            [
                'key' => 'date',
                'value' => 'تاریخ تحویل'
            ],
            [
                'key' => 'time',
                'value' => 'ساعت تحویل'
            ],
            [
                'key' => 'username',
                'value' => 'نام کاربری'
            ]
        ]
    ],
    'saleGroupReceptionAggregateForBusiness' => [
        'name' => 'قالب ارسال اعلان به کاربر نماینده کسب‌وکار برای عملیات صدور بلیت فروش گروهی',
        'ssoIdConfigurable' => true,
        'ssoIdRequired' => false,
        'type' => 'business',
        'defaultEmailTitle' => 'ارسال اعلان برای عملیات صدور بلیت فروش گروهی',
        'defaultSmsMessage' => 'برای کسب‌وکار #businessName با شناسه کسب‌وکار #businessId در تاریخ #date ساعت #time بلیت فروش گروهی صادرشد.',
        'defaultEmailMessage' => '<div style="direction: rtl"><p>برای کسب‌وکار #businessName با شناسه کسب‌وکار #businessId در تاریخ #date ساعت #time بلیت فروش گروهی صادر شد.</p></div>',
        'variables' => [
            [
                'key' => 'businessName',
                'value' => 'نام کسب‌وکار'
            ],
            [
                'key' => 'businessId',
                'value' => 'شناسه کسب‌وکار'
            ],
            [
                'key' => 'date',
                'value' => 'تاریخ صدور'
            ],
            [
                'key' => 'time',
                'value' => 'ساعت صدور'
            ],
        ]
    ],
    'saleGroupReceptionAggregateForUser' => [
        'name' => 'قالب ارسال اعلان به کاربر برای صدور بلیت فروش گروهی',
        'ssoIdConfigurable' => false,
        'ssoIdRequired' => false,
        'type' => 'user',
        'defaultEmailTitle' => '',
        'defaultSmsMessage' => '',
        'defaultEmailMessage' => '',
        'variables' => [
            [
                'key' => 'businessName',
                'value' => 'نام کسب‌وکار'
            ],
            [
                'key' => 'businessId',
                'value' => 'شناسه کسب‌وکار'
            ],
            [
                'key' => 'date',
                'value' => 'تاریخ صدور'
            ],
            [
                'key' => 'time',
                'value' => 'ساعت صدور'
            ],
        ]
    ],
    'saleGroupConfirmationRequestForBusiness' => [
        'name' => 'قالب ارسال اعلان به کاربر نماینده کسب‌وکار برای عملیات ایجاد درخواست فروش گروهی',
        'ssoIdConfigurable' => true,
        'ssoIdRequired' => false,
        'type' => 'business',
        'defaultEmailTitle' => 'ارسال اعلان برای عملیات ایجاد درخواست فروش گروهی',
        'defaultSmsMessage' => ' درخواست فروش گروهی با نام #groupSaleName و شماره درخواست #entityId در تاریخ #date ساعت #time صادر شد. ( تاریخ درخواست مراجعه: #groupSaleDate )',
        'defaultEmailMessage' => '<div style="direction: rtl"><p> درخواست فروش گروهی با نام #groupSaleName و شماره درخواست #entityId در تاریخ #date ساعت #time صادر شد. ( تاریخ درخواست مراجعه: #groupSaleDate )</p></div>',
        'variables' => [
            [
                'key' => 'businessName',
                'value' => 'نام کسب‌وکار'
            ],
            [
                'key' => 'businessId',
                'value' => 'شناسه کسب‌وکار'
            ],
            [
                'key' => 'date',
                'value' => 'تاریخ ارسال درخواست فروش گروهی'
            ],
            [
                'key' => 'time',
                'value' => 'ساعت ارسال درخواست فروش گروهی'
            ],
            [
                'key' => 'groupSaleName',
                'value' => 'نام فروش گروهی'
            ],
            [
                'key' => 'groupSaleDate',
                'value' => 'تاریخ مراجعه فروش گروهی'
            ],
            [
                'key' => 'agentName',
                'value' => 'نام نماینده'
            ],
            [
                'key' => 'agentMobile',
                'value' => 'موبایل نماینده'
            ],
            [
                'key' => 'panelDomain',
                'value' => 'دامنه پنل کسب‌وکار سازمان'
            ],
            [
                'key' => 'entityId',
                'value' => 'شناسه درخواست فروش گروهی'
            ]
        ]
    ],
    'saleGroupUpdateConfirmationRequestForBusiness' => [
        'name' => 'قالب ارسال اعلان به کاربر نماینده کسب‌وکار برای عملیات ویراش درخواست فروش گروهی',
        'ssoIdConfigurable' => true,
        'ssoIdRequired' => false,
        'type' => 'business',
        'defaultEmailTitle' => 'ارسال اعلان برای عملیات ویرایش درخواست فروش گروهی',
        'defaultSmsMessage' => 'درخواست ویرایش فروش گروهی با نام #groupSaleName و شماره درخواست #entityId در تاریخ #date ساعت #time صادر شد. ( تاریخ درخواست مراجعه: #groupSaleDate )',
        'defaultEmailMessage' => '<div style="direction: rtl"><p>درخواست ویرایش فروش گروهی با نام #groupSaleName و شماره درخواست #entityId در تاریخ #date ساعت #time صادر شد. ( تاریخ درخواست مراجعه: #groupSaleDate )</p></div>',
        'variables' => [
            [
                'key' => 'businessName',
                'value' => 'نام کسب‌وکار'
            ],
            [
                'key' => 'businessId',
                'value' => 'شناسه کسب‌وکار'
            ],
            [
                'key' => 'date',
                'value' => 'تاریخ ارسال درخواست فروش گروهی'
            ],
            [
                'key' => 'time',
                'value' => 'ساعت ارسال درخواست فروش گروهی'
            ],
            [
                'key' => 'groupSaleName',
                'value' => 'نام فروش گروهی'
            ],
            [
                'key' => 'groupSaleDate',
                'value' => 'تاریخ مراجعه فروش گروهی'
            ],
            [
                'key' => 'agentName',
                'value' => 'نام نماینده'
            ],
            [
                'key' => 'agentMobile',
                'value' => 'موبایل نماینده'
            ],
            [
                'key' => 'panelDomain',
                'value' => 'دامنه پنل کسب‌وکار سازمان'
            ],
            [
                'key' => 'entityId',
                'value' => 'شناسه درخواست فروش گروهی'
            ]
        ]
    ],
    'saleGroupConfirmationResponseForUser' => [
        'name' => 'قالب ارسال اعلان به کاربر برای عملیات تایید درخواست فروش گروهی',
        'ssoIdConfigurable' => false,
        'ssoIdRequired' => false,
        'type' => 'user',
        'defaultEmailTitle' => 'ارسال اعلان برای عملیات تایید درخواست فروش گروهی',
        'defaultSmsMessage' => 'کاربر گرامی, درخواست فروش گروهی به شماره #entityId با نام #groupSaleName برای کسب‌وکار #businessName جهت مراجعه در تاریخ #groupSaleDate تایید شد.',
        'defaultEmailMessage' => '<div style="direction: rtl"><p>کاربر گرامی, درخواست فروش گروهی به شماره #entityId با نام #groupSaleName  برای کسب‌وکار #businessName جهت مراجعه در تاریخ #groupSaleDate تایید شد.</p></div>',
        'variables' => [
            [
                'key' => 'businessName',
                'value' => 'نام کسب‌وکار'
            ],
            [
                'key' => 'businessId',
                'value' => 'شناسه کسب‌وکار'
            ],
            [
                'key' => 'date',
                'value' => 'تاریخ ارسال درخواست فروش گروهی'
            ],
            [
                'key' => 'time',
                'value' => 'ساعت ارسال درخواست فروش گروهی'
            ],
            [
                'key' => 'groupSaleName',
                'value' => 'نام فروش گروهی'
            ],
            [
                'key' => 'groupSaleDate',
                'value' => 'تاریخ مراجعه فروش گروهی'
            ],
            [
                'key' => 'agentName',
                'value' => 'نام نماینده'
            ],
            [
                'key' => 'agentMobile',
                'value' => 'موبایل نماینده'
            ],
            [
                'key' => 'websiteDomain',
                'value' => 'وب‌سایت'
            ],
            [
                'key' => 'entityId',
                'value' => 'شناسه درخواست فروش گروهی'
            ]
        ]
    ],
    'saleGroupRejectedResponseForUser' => [
        'name' => 'قالب ارسال اعلان به کاربر برای عملیات رد درخواست فروش گروهی',
        'ssoIdConfigurable' => false,
        'ssoIdRequired' => false,
        'type' => 'user',
        'defaultEmailTitle' => 'ارسال اعلان برای عملیات رد درخواست فروش گروهی',
        'defaultSmsMessage' => 'کاربر گرامی, درخواست فروش گروهی  به شماره #entityId با نام #groupSaleName  برای کسب‌وکار #businessName جهت مراجعه در تاریخ #groupSaleDate رد شد. برای مشاهده علت رد درخواست به سایت مراجعه نمایید. ',
        'defaultEmailMessage' => '<div style="direction: rtl"><p>کاربر گرامی, درخواست فروش گروهی  به شماره #entityId با نام #groupSaleName  برای کسب‌وکار #businessName جهت مراجعه در تاریخ #groupSaleDate رد شد. برای مشاهده علت رد درخواست به سایت مراجعه نمایید. </p></div>',
        'variables' => [
            [
                'key' => 'businessName',
                'value' => 'نام کسب‌وکار'
            ],
            [
                'key' => 'businessId',
                'value' => 'شناسه کسب‌وکار'
            ],
            [
                'key' => 'date',
                'value' => 'تاریخ ارسال درخواست فروش گروهی'
            ],
            [
                'key' => 'time',
                'value' => 'ساعت ارسال درخواست فروش گروهی'
            ],
            [
                'key' => 'groupSaleName',
                'value' => 'نام فروش گروهی'
            ],
            [
                'key' => 'groupSaleDate',
                'value' => 'تاریخ مراجعه فروش گروهی'
            ],
            [
                'key' => 'agentName',
                'value' => 'نام نماینده'
            ],
            [
                'key' => 'agentMobile',
                'value' => 'موبایل نماینده'
            ],
            [
                'key' => 'websiteDomain',
                'value' => 'دامنه وب‌سایت کسب‌وکار سازمان'
            ],
            [
                'key' => 'entityId',
                'value' => 'شناسه درخواست فروش گروهی'
            ]
        ],
    ],
    'invoiceCancelRequestBusiness' => [
        'name' => 'قالب ارسال اعلان به کاربر نماینده کسب‌وکار برای عملیات ثبت درخواست استرداد فاکتور',
        'ssoIdConfigurable' => true,
        'ssoIdRequired' => false,
        'type' => 'business',
        'defaultEmailTitle' => 'ثبت درخواست استرداد فاکتور',
        'defaultSmsMessage' => 'درخواست استرداد فاکتور با شماره قبض #billNumber و به شماره پیگیری #uniqueId در تاریخ #date #time ثبت شد.',
        'defaultEmailMessage' => '<div style="direction: rtl"><p>درخواست استرداد فاکتور با شماره قبض #billNumber و به شماره پیگیری #uniqueId در تاریخ #date #time ثبت شد.</p></div>',
        'variables' => [
            [
                'key' => 'billNumber',
                'value' => 'شماره قبض'
            ],
            [
                'key' => 'uniqueId',
                'value' => 'شماره پیگیری'
            ],
            [
                'key' => 'date',
                'value' => 'تاریخ ارسال درخواست استرداد فاکتور'
            ],
            [
                'key' => 'time',
                'value' => 'ساعت ارسال درخواست استرداد فاکتور'
            ],
            [
                'key' => 'businessName',
                'value' => 'نام کسب‌وکار'
            ],
            [
                'key' => 'businessId',
                'value' => 'شناسه کسب‌وکار'
            ]

        ],
    ],
    'cancelInvoiceCancelRequestBusiness' => [
        'name' => 'قالب ارسال اعلان به کاربر نماینده کسب‌وکار برای عملیات لغو درخواست استرداد فاکتور',
        'ssoIdConfigurable' => true,
        'ssoIdRequired' => false,
        'type' => 'business',
        'defaultEmailTitle' => 'لغو درخواست استرداد فاکتور',
        'defaultSmsMessage' => 'درخواست لغو استرداد فاکتور با شماره پیگیری #uniqueId در تاریخ #date #time ثبت شد.',
        'defaultEmailMessage' => '<div style="direction: rtl"><p>درخواست لغو استرداد فاکتور با شماره پیگیری uniqueId# در تاریخ #date #time ثبت شد.</p></div>',
        'variables' => [
            [
                'key' => 'billNumber',
                'value' => 'شماره قبض'
            ],
            [
                'key' => 'uniqueId',
                'value' => 'شماره پیگیری'
            ],
            [
                'key' => 'date',
                'value' => 'تاریخ ارسال درخواست لغو استرداد فاکتور'
            ],
            [
                'key' => 'time',
                'value' => 'ساعت ارسال درخواست لغو استرداد فاکتور'
            ],
            [
                'key' => 'businessName',
                'value' => 'نام کسب‌وکار'
            ],
            [
                'key' => 'businessId',
                'value' => 'شناسه کسب‌وکار'
            ]

        ],
    ],
    'test' => [
        'name' => 'قالب ارسال تست',
        'ssoIdConfigurable' => true,
        'ssoIdRequired' => true,
        'type' => 'business',
        'defaultEmailTitle' => 'ارسال اعلان تستی',
        'defaultSmsMessage' => 'پیام ارسال اعلان تستی ',
        'defaultEmailMessage' => 'پیام ارسال اعلان تستی',
        'variables' => [
            [
                'key' => 'businessName',
                'value' => 'نام کسب‌وکار'
            ],
            [
                'key' => 'businessId',
                'value' => 'شناسه کسب‌وکار'
            ],
            [
                'key' => 'date',
                'value' => 'تاریخ ارسال درخواست فروش گروهی'
            ],
            [
                'key' => 'time',
                'value' => 'ساعت ارسال درخواست فروش گروهی'
            ],
            [
                'key' => 'groupSaleName',
                'value' => 'نام فروش گروهی'
            ],
            [
                'key' => 'groupSaleDate',
                'value' => 'تاریخ مراجعه فروش گروهی'
            ],
            [
                'key' => 'agentName',
                'value' => 'نام نماینده'
            ],
            [
                'key' => 'agentMobile',
                'value' => 'موبایل نماینده'
            ],
            [
                'key' => 'websiteDomain',
                'value' => 'دامنه وب‌سایت کسب‌وکار سازمان'
            ],
            [
                'key' => 'entityId',
                'value' => 'شناسه درخواست فروش گروهی'
            ]
        ],
    ],
    'addBranchForBusiness' => [
        'name' => 'قالب ارسال اعلان به کسب‌وکار والد برای عملیات ایجاد شعبه',
        'ssoIdConfigurable' => true,
        'ssoIdRequired' => false,
        'type' => 'business',
        'defaultEmailTitle' => '',
        'defaultSmsMessage' => '',
        'defaultEmailMessage' => '',
        'variables' => [
            [
                'key' => 'businessName',
                'value' => 'نام کسب‌وکار'
            ],
            [
                'key' => 'businessId',
                'value' => 'شناسه کسب‌وکار'
            ],
            [
                'key' => 'date',
                'value' => 'تاریخ تحویل'
            ],
            [
                'key' => 'time',
                'value' => 'ساعت تحویل'
            ],
            [
                'key' => 'username',
                'value' => 'نام کاربری'
            ]
        ]
    ],
    'addBranchForUser' => [
        'name' => 'قالب ارسال اعلان به کاربرنماینده کسب‌وکار برای عملیات ایجاد شعبه',
        'ssoIdConfigurable' => false,
        'ssoIdRequired' => false,
        'type' => 'user',
        'defaultEmailTitle' => '',
        'defaultSmsMessage' => '',
        'defaultEmailMessage' => '',
        'variables' => [
            [
                'key' => 'businessName',
                'value' => 'نام کسب‌وکار'
            ],
            [
                'key' => 'businessId',
                'value' => 'شناسه کسب‌وکار'
            ],
            [
                'key' => 'date',
                'value' => 'تاریخ تحویل'
            ],
            [
                'key' => 'time',
                'value' => 'ساعت تحویل'
            ],
            [
                'key' => 'username',
                'value' => 'نام کاربری'
            ]
        ]
    ],
    'sendSmsToCustomerForIssueTicket' => [
        'name' => 'قالب ارسال پیامک صدور بلیت به مشتری',
        'ssoIdConfigurable' => false,
        'ssoIdRequired' => false,
        'type' => 'user',
        'defaultEmailTitle' => '',
        'defaultSmsMessage' => '',
        'defaultEmailMessage' => '',
        'variables' => [
            [
                'key' => 'cancelVerificationCode',
                'value' => 'کد استرداد'
            ],
            [
                'key' => 'businessName',
                'value' => 'نام کسب‌وکار'
            ],
            [
                'key' => 'businessId',
                'value' => 'شناسه کسب‌وکار'
            ],
            [
                'key' => 'barcode',
                'value' => 'بارکد بلیت'
            ],
            [
                'key' => 'issueDate',
                'value' => 'تاریخ صدور بلیت'
            ],
            [
                'key' => 'price',
                'value' => 'مبلغ کل بلیت'
            ],
            [
                'key' => 'payablePrice',
                'value' => 'مبلغ پرداخت شده بلیت'
            ],
            [
                'key' => 'customerFullName',
                'value' => 'اسم و فامیل مشتری'
            ],
            [
                'key' => 'buyerFullName',
                'value' => 'اسم و فامیل خریدار'
            ],
            [
                'key' => 'customerMobile',
                'value' => 'شماره موبایل مشتری'
            ],
            [
                'key' => 'buyerMobile',
                'value' => 'شماره موبایل خریدار'
            ],
            [
                'key' => 'buyerCellphoneNumber',
                'value' => 'شماره موبایل پادی خریدار'
            ],
            [
                'key' => 'serviceName',
                'value' => 'نام خدمت'
            ],
            [
                'key' => 'SansStartDate',
                'value' => 'تاریخ شروع سانس (شمسی)'
            ],
            [
                'key' => 'SansEndDate',
                'value' => 'تاریخ پایان سانس (شمسی)'
            ],
            [
                'key' => 'SansStartTime',
                'value' => 'ساعت شروع سانس'
            ],
            [
                'key' => 'SansEndTime',
                'value' => 'ساعت پایان سانس'
            ],
            [
                'key' => 'serviceDuration',
                'value' => 'مدت زمان ارائه خدمت'
            ],[
                'key' => 'invoiceId',
                'value' => 'شماره فاکتور'
            ],
            [
                'key' => 'billNumber',
                'value' => 'شماره قبض'
            ],
            [
                'key' => 'providerName',
                'value' => 'نام خدمت دهنده'
            ],
            [
                'key' => 'providerCustomName',
                'value' => 'نام سفارشی خدمت دهنده'
            ],
            [
                'key' => 'providerAddress',
                'value' => 'آدرس خدمت دهنده'
            ],
            [
                'key' => 'providerCustomAddress',
                'value' => 'آدرس سفارشی خدمت دهنده'
            ],
            [
                'key' => 'providerPhoneNumber',
                'value' => 'تلفن خدمت دهنده'
            ],
            [
                'key' => 'providerCustomPhoneNumber',
                'value' => 'تلفن سفارشی خدمت دهنده'
            ],
            [
                'key' => 'serviceAddress',
                'value' => 'آدرس ارائه خدمت'
            ],
            [
                'key' => 'sellerName',
                'value' => 'نام فروشنده'
            ],
            [
                'key' => 'sellerPhoneNumber',
                'value' => 'تلفن پشتیبانی فروشنده'
            ],
        ],
    ],
    'sendSmsToBuyerForIssueTicket' => [
        'name' => 'قالب ارسال پیامک صدور بلیت به خریدار',
        'ssoIdConfigurable' => false,
        'ssoIdRequired' => false,
        'type' => 'user',
        'defaultEmailTitle' => '',
        'defaultSmsMessage' => '',
        'defaultEmailMessage' => '',
        'variables' => [
            [
                'key' => 'cancelVerificationCode',
                'value' => 'کد استرداد'
            ],
            [
                'key' => 'businessName',
                'value' => 'نام کسب‌وکار'
            ],
            [
                'key' => 'businessId',
                'value' => 'شناسه کسب‌وکار'
            ],
            [
                'key' => 'barcode',
                'value' => 'بارکد بلیت'
            ],
            [
                'key' => 'issueDate',
                'value' => 'تاریخ صدور بلیت'
            ],
            [
                'key' => 'price',
                'value' => 'مبلغ کل بلیت'
            ],
            [
                'key' => 'payablePrice',
                'value' => 'مبلغ پرداخت شده بلیت'
            ],
            [
                'key' => 'customerFullName',
                'value' => 'اسم و فامیل مشتری'
            ],
            [
                'key' => 'buyerFullName',
                'value' => 'اسم و فامیل خریدار'
            ],
            [
                'key' => 'customerMobile',
                'value' => 'شماره موبایل مشتری'
            ],
            [
                'key' => 'buyerMobile',
                'value' => 'شماره موبایل خریدار'
            ],
            [
                'key' => 'buyerCellphoneNumber',
                'value' => 'شماره موبایل پادی خریدار'
            ],
            [
                'key' => 'serviceName',
                'value' => 'نام خدمت'
            ],
            [
                'key' => 'SansStartDate',
                'value' => 'تاریخ شروع سانس (شمسی)'
            ],
            [
                'key' => 'SansEndDate',
                'value' => 'تاریخ پایان سانس (شمسی)'
            ],
            [
                'key' => 'SansStartTime',
                'value' => 'ساعت شروع سانس'
            ],
            [
                'key' => 'SansEndTime',
                'value' => 'ساعت پایان سانس'
            ],
            [
                'key' => 'serviceDuration',
                'value' => 'مدت زمان ارائه خدمت'
            ],[
                'key' => 'invoiceId',
                'value' => 'شماره فاکتور'
            ],
            [
                'key' => 'billNumber',
                'value' => 'شماره قبض'
            ],
            [
                'key' => 'providerName',
                'value' => 'نام خدمت دهنده'
            ],
            [
                'key' => 'providerCustomName',
                'value' => 'نام سفارشی خدمت دهنده'
            ],
            [
                'key' => 'providerAddress',
                'value' => 'آدرس خدمت دهنده'
            ],
            [
                'key' => 'providerCustomAddress',
                'value' => 'آدرس سفارشی خدمت دهنده'
            ],
            [
                'key' => 'providerPhoneNumber',
                'value' => 'تلفن خدمت دهنده'
            ],
            [
                'key' => 'providerCustomPhoneNumber',
                'value' => 'تلفن سفارشی خدمت دهنده'
            ],
            [
                'key' => 'serviceAddress',
                'value' => 'آدرس ارائه خدمت'
            ],
            [
                'key' => 'sellerName',
                'value' => 'نام فروشنده'
            ],
            [
                'key' => 'sellerPhoneNumber',
                'value' => 'تلفن پشتیبانی فروشنده'
            ],
        ],
    ],
    'sendSmsToBuyerForUseTicket' => [
        'name' => 'قالب ارسال پیامک به خریدار در زمان استفاده از بلیت',
        'ssoIdConfigurable' => false,
        'ssoIdRequired' => false,
        'type' => 'user',
        'defaultEmailTitle' => '',
        'defaultSmsMessage' => '',
        'defaultEmailMessage' => '',
        'variables' => [
            [
                'key' => 'businessName',
                'value' => 'نام کسب‌وکار'
            ],
            [
                'key' => 'businessId',
                'value' => 'شناسه کسب‌وکار'
            ],
            [
                'key' => 'barcode',
                'value' => 'بارکد بلیت'
            ],
            [
                'key' => 'issueDate',
                'value' => 'تاریخ صدور بلیت'
            ],
            [
                'key' => 'price',
                'value' => 'مبلغ کل بلیت'
            ],
            [
                'key' => 'payablePrice',
                'value' => 'مبلغ پرداخت شده بلیت'
            ],
            [
                'key' => 'customerFullName',
                'value' => 'اسم و فامیل مشتری'
            ],
            [
                'key' => 'buyerFullName',
                'value' => 'اسم و فامیل خریدار'
            ],
            [
                'key' => 'customerMobile',
                'value' => 'شماره موبایل مشتری'
            ],
            [
                'key' => 'buyerMobile',
                'value' => 'شماره موبایل خریدار'
            ],
            [
                'key' => 'buyerCellphoneNumber',
                'value' => 'شماره موبایل پادی خریدار'
            ],
            [
                'key' => 'serviceName',
                'value' => 'نام خدمت'
            ],
            [
                'key' => 'SansStartDate',
                'value' => 'تاریخ شروع سانس (شمسی)'
            ],
            [
                'key' => 'SansEndDate',
                'value' => 'تاریخ پایان سانس (شمسی)'
            ],
            [
                'key' => 'SansStartTime',
                'value' => 'ساعت شروع سانس'
            ],
            [
                'key' => 'SansEndTime',
                'value' => 'ساعت پایان سانس'
            ],
            [
                'key' => 'serviceDuration',
                'value' => 'مدت زمان ارائه خدمت'
            ],[
                'key' => 'invoiceId',
                'value' => 'شماره فاکتور'
            ],
            [
                'key' => 'billNumber',
                'value' => 'شماره قبض'
            ],
            [
                'key' => 'providerName',
                'value' => 'نام خدمت دهنده'
            ],
            [
                'key' => 'providerCustomName',
                'value' => 'نام سفارشی خدمت دهنده'
            ],
            [
                'key' => 'providerAddress',
                'value' => 'آدرس خدمت دهنده'
            ],
            [
                'key' => 'providerCustomAddress',
                'value' => 'آدرس سفارشی خدمت دهنده'
            ],
            [
                'key' => 'providerPhoneNumber',
                'value' => 'تلفن خدمت دهنده'
            ],
            [
                'key' => 'providerCustomPhoneNumber',
                'value' => 'تلفن سفارشی خدمت دهنده'
            ],
            [
                'key' => 'serviceAddress',
                'value' => 'آدرس ارائه خدمت'
            ],
            [
                'key' => 'sellerName',
                'value' => 'نام فروشنده'
            ],
            [
                'key' => 'sellerPhoneNumber',
                'value' => 'تلفن پشتیبانی فروشنده'
            ],
        ],
    ],
    'sendSmsToCustomerForUseTicket' => [
        'name' => 'قالب ارسال پیامک به مشتری در زمان استفاده از بلیت',
        'ssoIdConfigurable' => false,
        'ssoIdRequired' => false,
        'type' => 'user',
        'defaultEmailTitle' => '',
        'defaultSmsMessage' => '',
        'defaultEmailMessage' => '',
        'variables' => [
            [
                'key' => 'businessName',
                'value' => 'نام کسب‌وکار'
            ],
            [
                'key' => 'businessId',
                'value' => 'شناسه کسب‌وکار'
            ],
            [
                'key' => 'barcode',
                'value' => 'بارکد بلیت'
            ],
            [
                'key' => 'issueDate',
                'value' => 'تاریخ صدور بلیت'
            ],
            [
                'key' => 'price',
                'value' => 'مبلغ کل بلیت'
            ],
            [
                'key' => 'payablePrice',
                'value' => 'مبلغ پرداخت شده بلیت'
            ],
            [
                'key' => 'customerFullName',
                'value' => 'اسم و فامیل مشتری'
            ],
            [
                'key' => 'buyerFullName',
                'value' => 'اسم و فامیل خریدار'
            ],
            [
                'key' => 'customerMobile',
                'value' => 'شماره موبایل مشتری'
            ],
            [
                'key' => 'buyerMobile',
                'value' => 'شماره موبایل خریدار'
            ],
            [
                'key' => 'buyerCellphoneNumber',
                'value' => 'شماره موبایل پادی خریدار'
            ],
            [
                'key' => 'serviceName',
                'value' => 'نام خدمت'
            ],
            [
                'key' => 'SansStartDate',
                'value' => 'تاریخ شروع سانس (شمسی)'
            ],
            [
                'key' => 'SansEndDate',
                'value' => 'تاریخ پایان سانس (شمسی)'
            ],
            [
                'key' => 'SansStartTime',
                'value' => 'ساعت شروع سانس'
            ],
            [
                'key' => 'SansEndTime',
                'value' => 'ساعت پایان سانس'
            ],
            [
                'key' => 'serviceDuration',
                'value' => 'مدت زمان ارائه خدمت'
            ],[
                'key' => 'invoiceId',
                'value' => 'شماره فاکتور'
            ],
            [
                'key' => 'billNumber',
                'value' => 'شماره قبض'
            ],
            [
                'key' => 'providerName',
                'value' => 'نام خدمت دهنده'
            ],
            [
                'key' => 'providerCustomName',
                'value' => 'نام سفارشی خدمت دهنده'
            ],
            [
                'key' => 'providerAddress',
                'value' => 'آدرس خدمت دهنده'
            ],
            [
                'key' => 'providerCustomAddress',
                'value' => 'آدرس سفارشی خدمت دهنده'
            ],
            [
                'key' => 'providerPhoneNumber',
                'value' => 'تلفن خدمت دهنده'
            ],
            [
                'key' => 'providerCustomPhoneNumber',
                'value' => 'تلفن سفارشی خدمت دهنده'
            ],
            [
                'key' => 'serviceAddress',
                'value' => 'آدرس ارائه خدمت'
            ],
            [
                'key' => 'sellerName',
                'value' => 'نام فروشنده'
            ],
            [
                'key' => 'sellerPhoneNumber',
                'value' => 'تلفن پشتیبانی فروشنده'
            ],
        ],
    ],


];
