@extends('layouts.master')
@section('content')
    <div>
        <form method="post" action="{{ route('deployment_process_variables_store', ['id' => $id]) }}"
            class="pd-t-40">
            <div class="mg-b-40">
                <label>کسب و کار</label>
                <select name="business_id" class="form-control">
                    <option value="" selected>انتخاب کنید</option>
                    @isset($businesses)
                        @foreach ($businesses as $business)
                            <option @if (!empty($businessProcess->deployment_business_id) && $businessProcess->deployment_business_id == $business->id) selected @endif value={{ $business->id }}>-
                                {{ $business->name }}</option>
                        @endforeach
                    @endisset
                </select>
            </div>
            @foreach ($arguments as $argument)
                <div class="row">
                    <div class="col-md-4">
                        <label>نوع فیلد</label>
                        <select name="variables[{{ $argument }}][type]" class="form-control">
                            <option  value=""  selected>انتخاب کنید</option>
                            <optgroup label="انتخاب از اطلاعات کسب و کار"></optgroup>
                            <option value="api_token"> توکن (ApiToken)</option>
                            <option value="client_id">کلاینت (ClientId)</option>
                            <option value="client_secret">کلاینت سکرت (ClientSecret)</option>
                            <option value="environment">آدرس محیط اجرا (Environment)</option>
                            <optgroup label="انتخاب از سرویس‌ها"></optgroup>
                            @isset($processes)
                                @foreach ($processes as $process)
                                    <option value="dynamic_{{ $process->id }}">&nbsp;&nbsp;&nbsp; - {{ $process->name }}
                                    </option>
                                @endforeach
                            @endisset
                            <option value="default">سایر</option>
                            <option value="file">فایل</option>
                        </select>
                    </div>
                    <div class="col-md-8">
                        <div class="form-group">
                            <label>مقدار {{ $argument }}</label>
                            <input type="text" name="variables[{{ $argument }}][value]" class="form-control">
                        </div>
                    </div>
                </div>
            @endforeach
            <button type="submit" class="btn btn-primary">ذخیره</button>
        </form>
    </div>
@stop
