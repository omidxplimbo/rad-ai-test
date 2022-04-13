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
                    <h5
                        style="margin-top: 60px; border-bottom: solid 1px slateblue; margin-bottom: 20px; padding-bottom: 20px; color:slateblue">
                        {{ $process->name }}</h5>
                    <div class="mg-t-15 mg-b-40">
                        <label>وضعیت اجرا</label>
                        <select name="processes[{{ $process->id }}][status]" class="form-control">
                            <option @if ($process->status == 'pending') selected @endif value="pending">در انتظار
                            </option>
                            <option @if ($process->status == 'processing') selected @endif value="processing">در حال
                                اجرا</option>
                            <option @if ($process->status == 'failed') selected @endif value="failed">خطا
                            </option>
                            <option @if ($process->status == 'ened') selected @endif value="ended">موفق
                            </option>
                        </select>
                    </div>
                    @if (!empty($process->variables))
                        @foreach ($process->variables as $variable)
                            <div class="row">
                                <input type="hidden"
                                    name="processes[{{ $process->id }}][variables][{{ $variable['name'] }}][id]" />

                                {{-- <div class="col-md-4">
                                    <label>نوع فیلد</label>
                                    <select  name="processes[{{ $process->id }}][variables][{{ $variable["name"] }}][type]" class="form-control dynamicTypes">
                                        <option @if ($variable['type'] == 'default') selected @endif value="default">سایر</option>
                                        <option @if ($variable['type'] == 'file') selected @endif value="file">فایل</option>
                                    </select>
                                </div> --}}
                                <div class="col-md-2">
                                    <div style="line-height: 90px; font-size: 1rem">
                                        <input @if ($variable['type'] == 'file') checked @endif
                                            name="processes[{{ $process->id }}][variables][{{ $variable['name'] }}][type]"
                                            value="file" type="checkbox" />
                                        <label>فایل</label>
                                    </div>
                                    {{-- <select  name="processes[{{ $process->id }}][variables][{{ $variable["name"] }}][type]" class="form-control dynamicTypes">
                                        <option @if ($variable['type'] == 'default') selected @endif value="default">سایر</option>
                                        <option @if ($variable['type'] == 'file') selected @endif value="file">فایل</option>
                                    </select> --}}
                                </div>
                                <div class="col-md-10">
                                    <div class="form-group">
                                        <label>مقدار {{ $variable['name'] }}</label>
                                        <input value="{{ $variable['value'] }}" type="text"
                                            name="processes[{{ $process->id }}][variables][{{ $variable['name'] }}][value]"
                                            class="form-control">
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
