@extends('layouts.master')

@section('content')
    <div>
        <a href="{{ route('business_deploy_create') }}" class="btn p-2  btn-sm btn-purple">ایجاد کسب و کار</a>

            <div  class="hero">
            <h3>جستجو</h3>
            <form>
<div class="form-group">
                <label>نام کسب‌وکار </label>
                <input type="text" name="name" class="form-control">
            </div>
            <button type="submit" class="btn btn-primary">ذخیره</button>
            </form> 
            </div>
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
                                <div style="display: flex; flex-direction: row;">

                                    <a href={{ route('variables_bulk', [
                                        'business_id' => $row->id,
                                    ]) }}
                                        class="btn ml-2  btn-sm btn-purple">المان‌ها</a>

                                    <a href={{ route('business_deploy_view', [
                                        'id' => $row->id,
                                    ]) }}
                                        class="btn btn-sm btn-success">ویرایش</a>


                                    <a href={{ route('variables_delete', [
                                        'id' => $row->id,
                                    ]) }}
                                        class="btn mr-2  btn-sm btn-danger">حذف پردازشهای قبل</a>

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
