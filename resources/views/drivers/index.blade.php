@extends('layout.layout')

@section('content')

<div class="page-title mb-3">
    <i class="bi bi-person-badge" style="font-size: 1.8rem; margin-left: 6px;"></i>
    <span style="font-size: 2rem; font-weight: 700;">سجلات السائقين</span>
</div>

{{-- ⭐⭐⭐ رسائل النجاح + الأخطاء الخاصة بالاستيراد ⭐⭐⭐ --}}
@if (session('success'))
    <div class="alert alert-success">{!! session('success') !!}</div>
@endif

@if (session('import_errors'))
    <div class="alert alert-danger">
        <ul class="mb-0">
            @foreach (session('import_errors') as $err)
                <li>{{ $err }}</li>
            @endforeach
        </ul>
    </div>
@endif

{{-- ===========================
        البطاقات
=========================== --}}
<div class="row mb-4">

    {{-- إجمالي السائقين --}}
    <div class="col-md-2">
        <div class="card p-2 shadow-sm text-center" style="border-left: 6px solid #6f42c1;">
            <h6 class="fw-bold" style="color:#6f42c1; font-size: 0.9rem;">
                <i class="bi bi-people-fill"></i> إجمالي
            </h6>
            <div class="fs-4 fw-bold" style="color:#6f42c1;">
                {{ $drivers->count() }}
            </div>
        </div>
    </div>

    {{-- رخص منتهية --}}
    <div class="col-md-2">
        <div class="card p-2 shadow-sm text-center" style="border-left: 6px solid #dc3545;">
            <h6 class="fw-bold text-danger" style="font-size: 0.9rem;">
                <i class="bi bi-x-octagon-fill"></i> رخص منتهية
            </h6>
            <div class="fs-4 fw-bold text-danger">
                {{ $expired_count }}
            </div>
        </div>
    </div>

    {{-- رخص قريبة --}}
    <div class="col-md-2">
        <div class="card p-2 shadow-sm text-center" style="border-left: 6px solid #fd7e14;">
            <h6 class="fw-bold text-warning" style="font-size: 0.9rem;">
                <i class="bi bi-exclamation-triangle-fill"></i> رخص قريبة
            </h6>
            <div class="fs-4 fw-bold text-warning">
                {{ $soon_count }}
            </div>
        </div>
    </div>

    {{-- رخص سارية --}}
    <div class="col-md-2">
        <div class="card p-2 shadow-sm text-center" style="border-left: 6px solid #198754;">
            <h6 class="fw-bold text-success" style="font-size: 0.9rem;">
                <i class="bi bi-check-circle-fill"></i> رخص سارية
            </h6>
            <div class="fs-4 fw-bold text-success">
                {{ $valid_count }}
            </div>
        </div>
    </div>

    {{-- هويات منتهية --}}
    <div class="col-md-2">
        <div class="card p-2 shadow-sm text-center" style="border-left: 6px solid #dc3545;">
            <h6 class="fw-bold text-danger" style="font-size: 0.9rem;">
                <i class="bi bi-person-x-fill"></i> هويات منتهية
            </h6>
            <div class="fs-4 fw-bold text-danger">
                {{ $expired_id }}
            </div>
        </div>
    </div>

    {{-- هويات قريبة --}}
    <div class="col-md-2">
        <div class="card p-2 shadow-sm text-center" style="border-left: 6px solid #fd7e14;">
            <h6 class="fw-bold text-warning" style="font-size: 0.9rem;">
                <i class="bi bi-person-exclamation"></i> هويات قريبة
            </h6>
            <div class="fs-4 fw-bold text-warning">
                {{ $soon_id }}
            </div>
        </div>
    </div>

</div>

{{-- ===========================
        الفلتر
=========================== --}}
<form method="GET" class="card p-3 shadow-sm mb-4">

    <div class="row">

        {{-- الاسم --}}
        <div class="col-md-3 mb-2">
            <label class="fw-bold">الاسم</label>
            <select name="name" class="form-select">
                <option value="">الكل</option>
                @foreach($allNames as $name)
                    <option value="{{ $name }}" {{ request('name') == $name ? 'selected' : '' }}>
                        {{ $name }}
                    </option>
                @endforeach
            </select>
        </div>

        {{-- حالة الوثائق --}}
        <div class="col-md-3 mb-2">
            <label class="fw-bold">حالة الوثائق</label>
            <select name="doc_status" class="form-select">
                <option value="">الكل</option>
                <option value="سارية"   {{ request('doc_status') == 'سارية' ? 'selected' : '' }}>سارية</option>
                <option value="أوشكت"   {{ request('doc_status') == 'أوشكت' ? 'selected' : '' }}>أوشكت</option>
                <option value="منتهية" {{ request('doc_status') == 'منتهية' ? 'selected' : '' }}>منتهية</option>
            </select>
        </div>

        {{-- من تاريخ --}}
        <div class="col-md-3 mb-2">
            <label class="fw-bold">من تاريخ</label>
            <input type="date" name="from" class="form-control" value="{{ request('from') }}">
        </div>

        {{-- إلى تاريخ --}}
        <div class="col-md-3 mb-2">
            <label class="fw-bold">إلى تاريخ</label>
            <input type="date" name="to" class="form-control" value="{{ request('to') }}">
        </div>

    </div>

    <div class="mt-3 text-end">
        <button class="btn btn-primary fw-bold px-4">
            <i class="bi bi-search"></i> بحث
        </button>

        <a href="{{ route('drivers.index') }}" class="btn btn-secondary fw-bold px-4">
            <i class="bi bi-x-circle"></i> مسح
        </a>
    </div>

