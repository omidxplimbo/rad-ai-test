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
            action="{{ !empty($row->id) ? route('collection_deploy_update', ['id' => $row->id]) : route('collection_deploy_store') }}"
            class="pd-t-40">
            <div class="form-group">
                <label>نام</label>
                <input type="text" value="{{ $row->name ?? '' }}" name="name" class="form-control">
            </div>
            <button type="submit" class="btn btn-primary">ذخیره</button>
        </form>
    </div>
@stop
