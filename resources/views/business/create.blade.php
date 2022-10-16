@extends('layouts.master')

@section('content')
    <div>
        @if ($errors->any())
            <div class="alert mg-t-40  alert-danger">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
        <form method="post"
            action="{{ !empty($row->id) ? route('business_deploy_update', ['id' => $row->id]) : route('business_deploy_store') }}"
            class="pd-t-40">
            <div class="form-group">
                <label>نام</label>
                <input type="text" value="{{ $row->name ?? '' }}" name="name" class="form-control">
            </div>
            <div class="form-group">
                <label>نام انگلیسی</label>
                <input type="text" value="{{ $row->slug ?? '' }}" name="slug" class="form-control">
            </div>
            <div class="form-group">
                <label>نام کامل</label>
                <input type="text" value="{{ $row->full_name ?? '' }}" name="full_name" class="form-control">
            </div>
            <div class="form-group">
                <label>دامنه وبسایت</label>
                <input type="text" value="{{ $row->website ?? '' }}" name="website" class="form-control">
            </div>
            <div class="form-group">
                <label>فوتر </label>
                <input type="text" value="{{ $row->footer ?? '' }}" name="footer" class="form-control">
            </div>
            <div class="form-group">
                <label>دامنه پنل</label>
                <input type="text" value="{{ $row->panel ?? '' }}" name="panel" class="form-control">
            </div>
            <div class="form-group">
                <label> توکن (ApiToken)</label>
                <input type="text" value="{{ $row->api_token ?? '' }}" name="api_token" class="form-control">
            </div>
            <div class="form-group">
                <label>کلاینت (ClientId)</label>
                <input type="text" value="{{ $row->client_id ?? '' }}" name="client_id" class="form-control">
            </div>
            <div class="form-group">
                <label>دسته‌بندی</label>
                <select class="form-control" name="collection_id">
                    <option value="">انتخاب کنید</option>
                    @foreach ($collections as $collection)
                        <option @if (!empty($row->collection_id) && $collection->id == $row->collection_id) selected @endif value="{{ $collection->id }}">
                            {{ $collection->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="form-group">
                <label>کلاینت سکرت (ClientSecret)</label>
                <input type="text" value="{{ $row->client_secret ?? '' }}" name="client_secret" class="form-control">
            </div>
            <div class="form-group">
                <label>آدرس محیط اجرا</label>
                <input type="text" value="{{ $row->environment ?? '' }}" name="environment" class="form-control">
            </div>
            <button type="submit" class="btn btn-primary">ذخیره</button>
        </form>
    </div>
@stop
