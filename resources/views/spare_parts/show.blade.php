@extends('layout.layout')

@section('content')

<style>
    /* هيدر احترافي */
    .part-header {
        position: relative;
        padding: 25px;
        border-radius: 12px;
        background: linear-gradient(135deg, #1e3c72, #2a5298); /* ← اللون الموحد */
        color: #fff;
    }

    .status-ribbon {
        position: absolute;
        top: -10px;
        left: -10px;
        padding: 6px 14px;
        font-weight: bold;
        border-radius: 6px;
        font-size: 0.9rem;
    }

    /* بطاقة المعلومات */
    .info-card {
        border-radius: 12px;
        padding: 20px;
        background: #fff;
        border: 1px solid #e5e5e5;
        transition: 0.2s;
    }

    .info-card:hover {
        box-shadow: 0 4px 12px rgba(0,0,0,0.08);
    }

    .info-title {
        font-weight: 700;
        font-size: 1.1rem;
        margin-bottom: 12px;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .info-title i {
        font-size: 1.3rem;
        color: #1e3c72; /* ← اللون الموحد */
    }
</style>

<div class="page-title mb-3">
    <i class="bi bi-gear-wide-connected" style="font-size: 1.8rem; margin-left: 6px;"></i>
    <span style="font-size: 2rem; font-weight: 700;">تفاصيل قطعة الغيار</span>
</div>

{{-- ===========================
        بطاقة العنوان
=========================== --}}
@php
    $status =
        $sparePart->quantity == 0 ? 'منعدم' :
        ($sparePart->quantity <= $sparePart->min_quantity ? 'منخفض' : 'جيد');

    $color =
        $sparePart->quantity == 0 ? 'bg-danger' :
        ($sparePart->quantity <= $sparePart->min_quantity ? 'bg-warning text-dark' : 'bg-success');
@endphp

<div class="part-header shadow-sm mb-4">

    <div class="status-ribbon {{ $color }}">
        حالة المخزون: {{ $status }}
    </div>

    <h2 class="fw-bold mb-1">{{ $sparePart->name }}</h2>
    <h5 class="mb-2">رقم القطعة: {{ $sparePart->part_number ?? '—' }}</h5>

    <div class="mt-2">
        <span class="badge {{ $color }} px-3 py-2">{{ $status }}</span>
    </div>

</div>

{{-- ===========================
        البطاقات الثلاث
=========================== --}}
<div class="row">

    {{-- البيانات الأساسية --}}
    <div class="col-md-4 mb-4">
        <div class="info-card shadow-sm">
            <div class="info-title">
                <i class="bi bi-info-circle"></i> البيانات الأساسية
            </div>

            <p><strong>اسم القطعة:</strong> {{ $sparePart->name }}</p>
            <p><strong>التصنيف:</strong> {{ $sparePart->category?->name ?? '—' }}</p>
            <p><strong>الموقع:</strong> {{ $sparePart->location ?? '—' }}</p>
        </div>
    </div>

    {{-- بيانات المخزون --}}
    <div class="col-md-4 mb-4">
        <div class="info-card shadow-sm">
            <div class="info-title">
                <i class="bi bi-box-seam"></i> بيانات المخزون
            </div>

            <p><strong>الكمية:</strong> {{ $sparePart->quantity }}</p>
            <p><strong>الحد الأدنى:</strong> {{ $sparePart->min_quantity }}</p>
            <p><strong>الحالة:</strong>
                <span class="badge {{ $color }} px-2 py-1">{{ $status }}</span>
            </p>
        </div>
    </div>

    {{-- بيانات السعر --}}
    <div class="col-md-4 mb-4">
        <div class="info-card shadow-sm">
            <div class="info-title">
                <i class="bi bi-cash-coin"></i> بيانات السعر
            </div>

            <p><strong>سعر الوحدة:</strong> {{ number_format($sparePart->unit_price, 2) }} ريال</p>
            <p><strong>القيمة الإجمالية:</strong>
                <span class="text-success fw-bold">
                    {{ number_format($sparePart->total_value, 2) }} ريال
                </span>
            </p>
        </div>
    </div>

</div>

{{-- ===========================
        الأزرار
=========================== --}}
<div class="d-flex gap-2 mt-3">

    {{-- زر الرجوع --}}
    <a href="{{ route('spare_parts.index') }}" class="btn btn-secondary fw-bold px-4">
        <i class="bi bi-arrow-right-circle"></i> رجوع
    </a>

    {{-- زر التعديل --}}
    <a href="{{ route('spare_parts.edit', $sparePart) }}" class="btn btn-primary fw-bold px-4">
        <i class="bi bi-pencil-square"></i> تعديل
    </a>

    {{-- زر الحذف --}}
    <a href="{{ route('spare_parts.confirm-delete', $sparePart) }}" 
       class="btn btn-danger fw-bold px-4">
        <i class="bi bi-trash"></i> حذف
    </a>

</div>

@endsection
