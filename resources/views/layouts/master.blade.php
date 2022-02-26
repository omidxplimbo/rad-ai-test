<html>

<head>
    <title>سیستم راه‌‌اندازی کسب و کار CMS - @yield('title')</title>
    <link rel="stylesheet" type="text/css" href="{{ asset('css/bootstrap.min.css') }}" />
    <link rel="stylesheet" type="text/css" href="{{ asset('css/style.css') }}" />
    @csrf
</head>

<body>
    <div class="container">
        <div class="row">
            <div class="col-3">
                <ul class="list-group mg-t-40">
                    <li class="list-group-item"><a href="{{ route('deployment_starter') }}">خانه</a></li>
                    <li class="list-group-item"><a href="{{ route('deployment_business_index') }}">کسب و کار‌ها</a></li>
                    <li class="list-group-item"><a href="{{ route('deployment_process_index') }}"> پردازش‌‌ها </a></li>
                </ul>
            </div>
            <div class="col-9">
                <h1 class="center pd-t-40 mg-b-40 d-block font-medium">سیستم راه‌‌اندازی کسب‌و‌کار CMS</h1>
                @yield('content')
            </div>
        </div>
    </div>
</body>

</html>
