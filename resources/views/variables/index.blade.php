@extends('layouts.master')
@section('content')
    <div>
        <a href={{ route('variables_bulk') }} class="btn btn-sm btn-warning">ایجاد المان‌ها</a>
        <a href={{ route('process_running') }} class="btn btn-sm btn-primary">اجرای همه پردازش‌ها</a>
        <table class="mg-t-40  table">
            <thead>
                <tr>
                    <th scope="col">#</th>
                    <th scope="col">نام کسب و کار</th>
                    <th scope="col">نوع پردازش</th>
                    <th scope="col">ترتیب اجرا</th>
                    <th scope="col">وضعیت</th>
                    <th scope="col">نتیجه پردازش</th>
                    <th scope="col">عملیات</th>
                </tr>
            </thead>
            <tbody>
                @isset($rows)
                    @foreach ($rows as $d => $row)
                        <tr>
                            <td scope="row">{{ $d + 1 }}</td>
                            <td>{{ $row->business->name }}</td>
                            <td>{{ $row->process->name }}</td>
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
                            <td>{{ $row->response ?? "-" }}</td>
                            <td>
                                <div style="display: flex; flex-direction: row;">
                                    <a href={{ route('variables_view', ['id' => $row->id]) }}
                                    class="btn ml-1 btn-sm btn-success">ویرایش</a>
                                    <a href={{ route('variables_delete', ['id' => $row->id]) }}
                                    class="btn btn-sm  btn-danger">حذف</a>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                @endisset
            </tbody>
        </table>
        {{ $rows->links() }}
    </div>
@stop