</form>

{{-- ===========================
        الجدول
=========================== --}}
<div class="card p-4 shadow-sm">

    <div class="d-flex justify-content-between mb-3">
        <h5 class="fw-bold mb-0">قائمة السائقين</h5>

        <div class="d-flex gap-2">

            {{-- زر استيراد Excel --}}
            <button class="btn btn-primary fw-bold" data-bs-toggle="modal" data-bs-target="#importModal">
                <i class="bi bi-upload"></i> استيراد Excel
            </button>

            {{-- زر إضافة سائق --}}
            <a href="{{ route('drivers.create') }}" class="btn btn-success fw-bold">
                <i class="bi bi-plus-circle"></i> إضافة سائق جديد
            </a>

        </div>
    </div>

    <table class="table table-hover align-middle">
        <thead class="table-dark">
            <tr>
                <th>الصورة</th>
                <th>الاسم</th>
                <th>رقم الهوية</th>
                <th>حالة الهوية</th>
                <th>رقم الرخصة</th>
                <th>حالة الرخصة</th>
                <th>بطاقة التشغيل</th>
                <th width="180">الإجراءات</th>
            </tr>
        </thead>

        <tbody>
            @foreach($drivers as $driver)
            <tr>

                {{-- صورة السائق --}}
                <td>
                    @if(!empty($driver->driver_image) && file_exists(public_path($driver->driver_image)))
                        <img src="{{ asset($driver->driver_image) }}"
                             width="55" height="55"
                             class="rounded-circle shadow-sm"
                             style="object-fit: cover;">
                    @else
                        <span class="text-muted">—</span>
                    @endif
                </td>

                <td>{{ $driver->name }}</td>

                <td>{{ $driver->id_number }}</td>

                {{-- حالة الهوية --}}
                <td>
                    <span class="px-2 py-1 fw-bold"
                          style="background: {{ $driver->idColor }}; color:#fff; border-radius:4px; font-size:0.85rem;">
                        {{ $driver->idStatus }}
                    </span>

                    <div style="font-size:0.75rem; color:#6c757d; margin-top:3px;">
                        {{ $driver->id_expiry_date }}
                    </div>
                </td>

                <td>{{ $driver->license_number }}</td>

                {{-- حالة الرخصة --}}
                <td>
                    <span class="px-2 py-1 fw-bold"
                          style="background: {{ $driver->licenseColor }}; color:#fff; border-radius:4px; font-size:0.85rem;">
                        {{ $driver->licenseStatus }}
                    </span>

                    <div style="font-size:0.75rem; color:#6c757d; margin-top:3px;">
                        {{ $driver->license_expiry_date }}
                    </div>
                </td>

                {{-- بطاقة التشغيل --}}
                <td>
                    <span class="px-2 py-1 fw-bold"
                          style="background: {{ $driver->operationColor }}; color:#fff; border-radius:4px; font-size:0.85rem;">
                        {{ $driver->operationStatus }}
                    </span>

                    <div style="font-size:0.75rem; color:#6c757d; margin-top:3px;">
                        {{ $driver->operation_card_expiry }}
                    </div>
                </td>

                <td>
                    <a href="{{ route('drivers.show', $driver) }}" class="btn btn-sm btn-primary">
                        <i class="bi bi-eye"></i>
                    </a>

                    <a href="{{ route('drivers.edit', $driver) }}" class="btn btn-sm btn-warning">
                        <i class="bi bi-pencil"></i>
                    </a>

                    <form action="{{ route('drivers.destroy', $driver) }}" method="POST" class="d-inline">
                        @csrf @method('DELETE')
                        <button class="btn btn-sm btn-danger" onclick="return confirm('هل أنت متأكد؟')">
                            <i class="bi bi-trash"></i>
                        </button>
                    </form>
                </td>

            </tr>
            @endforeach
        </tbody>

    </table>

</div>

{{-- ===========================
        مودال استيراد Excel
=========================== --}}
<div class="modal fade" id="importModal" tabindex="-1">
    <div class="modal-dialog">
        <form action="{{ route('drivers.import') }}" method="POST" enctype="multipart/form-data" class="modal-content">
            @csrf

            <div class="modal-header">
                <h5 class="modal-title">استيراد بيانات السائقين</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body">

                <label class="fw-bold mb-2">اختر ملف Excel</label>
                <input type="file" name="file" class="form-control" required accept=".xlsx,.xls">

                <p class="text-muted mt-2" style="font-size: 0.85rem;">
                    يجب أن يكون الملف بصيغة Excel ويحتوي على الأعمدة المطلوبة.
                </p>

            </div>

            <div class="modal-footer">
                <button class="btn btn-primary fw-bold">استيراد</button>
            </div>

        </form>
    </div>
</div>

@endsection
