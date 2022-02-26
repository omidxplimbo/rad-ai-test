@extends('layouts.master')


@section('content')
    <div>
        <a href="{{ route('deployment_process_create') }}" style="color: white" class="btn btn-sm btn-info">ایجاد
            پردازش</a>
        <table class="mg-t-40  table">
            <thead>
                <tr>
                    <th scope="col">#</th>
                    <th scope="col">نام پردازش</th>
                    <th scope="col">عملیات</th>
                </tr>
            </thead>
            <tbody>
                @isset($rows)
                    @foreach ($rows as $d => $row)
                        <tr>
                            <td scope="row">{{ $d + 1 }}</td>
                            <td>{{ $row->name }}</td>
                            <td>
                                <a href={{ route('deployment_process_view', ['id' => $row->id ]) }}  class="btn btn-sm btn-warning">ویرایش</a>

                                <a href={{ route('deployment_process_variables', [
                                    'id' => $row->id,
                                ]) }}
                                    class="btn btn-sm btn-primary">المان‌ها</a>
                            </td>
                        </tr>
                    @endforeach
                @endisset
            </tbody>
        </table>

        {{ $rows->links() }}

    </div>
@stop
