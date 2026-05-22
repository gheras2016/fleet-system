@extends('layout.layout')

@section('content')

<style>
    .wash-header {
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
        padding: 20px;
        background: #fff;
        border: 1px solid #e5e5e5;
        transition: 0.2s;
    }

    .info-card:hover {
        box-shadow: 0 4px 12px rgba(0,0,0,0.08);
    }
</style>

<div class="page-title mb-3">
    <i class="bi bi-water" style="font-size: 1.8rem; margin-left: 6px;"></i>
    <span style="font-size: 2rem; font-weight: 700;">تفاصيل غسيل المركبة</span>
</div>

<div class="wash-header shadow-sm mb-4">

    <div class="status-ribbon bg-info text-dark">
        عملية غسيل
    </div>

    <h2 class="fw-bold mb-1">غسيل رقم {{ $wash->id }}</h2>
    <h5 class="mb-2">تاريخ الغسيل: {{ $wash->date }}</h5>

    <span class="badge bg-light text-dark px-3 py-2">
        {{ $wash->type == 'internal' ? 'غسيل داخلي' : 'غسيل خارجي' }}
    </span>

</div>

<div class="row">

    <div class="col-md-4 mb-4">
        <div class="info-card shadow-sm">
            <h5 class="fw-bold mb-3"><i class="bi bi-truck"></i> بيانات المركبة</h5>

            {{-- ✔ التعديل المطلوب فقط --}}
            <p><strong>رقم المركبة:</strong> {{ $wash->vehicle?->operational_number }}</p>

            <p><strong>الموديل:</strong> {{ $wash->vehicle?->model }}</p>
            <p><strong>النوع:</strong> {{ $wash->vehicle?->type ?? '—' }}</p>
        </div>
    </div>

    <div class="col-md-4 mb-4">
        <div class="info-card shadow-sm">
            <h5 class="fw-bold mb-3"><i class="bi bi-water"></i> تفاصيل الغسيل</h5>

            <p><strong>نوع الغسيل:</strong>
                {{ $wash->type == 'internal' ? 'داخلي' : 'خارجي' }}
            </p>

            <p><strong>التكلفة:</strong> {{ $wash->cost ?? 0 }} ريال</p>
        </div>
    </div>

    <div class="col-md-4 mb-4">
        <div class="info-card shadow-sm">
            <h5 class="fw-bold mb-3"><i class="bi bi-info-circle"></i> بيانات إضافية</h5>

            <p><strong>الملاحظات:</strong> {{ $wash->notes ?: '—' }}</p>
        </div>
    </div>

</div>

<div class="d-flex gap-2 mt-3">

    <a href="{{ route('car_washes.index') }}" class="btn btn-secondary fw-bold px-4">
        <i class="bi bi-arrow-right-circle"></i> رجوع
    </a>

    <a href="{{ route('car_washes.edit', $wash) }}" class="btn btn-primary fw-bold px-4">
        <i class="bi bi-pencil-square"></i> تعديل
    </a>

    <a href="{{ route('car_washes.confirm-delete', $wash) }}"
       class="btn btn-danger fw-bold px-4">
        <i class="bi bi-trash"></i> حذف
    </a>

</div>

@endsection
