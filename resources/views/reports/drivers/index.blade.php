@extends('layout.layout')

@section('content')

<div class="page-title mb-3">
    <i class="bi bi-person-badge" style="font-size: 1.8rem; margin-left: 6px;"></i>
    <span style="font-size: 2rem; font-weight: 700;">سجلات السائقين</span>
</div>

{{-- ===========================
        البطاقات
=========================== --}}
<div class="row mb-4">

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
        الفلاتر
=========================== --}}
<form method="GET" id="driversFilterForm" class="card p-3 shadow-sm mb-4">

    <div class="row">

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

        <div class="col-md-3 mb-2">
            <label class="fw-bold">حالة الوثائق</label>
            <select name="doc_status" class="form-select">
                <option value="">الكل</option>
                <option value="سارية"   {{ request('doc_status') == 'سارية' ? 'selected' : '' }}>سارية</option>
                <option value="أوشكت"   {{ request('doc_status') == 'أوشكت' ? 'selected' : '' }}>أوشكت</option>
                <option value="منتهية" {{ request('doc_status') == 'منتهية' ? 'selected' : '' }}>منتهية</option>
            </select>
        </div>

        <div class="col-md-3 mb-2">
            <label class="fw-bold">من تاريخ</label>
            <input type="date" name="from" class="form-control" value="{{ request('from') }}">
        </div>

        <div class="col-md-3 mb-2">
            <label class="fw-bold">إلى تاريخ</label>
            <input type="date" name="to" class="form-control" value="{{ request('to') }}">
        </div>

    </div>

    <div class="mt-3 text-end">
        <button class="btn btn-primary fw-bold px-4">
            <i class="bi bi-search"></i> بحث
        </button>

        <a href="{{ route('drivers.report') }}" class="btn btn-secondary fw-bold px-4">
            <i class="bi bi-x-circle"></i> مسح
        </a>
    </div>

</form>

{{-- ===========================
        أزرار الطباعة والتصدير
=========================== --}}
<div class="d-flex justify-content-end gap-2 mb-3">
    <button id="printDrivers" class="btn btn-success fw-bold">
        <i class="bi bi-printer"></i> طباعة
    </button>

    <button id="exportDrivers" class="btn btn-outline-primary fw-bold">
        <i class="bi bi-file-earmark-excel"></i> Excel
    </button>
</div>

{{-- ===========================
        الجدول
=========================== --}}
<div class="card p-4 shadow-sm">

    <h5 class="fw-bold mb-3">قائمة السائقين</h5>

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
            </tr>
        </thead>

        <tbody>
            @foreach($drivers as $driver)
            <tr>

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

            </tr>
            @endforeach
        </tbody>

    </table>

</div>

{{-- ===========================
        سكربت الطباعة والتصدير
=========================== --}}
<script>
    document.getElementById('printDrivers').addEventListener('click', function () {

        let params = new URLSearchParams(window.location.search);
        let url = "{{ route('drivers.report.print') }}";

        if (params.toString().length > 0) {
            url += "?" + params.toString();
        }

        window.location.href = url;
    });

    document.getElementById('exportDrivers').addEventListener('click', function () {

        let params = new URLSearchParams(window.location.search);
        let url = "{{ route('drivers.report.export') }}";

        if (params.toString().length > 0) {
            url += "?" + params.toString();
        }

        window.location.href = url;
    });
</script>

@endsection
