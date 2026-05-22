@extends('layout.layout')

@section('content')

@php
// دالة واحدة فقط — لمنع Cannot redeclare
if (!function_exists('statusColor')) {
    function statusColor($date, $type = 'yearly') {
        if (!$date) return ['—', 'badge bg-secondary'];

        $days = now()->diffInDays($date, false);
        $threshold = $type == '3years' ? 60 : 30;

        if ($days <= 0) return ['منتهي', 'badge bg-danger text-white'];
        if ($days <= $threshold) return ['أوشك', 'badge bg-warning text-dark'];
        return ['ساري', 'badge bg-success text-white'];
    }
}
@endphp

<style>
    .page-title {
        font-size: 2rem;
        font-weight: 800;
        margin-bottom: 20px;
    }

    .filters-container {
        background: #f8f9fa;
        padding: 15px;
        border-radius: 8px;
        border: 1px solid #ddd;
    }

    .filters-container select {
        min-width: 160px;
        font-size: 14px;
    }

    table {
        font-size: 14px;
    }

    table th {
        background: #e9ecef !important;
        font-weight: 800;
        font-size: 15px;
        text-align: center;
    }

    table td {
        text-align: center;
        vertical-align: middle;
    }

    .field-label {
        color: #0d6efd;
        font-weight: 700;
    }
</style>

<div class="page-title no-print">
    <i class="bi bi-truck" style="font-size: 1.8rem; margin-left: 6px;"></i>
    تقرير المركبات
</div>

{{-- بطاقات الداشبورد --}}
<div class="row mb-4 no-print">

    {{-- منتهية الترخيص --}}
    <div class="col-md-2">
        <div class="card p-3 shadow-sm text-center" style="border-left: 6px solid #dc3545;">
            <h6 class="fw-bold text-danger">
                <i class="bi bi-x-octagon-fill"></i> منتهية الترخيص
            </h6>
            <div class="fs-4 fw-bold text-danger">
                {{ $rows->filter(fn($v) => now()->diffInDays($v['license_expiry_date'], false) <= 0)->count() }}
            </div>
        </div>
    </div>

    {{-- منتهية التأمين --}}
    <div class="col-md-2">
        <div class="card p-3 shadow-sm text-center" style="border-left: 6px solid #ff4d4d;">
            <h6 class="fw-bold" style="color:#ff4d4d;">
                <i class="bi bi-shield-fill-exclamation"></i> منتهية التأمين
            </h6>
            <div class="fs-4 fw-bold" style="color:#ff4d4d;">
                {{ $rows->filter(fn($v) => now()->diffInDays($v['insurance_expiry'], false) <= 0)->count() }}
            </div>
        </div>
    </div>

    {{-- منتهية الفحص --}}
    <div class="col-md-2">
        <div class="card p-3 shadow-sm text-center" style="border-left: 6px solid #ff8800;">
            <h6 class="fw-bold text-warning">
                <i class="bi bi-clipboard-x-fill"></i> منتهية الفحص
            </h6>
            <div class="fs-4 fw-bold text-warning">
                {{ $rows->filter(fn($v) => now()->diffInDays($v['periodic_inspection'], false) <= 0)->count() }}
            </div>
        </div>
    </div>

    {{-- منتهية التشغيل --}}
    <div class="col-md-2">
        <div class="card p-3 shadow-sm text-center" style="border-left: 6px solid #ff6f00;">
            <h6 class="fw-bold" style="color:#ff6f00;">
                <i class="bi bi-card-text"></i> منتهية التشغيل
            </h6>
            <div class="fs-4 fw-bold" style="color:#ff6f00;">
                {{ $rows->filter(fn($v) => now()->diffInDays($v['operation_card_expiry'], false) <= 0)->count() }}
            </div>
        </div>
    </div>

    {{-- نشطة --}}
    <div class="col-md-2">
        <div class="card p-3 shadow-sm text-center" style="border-left: 6px solid #198754;">
            <h6 class="fw-bold text-success">
                <i class="bi bi-check-circle-fill"></i> نشطة
            </h6>
            <div class="fs-4 fw-bold text-success">
                {{ $rows->filter(fn($v) => in_array(trim($v['status']), ['active','جاهزة']))->count() }}
            </div>
        </div>
    </div>

    {{-- خارج الخدمة --}}
    <div class="col-md-2">
        <div class="card p-3 shadow-sm text-center" style="border-left: 6px solid #6c757d;">
            <h6 class="fw-bold text-secondary">
                <i class="bi bi-slash-circle-fill"></i> خارج الخدمة
            </h6>
            <div class="fs-4 fw-bold text-secondary">
                {{ $rows->filter(fn($v) => in_array(trim($v['status']), ['inactive','متوقفة']))->count() }}
            </div>
        </div>
    </div>

