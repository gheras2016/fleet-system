@extends('layout.layout')

@section('content')

<div class="page-title mb-4">
    <i class="bi bi-graph-up-arrow" style="font-size: 1.8rem; margin-left: 6px;"></i>
    <span style="font-size: 2rem; font-weight: 700;">تقارير الرحلات</span>
</div>

<div class="row g-4">

    {{-- تقرير الرحلات المتجاوزة للدوام --}}
    <div class="col-md-6 col-lg-4">
        <div class="report-card shadow-sm p-4 text-center" style="border-radius: 12px;">
            <i class="bi bi-alarm text-danger" style="font-size: 2.5rem;"></i>
            <h4 class="fw-bold mt-3">تجاوز الدوام</h4>
            <p class="text-muted" style="font-size: 0.9rem;">
                الرحلات التي تجاوزت 8 ساعات أو انتهت بعد 2 ظهرًا.
            </p>
            <a href="{{ route('reports.overtime') }}" class="btn btn-outline-danger w-100 fw-bold">
                عرض التقرير
            </a>
        </div>
    </div>

    {{-- التقرير اليومي --}}
    <div class="col-md-6 col-lg-4">
        <div class="report-card shadow-sm p-4 text-center" style="border-radius: 12px;">
            <i class="bi bi-calendar-day text-primary" style="font-size: 2.5rem;"></i>
            <h4 class="fw-bold mt-3">التقرير اليومي</h4>
            <p class="text-muted" style="font-size: 0.9rem;">
                جميع الرحلات المنفذة خلال اليوم.
            </p>
            <a href="{{ route('reports.daily') }}" class="btn btn-outline-primary w-100 fw-bold">
                عرض التقرير
            </a>
        </div>
    </div>

    {{-- التقرير الأسبوعي --}}
    <div class="col-md-6 col-lg-4">
        <div class="report-card shadow-sm p-4 text-center" style="border-radius: 12px;">
            <i class="bi bi-calendar-week text-success" style="font-size: 2.5rem;"></i>
            <h4 class="fw-bold mt-3">التقرير الأسبوعي</h4>
            <p class="text-muted" style="font-size: 0.9rem;">
                ملخص الرحلات خلال الأسبوع الحالي.
            </p>
            <a href="{{ route('reports.weekly') }}" class="btn btn-outline-success w-100 fw-bold">
                عرض التقرير
            </a>
        </div>
    </div>

    {{-- التقرير الشهري --}}
    <div class="col-md-6 col-lg-4">
        <div class="report-card shadow-sm p-4 text-center" style="border-radius: 12px;">
            <i class="bi bi-calendar-month text-warning" style="font-size: 2.5rem;"></i>
            <h4 class="fw-bold mt-3">التقرير الشهري</h4>
            <p class="text-muted" style="font-size: 0.9rem;">
                جميع الرحلات المنفذة خلال الشهر.
            </p>
            <a href="{{ route('reports.monthly') }}" class="btn btn-outline-warning w-100 fw-bold">
                عرض التقرير
            </a>
        </div>
    </div>

    {{-- تقرير الزمن الإضافي للسائقين (شهري) --}}
    <div class="col-md-6 col-lg-4">
        <div class="report-card shadow-sm p-4 text-center" style="border-radius: 12px;">
            <i class="bi bi-person-lines-fill text-info" style="font-size: 2.5rem;"></i>
            <h4 class="fw-bold mt-3">الزمن الإضافي للسائقين</h4>
            <p class="text-muted" style="font-size: 0.9rem;">
                مجموع الزمن الإضافي وعدد الرحلات لكل سائق خلال الشهر.
            </p>
            <a href="{{ route('reports.driver.overtime') }}" class="btn btn-outline-info w-100 fw-bold">
                عرض التقرير
            </a>
        </div>
    </div>

</div>

@endsection
