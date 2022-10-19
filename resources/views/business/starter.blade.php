@extends('layouts.master')

@section('content')
    <p class="alert mg-t-40 mg-b-40 ">به پنل نصب اتومات کسب ‌و کار‌های صندلی خوش آمدید</p>
    <div class="row">
        <div class="col-12">
            <div class="quick_activity_wrap">
                <div class="single_quick_activity">
                    <h4>تعداد کسب و کارها</h4>
                    <h3><span class="counter">{{ $totalBusinesses }}</span> </h3>
                </div>
                <div class="single_quick_activity">
                    <h4>تعداد پردازش‌ها </h4>
                    <h3><span class="counter">{{ $totalProcesses }}</span> </h3>
                </div>
                <div class="single_quick_activity">
                    <h4>پرداز‌ش‌های در انتظار</h4>
                    <h3><span class="counter">{{ $totalPendingProcesses }}</span> </h3>
                </div>
                <div class="single_quick_activity">
                    <h4>پردازش‌های موفق</h4>
                    <h3><span class="counter">{{ $totalActiveProcesses }}</span> </h3>
                </div>
            </div>
        </div>
    </div>
@stop
