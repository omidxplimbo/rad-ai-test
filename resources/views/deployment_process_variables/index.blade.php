@extends('layouts.master')
@section('content')
    <div>

        <a href={{ route('deployment_process_create_variables', [
            'id' => $id,
        ]) }}
            class="btn btn-sm btn-primary">ایجاد المان‌ها</a>
        <table class="mg-t-40  table">
            <thead>
                <tr>
                    <th scope="col">#</th>
                    <th scope="col">نام کسب و کار</th>
                    <th scope="col">عملیات</th>
                </tr>
            </thead>
            <tbody>
                @isset($rows)
                    @foreach ($rows as $d => $row)
                        <tr>
                            <td scope="row">{{ $d + 1 }}</td>
                            <td>{{ $row->business->name }}</td>
                            <td>
                                <a href={{ route('deployment_process_variables_delete', ['id' => $row->id]) }} class="btn btn-sm btn-danger">حذف</a>
                            </td>
                        </tr>
                    @endforeach
                @endisset
            </tbody>
        </table>
    </div>
@stop
