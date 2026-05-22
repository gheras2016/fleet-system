@extends('layout.layout')

@section('content')

@php
    use Carbon\Carbon;

    // منطق الحالة الجديد بناءً على التاريخ المتوقع
    if ($oilChange->expected_change_date) {

        $days = now()->diffInDays(Carbon::parse($oilChange->expected_change_date), false);

        if ($days <= 0) {
            $dateColor = '#dc3545';
            $status = 'وجب التغيير';
            $statusClass = 'bg-danger';
        } elseif ($days <= 7) {
            $dateColor = '#fd7e14';
            $status = 'قرب موعد التغيير';
            $statusClass = 'bg-warning text-dark';
        } else {
            $dateColor = '#198754';
            $status = 'ساري';
            $statusClass = 'bg-success';
        }

    } else {
        $dateColor = '#6c757d';
        $status = 'غير محدد';
        $statusClass = 'bg-secondary';
    }
@endphp

<style>
    .part-header {
        position: relative;
        padding: 25px;
        border-radius: 12px;
        background: linear-gradient(135deg, #1e3c72, #2a5298);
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

    .info-card {
        border-radius: 12px;
        padding: 22px;
        background: #fff;
        border: 1px solid #e5e5e5;
        transition: 0.2s;
        font-size: 1rem;
    }

    .info-card:hover {
        box-shadow: 0 4px 12px rgba(0,0,0,0.08);
    }

    .info-title {
        font-weight: 700;
        font-size: 1.15rem;
        margin-bottom: 12px;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .info-title i {
        font-size: 1.35rem;
        color: #1e3c72;
    }

    .info-value {
        font-size: 1.2rem;
        font-weight: 700;
    }
</style>

<div class="page-title mb-3">
    <i class="bi bi-droplet-half" style="font-size: 1.7rem; margin-left: 6px;"></i>
    <span style="font-size: 1.9rem; font-weight: 700;">تفاصيل غيار الزيت</span>
</div>

{{-- ===========================
        بطاقة العنوان
=========================== --}}
<div class="part-header shadow-sm mb-4">

    <div class="status-ribbon {{ $statusClass }}">
        حالة الغيار: {{ $status }}
    </div>

    <h3 class="fw-bold mb-1" style="font-size: 1.7rem;">غيار زيت رقم {{ $oilChange->id }}</h3>
    <h6 class="mb-2" style="font-size: 1.1rem;">تاريخ التغيير: {{ $oilChange->date }}</h6>

    <span class="badge {{ $statusClass }} px-3 py-2" style="font-size: 1rem;">{{ $status }}</span>
</div>

{{-- ===========================
        3 بطاقات فقط
=========================== --}}
<div class="row">

    {{-- البطاقة 1: بيانات المركبة --}}
    <div class="col-md-4 mb-4">
        <div class="info-card shadow-sm">
            <div class="info-title">
                <i class="bi bi-truck"></i> بيانات المركبة
            </div>

            <p><strong>رقم المركبة:</strong> {{ $oilChange->vehicle?->operational_number ?? '—' }}</p>

            <p><strong>الموديل:</strong> {{ $oilChange->vehicle?->model ?? '—' }}</p>

            <p><strong>النوع:</strong> {{ $oilChange->vehicle?->type ?? '—' }}</p>

        </div>
    </div>

    {{-- البطاقة 2: بيانات الزيت --}}
    <div class="col-md-4 mb-4">
        <div class="info-card shadow-sm">
            <div class="info-title">
                <i class="bi bi-oil"></i> بيانات الزيت
            </div>

            <p><strong>نوع الزيت:</strong> {{ $oilChange->oilType?->name }}</p>
            <p><strong>الكمية:</strong>
                {{ $oilChange->oil_quantity_used }}
                {{ $oilChange->unit == 'liter' ? 'لتر' : 'برميل' }}
            </p>
            <p><strong>باللتر:</strong> {{ $oilChange->oil_quantity_liters }} لتر</p>
        </div>
    </div>

    {{-- البطاقة 3: التاريخ + الفلتر + التكلفة + التاريخ المتوقع --}}
    <div class="col-md-4 mb-4">
        <div class="info-card shadow-sm">

            <div class="info-title" style="color: {{ $dateColor }};">
                <i class="bi bi-calendar-event" style="color: {{ $dateColor }};"></i>
                حالة الغيار
            </div>

            <p class="info-value" style="color: {{ $dateColor }};">
                {{ $status }}
            </p>

            <p><strong>تاريخ التغيير:</strong> {{ $oilChange->date }}</p>

            <p><strong>التاريخ المتوقع للتغيير:</strong>
                {{ $oilChange->expected_change_date ?? '—' }}
            </p>

            <p><strong>الفلتر:</strong>
                {{ $oilChange->filter_changed ? 'تم التغيير' : 'لم يتم التغيير' }}
            </p>

            <p><strong>التكلفة:</strong> {{ $oilChange->cost ?? 0 }} ريال</p>

        </div>
    </div>

</div>

{{-- ===========================
        الملاحظات
=========================== --}}
<div class="mb-4">
    <label class="fw-bold" style="font-size: 1.1rem;"><i class="bi bi-card-text"></i> الملاحظات</label>
    <div class="info-card shadow-sm">
        {{ $oilChange->notes ?: '— لا توجد ملاحظات —' }}
    </div>
</div>

{{-- ===========================
        الأزرار
=========================== --}}
<div class="d-flex gap-2 mt-3">

    <a href="{{ route('oil_changes.index') }}" class="btn btn-secondary fw-bold px-4">
        <i class="bi bi-arrow-right-circle"></i> رجوع
    </a>

    <a href="{{ route('oil_changes.edit', $oilChange) }}" class="btn btn-primary fw-bold px-4">
        <i class="bi bi-pencil-square"></i> تعديل
    </a>

    <a href="{{ route('oil_changes.confirm-delete', $oilChange) }}" 
       class="btn btn-danger fw-bold px-4">
        <i class="bi bi-trash"></i> حذف
    </a>

</div>

@endsection
