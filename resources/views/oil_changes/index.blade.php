@extends('layout.layout')

@section('content')

<div class="page-title mb-3">
    <i class="bi bi-droplet-half" style="font-size: 1.8rem; margin-left: 6px;"></i>
    <span style="font-size: 2rem; font-weight: 700;">سجلات غيار الزيت</span>
</div>

{{-- ===========================
        Dashboard Cards
=========================== --}}
<div class="row mb-4">

    <div class="col-md-3">
        <div class="card p-3 shadow-sm text-center" style="border-left: 6px solid #6f42c1;">
            <h6 class="fw-bold" style="color:#6f42c1;">
                <i class="bi bi-collection-fill"></i> إجمالي السجلات
            </h6>
            <div class="fs-4 fw-bold" style="color:#6f42c1;">
                {{ $oilChanges->count() }}
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card p-3 shadow-sm text-center" style="border-left: 6px solid #dc3545;">
            <h6 class="fw-bold text-danger">
                <i class="bi bi-x-octagon-fill"></i> وجب التغيير
            </h6>
            <div class="fs-4 fw-bold text-danger">
                {{ $must_change ?? 0 }}
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card p-3 shadow-sm text-center" style="border-left: 6px solid #fd7e14;">
            <h6 class="fw-bold text-warning">
                <i class="bi bi-exclamation-triangle-fill"></i> قرب موعد التغيير
            </h6>
            <div class="fs-4 fw-bold text-warning">
                {{ $soon_change ?? 0 }}
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card p-3 shadow-sm text-center" style="border-left: 6px solid #198754;">
            <h6 class="fw-bold text-success">
                <i class="bi bi-check-circle-fill"></i> ساري
            </h6>
            <div class="fs-4 fw-bold text-success">
                {{ $valid_change ?? 0 }}
            </div>
        </div>
    </div>

</div>

{{-- ===========================
        Filters
=========================== --}}
<form method="GET" class="card p-3 shadow-sm mb-4">

    <div class="row">

        {{-- فلتر رقم المركبة --}}
        <div class="col-md-4 mb-2">
            <label class="fw-bold">رقم المركبة</label>
            <select name="vehicle_id" class="form-select">
                <option value="">الكل</option>
                @foreach($vehicles as $v)
                    <option value="{{ $v->id }}" {{ request('vehicle_id') == $v->id ? 'selected' : '' }}>
                        {{ $v->operational_number }}
                    </option>
                @endforeach
            </select>
        </div>

        {{-- فلتر حالة الغيار --}}
        <div class="col-md-4 mb-2">
            <label class="fw-bold">حالة الغيار</label>
            <select name="status" class="form-select">
                <option value="">الكل</option>
                <option value="must"  {{ request('status') == 'must' ? 'selected' : '' }}>وجب التغيير</option>
                <option value="soon"  {{ request('status') == 'soon' ? 'selected' : '' }}>قرب موعد التغيير</option>
                <option value="valid" {{ request('status') == 'valid' ? 'selected' : '' }}>ساري</option>
            </select>
        </div>

    </div>

    <div class="mt-3 text-end">
        <button class="btn btn-primary fw-bold px-4">
            <i class="bi bi-search"></i> بحث
        </button>

        <a href="{{ route('oil_changes.index') }}" class="btn btn-secondary fw-bold px-4">
            <i class="bi bi-x-circle"></i> مسح
        </a>
    </div>

</form>

{{-- ===========================
        Table
=========================== --}}
<div class="card p-4 shadow-sm">

    <div class="d-flex justify-content-between mb-3">

        <h5 class="fw-bold mb-0">قائمة غيار الزيت</h5>

        <div class="d-flex gap-2">

            <a href="{{ route('oil_changes.settings') }}"
               class="btn btn-light border fw-bold"
               style="border-radius: 50%; width: 42px; height: 42px; display:flex; align-items:center; justify-content:center;"
               title="إعدادات الزيت">
                <i class="bi bi-gear-fill" style="font-size: 1.2rem; color:#6f42c1;"></i>
            </a>

            <a href="{{ route('oil_changes.create') }}" class="btn btn-success fw-bold">
                <i class="bi bi-plus-circle"></i> إضافة غيار زيت
            </a>

        </div>

    </div>

    <table class="table table-hover align-middle">
        <thead class="table-dark">
            <tr>
                <th>رقم المركبة</th>
                <th>نوع الزيت</th>
                <th>الكمية</th>
                <th>العداد</th>
                <th>الحالة</th>
                <th width="180">الإجراءات</th>
            </tr>
        </thead>

        <tbody>
            @foreach($oilChanges as $oc)

            @php
                if ($oc->expected_change_date) {

                    $days = now()->diffInDays(Carbon\Carbon::parse($oc->expected_change_date), false);

                    if ($days <= 0) {
                        $color = 'text-danger fw-bold';
                        $status = 'وجب التغيير';
                    } elseif ($days <= 7) {
                        $color = 'text-warning fw-bold';
                        $status = 'قرب موعد التغيير';
                    } else {
                        $color = 'text-success fw-bold';
                        $status = 'ساري';
                    }

                } else {
                    $color = 'text-muted';
                    $status = 'غير محدد';
                }
            @endphp

            <tr>
                <td>{{ $oc->vehicle?->operational_number ?? '—' }}</td>

                <td>{{ $oc->oilType?->name }}</td>

                <td>
                    {{ $oc->oil_quantity_used }}
                    {{ $oc->unit == 'liter' ? 'لتر' : 'برميل' }}
                    <span class="text-muted">({{ $oc->oil_quantity_liters }} لتر)</span>
                </td>

                <td>{{ $oc->mileage_at_change }} كم</td>

                <td class="{{ $color }}">
                    <i class="bi bi-circle-fill" style="font-size: 0.7rem;"></i>
                    {{ $status }}
                    <br>
                    <small class="text-muted">({{ $oc->expected_change_date ?? '—' }})</small>
                </td>

                <td>
                    <a href="{{ route('oil_changes.show', $oc) }}" class="btn btn-sm btn-primary">
                        <i class="bi bi-eye"></i>
                    </a>

                    <a href="{{ route('oil_changes.edit', $oc) }}" class="btn btn-sm btn-warning">
                        <i class="bi bi-pencil"></i>
                    </a>

                    <form action="{{ route('oil_changes.destroy', $oc) }}" method="POST" class="d-inline">
                        @csrf @method('DELETE')
                        <button class="btn btn-sm btn-danger" onclick="return confirm('هل أنت متأكد من الحذف؟')">
                            <i class="bi bi-trash"></i>
                        </button>
                    </form>
                </td>

            </tr>
            @endforeach
        </tbody>

    </table>

</div>

@endsection
