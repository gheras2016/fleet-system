@extends('layouts.layout')

@section('content')
<div class="container">

    <h3 class="mb-4">تعديل بيانات المشرف</h3>

    <form action="{{ route('supervisors.update', $supervisor->id) }}" method="POST" enctype="multipart/form-data">
        @csrf @method('PUT')

        <div class="row">

            <div class="col-md-6 mb-3">
                <label>اسم المشرف</label>
                <input type="text" name="name" value="{{ $supervisor->name }}" class="form-control" required>
            </div>

            <div class="col-md-6 mb-3">
                <label>رقم الهوية</label>
                <input type="text" name="identity_number" value="{{ $supervisor->identity_number }}" class="form-control" required>
            </div>

            <div class="col-md-6 mb-3">
                <label>الهاتف</label>
                <input type="text" name="phone" value="{{ $supervisor->phone }}" class="form-control">
            </div>

            <div class="col-md-6 mb-3">
                <label>الفرع</label>
                <select name="branch_id" class="form-control" required>
                    @foreach($branches as $branch)
                        <option value="{{ $branch->id }}" {{ $supervisor->branch_id == $branch->id ? 'selected' : '' }}>
                            {{ $branch->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-6 mb-3">
                <label>المركبة</label>
                <select name="vehicle_id" class="form-control">
                    <option value="">بدون مركبة</option>
                    @foreach($vehicles as $vehicle)
                        <option value="{{ $vehicle->id }}" {{ $supervisor->vehicle_id == $vehicle->id ? 'selected' : '' }}>
                            {{ $vehicle->plate_number }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-12 mb-3">
                <label>إضافة مرفقات جديدة</label>
                <input type="file" name="attachments[]" class="form-control" multiple>
            </div>

        </div>

        <button class="btn btn-warning">تحديث</button>
        <a href="{{ route('supervisors.index') }}" class="btn btn-secondary">رجوع</a>

    </form>

    <hr>

    <h4>المرفقات الحالية</h4>

    <table class="table table-bordered text-center">
        <thead>
            <tr>
                <th>العنوان</th>
                <th>تحميل</th>
                <th>حذف</th>
            </tr>
        </thead>

        <tbody>
            @foreach($documents as $doc)
                <tr>
                    <td>{{ $doc->title }}</td>
                    <td>
                        <a href="{{ asset('storage/' . $doc->file_path) }}" class="btn btn-info btn-sm" target="_blank">عرض</a>
                    </td>
                    <td>
                        <form action="{{ route('supervisors.deleteDocument', $doc->id) }}" method="POST">
                            @csrf @method('DELETE')
                            <button class="btn btn-danger btn-sm">حذف</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>

    </table>

</div>
@endsection
