@extends('layouts.master')


@section('content')
    <div>
        <a href="{{ route('process_create') }}" class="btn p-2 btn-purple">ایجاد
            پردازش</a>
        @include('layouts.search', [
            'label' => 'نام پردازش',
            'name' => 'name',
        ])
        <table class="mg-t-40  table">
            <thead>
                <tr>
                    <th scope="col">#</th>
                    <th scope="col">نام پردازش</th>
                    <th scope="col">پوشه‌بندی</th>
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
                                @foreach ($row->collections as $collection)
                                    <span class="badge badge-warning">{{ $collection->collection->name }}</span>
                                @endforeach
                            </td>
                            <td class="grid-module">
                                <a href={{ route('process_view', ['id' => $row->id]) }}
                                    class="btn btn-sm btn-success">ویرایش</a>
                            </td>
                        </tr>
                    @endforeach
                @endisset
            </tbody>
        </table>
        {{ $rows->links() }}
    </div>
@stop
