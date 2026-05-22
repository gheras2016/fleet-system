@extends('layouts.layout')

@section('content')
<div class="container">

    <h3 class="mb-4">إضافة مشرف جديد</h3>

    {{-- رسالة نجاح --}}
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    {{-- الأخطاء --}}
    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('supervisors.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="row">

            <div class="col-md-6 mb-3">
                <label>اسم المشرف</label>
                <input type="text" name="name" class="form-control" required>
            </div>

            <div class="col-md-6 mb-3">
                <label>رقم الهوية</label>
                <input type="text" name="identity_number" class="form-control" required>
            </div>

            <div class="col-md-6 mb-3">
                <label>الهاتف</label>
                <input type="text" name="phone" class="form-control">
            </div>

            <div class="col-md-6 mb-3">
                <label>الفرع</label>
                <select name="branch_id" class="form-control" required>
                    <option value="">اختر الفرع</option>
                    @foreach($branches as $branch)
                        <option value="{{ $branch->id }}">{{ $branch->name }}</option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-6 mb-3">
                <label>المركبة</label>
                <select name="vehicle_id" class="form-control">
                    <option value="">بدون مركبة</option>
                    @foreach($vehicles as $vehicle)
                        <option value="{{ $vehicle->id }}">{{ $vehicle->plate_number }}</option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-12 mb-3">
                <label>المرفقات</label>
                <input type="file" name="attachments[]" class="form-control" multiple>
            </div>

        </div>

        <button class="btn btn-success">حفظ</button>
        <a href="{{ route('supervisors.index') }}" class="btn btn-secondary">رجوع</a>

    </form>

</div>
@endsection
