@extends('layouts.master')
@section('content')
    <div>
        <form method="post"
            action="{{ !empty($row->id) ? route('variables_update', ['id' => $row->id]) : route('variables_store') }}"
            class="pd-t-40">
            @if ($errors->any())
                <div class="alert mg-t-40  alert-danger">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
            <div class="mg-b-40">
                <label>کسب و کار</label>
                <select name="business_id" class="form-control">
                    <option value="" selected>انتخاب کنید</option>
                    @isset($businesses)
                        @foreach ($businesses as $business)
                            <option @if (!empty($row->business_id) && $row->business_id == $business->id) selected @endif value={{ $business->id }}>
                                {{ $business->name }}</option>
                        @endforeach
                    @endisset
                </select>
            </div>
            <div class="mg-b-40">
                <label>پوشه</label>
                <select name="collection_id" class="form-control">
                    <option value="" selected>انتخاب کنید</option>
                    @isset($collections)
                        @foreach ($collections as $collection)
                            <option @if (!empty($row->collection_id) && $row->collection_id == $collection->id) selected @endif value={{ $collection->id }}>
                                {{ $collection->name }}</option>
                        @endforeach
                    @endisset
                </select>
            </div>
            <div class="mg-b-40">
                <label>وب سرویس</label>
                <select data-process="{{ $id ?? 0 }}" name="process_id" class="form-control arguments">
                    <option value="" selected>انتخاب کنید</option>
                    @isset($processes)
                        @foreach ($processes as $process)
                            <option @if (!empty($row->process_id) && $row->process_id == $process->id) selected @endif value={{ $process->id }}>
                                {{ $process->name }}</option>
                        @endforeach
                    @endisset
                </select>
            </div>

            <div class="form-group">
                <label>ترتیب اجرا</label>
                <input type="text" value="{{ $row->orders ?? 1 }}" name="orders" class="form-control">
            </div>

            @if (!empty($row->id))
                <div class="mg-b-40">
                    <label>وضعیت اجرا</label>
                    <select name="status" class="form-control">
                        <option @if ($row->status == 'pending') selected @endif value="pending">در انتظار</option>
                        <option @if ($row->status == 'processing') selected @endif value="processing">در حال اجرا</option>
                        <option @if ($row->status == 'failed') selected @endif value="failed">خطا</option>
                        <option @if ($row->status == 'ened') selected @endif value="ended">موفق</option>
                    </select>
                </div>
            @endif
            <div id="argument"></div>
            <button type="submit" class="btn btn-primary">ذخیره</button>
        </form>
    </div>
@stop
