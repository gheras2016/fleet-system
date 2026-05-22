@extends('layout.layout')

@section('content')

@php
function statusColor($date, $type = 'yearly') {
    if (!$date) return ['—', 'badge bg-secondary'];

    $days = now()->diffInDays($date, false);
    $threshold = $type == '3years' ? 60 : 30;

    if ($days <= 0) return ['منتهي', 'badge bg-danger text-white'];
    if ($days <= $threshold) return ['أوشك', 'badge bg-warning text-dark'];
    return ['ساري', 'badge bg-success text-white'];
}
@endphp

<div class="page-title mb-3">
    <i class="bi bi-truck" style="font-size: 1.8rem; margin-left: 6px;"></i>
    <span style="font-size: 2rem; font-weight: 700;">المركبات</span>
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
        Dashboard Cards
=========================== --}}
<div class="row mb-4">

    <div class="col-md-2">
        <div class="card p-3 shadow-sm text-center" style="border-left: 6px solid #dc3545;">
            <h6 class="fw-bold text-danger"><i class="bi bi-x-octagon-fill"></i> منتهية الترخيص</h6>
            <div class="fs-4 fw-bold text-danger">
                {{ $vehicles->filter(fn($v) => now()->diffInDays($v->license_expiry_date, false) <= 0)->count() }}
            </div>
        </div>
    </div>

    <div class="col-md-2">
        <div class="card p-3 shadow-sm text-center" style="border-left: 6px solid #ff4d4d;">
            <h6 class="fw-bold" style="color:#ff4d4d;"><i class="bi bi-shield-fill-exclamation"></i> منتهية التأمين</h6>
            <div class="fs-4 fw-bold" style="color:#ff4d4d;">
                {{ $vehicles->filter(fn($v) => now()->diffInDays($v->insurance_expiry, false) <= 0)->count() }}
            </div>
        </div>
    </div>

    <div class="col-md-2">
        <div class="card p-3 shadow-sm text-center" style="border-left: 6px solid #ff8800;">
            <h6 class="fw-bold text-warning"><i class="bi bi-clipboard-x-fill"></i> منتهية الفحص</h6>
            <div class="fs-4 fw-bold text-warning">
                {{ $vehicles->filter(fn($v) => now()->diffInDays($v->periodic_inspection, false) <= 0)->count() }}
            </div>
        </div>
    </div>

    <div class="col-md-2">
        <div class="card p-3 shadow-sm text-center" style="border-left: 6px solid #ff6f00;">
            <h6 class="fw-bold" style="color:#ff6f00;"><i class="bi bi-card-text"></i> منتهية التشغيل</h6>
            <div class="fs-4 fw-bold" style="color:#ff6f00;">
                {{ $vehicles->filter(fn($v) => now()->diffInDays($v->operation_card_expiry, false) <= 0)->count() }}
            </div>
        </div>
    </div>

    <div class="col-md-2">
        <div class="card p-3 shadow-sm text-center" style="border-left: 6px solid #198754;">
            <h6 class="fw-bold text-success"><i class="bi bi-check-circle-fill"></i> نشطة</h6>
            <div class="fs-4 fw-bold text-success">
                {{ $vehicles->where('status', 'active')->count() }}
            </div>
        </div>
    </div>

    <div class="col-md-2">
        <div class="card p-3 shadow-sm text-center" style="border-left: 6px solid #6c757d;">
            <h6 class="fw-bold text-secondary"><i class="bi bi-slash-circle-fill"></i> خارج الخدمة</h6>
            <div class="fs-4 fw-bold text-secondary">
                {{ $vehicles->where('status', 'inactive')->count() }}
            </div>
        </div>
    </div>

</div>

