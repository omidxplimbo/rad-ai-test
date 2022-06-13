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
            action="{{ !empty($row->id) ? route('process_update', ['id' => $row->id]) : route('process_store') }}"
            class="pd-t-40">
            <div class="form-group">
                <label>نام</label>
                <input type="text" value="{{ $row->name ?? '' }}" name="name" class="form-control">
            </div>
            <div class="form-group">
                <label>درخواست (CURL)</label>
                <textarea rows="10" class="form-control" name="request">{{ $row->request ?? '' }}</textarea>
            </div>
            <div class="form-group">
                <label>ترتیب اجرا</label>
                <input type="text" value="{{ !empty($row->orders) ? $row->orders : $orderNumber }}" name="orders"
                    class="form-control">
            </div>
                @if (!empty($row->id))
                <div class="form-group">
                <label>تعداد پردازش</label>
                <input type="text" value="{{ !empty($row->repetitive) ? $row->repetitive : 1 }}" name="repetitive" class="form-control">
            </div>
                <select style="visibility: hidden" class="arguments" data-fixed="true">
                    <option value="{{ $row->id }}">{{ $row->id }}</option>
                </select>
            @endif
            <div id="argument"></div>
            <button type="submit" class="btn btn-primary">ذخیره</button>
        </form>
    </div>
@stop
