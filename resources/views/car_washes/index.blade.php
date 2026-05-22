@extends('layout.layout')

@section('content')

<div class="page-title mb-3">
    <i class="bi bi-droplet-half" style="font-size: 1.8rem; margin-left: 6px;"></i>
    <span style="font-size: 2rem; font-weight: 700;">سجلات غسيل المركبات</span>
</div>

{{-- ===========================
        Dashboard Cards
=========================== --}}
<div class="row mb-4">

    {{-- إجمالي السجلات --}}
    <div class="col-md-3">
        <div class="card p-3 shadow-sm text-center" style="border-left: 6px solid #6f42c1;">
            <h6 class="fw-bold" style="color:#6f42c1;">
                <i class="bi bi-collection-fill"></i> إجمالي السجلات
            </h6>
            <div class="fs-4 fw-bold" style="color:#6f42c1;">
                {{ $washes->count() }}
            </div>
        </div>
    </div>

    {{-- المتأخرة --}}
    <div class="col-md-3">
        <div class="card p-3 shadow-sm text-center" style="border-left: 6px solid #dc3545;">
            <h6 class="fw-bold text-danger">
                <i class="bi bi-x-octagon-fill"></i> غسيل متأخر
            </h6>
            <div class="fs-4 fw-bold text-danger">
                {{ $late_count ?? 0 }}
            </div>
        </div>
    </div>

    {{-- القريبة --}}
    <div class="col-md-3">
        <div class="card p-3 shadow-sm text-center" style="border-left: 6px solid #fd7e14;">
            <h6 class="fw-bold text-warning">
                <i class="bi bi-exclamation-triangle-fill"></i> غسيل قريب
            </h6>
            <div class="fs-4 fw-bold text-warning">
                {{ $soon_count ?? 0 }}
            </div>
        </div>
    </div>

    {{-- المكتملة --}}
    <div class="col-md-3">
        <div class="card p-3 shadow-sm text-center" style="border-left: 6px solid #198754;">
            <h6 class="fw-bold text-success">
                <i class="bi bi-check-circle-fill"></i> مكتملة
            </h6>
            <div class="fs-4 fw-bold text-success">
                {{ $completed_count ?? 0 }}
            </div>
        </div>
    </div>

</div>

{{-- ===========================
        Table + Buttons
=========================== --}}
<div class="card p-4 shadow-sm">

    <div class="d-flex justify-content-between mb-3">

        <h5 class="fw-bold mb-0">قائمة عمليات الغسيل</h5>

        <a href="{{ route('car_washes.create') }}" class="btn btn-success fw-bold">
            <i class="bi bi-plus-circle"></i> إضافة عملية غسيل
        </a>

    </div>

    <table class="table table-hover align-middle">
        <thead class="table-dark">
            <tr>
                <th>المركبة</th>
                <th>التاريخ</th>
                <th>النوع</th>
                <th>التكلفة</th>
                <th>الحالة</th>
                <th width="180">الإجراءات</th>
            </tr>
        </thead>

        <tbody>
            @foreach($washes as $wash)

            @php
                $days = now()->diffInDays($wash->date);

                if ($days >= 14) {
                    $color  = 'text-danger fw-bold';
                    $status = 'متأخر';
                    $bg     = '#dc3545';
                } elseif ($days >= 10) {
                    $color  = 'text-warning fw-bold';
                    $status = 'قريب';
                    $bg     = '#fd7e14';
                } else {
                    $color  = 'text-success fw-bold';
                    $status = 'جديـد';
                    $bg     = '#198754';
                }
            @endphp

            <tr>
                {{-- الرقم التشغيلي بدل رقم اللوحة --}}
                <td>{{ $wash->vehicle?->operational_number ?? '—' }}</td>

                <td class="{{ $color }}">
                    <i class="bi bi-calendar-event"></i>
                    {{ $wash->date }}
                </td>

                <td>
                    @if($wash->type == 'manual')
                        غسيل يدوي
                    @elseif($wash->type == 'automatic')
                        غسيل آلي
                    @else
                        تنظيف داخلي
                    @endif
                </td>

                <td>
                    {{ $wash->cost ? number_format($wash->cost, 2) . ' ريال' : '—' }}
                </td>

                {{-- الحالة --}}
                <td>
                    <span class="px-2 py-1 fw-bold"
                          style="background: {{ $bg }}; color:#fff; border-radius:4px; font-size:0.85rem;">
                        {{ $status }}
                    </span>
                </td>

                <td>
                    <a href="{{ route('car_washes.show', $wash) }}" class="btn btn-sm btn-primary">
                        <i class="bi bi-eye"></i>
                    </a>

                    <a href="{{ route('car_washes.edit', $wash) }}" class="btn btn-sm btn-warning">
                        <i class="bi bi-pencil"></i>
                    </a>

                    <form action="{{ route('car_washes.destroy', $wash) }}" method="POST" class="d-inline">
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