{{-- ===========================
        الفلاتر
=========================== --}}
<div class="card p-3 shadow-sm mb-4">

    <form method="GET" action="{{ route('vehicles.index') }}">

        <div class="row g-2">

            <div class="col-md-2">
                <label class="form-label fw-bold">الرقم التشغيلي</label>
                <select name="operational_number" class="form-select">
                    <option value="">— الكل —</option>
                    @foreach($operationalNumbers as $op)
                        <option value="{{ $op }}" {{ request('operational_number') == $op ? 'selected' : '' }}>
                            {{ $op }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-2">
                <label class="form-label fw-bold">الفرع</label>
                <select name="branch_id" class="form-select">
                    <option value="">— الكل —</option>
                    @foreach($branches as $branch)
                        <option value="{{ $branch->id }}" {{ request('branch_id') == $branch->id ? 'selected' : '' }}>
                            {{ $branch->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-2">
                <label class="form-label fw-bold">السائق</label>
                <select name="driver" class="form-select">
                    <option value="">— الكل —</option>
                    @foreach($drivers as $driver)
                        <option value="{{ $driver->id }}" {{ request('driver') == $driver->id ? 'selected' : '' }}>
                            {{ $driver->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-2">
                <label class="form-label fw-bold">حالة المستندات</label>
                <select name="status_scope" class="form-select">
                    <option value="">— الكل —</option>
                    <option value="expired" {{ request('status_scope')=='expired'?'selected':'' }}>منتهي</option>
                    <option value="soon"    {{ request('status_scope')=='soon'?'selected':'' }}>أوشك</option>
                    <option value="valid"   {{ request('status_scope')=='valid'?'selected':'' }}>ساري</option>
                </select>
            </div>

        </div>

        <div class="mt-3 d-flex gap-2">
            <button class="btn btn-primary fw-bold px-4">
                <i class="bi bi-search"></i> بحث
            </button>

            <a href="{{ route('vehicles.index') }}" class="btn btn-secondary fw-bold px-4">
                <i class="bi bi-x-circle"></i> مسح
            </a>
        </div>

    </form>

</div>

{{-- ===========================
        جدول المركبات
=========================== --}}
<div class="card p-4 shadow-sm">

    <div class="d-flex justify-content-between mb-3">
        <h5 class="fw-bold mb-0">قائمة المركبات</h5>

        <div class="d-flex gap-2">

            {{-- ⭐ زر استيراد المركبات (Modal) --}}
            <button class="btn btn-primary fw-bold" data-bs-toggle="modal" data-bs-target="#importModal">
                <i class="bi bi-upload"></i> استيراد المركبات
            </button>

            {{-- ⭐ زر إضافة مركبة --}}
            <a href="{{ route('vehicles.create') }}" class="btn btn-success fw-bold">
                <i class="bi bi-plus-circle"></i> إضافة مركبة
            </a>

        </div>
    </div>

    <table class="table table-hover align-middle text-center">
        <thead class="table-dark">
            <tr>
                <th>الرقم التشغيلي</th>
                <th>الفرع</th>
                <th>السائق</th>
                <th>الترخيص</th>
                <th>التأمين</th>
                <th>الفحص الدوري</th>
                <th>بطاقة التشغيل</th>
                <th width="180">الإجراءات</th>
            </tr>
        </thead>

        <tbody>

        @foreach($vehicles as $v)

            @php
                [$licTxt, $licColor] = statusColor($v->license_expiry_date, '3years');
                [$insTxt, $insColor] = statusColor($v->insurance_expiry);
                [$perTxt, $perColor] = statusColor($v->periodic_inspection);
                [$opTxt, $opColor] = statusColor($v->operation_card_expiry);
            @endphp

            <tr>
                <td><strong>{{ $v->operational_number ?? '—' }}</strong></td>

                <td>{{ $v->branch?->name ?? '—' }}</td>

                <td>{{ $v->driver?->name ?? '—' }}</td>

                {{-- الترخيص --}}
                <td>
                    <span class="px-2 py-1 fw-bold"
                          style="background: {{ str_contains($licColor,'danger') ? '#dc3545' : (str_contains($licColor,'warning') ? '#fd7e14' : '#198754') }};
                                 color:#fff; border-radius:4px; font-size:0.85rem;">
                        {{ $licTxt }}
                    </span>

                    <div style="font-size:0.75rem; color:#6c757d; margin-top:3px;">
                        {{ $v->license_expiry_date ?? '—' }}
                    </div>
                </td>

                {{-- التأمين --}}
                <td>
                    <span class="px-2 py-1 fw-bold"
                          style="background: {{ str_contains($insColor,'danger') ? '#dc3545' : (str_contains($insColor,'warning') ? '#fd7e14' : '#198754') }};
                                 color:#fff; border-radius:4px; font-size:0.85rem;">
                        {{ $insTxt }}
                    </span>

                    <div style="font-size:0.75rem; color:#6c757d; margin-top:3px;">
                        {{ $v->insurance_expiry ?? '—' }}
                    </div>
                </td>

                {{-- الفحص الدوري --}}
                <td>
                    <span class="px-2 py-1 fw-bold"
                          style="background: {{ str_contains($perColor,'danger') ? '#dc3545' : (str_contains($perColor,'warning') ? '#fd7e14' : '#198754') }};
                                 color:#fff; border-radius:4px; font-size:0.85rem;">
                        {{ $perTxt }}
                    </span>

                    <div style="font-size:0.75rem; color:#6c757d; margin-top:3px;">
                        {{ $v->periodic_inspection ?? '—' }}
                    </div>
                </td>

                {{-- بطاقة التشغيل --}}
                <td>
                    <span class="px-2 py-1 fw-bold"
                          style="background: {{ str_contains($opColor,'danger') ? '#dc3545' : (str_contains($opColor,'warning') ? '#fd7e14' : '#198754') }};
                                 color:#fff; border-radius:4px; font-size:0.85rem;">
                        {{ $opTxt }}
                    </span>

                    <div style="font-size:0.75rem; color:#6c757d; margin-top:3px;">
                        {{ $v->operation_card_expiry ?? '—' }}
                    </div>
                </td>

                <td class="text-center">

                    <a href="{{ route('vehicles.show', $v) }}" 
                       class="btn btn-sm text-white mx-0"
                       style="background:#0d6efd;" 
                       title="عرض">
                        <i class="bi bi-eye"></i>
                    </a>

                    <a href="{{ route('vehicles.edit', $v) }}" 
                       class="btn btn-sm btn-warning text-dark mx-0"
                       title="تعديل">
                        <i class="bi bi-pencil-square"></i>
                    </a>

                    <form action="{{ route('vehicles.destroy', $v) }}" 
                          method="POST" 
                          class="d-inline">
                        @csrf 
                        @method('DELETE')

                        <button class="btn btn-sm btn-danger mx-0"
                                onclick="return confirm('هل أنت متأكد من الحذف؟')" 
                                title="حذف">
                            <i class="bi bi-trash-fill"></i>
                        </button>
                    </form>

                </td>

            </tr>
        @endforeach

        </tbody>

    </table>

</div>

{{-- ===========================
        Modal: Import Vehicles
=========================== --}}
<div class="modal fade" id="importModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">

            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title fw-bold">
                    <i class="bi bi-upload"></i> استيراد المركبات
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <form action="{{ route('vehicles.import') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <div class="modal-body">

                    <label class="form-label fw-bold">اختر ملف Excel</label>
                    <input type="file" name="file" class="form-control" required>

                    <small class="text-muted d-block mt-2">
                        الصيغ المدعومة: XLSX, XLS
                    </small>

                </div>

                <div class="modal-footer">
                    <button type="submit" class="btn btn-primary fw-bold">
                        <i class="bi bi-check2-circle"></i> استيراد
                    </button>

                    <button type="button" class="btn btn-secondary fw-bold" data-bs-dismiss="modal">
                        إلغاء
                    </button>
                </div>

            </form>

        </div>
    </div>
</div>

@endsection
