@extends('layout.layout')

@section('content')

<div class="page-title mb-4 no-print">
    <i class="bi bi-droplet-half" style="font-size: 1.8rem; margin-left: 6px;"></i>
    <span style="font-size: 2rem; font-weight: 700;">تقرير تغيير الزيت</span>
</div>

{{-- الفلاتر + الطباعة + التصدير --}}
<div class="d-flex justify-content-between align-items-center mb-4 no-print">

    {{-- الفلاتر --}}
    <form method="GET" action="{{ url()->current() }}" class="d-flex gap-2">

        {{-- حفظ التبويب الحالي --}}
        <input type="hidden" name="tab" id="activeTabInput" value="{{ request('tab', 'consumption') }}">

        {{-- نوع الزيت --}}
        <select name="oil_type" class="form-select">
            <option value="">كل أنواع الزيت</option>
            @foreach(\App\Models\OilType::all() as $type)
                <option value="{{ $type->id }}" {{ request('oil_type') == $type->id ? 'selected' : '' }}>
                    {{ $type->name }}
                </option>
            @endforeach
        </select>

        {{-- الرقم التشغيلي --}}
        <select name="operational_number" class="form-select">
            <option value="">كل المركبات</option>
            @foreach(\App\Models\Vehicle::orderBy('operational_number')->get() as $v)
                <option value="{{ $v->operational_number }}"
                    {{ request('operational_number') == $v->operational_number ? 'selected' : '' }}>
                    {{ $v->operational_number }} — {{ $v->plate_number }}
                </option>
            @endforeach
        </select>

        {{-- التاريخ --}}
        <input type="date" name="from" class="form-control" value="{{ request('from') }}">
        <input type="date" name="to" class="form-control" value="{{ request('to') }}">

        <button class="btn btn-primary">تطبيق الفلتر</button>
    </form>

    {{-- أزرار الطباعة والتصدير --}}
    <div class="d-flex gap-2">

        {{-- زر الطباعة --}}
        <button id="printNow" class="btn btn-success">
            <i class="bi bi-printer"></i> طباعة
        </button>

        {{-- زر Excel --}}
        <button id="exportExcel" class="btn btn-outline-primary">
            <i class="bi bi-file-earmark-excel"></i> Excel
        </button>

    </div>

</div>

{{-- التبويبات --}}
<ul class="nav nav-tabs mb-4 no-print" id="oilTabs">

    <li class="nav-item">
        <button class="nav-link {{ request('tab','consumption')=='stock'?'active':'' }}"
                data-bs-toggle="tab" data-bs-target="#stock">
            مخزون الزيت
        </button>
    </li>

    <li class="nav-item">
        <button class="nav-link {{ request('tab','consumption')=='consumption'?'active':'' }}"
                data-bs-toggle="tab" data-bs-target="#consumption">
            استهلاك الزيت
        </button>
    </li>

    <li class="nav-item">
        <button class="nav-link {{ request('tab','consumption')=='cost'?'active':'' }}"
                data-bs-toggle="tab" data-bs-target="#cost">
            تكاليف الزيت
        </button>
    </li>

</ul>

<div class="tab-content">

    <div class="tab-pane fade {{ request('tab','consumption')=='stock'?'show active':'' }}" id="stock">
        @include('reports.oil.stock', ['cards' => $cards, 'stockData' => $stockData])
    </div>

    <div class="tab-pane fade {{ request('tab','consumption')=='consumption'?'show active':'' }}" id="consumption">
        @include('reports.oil.consumption', ['consumptionData' => $consumptionData])
    </div>

    <div class="tab-pane fade {{ request('tab','consumption')=='cost'?'show active':'' }}" id="cost">
        @include('reports.oil.cost', ['costData' => $costData])
    </div>

</div>

<style>
    #oilTabs .nav-link {
        font-size: 1.2rem !important;
        font-weight: 800 !important;
        padding: 14px 30px !important;
        border-radius: 10px 10px 0 0 !important;
        background: #f8f9fa !important;
        color: #444 !important;
        border: 1px solid #dee2e6 !important;
        transition: all 0.25s ease-in-out !important;
    }

    #oilTabs .nav-link:hover {
        background: #e9ecef !important;
        color: #000 !important;
    }

    #oilTabs .nav-link.active {
        background: var(--bs-primary) !important;
        color: #fff !important;
        border-color: var(--bs-primary) !important;
        box-shadow: 0 -3px 12px rgba(0,0,0,0.12) !important;
    }
</style>

<script>

    // تحديث التبويب داخل الفورم
    document.querySelectorAll('#oilTabs .nav-link').forEach(btn => {
        btn.addEventListener('click', function () {
            let tab = this.getAttribute('data-bs-target').replace('#', '');
            document.getElementById('activeTabInput').value = tab;
        });
    });

    // زر الطباعة
    document.getElementById('printNow').addEventListener('click', function () {
        let params = new URLSearchParams(@json(request()->all()));
        params.set('tab', document.getElementById('activeTabInput').value);

        window.location.href = "{{ route('reports.oil.print') }}?" + params.toString();
    });

    // زر Excel
    document.getElementById('exportExcel').addEventListener('click', function () {
        let params = new URLSearchParams(@json(request()->all()));
        params.set('tab', document.getElementById('activeTabInput').value);

        window.location.href = "{{ route('reports.oil.export') }}?" + params.toString();
    });

</script>

@endsection
