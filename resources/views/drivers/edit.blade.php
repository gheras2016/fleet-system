@extends('layout.layout')

@section('content')

<h3 class="mb-4">تعديل بيانات السائق</h3>

<div class="card p-4 shadow-sm">

{{-- ⭐ عرض الأخطاء --}}
@if ($errors->any())
    <div class="alert alert-danger">
        <ul class="mb-0">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form action="{{ route('drivers.update', $driver->id) }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PUT')

    <div class="row">

        {{-- الاسم --}}
        <div class="col-md-6 mb-3">
            <label class="fw-bold">الاسم</label>
            <input type="text" name="name" class="form-control" value="{{ $driver->name }}">
        </div>

        {{-- رقم الجوال --}}
        <div class="col-md-6 mb-3">
            <label class="fw-bold">رقم الجوال</label>
            <input type="text" name="phone" class="form-control" value="{{ $driver->phone }}">
        </div>

        {{-- رقم الهوية --}}
        <div class="col-md-6 mb-3">
            <label class="fw-bold">رقم الهوية</label>
            <input type="text" name="id_number" class="form-control" value="{{ $driver->id_number }}">
        </div>

        {{-- تاريخ انتهاء الهوية --}}
        <div class="col-md-6 mb-3">
            <label class="fw-bold">تاريخ انتهاء الهوية</label>
            <input type="date" name="id_expiry_date" class="form-control" value="{{ $driver->id_expiry_date }}">
        </div>

        {{-- رقم الرخصة --}}
        <div class="col-md-6 mb-3">
            <label class="fw-bold">رقم الرخصة</label>
            <input type="text" name="license_number" class="form-control" value="{{ $driver->license_number }}">
        </div>

        {{-- تاريخ انتهاء الرخصة --}}
        <div class="col-md-6 mb-3">
            <label class="fw-bold">تاريخ انتهاء الرخصة</label>
            <input type="date" name="license_expiry_date" class="form-control" value="{{ $driver->license_expiry_date }}">
        </div>

        {{-- تاريخ انتهاء بطاقة التشغيل --}}
        <div class="col-md-6 mb-3">
            <label class="fw-bold">تاريخ انتهاء بطاقة التشغيل</label>
            <input type="date" name="operation_card_expiry" class="form-control" value="{{ $driver->operation_card_expiry }}">
        </div>

        {{-- الجنسية --}}
        <div class="col-md-6 mb-3">
            <label class="fw-bold">الجنسية</label>
            <input type="text" name="nationality" class="form-control" value="{{ $driver->nationality }}">
        </div>

        {{-- تاريخ الميلاد --}}
        <div class="col-md-6 mb-3">
            <label class="fw-bold">تاريخ الميلاد</label>
            <input type="date" name="birth_date" class="form-control" value="{{ $driver->birth_date }}">
        </div>

        {{-- تاريخ الانضمام --}}
        <div class="col-md-6 mb-3">
            <label class="fw-bold">تاريخ الانضمام</label>
            <input type="date" name="join_date" class="form-control" value="{{ $driver->join_date }}">
        </div>

        {{-- الحالة --}}
        <div class="col-md-6 mb-3">
            <label class="fw-bold">الحالة</label>
            <select name="status" class="form-control">
                <option value="active" {{ $driver->status == 'active' ? 'selected' : '' }}>نشط</option>
                <option value="suspended" {{ $driver->status == 'suspended' ? 'selected' : '' }}>موقوف</option>
                <option value="resigned" {{ $driver->status == 'resigned' ? 'selected' : '' }}>منسحب</option>
            </select>
        </div>

        {{-- رفع صورة جديدة --}}
        <div class="col-md-6 mb-3">
            <label class="fw-bold">صورة السائق</label>
            <input type="file" name="driver_image" class="form-control">
        </div>

        {{-- عرض الصورة الحالية --}}
        @if($driver->driver_image)
        <div class="col-md-12 mb-3">
            <label class="fw-bold">الصورة الحالية:</label><br>
            <img src="{{ asset($driver->driver_image) }}" width="90" class="rounded shadow-sm">
        </div>
        @endif

        {{-- ⭐ رفع مرفقات جديدة --}}
        <div class="col-md-12 mb-3">
            <label class="fw-bold">إضافة مرفقات جديدة</label>
            <input type="file" name="attachments[]" class="form-control" multiple>
            <small class="text-muted">يدعم: PDF, JPG, PNG, DOCX — الحد الأقصى 10MB لكل ملف</small>
        </div>

        {{-- ملاحظات --}}
        <div class="col-md-12 mb-3">
            <label class="fw-bold">ملاحظات</label>
            <textarea name="notes" class="form-control">{{ $driver->notes }}</textarea>
        </div>

    </div>

    <button class="btn btn-primary fw-bold mt-3">
        <i class="bi bi-save"></i> تحديث البيانات
    </button>

</form>

</div>

{{-- ⭐⭐⭐ جدول المرفقات الحالية ⭐⭐⭐ --}}
<div class="card p-3 shadow-sm mt-4">
    <h5 class="fw-bold mb-3">المرفقات الحالية</h5>

    <table class="table table-bordered text-center align-middle">
        <thead class="table-dark">
            <tr>
                <th>العنوان</th>
                <th>الملف</th>
                <th>تاريخ الإضافة</th>
                <th>إجراء</th>
            </tr>
        </thead>
        <tbody>
            @forelse($driver->documents as $doc)
                <tr>
                    <td class="fw-bold">{{ $doc->title }}</td>
                    <td>
                        <a href="{{ asset('storage/'.$doc->file_path) }}" target="_blank" class="btn btn-sm btn-outline-primary">
                            عرض / تحميل
                        </a>
                    </td>
                    <td>{{ $doc->created_at->format('Y-m-d') }}</td>
                    <td>
                        <form action="{{ route('documents.destroy', $doc->id) }}"
                              method="POST"
                              class="d-inline"
                              onsubmit="return confirm('هل تريد حذف هذا المرفق؟');">

                            @csrf
                            @method('DELETE')

                            <input type="hidden" name="redirect_to" value="driver_edit">
                            <input type="hidden" name="driver_id" value="{{ $driver->id }}">

                            <button class="btn btn-sm btn-danger">حذف</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="4">لا توجد مرفقات لهذا السائق.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

@endsection
