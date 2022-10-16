<html>

<head>
    <title>سیستم راه‌‌اندازی کسب و کار صندلی - @yield('title')</title>
    <link rel="stylesheet" type="text/css" href="{{ asset('css/bootstrap.min.css') }}" />
    <link rel="stylesheet" type="text/css" href="{{ asset('css/style.css') }}" />
    <link rel="stylesheet" type="text/css" href="{{ asset('js/multi-select/css/multi-select.css') }}" />

    @csrf
</head>

<body>
    <div class="wrapper d-flex align-items-stretch">
        <nav id="sidebar">
            <div class="sidebar-logo">
                <img width="100" src="{{ asset('images/logo-2.png') }}" />
            </div>
            <div class="pr-4 pl-4">
                <ul class="list-unstyled components">
                    <li>
                        <a href="{{ route('starter') }}">خانه</a>
                    </li>
                    <li>
                        <a href="{{ route('collection_deploy_index') }}">دسته‌بندی</a>
                    </li>
                    <li>
                        <a href="{{ route('process_index') }}"> پردازش‌‌ها </a>
                    </li>
                    <li>
                        <a href="{{ route('business_deploy_index') }}">کسب و کار‌ها</a>
                    </li>
                    <li>
                        <a href="{{ route('variables_index') }}"> المان‌ها </a>
                    </li>
                </ul>
                <div class="footer">
                    <a href={{ route('process_running') }} class="btn btn-sm btn-fixed-sidebar">اجرای همه پردازش‌ها</a>
                </div>
            </div>
        </nav>
        <div id="content" class="p-4 p-md-5">
            <h1 class="center d-block font-medium">سیستم راه‌‌اندازی کسب‌و‌کار صندلی</h1>
            @yield('content')
        </div>
    </div>

    {{-- <div class="container">
        <div class="row">
            <div class="col-3 fixed-top ">
                <ul class="list-group mg-t-40">
                    <li class="list-group-item"><a href="{{ route('starter') }}">خانه</a></li>
                    <li class="list-group-item"><a href="{{ route('business_deploy_index') }}">کسب و کار‌ها</a></li>
                    <li class="list-group-item"><a href="{{ route('process_index') }}"> پردازش‌‌ها </a></li>
                    <li class="list-group-item"><a href="{{ route('variables_index') }}">المان‌ها</a></li>
                </ul>
                <a style="width: 100%; padding:10px; margin-top: 10px" href={{ route('process_running') }}
                    class="btn btn-sm btn-primary">اجرای همه پردازش‌ها</a>
            </div>
            <div class="col-9">
                <h1 class="center pd-t-40 mg-b-40 d-block font-medium">سیستم راه‌‌اندازی کسب‌و‌کار CMS</h1>
                <div class="mg-b-40">
                    @yield('content')
                </div>
            </div>
        </div>
    </div> --}}

    <script src="{{ asset('js/jquery.min.js') }}" type="text/javascript"></script>
    <script src="{{ asset('js/bootstrap.min.js') }}" type="text/javascript"></script>
    <script src="{{ asset('js/multi-select/js/jquery.multi-select.js') }}" type="text/javascript"></script>
    <script src="{{ asset('js/app.js') }}" type="text/javascript"></script>
    <script type="text/javascript">
        $('#select-all').click(function(event) {
            if (this.checked) {
                $(':checkbox').prop('checked', true);
            } else {
                $(':checkbox').prop('checked', false);
            }
        });
        $('#my-select').multiSelect({
            selectableHeader: "انتخاب نشده‌ها",
            selectionHeader:"انتخاب شده‌ها"
        });
    </script>

</body>

</html>