</div>

{{-- الفلاتر --}}
<div class="filters-container mb-4 no-print">

<form method="GET" action="{{ route('reports.vehicles') }}" class="row g-2">

        <div class="col-md-2">
            <select name="operational_number" class="form-select">
                <option value="">الرقم التشغيلي</option>
                @foreach(\App\Models\Vehicle::orderBy('operational_number')->get() as $v)
                    <option value="{{ $v->operational_number }}"
                        {{ request('operational_number') == $v->operational_number ? 'selected' : '' }}>
                        {{ $v->operational_number }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="col-md-2">
            <select name="branch" class="form-select">
                <option value="">الفرع</option>
                @foreach(\App\Models\Vehicle::select('branch')->distinct()->get() as $b)
                    @if($b->branch)
                        <option value="{{ $b->branch }}" {{ request('branch') == $b->branch ? 'selected' : '' }}>
                            {{ $b->branch }}
                        </option>
                    @endif
                @endforeach
            </select>
        </div>

        <div class="col-md-2">
            <select name="route_line" class="form-select">
                <option value="">خط السير</option>
                @foreach(\App\Models\Vehicle::select('route_line')->distinct()->get() as $r)
                    @if($r->route_line)
                        <option value="{{ $r->route_line }}" {{ request('route_line') == $r->route_line ? 'selected' : '' }}>
                            {{ $r->route_line }}
                        </option>
                    @endif
                @endforeach
            </select>
        </div>

        <div class="col-md-2">
            <select name="driver_id" class="form-select">
                <option value="">السائق</option>
                @foreach(\App\Models\Driver::all() as $d)
                    <option value="{{ $d->id }}" {{ request('driver_id') == $d->id ? 'selected' : '' }}>
                        {{ $d->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="col-md-2">
            <select name="document_status" class="form-select">
                <option value="">حالة المستندات</option>
                <option value="valid"   {{ request('document_status') == 'valid' ? 'selected' : '' }}>سارية</option>
                <option value="expired" {{ request('document_status') == 'expired' ? 'selected' : '' }}>منتهية</option>
            </select>
        </div>

        <div class="col-md-2">
            <button class="btn btn-primary w-100">تطبيق الفلتر</button>
        </div>

    </form>

</div>

{{-- أزرار الطباعة والتصدير --}}
<div class="d-flex justify-content-end gap-2 mb-3 no-print">
    <button id="printNow" class="btn btn-success">
        <i class="bi bi-printer"></i> طباعة
    </button>

    <button id="exportExcel" class="btn btn-outline-primary">
        <i class="bi bi-file-earmark-excel"></i> Excel
    </button>
</div>

{{-- جدول المركبات --}}
<div class="card shadow-sm">
    <div class="card-body p-0">

        <table class="table table-bordered mb-0">
            <thead class="table-dark">
                <tr>
                    <th style="width:40px">م</th>
                    <th>رقم اللوحة</th>
                    <th>الموديل</th>
                    <th>سنة الصنع</th>
                    <th>السائق</th>
                    <th>الفرع</th>
                    <th>خط السير</th>
                    <th>الحالة</th>
                    <th>الرقم التشغيلي</th>
                </tr>
            </thead>

            <tbody>
                @foreach($rows as $i => $row)

                    {{-- الصف الأول --}}
                    <tr style="background:#f8f9fa;">
                        <td rowspan="2">{{ $i+1 }}</td>
                        <td>{{ $row['plate_number'] }}</td>
                        <td>{{ $row['model'] }}</td>
                        <td>{{ $row['year'] }}</td>
                        <td>{{ $row['driver_id'] }}</td>
                        <td>{{ $row['branch'] }}</td>
                        <td>{{ $row['route_line'] }}</td>
                        <td>{{ $row['status'] }}</td>
                        <td>{{ $row['operational_number'] }}</td>
                    </tr>

                    {{-- الصف الثاني --}}
                    @php
                        [$licTxt, $licColor] = statusColor($row['license_expiry_date'], '3years');
                        [$insTxt, $insColor] = statusColor($row['insurance_expiry']);
                        [$perTxt, $perColor] = statusColor($row['periodic_inspection']);
                        [$opTxt, $opColor] = statusColor($row['operation_card_expiry']);

                        $cards = 0;
                        foreach ([$licTxt, $insTxt, $perTxt, $opTxt] as $txt) {
                            if ($txt === 'ساري') $cards++;
                        }
                    @endphp

                    <tr>
                        <td colspan="2">
                            <span class="field-label">الشاصي:</span>
                            {{ $row['chassis_number'] }}
                        </td>

                        {{-- الترخيص --}}
                        <td>
                            <span class="px-2 py-1 fw-bold {{ $licColor }}">{{ $licTxt }}</span>
                            <div style="font-size:0.75rem; color:#6c757d;">{{ $row['license_expiry_date'] }}</div>
                        </td>

                        {{-- التأمين --}}
                        <td>
                            <span class="px-2 py-1 fw-bold {{ $insColor }}">{{ $insTxt }}</span>
                            <div style="font-size:0.75rem; color:#6c757d;">{{ $row['insurance_expiry'] }}</div>
                        </td>

                        {{-- الفحص --}}
                        <td>
                            <span class="px-2 py-1 fw-bold {{ $perColor }}">{{ $perTxt }}</span>
                            <div style="font-size:0.75rem; color:#6c757d;">{{ $row['periodic_inspection'] }}</div>
                        </td>

                        {{-- بطاقة التشغيل --}}
                        <td>
                            <span class="px-2 py-1 fw-bold {{ $opColor }}">{{ $opTxt }}</span>
                            <div style="font-size:0.75rem; color:#6c757d;">{{ $row['operation_card_expiry'] }}</div>
                        </td>

                        {{-- البطاقات --}}
                        <td>
                            <span class="field-label">البطاقات:</span>
                            <span class="badge bg-info text-dark">{{ $cards }} بطاقات</span>
                        </td>
                    </tr>

                @endforeach
            </tbody>

        </table>

    </div>
</div>

{{-- سكربت الطباعة والتصدير --}}
<script>
    document.getElementById('printNow').addEventListener('click', function () {

        // خذ الفلاتر من رابط الصفحة وليس من الفورم
        let params = new URLSearchParams(window.location.search);
        let url = "{{ route('reports.vehicles.print') }}";

        if (params.toString().length > 0) {
            url += "?" + params.toString();
        }

        window.location.href = url;
    });

    document.getElementById('exportExcel').addEventListener('click', function () {

        // خذ الفلاتر من رابط الصفحة وليس من الفورم
        let params = new URLSearchParams(window.location.search);
        let url = "{{ route('reports.vehicles.export') }}";

        if (params.toString().length > 0) {
            url += "?" + params.toString();
        }

        window.location.href = url;
    });
</script>


@endsection
