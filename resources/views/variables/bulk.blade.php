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
            @foreach ($processes as $process)
                <div>
                    <input type="hidden" name="processes[{{ $process->id }}][process_id]" value="{{ $process->id }}" />
                    @if (!empty($process->variables))
                       <h5  style="padding-top: 60px; padding-bottom: 15px; color:royalblue">{{ $process->name }}</h5>
                        @foreach ($process->variables as $variable)
                            <div class="row">
                                <input type="hidden" name="processes[{{ $process->id }}][variables][{{ $variable["name"] }}][id]" />
                                <div class="col-md-4">
                                    <label>نوع فیلد</label>
                                    <select  name="processes[{{ $process->id }}][variables][{{ $variable["name"] }}][type]" class="form-control dynamicTypes">
                                        <option value="default">سایر</option>
                                        <option value="file">فایل</option>
                                    </select>
                                </div>
                                <div class="col-md-8">
                                    <div class="form-group">
                                        <label>مقدار {{ $variable["name"] }}</label>
                                        <input type="text" name="processes[{{ $process->id }}][variables][{{ $variable["name"] }}][value]" class="form-control">
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    @endif
                </div>
            @endforeach
            <div id="argument"></div>
            <button type="submit" class="btn btn-primary">ذخیره</button>
        </form>
    </div>
@stop
