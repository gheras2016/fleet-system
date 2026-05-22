@extends('layout.layout')

@section('content')

<div class="page-title mb-4">
    <i class="bi bi-graph-up-arrow" style="font-size: 1.8rem; margin-left: 6px;"></i>
    <span style="font-size: 2rem; font-weight: 700;">التقارير</span>
</div>

<div class="row g-4">

    {{-- تقرير الصيانة --}}
    <div class="col-md-6 col-lg-4">
        <div class="report-card shadow-sm p-4 text-center" style="border-radius: 12px;">
            <i class="bi bi-tools text-primary" style="font-size: 2.5rem;"></i>
            <h4 class="fw-bold mt-3">تقارير الصيانة</h4>
            <p class="text-muted" style="font-size: 0.9rem;">
                إحصائيات الصيانة، التكاليف، الحالات، وأكثر.
            </p>
            <a href="{{ route('reports.maintenance') }}" class="btn btn-outline-primary w-100 fw-bold">
                عرض التقرير
            </a>
        </div>
    </div>

    {{-- تقرير المركبات --}}
    <div class="col-md-6 col-lg-4">
        <div class="report-card shadow-sm p-4 text-center" style="border-radius: 12px;">
            <i class="bi bi-truck text-success" style="font-size: 2.5rem;"></i>
            <h4 class="fw-bold mt-3">تقارير المركبات</h4>
            <p class="text-muted" style="font-size: 0.9rem;">
                حالة المركبات، الاستخدام، الصيانة المرتبطة، وأكثر.
            </p>

            {{-- 🔥 هذا هو الرابط الصحيح --}}
            <a href="{{ route('reports.vehicles') }}" class="btn btn-outline-success w-100 fw-bold">
                عرض التقرير
            </a>
        </div>
    </div>

    {{-- تقرير السائقين --}}
<div class="col-md-6 col-lg-4">
    <div class="report-card shadow-sm p-4 text-center" style="border-radius: 12px;">
        <i class="bi bi-person-vcard text-warning" style="font-size: 2.5rem;"></i>
        <h4 class="fw-bold mt-3">تقارير السائقين</h4>
        <p class="text-muted" style="font-size: 0.9rem;">
            بيانات السائقين، النشاط، الارتباط بالمركبات.
        </p>

        {{-- 🔥 الرابط الصحيح 100% --}}
        <a href="{{ route('drivers.report') }}" class="btn btn-outline-warning w-100 fw-bold">
            عرض التقرير
        </a>
    </div>
</div>
  

    {{-- تقرير قطع الغيار --}}
    <div class="col-md-6 col-lg-4">
        <div class="report-card shadow-sm p-4 text-center" style="border-radius: 12px;">
            <i class="bi bi-gear text-danger" style="font-size: 2.5rem;"></i>
            <h4 class="fw-bold mt-3">تقارير قطع الغيار</h4>
            <p class="text-muted" style="font-size: 0.9rem;">
                المخزون، الاستخدام، التكاليف، القطع الأكثر استهلاكًا.
            </p>
            <a href="{{ route('reports.spare_parts') }}" class="btn btn-outline-danger w-100 fw-bold">
                عرض التقرير
            </a>
        </div>
    </div>

    {{-- تقرير تغيير الزيت --}}
    <div class="col-md-6 col-lg-4">
        <div class="report-card shadow-sm p-4 text-center" style="border-radius: 12px;">
            <i class="bi bi-droplet-half text-info" style="font-size: 2.5rem;"></i>
            <h4 class="fw-bold mt-3">تقارير تغيير الزيت</h4>
            <p class="text-muted" style="font-size: 0.9rem;">
                مواعيد التغيير، المركبات المستحقة، التكلفة.
            </p>

            <a href="{{ route('reports.oil_changes') }}" class="btn btn-outline-info w-100 fw-bold">
                عرض التقرير
            </a>
        </div>
    </div>

   {{-- تقرير الرحلات --}}
<div class="col-md-6 col-lg-4">
    <div class="report-card shadow-sm p-4 text-center" style="border-radius: 12px;">
        <i class="bi bi-bus-front text-primary" style="font-size: 2.5rem;"></i>
        <h4 class="fw-bold mt-3">تقارير الرحلات</h4>
        <p class="text-muted" style="font-size: 0.9rem;">
            جميع تقارير الرحلات: اليومية، الأسبوعية، الشهرية، وتجاوز الدوام.
        </p>

        {{-- 🔥 الرابط الصحيح بعد تغيير اسم الراوت --}}
        <a href="{{ route('reports.trips.home') }}" class="btn btn-outline-primary w-100 fw-bold">
            عرض التقارير
        </a>
    </div>
</div>

    </div>
</div>

        </div>
    </div>

</div>

@endsection
