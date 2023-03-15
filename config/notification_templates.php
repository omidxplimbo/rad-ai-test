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
];
