@extends('layout.layout')

@section('content')

<style>
    /* ===========================
            تذاكر الصيانة (الشكل الجديد)
       =========================== */
    .status-card {
        background: #fff !important; /* سادة */
        border-radius: 12px !important;
        padding: 18px !important;
        border: 1px solid #e5e5e5 !important;
        text-align: center !important;
        box-shadow: 0 2px 6px rgba(0,0,0,0.08) !important;
        transition: 0.25s ease-in-out;
        min-height: 130px;
        display: flex;
        flex-direction: column;
        justify-content: center;
    }

    .status-card i {
        font-size: 1.8rem !important;
        margin-bottom: 6px;
        color: #1e3c72 !important;
    }

    .status-card h6 {
        font-size: 1rem;
        font-weight: 700;
        margin-bottom: 4px;
        color: #333;
    }

    .counter {
        font-size: 1.6rem !important;
        font-weight: 800;
        color: #1e3c72 !important;
    }
</style>

<div class="page-title mb-3">
    <i class="bi bi-tools" style="font-size: 1.8rem; margin-left: 6px;"></i>
    <span style="font-size: 2rem; font-weight: 700;">تقرير الصيانة</span>
</div>

{{-- ===========================
        أزرار التبديل بين الوضعين
=========================== --}}
<div class="d-flex gap-2 mb-3">
    <form method="GET">
        <input type="hidden" name="mode" value="status">
        <button class="btn btn-primary fw-bold {{ $mode=='status'?'':'opacity-50' }}">
            عرض الحالات
        </button>
    </form>

    <form method="GET">
        <input type="hidden" name="mode" value="cost">
        <button class="btn btn-danger fw-bold {{ $mode=='cost'?'':'opacity-50' }}">
            عرض التكاليف
        </button>
    </form>
</div>

{{-- ===========================
        الفلاتر
=========================== --}}
<div class="card p-4 shadow-sm mb-3">

    <h5 class="fw-bold mb-3">
        <i class="bi bi-funnel"></i>
        فلاتر التقرير
    </h5>

    <form method="GET" class="row g-3">

        <input type="hidden" name="mode" value="{{ $mode }}">

        <div class="col-md-3">
            <label class="form-label fw-bold">الحالة</label>
            <select name="status" class="form-select">
                <option value="">الكل</option>
                <option value="open">مفتوح</option>
                <option value="in_progress">قيد التنفيذ</option>
                <option value="closed">مغلق</option>
            </select>
        </div>

        <div class="col-md-3">
            <label class="form-label fw-bold">نوع الصيانة</label>
            <select name="type" class="form-select">
                <option value="">الكل</option>
                <option value="internal">داخلية</option>
                <option value="external">خارجية</option>
            </select>
        </div>

        <div class="col-md-3">
            <label class="form-label fw-bold">رقم المركبة (الرقم التشغيلي)</label>
            <select name="vehicle_id" class="form-select">
                <option value="">الكل</option>
                @foreach($vehicles as $v)
                    <option value="{{ $v->id }}">{{ $v->operational_number }}</option>
                @endforeach
            </select>
        </div>

        <div class="col-md-3">
            <label class="form-label fw-bold">من تاريخ</label>
            <input type="date" name="from" class="form-control">
        </div>

        <div class="col-md-3">
            <label class="form-label fw-bold">إلى تاريخ</label>
            <input type="date" name="to" class="form-control">
        </div>

        <div class="col-md-3 d-flex align-items-end">
            <button class="btn btn-primary w-100 fw-bold">
                <i class="bi bi-search"></i> عرض النتائج
            </button>
        </div>

    </form>

</div>


{{-- ===========================
        التذاكر (الشكل الجديد)
=========================== --}}
<div class="row g-3 mb-3 mt-2">

    <div class="col-md-3">
        <div class="status-card">
            <i class="bi bi-collection"></i>
            <h6 class="fw-bold mt-1">
                {{ $mode=='status'?'إجمالي الصيانة':'إجمالي التكاليف' }}
            </h6>
            <div class="counter" data-target="{{ $stats['total'] }}">0</div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="status-card">
            <i class="bi bi-unlock"></i>
            <h6 class="fw-bold mt-1">مفتوحة</h6>
            <div class="counter" data-target="{{ $stats['open'] }}">0</div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="status-card">
            <i class="bi bi-gear-wide-connected"></i>
            <h6 class="fw-bold mt-1">قيد التنفيذ</h6>
            <div class="counter" data-target="{{ $stats['in_progress'] }}">0</div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="status-card">
            <i class="bi bi-check2-circle"></i>
            <h6 class="fw-bold mt-1">مغلقة</h6>
            <div class="counter" data-target="{{ $stats['closed'] }}">0</div>
        </div>
    </div>

