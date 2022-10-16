@extends('layouts.master')

@section('content')
    <div>
        <a href="{{ route('collection_deploy_create') }}" class="btn p-2 btn-purple">ایجاد پوشه</a>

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
                            <td>{{ $row->name }}</td>
                            <td>
                                <div class="grid-module">

                                    <a href={{ route('collection_deploy_view', [
                                        'id' => $row->id,
                                    ]) }}
                                        class="btn  btn-success">ویرایش</a>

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
