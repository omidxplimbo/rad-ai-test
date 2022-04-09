@extends('layouts.master')
@section('content')
    <div>
        <a href={{ route('variables_create') }} class="btn btn-sm btn-info">ایجاد المان‌ها</a>
        <a href={{ route('process_running') }} class="btn btn-sm btn-success">اجرای همه پردازش‌ها</a>
        <table class="mg-t-40  table">
            <thead>
                <tr>
                    <th scope="col">#</th>
                    <th scope="col">عنوان پوشه</th>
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
                            <td>{{ $row->collection->name }}</td>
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
                            <td>{{ $row->status == "failed" ? $row->response : "-" }}</td>
                            <td>
                                <a href={{ route('variables_view', ['id' => $row->id]) }}
                                    class="btn btn-sm btn-warning">ویرایش</a>
                                <a href={{ route('variables_delete', ['id' => $row->id]) }}
                                    class="btn btn-sm btn-danger">حذف</a>
                            </td>
                        </tr>
                    @endforeach
                @endisset
            </tbody>
        </table>
        {{ $rows->links() }}
    </div>
@stop