</div>

<script>
document.querySelectorAll('.counter').forEach(counter => {
    let target = +counter.getAttribute('data-target');
    let count = 0;
    let step = target / 40;

    let update = () => {
        count += step;
        if (count < target) {
            counter.innerText = Math.floor(count);
            requestAnimationFrame(update);
        } else {
            counter.innerText = target;
        }
    };
    update();
});
</script>

{{-- ===========================
        أزرار الطباعة و Excel
=========================== --}}
<div class="d-flex gap-2 mb-3">
    <a href="{{ route('reports.maintenance.print', request()->all()) }}" 
       class="btn btn-dark fw-bold">
        <i class="bi bi-printer"></i> طباعة التقرير
    </a>

    <a href="{{ route('reports.maintenance.export', request()->all()) }}" 
       class="btn btn-success fw-bold">
        <i class="bi bi-file-earmark-excel"></i> تصدير Excel
    </a>
</div>

{{-- ===========================
        جدول الحالات
=========================== --}}
@if($mode == 'status')
<div class="card p-4 shadow-sm">

    <h5 class="fw-bold mb-3">
        <i class="bi bi-table"></i>
        نتائج التقرير
    </h5>

    <table class="table table-bordered table-hover align-middle">
        <thead>
            <tr>
                <th>المركبة</th>
                <th>الحالة</th>
                <th>النوع</th>
                <th>تاريخ الطلب</th>
                <th>تاريخ الإغلاق</th>
                <th>التكلفة</th>
            </tr>
        </thead>

        <tbody>
            @foreach($filtered as $m)
            <tr>
                <td>{{ $m->vehicle?->operational_number }}</td>


                <td>
                    @php $s = strtolower($m->status); @endphp
                    <span class="badge 
                        {{ $s=='open'?'bg-warning':($s=='in_progress'?'bg-primary':'bg-success') }}">
                        {{ $s=='open'?'مفتوح':($s=='in_progress'?'قيد التنفيذ':'مغلق') }}
                    </span>
                </td>

                <td>{{ $m->type=='internal'?'داخلي':'خارجي' }}</td>

                <td>{{ $m->requested_at?->format('Y-m-d') }}</td>

                <td>{{ $m->completed_at?->format('Y-m-d') ?? '—' }}</td>

                <td>{{ number_format($m->total_cost, 2) }} ريال</td>
            </tr>
            @endforeach
        </tbody>

    </table>

</div>
@endif

{{-- ===========================
        جدول التكاليف
=========================== --}}
@if($mode == 'cost')
<div class="card p-4 shadow-sm mt-3">

    <h5 class="fw-bold mb-3">
        <i class="bi bi-cash-coin"></i>
        تكاليف الصيانة حسب الفترة
    </h5>

    <table class="table table-bordered table-hover align-middle">
        <thead>
            <tr>
                <th>الشهر</th>
                <th>إجمالي التكلفة</th>
            </tr>
        </thead>

        <tbody>
            @foreach($monthlyCosts as $row)
                <tr>
                    <td>{{ $row['month'] }}</td>
                    <td>{{ number_format($row['total'], 2) }} ريال</td>
                </tr>
            @endforeach

            <tr class="table-dark fw-bold">
                <td>الإجمالي الكلي</td>
                <td>{{ number_format($totalCost, 2) }} ريال</td>
            </tr>
        </tbody>
    </table>

</div>
@endif

{{-- ===========================
        الرسم البياني
=========================== --}}
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<div class="card p-4 shadow-sm mt-3" style="max-height: 260px;">
    <h5 class="fw-bold mb-3">
        <i class="bi bi-bar-chart"></i>
        {{ $mode=='status'?'عدد الصيانات حسب الأشهر':'تكاليف الصيانة حسب الأشهر' }}
    </h5>

    <div style="height: 180px;">
        <canvas id="maintenanceChart"></canvas>
    </div>
</div>

<script>
const ctx = document.getElementById('maintenanceChart');

new Chart(ctx, {
    type: 'bar',
    data: {
        labels: @json($chartMonths),
        datasets: [{
            label: '{{ $mode=="status"?"عدد الصيانات":"إجمالي التكاليف" }}',
            data: @json($chartValues),
            backgroundColor: 'rgba(54, 162, 235, 0.6)',
            borderColor: 'rgba(54, 162, 235, 1)',
            borderWidth: 2,
            borderRadius: 6
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        scales: {
            y: { beginAtZero: true }
        }
    }
});
</script>

@endsection
