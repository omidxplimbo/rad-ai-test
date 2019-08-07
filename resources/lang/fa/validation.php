<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Validation Language Lines
    |--------------------------------------------------------------------------
    |
    | The following language lines contain the default error messages used by
    | the validator class. Some of these rules have multiple versions such
    | as the size rules. Feel free to tweak each of these messages here.
    |
    */

    'accepted'             => ':attribute باید پذیرفته شده باشد.',
    'active_url'           => 'آدرس :attribute معتبر نیست.',
    'after'                => ':attribute باید تاریخی بعد از :date باشد.',
    'after_or_equal'       => ':attribute باید تاریخی بعد از :date، یا مطابق با آن باشد.',
    'alpha'                => ':attribute باید فقط حروف الفبا باشد.',
    'alpha_dash'           => ':attribute باید فقط حروف الفبا، اعداد، خط تیره و زیرخط باشد.',
    'alpha_num'            => ':attribute باید فقط حروف الفبا و اعداد باشد.',
    'array'                => ':attribute باید آرایه باشد.',
    'before'               => ':attribute باید تاریخی قبل از :date باشد.',
    'before_or_equal'      => ':attribute باید تاریخی قبل از :date، یا مطابق با آن باشد.',
    'between'              => [
        'numeric' => ':attribute باید بین :min و :max باشد.',
        'file'    => ':attribute باید بین :min و :max کیلوبایت باشد.',
        'string'  => ':attribute باید بین :min و :max کاراکتر باشد.',
        'array'   => ':attribute باید بین :min و :max آیتم باشد.',
    ],
    'boolean'              => 'فیلد :attribute فقط می‌تواند true و یا false باشد.',
    'confirmed'            => ':attribute با فیلد تکرار مطابقت ندارد.',
    'date'                 => ':attribute یک تاریخ معتبر نیست.',
    'date_format'          => ':attribute با الگوی :format مطابقت ندارد.',
    'different'            => ':attribute و :other باید از یکدیگر متفاوت باشند.',
    'digits'               => ':attribute باید :digits رقم باشد.',
    'digits_between'       => ':attribute باید بین :min و :max رقم باشد.',
    'dimensions'           => 'ابعاد تصویر :attribute قابل قبول نیست.',
    'distinct'             => 'فیلد :attribute مقدار تکراری دارد.',
    'email'                => ':attribute باید یک ایمیل معتبر باشد.',
    'exists'               => ':attribute انتخاب شده، معتبر نیست.',
    'file'                 => ':attribute باید یک فایل معتبر باشد.',
    'filled'               => 'فیلد :attribute باید مقدار داشته باشد.',
    'gt'                   => [
        'numeric' => ':attribute باید بزرگتر از :value باشد.',
        'file'    => ':attribute باید بزرگتر از :value کیلوبایت باشد.',
        'string'  => ':attribute باید بیشتر از :value کاراکتر داشته باشد.',
        'array'   => ':attribute باید بیشتر از :value آیتم داشته باشد.',
    ],
    'gte'                  => [
        'numeric' => ':attribute باید بزرگتر یا مساوی :value باشد.',
        'file'    => ':attribute باید بزرگتر یا مساوی :value کیلوبایت باشد.',
        'string'  => ':attribute باید بیشتر یا مساوی :value کاراکتر داشته باشد.',
        'array'   => ':attribute باید بیشتر یا مساوی :value آیتم داشته باشد.',
    ],
    'image'                => ':attribute باید یک تصویر معتبر باشد.',
    'in'                   => ':attribute انتخاب شده، معتبر نیست.',
    'in_array'             => 'فیلد :attribute در لیست :other وجود ندارد.',
    'integer'              => ':attribute باید عدد صحیح باشد.',
    'ip'                   => ':attribute باید آدرس IP معتبر باشد.',
    'ipv4'                 => ':attribute باید یک آدرس معتبر از نوع IPv4 باشد.',
    'ipv6'                 => ':attribute باید یک آدرس معتبر از نوع IPv6 باشد.',
    'json'                 => 'فیلد :attribute باید یک رشته از نوع JSON باشد.',
    'lt'                   => [
        'numeric' => ':attribute باید کوچکتر از :value باشد.',
        'file'    => ':attribute باید کوچکتر از :value کیلوبایت باشد.',
        'string'  => ':attribute باید کمتر از :value کاراکتر داشته باشد.',
        'array'   => ':attribute باید کمتر از :value آیتم داشته باشد.',
    ],
    'lte'                  => [
        'numeric' => ':attribute باید کوچکتر یا مساوی :value باشد.',
        'file'    => ':attribute باید کوچکتر یا مساوی :value کیلوبایت باشد.',
        'string'  => ':attribute باید کمتر یا مساوی :value کاراکتر داشته باشد.',
        'array'   => ':attribute باید کمتر یا مساوی :value آیتم داشته باشد.',
    ],
    'max'                  => [
        'numeric' => ':attribute نباید بزرگتر از :max باشد.',
        'file'    => ':attribute نباید بزرگتر از :max کیلوبایت باشد.',
        'string'  => ':attribute نباید بیشتر از :max کاراکتر داشته باشد.',
        'array'   => ':attribute نباید بیشتر از :max آیتم داشته باشد.',
    ],
    'mimes'                => 'فرمت‌های معتبر فایل عبارتند از: :values.',
    'mimetypes'            => 'فرمت‌های معتبر فایل عبارتند از: :values.',
    'min'                  => [
        'numeric' => ':attribute نباید کوچکتر از :min باشد.',
        'file'    => ':attribute نباید کوچکتر از :min کیلوبایت باشد.',
        'string'  => ':attribute نباید کمتر از :min کاراکتر داشته باشد.',
        'array'   => ':attribute نباید کمتر از :min آیتم داشته باشد.',
    ],
    'not_in'               => ':attribute انتخاب شده، معتبر نیست.',
    'not_regex'            => 'فرمت :attribute معتبر نیست.',
    'numeric'              => ':attribute باید عدد یا رشته‌ای از اعداد باشد.',
    'present'              => 'فیلد :attribute باید در پارامترهای ارسالی وجود داشته باشد.',
    'regex'                => 'فرمت :attribute معتبر نیست.',
    'required'             => 'فیلد :attribute الزامی است.',
    'required_if'          => 'هنگامی که :other برابر با :value است، فیلد :attribute الزامی است.',
    'required_unless'      => 'فیلد :attribute الزامی است، مگر آنکه :other در :values موجود باشد.',
    'required_with'        => 'در صورت وجود فیلد :values، فیلد :attribute نیز الزامی است.',
    'required_with_all'    => 'در صورت وجود فیلدهای :values، فیلد :attribute نیز الزامی است.',
    'required_without'     => 'در صورت عدم وجود فیلد :values، فیلد :attribute الزامی است.',
    'required_without_all' => 'در صورت عدم وجود هر یک از فیلدهای :values، فیلد :attribute الزامی است.',
    'same'                 => ':attribute و :other باید همانند هم باشند.',
    'size'                 => [
        'numeric' => ':attribute باید برابر با :size باشد.',
        'file'    => ':attribute باید برابر با :size کیلوبایت باشد.',
        'string'  => ':attribute باید برابر با :size کاراکتر باشد.',
        'array'   => ':attribute باید شامل :size آیتم باشد.',
    ],
    'string'               => 'فیلد :attribute باید رشته باشد.',
    'timezone'             => 'فیلد :attribute باید یک منطقه زمانی معتبر باشد.',
    'unique'               => ':attribute قبلا انتخاب شده است.',
    'uploaded'             => 'بارگذاری فایل :attribute موفقیت آمیز نبود.',
    'url'                  => ':attribute معتبر نمی‌باشد.',

    /*
    |--------------------------------------------------------------------------
    | Custom Validation Language Lines
    |--------------------------------------------------------------------------
    |
    | Here you may specify custom validation messages for attributes using the
    | convention "attribute.rule" to name the lines. This makes it quick to
    | specify a specific custom language line for a given attribute rule.
    |
    */

    'custom' => [
        'attribute-name' => [
            'rule-name' => 'custom-message',
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Custom Validation Attributes
    |--------------------------------------------------------------------------
    |
    | The following language lines are used to swap attribute place-holders
    | with something more reader friendly such as E-Mail Address instead
    | of "email". This simply helps us make messages a little cleaner.
    |
    */

    'attributes' => [
        'name' => 'نام' ,
        'description' => 'توضیحات',
        'tagTrees' => 'تگ' ,
        'link' => 'آدرس',
        'username' => 'نام کاربری',
        'email'  => 'ایمیل',
        'firstName' => 'نام',
        'lastName' => 'نام خانوادگی',
        'password'  => 'گذرواژه',
        'questionId'  => 'شناسه سوال',
        'answer'  => 'متن پاسخ',
        'correct'  => 'پاسخ درست',
        'order' => 'ترتیب',
        'availableCount' => 'موجودی',
        'discount' => 'درصد تخفیف',
        'price' => 'قیمت',
        'businessName' => 'نام کسب و کار',
        'cellphone' => 'تلفن',
        'economicCode' => 'کد اقتصادی',
        'guildCode' => 'صنف',
        'address' => 'آدرس',
//      'state' => 'استان',
        'state' => 'وضعیت',
        'city' => 'شهر',
        'status' => 'وضعیت',
        'comment' => 'متن نظر',
        'postId' => 'شناسه پست',
        'businessId' => 'شناسه کسب و کار',
        'commentId' => 'شناسه نظر',
        'startDate' => 'تاریخ شروع',
        'endDate' => 'تاریخ پایان',
        'dealerBizId' => 'شناسه کسب و کار فروشنده',
        'productId' => 'شناسه محصول',
        'entityId' => 'شناسه',
        'year' => 'سال',
        'month' => 'ماه',
        'subtitle' => 'عنوان فرعی',
        'director' => 'کارگردان',
        'producer' => 'نولید کننده',
        'preview' => 'تصویر',
        'competitionId' => 'شناسه مسابقه',
        'question' => 'سوال',
        'multiple' => 'چند گزینه ای',
        'postalCode' => 'کد پستی',
        'sheba' => 'شبا',
        'phone' => 'تلفن',
        'roles' => 'نقش ها',
        'serviceId' => 'شناسه سرویس',
        'business' => 'سازمان',
        'merchant' => 'خدمت دهنده',
        'businessLevel' => 'سطح',
        'businessLevelValue' => 'مقدار درصد',
        'condition' => 'وضعیت',
        'sections' => 'جایگاه ها',
        'sans' => 'سانس ها',
        'mobile' => 'شماره همراه',
        'text' => 'متن',
        'terminalId' => 'شناسه ترمینال',
        'barCodes' => 'بارکد',
        'invoices' => 'فاکتورها',
        'verifyNeeded' => 'تعیین وضعیت مراحل پرداخت',
        'date' => 'تاریخ',
        'ids' => 'شناسه ها',
        'invoiceId' => 'شناسه فاکتور' ,
        'type' => 'نوع',
        'header' => 'شعار',
        'footer' => 'پانوشت',
        'id'  => 'شناسه',
        'prices' => 'قیمت' ,
        'prices.*' => 'قیمت' ,
        'expireDate' => 'تاریخ انقضا',
        'count' => 'تعداد',
        'discountPercentage' => 'تخفیف قیمت',
        'dislike' => 'دوست نداشتن',
        'paymentType' => 'نوع پرداخت',
        'toUserIds' => 'شناسه کاربر' ,
        'subject' => 'عنوان ایمیل' ,
        'htmlContent' => 'محتوای ایمیل' ,
        'merchantId' => 'شناسه خدمت دهنده',
        'sellers' => 'فروشنده ها',
        'services' => 'سرویس ها',
        'gateways'=>'دروازه',
        'gateways.*'=>'دروازه',
        'license'=>'پلاک',
        'payment_id'=>'شناسه پرداخت',
        'vehicle_class'=>'کلاس خودرو',
        'serial'=>'سریال',
        'businessType'=>'نوع فروشنده',
        'latitude'=>'عرض جغرافیایی',
        'longitude'=>'طول جغرافیایی',
        'tsp_serial'=>'سریال tsp',
        'gateway_serial'=>'سریال دروازه',
        'sso_id'=>'شناسه sso',
        'cellphoneNumber'=>'شماره همراه',
        'camera_serial'=>'سریال دوربین',
        'delegation'=>'اعتبار',
        'tag_serial'=>'سریال تگ',
        'accuracy_back_license'=>'دقت دوربین عقب',
        'accuracy_front_license'=>'دقت دوربین جلو',
        'accuracy_vehicle_class'=>'دقت کلاس خودرو',
        'registrationNumber'=>'شناسه ملی کسب و کار',
        'nationalCode'=>'شماره ثبت کسب و کار' ,
        'message' => 'پیام' ,
        'event_id' => 'شناسه تردد',
        'captchaHash' => 'شناسه امنیتی',
        'captchaValue' => 'کد امنیتی',
        'update' => 'ویرایش شده',
        'package_name' => 'نام بسته',
        'license_letter' => 'حرف پلاک',
        'license_number' => 'عدد پلاک (ایران)',
        'voucher_hash' => 'کد تخفیف',
        'sepandar_share' => 'سهم سپندار',
        'gateway_share' => 'سهم ازاد راه',
        'traverse_count' => 'تعداد راه',
        'traverse_from_state' => 'وضعیت تاریخ تردد از',
        'traverse_to_state'=> 'وضعیت تاریخ تردد تا',
        'traverse_from_date'=> 'تاریخ تردد از',
        'traverse_to_date'=> 'تاریخ تردد تا',
        'package_from_date' => 'تاریخ بسته از',
        'package_to_date' => 'تاریخ بسته تا',
        'gateway_share' => 'سهم ازاد راه',
        'issuers' => 'صادر کننده ها',
        'unlimit' => 'بدون محدودیت',
        'businesses.*.percent' => 'درصد سهم',
        'businesses.*.sso_id' => 'شناسه sso',
        'freewaySerial' => 'سریال آزاد راه',
        'segment_serial' => 'سریال قطعه'
    ]

];
