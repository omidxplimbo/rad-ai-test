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
        'defaultEmailMessage' => 'درخواست تایید کسب‌وکار #businessName با شناسه #businessId در تاریخ #date ساعت #time توسط کاربر ارسال شد. می‌توانید وضعیت درخواست تایید کسب‌وکار را از طریق لینک زیر بررسی نمایید.
لینک پنل مدیریت: https://#parentBusinessPanelDomain/cms/business/temporary-business ',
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
        'defaultEmailMessage' => 'کاربر گرامی، درخواست تایید کسب‌وکار #businessName با شناسه #businessId در تاریخ #date ساعت #time ارسال شد. درخواست شما تا یک روز کاری آینده بررسی شده و نتیجه از طریق پیامک به شما اطلاع‌رسانی می‌گردد.',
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
        'defaultEmailMessage' => 'کاربر گرامی، درخواست تایید کسب‌وکار #businessName با شناسه #businessId در تاریخ #date ساعت #time رد شد.
علت رد درخواست:
# confirmerDescription
برای مشاهده جزییات درخواست و ارسال درخواست جدید به سایت مراجعه فرمایید.',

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
                'key' => ' confirmerDescription',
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
                'key' => ' confirmerDescription',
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
        'defaultEmailMessage' => 'کاربر گرامی، کسب‌وکار #businessName با شناسه #businessId در تاریخ #date ساعت #time تایید شد.',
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
];
