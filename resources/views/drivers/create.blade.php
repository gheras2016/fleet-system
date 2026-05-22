@extends('layout.layout')

@section('content')

<h3 class="mb-4">إضافة سائق جديد</h3>

<div class="card p-4 shadow-sm">

<form action="{{ route('drivers.store') }}" method="POST" enctype="multipart/form-data">
    @csrf

    <div class="row">

        {{-- الاسم --}}
        <div class="col-md-6 mb-3">
            <label class="fw-bold">الاسم</label>
            <input type="text" name="name" class="form-control">
        </div>

        {{-- رقم الجوال --}}
        <div class="col-md-6 mb-3">
            <label class="fw-bold">رقم الجوال</label>
            <input type="text" name="phone" class="form-control">
        </div>

        {{-- رقم الهوية --}}
        <div class="col-md-6 mb-3">
            <label class="fw-bold">رقم الهوية</label>
            <input type="text" name="id_number" class="form-control">
        </div>

        {{-- تاريخ انتهاء الهوية --}}
        <div class="col-md-6 mb-3">
            <label class="fw-bold">تاريخ انتهاء الهوية</label>
            <input type="date" name="id_expiry_date" class="form-control">
        </div>

        {{-- رقم الرخصة --}}
        <div class="col-md-6 mb-3">
            <label class="fw-bold">رقم الرخصة</label>
            <input type="text" name="license_number" class="form-control">
        </div>

        {{-- تاريخ انتهاء الرخصة --}}
        <div class="col-md-6 mb-3">
            <label class="fw-bold">تاريخ انتهاء الرخصة</label>
            <input type="date" name="license_expiry_date" class="form-control">
        </div>

        {{-- تاريخ انتهاء بطاقة التشغيل --}}
        <div class="col-md-6 mb-3">
            <label class="fw-bold">تاريخ انتهاء بطاقة التشغيل</label>
            <input type="date" name="operation_card_expiry" class="form-control">
        </div>

        {{-- الجنسية --}}
        <div class="col-md-6 mb-3">
            <label class="fw-bold">الجنسية</label>
            <input type="text" name="nationality" class="form-control">
        </div>

        {{-- تاريخ الميلاد --}}
        <div class="col-md-6 mb-3">
            <label class="fw-bold">تاريخ الميلاد</label>
            <input type="date" name="birth_date" class="form-control">
        </div>

        {{-- تاريخ الانضمام --}}
        <div class="col-md-6 mb-3">
            <label class="fw-bold">تاريخ الانضمام</label>
            <input type="date" name="join_date" class="form-control">
        </div>

        {{-- الحالة --}}
        <div class="col-md-6 mb-3">
            <label class="fw-bold">الحالة</label>
            <select name="status" class="form-control">
                <option value="active">نشط</option>
                <option value="suspended">موقوف</option>
                <option value="resigned">منسحب</option>
            </select>
        </div>

        {{-- صورة السائق --}}
        <div class="col-md-6 mb-3">
            <label class="fw-bold">صورة السائق</label>
            <input type="file" name="driver_image" class="form-control">
        </div>

        {{-- ⭐ مرفقات السائق --}}
        <div class="col-md-12 mb-3">
            <label class="fw-bold">مرفقات السائق (يمكن اختيار أكثر من ملف)</label>
            <input type="file" name="attachments[]" class="form-control" multiple>
            <small class="text-muted">يدعم: PDF, JPG, PNG, DOCX — الحد الأقصى 10MB لكل ملف</small>
        </div>

        {{-- ملاحظات --}}
        <div class="col-md-12 mb-3">
            <label class="fw-bold">ملاحظات</label>
            <textarea name="notes" class="form-control"></textarea>
        </div>

    </div>

    <button class="btn btn-success fw-bold mt-3">
        <i class="bi bi-check-circle"></i> حفظ السائق
    </button>

</form>

</div>

@endsection
