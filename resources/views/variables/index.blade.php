@extends('layouts.master')
@section('content')
    <div>
        <form method="POST" action="{{route("variables_bulk_update", [
            "status" => "ended"
        ])}}">


            <div style="display: flex;  margin-top: 30px;" >

                <input class="form-control" placeholder="از شمار پردازش" name="formProcess" />
                <input class="form-control" placeholder="تا شمار پردازش" name="toProcess" />

            </div>

            <div style="display: block; margin-bottom: 30px;margin-top: 30px;">
                <input type="checkbox" id="select-all" style="margin-left: 5px" /> انتخاب همه
            </div>


            <button type="submit" class="btn btn-xs btn-success">موفق کردن دسته‌ای</button>


            <table class="mg-t-40  table">
                <thead>
                    <tr>
                        <th scope="col"></th>
                        <th scope="col">#</th>
                        <th scope="col">نام کسب و کار</th>
                        <th scope="col">نوع پردازش</th>
                        <th scope="col">ترتیب اجرا</th>
                        <th scope="col">وضعیت</th>
                        <th scope="col">نتیجه پردازش</th>
                    </tr>
                </thead>
                <tbody>
                    @isset($rows)
                        @foreach ($rows as $d => $row)
                            <tr>
                                <td><input type="checkbox" name="items[]" value="{{ $row->id }}"></td>
                                <td scope="row">
                                    <div id="#current-proccess{{ $row->id }}">{{ $d + 1 }}</div>
                                </td>
                                <td>{{ $row->business->name }}</td>
                                <td>{{ $row->process->name }} @if ($row->index_value > 0)
                                        ({{ $row->index_value + 1 }})
                                    @endif
                                </td>
                                <td>{{ $row->orders }}</td>
                                <td>
                                    @switch($row->status)
                                        @case('pending')
                                            <span class="badge badge-info">در انتظار</span>
                                        @break

                                        @case('processing')
                                            <span class="badge badge-warning">در حال اجرا</span>
                                        @break

                                        @case('failed')
                                            <span class="badge badge-danger">خطا</span>
                                        @break

                                        @case('ended')
                                            <span class="badge badge-success">موفق</span>
                                        @break

                                        @default
                                    @endswitch
                                </td>
                                <td>
                                    <div class="grid-module">
                                        <button type="button" class="btn btn-xs btn-success" data-toggle="modal"
                                            data-target="#example{{ $row->id }}Modal">
                                            نتیجه عملیات
                                        </button>
                                        <a href="{{ route('variables_reset', ['id' => $row->id, 'status' => 'pending']) }}"
                                            type="button" class="btn btn-xs btn-info">
                                            درانتظار
                                        </a>
                                        <a href="{{ route('variables_reset', ['id' => $row->id, 'status' => 'ended']) }}"
                                            type="button" class="btn btn-xs btn-purple">
                                            موفق
                                        </a>
                                    </div>
                                    <div class="modal fade" id="example{{ $row->id }}Modal" tabindex="-1" role="dialog"
                                        aria-labelledby="exampleModalLabel" aria-hidden="true">
                                        <div class="modal-dialog modal-lg" role="document">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h5 class="modal-title" id="exampleModalLabel">{{ $row->business->name }}
                                                        ---
                                                        {{ $row->process->name }}</h5>
                                                    <button type="button" class="close" data-dismiss="modal"
                                                        aria-label="Close">
                                                        <span aria-hidden="true">&times;</span>
                                                    </button>
                                                </div>
                                                <div class="modal-body">
                                                    <p style="overflow-x:auto; overflow-y:auto; width: 100%; max-height:500px;">
                                                        @isset($row->response)
                                                        <div class="alert alert-success">
                                                            <code>
                                                                {{ $row->response }}
                                                            </code>
                                                        </div>
                                                    @endisset
                                                    @isset($row->error)
                                                        <div class="alert alert-danger">
                                                            <code>
                                                                {{ $row->error }}
                                                            </code>
                                                        </div>
                                                    @endisset
                                                    </p>
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-secondary"
                                                        data-dismiss="modal">بستن</button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    @endisset
                </tbody>
            </table>
        </forma>
    </div>

@stop
