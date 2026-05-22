@extends('layout.layout')

@section('content')

<div class="page-title mb-3">
    <i class="bi bi-gear-wide-connected" style="font-size: 1.8rem; margin-left: 6px;"></i>
    <span style="font-size: 2rem; font-weight: 700;">قطع الغيار</span>
</div>

{{-- ===========================
        Dashboard Cards
=========================== --}}
<div class="row mb-4">

    {{-- إجمالي القطع --}}
    <div class="col-md-2">
        <div class="card p-3 shadow-sm text-center" style="border-left: 6px solid #6f42c1;">
            <h6 class="fw-bold" style="color:#6f42c1;">
                <i class="bi bi-box-seam"></i> إجمالي القطع
            </h6>
            <div class="fs-4 fw-bold" style="color:#6f42c1;">
                {{ $totalParts }}
            </div>
        </div>
    </div>

    {{-- منخفضة المخزون --}}
    <div class="col-md-2">
        <div class="card p-3 shadow-sm text-center" style="border-left: 6px solid #dc3545;">
            <h6 class="fw-bold text-danger">
                <i class="bi bi-exclamation-triangle-fill"></i> منخفضة المخزون
            </h6>
            <div class="fs-4 fw-bold text-danger">
                {{ $lowStock }}
            </div>
        </div>
    </div>

    {{-- قيمة المخزون --}}
    <div class="col-md-2">
        <div class="card p-3 shadow-sm text-center" style="border-left: 6px solid #198754;">
            <h6 class="fw-bold text-success">
                <i class="bi bi-cash-coin"></i> قيمة المخزون
            </h6>
            <div class="fs-4 fw-bold text-success">
                {{ number_format($totalValue, 2) }} ريال
            </div>
        </div>
    </div>

    {{-- عدد التصنيفات --}}
    <div class="col-md-2">
        <div class="card p-3 shadow-sm text-center" style="border-left: 6px solid #fd7e14;">
            <h6 class="fw-bold text-warning">
                <i class="bi bi-tags-fill"></i> التصنيفات
            </h6>
            <div class="fs-4 fw-bold text-warning">
                {{ $categoriesCount }}
            </div>
        </div>
    </div>

    {{-- مخزون جيد --}}
    <div class="col-md-2">
        <div class="card p-3 shadow-sm text-center" style="border-left: 6px solid #6c757d;">
            <h6 class="fw-bold text-secondary">
                <i class="bi bi-check-circle-fill"></i> مخزون جيد
            </h6>
            <div class="fs-4 fw-bold text-secondary">
                {{ $goodStock }}
            </div>
        </div>
    </div>

</div>

{{-- ===========================
        جدول قطع الغيار
=========================== --}}
<div class="card p-4 shadow-sm" style="border-left: 6px solid #6f42c1;">

    <div class="d-flex justify-content-between mb-3">
        <h5 class="fw-bold mb-0">قائمة قطع الغيار</h5>

        <a href="{{ route('spare_parts.create') }}" class="btn btn-primary fw-bold">
            <i class="bi bi-plus-circle"></i> إضافة قطعة غيار
        </a>
    </div>

    <table class="table table-hover align-middle text-center">
        <thead class="table-dark">
            <tr>
                <th>اسم القطعة</th>
                <th>رقم القطعة</th>
                <th>التصنيف</th>
                <th>الكمية</th>
                <th>الحد الأدنى</th>
                <th>سعر الوحدة</th>
                <th>القيمة الإجمالية</th>
                <th>حالة المخزون</th>
                <th>الموقع</th>
                <th width="180">الإجراءات</th>
            </tr>
        </thead>

        <tbody>
            @foreach($spareParts as $part)

            @php
                $qty = $part->quantity;
                $min = $part->min_quantity;

                // منطق الحالة الجديد
                if ($qty <= $min) {
                    $status = 'منخفض';
                    $bg = '#dc3545'; // أحمر
                }
                elseif ($qty == $min + 1) {
                    $status = 'متوسط';
                    $bg = '#fd7e14'; // برتقالي
                }
                elseif ($qty < ($min + $min + 1)) {
                    $status = 'متوسط';
                    $bg = '#fd7e14'; // برتقالي
                }
                else {
                    $status = 'متوفر';
                    $bg = '#198754'; // أخضر
                }
            @endphp

            <tr>

                <td class="fw-bold">{{ $part->name }}</td>

                <td>{{ $part->part_number ?? '—' }}</td>

                <td>{{ $part->category?->name ?? '—' }}</td>

                {{-- الكمية --}}
                <td>
                    <span class="badge bg-secondary fs-6">{{ $qty }}</span>
                </td>

                {{-- الحد الأدنى --}}
                <td>
                    <span class="badge bg-light text-dark fs-6">{{ $min }}</span>
                </td>

                <td class="fw-bold text-dark">
                    {{ number_format($part->unit_price, 2) }} ريال
                </td>

                <td class="fw-bold text-success">
                    {{ number_format($part->total_value, 2) }} ريال
                </td>

                {{-- حالة المخزون --}}
                <td>
                    <span class="px-2 py-1 fw-bold d-inline-block"
                          style="background: {{ $bg }}; color:#fff; border-radius:4px; font-size:0.85rem;">
                        {{ $status }}
                    </span>
                </td>

                <td>{{ $part->location ?? '—' }}</td>

                <td>
                    <a href="{{ route('spare_parts.show', $part) }}" class="btn btn-sm btn-primary text-white">
                        <i class="bi bi-eye"></i>
                    </a>

                    <a href="{{ route('spare_parts.edit', $part) }}" class="btn btn-sm btn-warning">
                        <i class="bi bi-pencil"></i>
                    </a>

                    <form action="{{ route('spare_parts.destroy', $part) }}" method="POST" class="d-inline">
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
