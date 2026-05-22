@extends('layout.layout')

@section('content')

<div class="page-title mb-4">
    <i class="bi bi-speedometer2" style="font-size: 1.8rem; margin-left: 6px;"></i>
    <span style="font-size: 2rem; font-weight: 700;">لوحة التحكم</span>
</div>

{{-- بطاقة الترحيب --}}
<div class="card p-4 shadow-sm mb-4" style="border-left: 6px solid #0d6efd;">
    <h4 class="fw-bold">مرحبًا {{ auth()->user()->name }} 👋</h4>
    <p class="text-muted">إليك نظرة سريعة على حالة الأسطول.</p>
</div>

<div class="row g-4">

    {{-- المركبات --}}
    <div class="col-md-3">
        <div class="card p-3 shadow-sm text-center" style="border-left: 6px solid #0d6efd;">
            <i class="bi bi-truck fs-1 text-primary"></i>
            <h6 class="fw-bold mt-2">إجمالي المركبات</h6>
            <div class="fs-3 fw-bold text-primary">{{ $vehicles_count }}</div>
        </div>
    </div>

    {{-- السائقين --}}
    <div class="col-md-3">
        <div class="card p-3 shadow-sm text-center" style="border-left: 6px solid #6610f2;">
            <i class="bi bi-person-badge fs-1" style="color:#6610f2;"></i>
            <h6 class="fw-bold mt-2">السائقين</h6>
            <div class="fs-3 fw-bold" style="color:#6610f2;">{{ $drivers_count }}</div>
        </div>
    </div>

    {{-- الصيانة --}}
    <div class="col-md-3">
        <div class="card p-3 shadow-sm text-center" style="border-left: 6px solid #20c997;">
            <i class="bi bi-tools fs-1" style="color:#20c997;"></i>
            <h6 class="fw-bold mt-2">الصيانات</h6>
            <div class="fs-3 fw-bold" style="color:#20c997;">{{ $maintenance_count }}</div>
        </div>
    </div>

    {{-- قطع الغيار --}}
    <div class="col-md-3">
        <div class="card p-3 shadow-sm text-center" style="border-left: 6px solid #ff6f61;">
            <i class="bi bi-gear-wide-connected fs-1" style="color:#ff6f61;"></i>
            <h6 class="fw-bold mt-2">قطع الغيار</h6>
            <div class="fs-3 fw-bold" style="color:#ff6f61;">{{ $spareparts_count }}</div>
        </div>
    </div>

    {{-- المغسلة --}}
    <div class="col-md-3">
        <div class="card p-3 shadow-sm text-center" style="border-left: 6px solid #0dcaf0;">
            <i class="bi bi-droplet-half fs-1 text-info"></i>
            <h6 class="fw-bold mt-2 text-info">المغسلة</h6>
            <div class="fs-3 fw-bold text-info">{{ $carwash_count }}</div>
        </div>
    </div>

    {{-- وجب التغيير --}}
    <div class="col-md-3">
        <div class="card p-3 shadow-sm text-center" style="border-left: 6px solid #dc3545;">
            <i class="bi bi-x-octagon-fill fs-1 text-danger"></i>
            <h6 class="fw-bold mt-2 text-danger">وجب التغيير</h6>
            <div class="fs-3 fw-bold text-danger">{{ $must_change }}</div>
        </div>
    </div>

    {{-- قريب --}}
    <div class="col-md-3">
        <div class="card p-3 shadow-sm text-center" style="border-left: 6px solid #fd7e14;">
            <i class="bi bi-exclamation-triangle-fill fs-1 text-warning"></i>
            <h6 class="fw-bold mt-2 text-warning">قرب موعد التغيير</h6>
            <div class="fs-3 fw-bold text-warning">{{ $soon_change }}</div>
        </div>
    </div>

    {{-- ساري --}}
    <div class="col-md-3">
        <div class="card p-3 shadow-sm text-center" style="border-left: 6px solid #198754;">
            <i class="bi bi-check-circle-fill fs-1 text-success"></i>
            <h6 class="fw-bold mt-2 text-success">ساري</h6>
            <div class="fs-3 fw-bold text-success">{{ $valid_change }}</div>
        </div>
    </div>

</div>

@endsection
