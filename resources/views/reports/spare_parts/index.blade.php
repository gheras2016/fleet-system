@extends('layout.layout')

@section('content')

<style>
    .summary-card {
        background: #fff;
        border-radius: 12px;
        padding: 18px;
        border: 1px solid #e5e5e5;
        text-align: center;
        box-shadow: 0 2px 6px rgba(0,0,0,0.08);
        min-height: 130px;
        display: flex;
        flex-direction: column;
        justify-content: center;
    }

    .summary-card h6 {
        font-size: 1rem;
        font-weight: 700;
        margin-bottom: 4px;
        color: #333;
    }

    .summary-value {
        font-size: 1.6rem;
        font-weight: 800;
        color: #1e3c72;
    }
</style>

<div class="page-title mb-3">
    <i class="bi bi-box-seam" style="font-size: 1.8rem; margin-left: 6px;"></i>
    <span style="font-size: 2rem; font-weight: 700;">تقرير قطع الغيار</span>
</div>

{{-- ===========================
        أزرار التبديل
=========================== --}}
<div class="d-flex gap-2 mb-3">

    <form method="GET">
        <input type="hidden" name="view" value="consumption">
        <button class="btn btn-primary fw-bold {{ $view=='consumption'?'':'opacity-50' }}">
            الاستهلاك
        </button>
    </form>

    <form method="GET">
        <input type="hidden" name="view" value="inventory">
        <button class="btn btn-primary fw-bold {{ $view=='inventory'?'':'opacity-50' }}">
            المخزون
        </button>
    </form>

    <form method="GET">
        <input type="hidden" name="view" value="summary">
        <button class="btn btn-primary fw-bold {{ $view=='summary'?'':'opacity-50' }}">
            الملخص المالي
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

        <input type="hidden" name="view" value="{{ $view }}">

        <div class="col-md-3">
            <label class="form-label fw-bold">اسم القطعة</label>
            <select name="part_id" class="form-select">
                <option value="">الكل</option>
                @foreach($partsList as $p)
                    <option value="{{ $p->id }}" {{ request('part_id') == $p->id ? 'selected' : '' }}>
                        {{ $p->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="col-md-3">
            <label class="form-label fw-bold">التصنيف</label>
            <select name="category_id" class="form-select">
                <option value="">الكل</option>
                @foreach($categoriesList as $cat)
                    <option value="{{ $cat->id }}" {{ request('category_id') == $cat->id ? 'selected' : '' }}>
                        {{ $cat->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="col-md-3">
            <label class="form-label fw-bold">المصدر</label>
            <select name="source_type" class="form-select">
                <option value="">الكل</option>
                <option value="stock" {{ request('source_type')=='stock' ? 'selected' : '' }}>مخزون</option>
                <option value="external" {{ request('source_type')=='external' ? 'selected' : '' }}>خارجي</option>
            </select>
        </div>

        <div class="col-md-3">
            <label class="form-label fw-bold">المركبة</label>
            <select name="vehicle_id" class="form-select">
                <option value="">الكل</option>
                @foreach($vehicles as $v)
                    <option value="{{ $v->id }}" {{ request('vehicle_id') == $v->id ? 'selected' : '' }}>
                        {{ $v->plate_number }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="col-md-3">
            <label class="form-label fw-bold">من تاريخ</label>
            <input type="date" name="from" class="form-control" value="{{ request('from') }}">
        </div>

        <div class="col-md-3">
            <label class="form-label fw-bold">إلى تاريخ</label>
            <input type="date" name="to" class="form-control" value="{{ request('to') }}">
        </div>

        <div class="col-md-3 d-flex align-items-end">
            <button class="btn btn-primary w-100 fw-bold">
                <i class="bi bi-search"></i> عرض النتائج
            </button>
        </div>

    </form>

    <div class="mt-3">
        <a href="{{ route('reports.spare_parts.print', request()->query()) }}" class="btn btn-dark fw-bold">
            <i class="bi bi-printer"></i> طباعة
        </a>

        <a href="{{ route('reports.spare_parts.excel', request()->query()) }}" class="btn btn-success fw-bold">
            <i class="bi bi-file-earmark-excel"></i> تصدير Excel
        </a>
    </div>

</div>

{{-- ===========================
        التذاكر (الملخص المالي)
=========================== --}}
@if($view == 'summary')

@php
    $total_inventory_qty   = $parts->sum('quantity');
    $total_inventory_items = $parts->count();
    $avg_unit_price        = $parts->avg('unit_price');
@endphp

<div class="row g-3 mb-4">

    <div class="col-md-3">
        <div class="summary-card">
            <h6>إجمالي قيمة المخزون</h6>
            <div class="summary-value">{{ number_format($total_inventory_value, 2) }} ريال</div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="summary-card">
            <h6>عدد القطع</h6>
            <div class="summary-value">{{ $total_inventory_items }}</div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="summary-card">
            <h6>إجمالي الكميات</h6>
            <div class="summary-value">{{ $total_inventory_qty }}</div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="summary-card">
            <h6>متوسط سعر الوحدة</h6>
            <div class="summary-value">{{ number_format($avg_unit_price, 2) }} ريال</div>
        </div>
    </div>

</div>
@endif

{{-- ===========================
        جدول الاستهلاك
=========================== --}}
@if($view == 'consumption')
<div class="card shadow-sm mb-4">
    <div class="card-header fw-bold">تفاصيل الاستهلاك</div>

    <div class="card-body p-0">
        <table class="table table-striped table-hover mb-0">
            <thead class="table-light">
                <tr>
                    <th>اسم القطعة</th>
                    <th>التصنيف</th>
                    <th>الكمية المستخدمة</th>
                    <th>سعر الوحدة</th>
                    <th>القيمة</th>
                    <th>المصدر</th>
                    <th>المركبة</th>
                    <th>التاريخ</th>
                </tr>
            </thead>

            <tbody>
                @foreach ($consumption['items'] as $item)
                    <tr>
                        <td>{{ $item->name }}</td>
                        <td>{{ $item->category_name ?? '—' }}</td>
                        <td>{{ $item->quantity_used }}</td>
                        <td>{{ number_format($item->unit_price, 2) }} ريال</td>
                        <td class="fw-bold">{{ number_format($item->total_price, 2) }} ريال</td>
                        <td>{{ $item->source_type == 'stock' ? 'مخزون' : 'خارجي' }}</td>
                        <td>{{ $item->plate_number ?? '—' }}</td>
                        <td>{{ $item->maintenance_date }}</td>
                    </tr>
                @endforeach

                <tr class="table-dark fw-bold">
                    <td colspan="4" class="text-center">الإجمالي</td>
                    <td>{{ number_format($consumption['total_consumption'], 2) }} ريال</td>
                    <td colspan="3"></td>
                </tr>

            </tbody>

        </table>
    </div>
</div>
@endif

{{-- ===========================
        جدول المخزون
=========================== --}}
@if($view == 'inventory')
<div class="card shadow-sm mb-5">
    <div class="card-header fw-bold">المخزون الحالي</div>

    <div class="card-body p-0">
        <table class="table table-striped table-hover mb-0">
            <thead class="table-light">
                <tr>
                    <th>اسم القطعة</th>
                    <th>التصنيف</th>
                    <th>الكمية</th>
                    <th>الحد الأدنى</th>
                    <th>سعر الوحدة</th>
                    <th>القيمة</th>
                    <th>الموقع</th>
                </tr>
            </thead>

            <tbody>
                @foreach ($parts as $part)
                    <tr>
                        <td>{{ $part->name }}</td>
                        <td>{{ $part->category?->name ?? '—' }}</td>
                        <td>{{ $part->quantity }}</td>
                        <td>{{ $part->min_quantity }}</td>
                        <td>{{ number_format($part->unit_price, 2) }} ريال</td>
                        <td class="fw-bold">{{ number_format($part->total_value, 2) }} ريال</td>
                        <td>{{ $part->location ?? '—' }}</td>
                    </tr>
                @endforeach

                <tr class="table-dark fw-bold">
                    <td colspan="4" class="text-center">إجمالي قيمة المخزون</td>
                    <td colspan="1">{{ number_format($total_inventory_value, 2) }} ريال</td>
                    <td colspan="2"></td>
                </tr>

            </tbody>

        </table>
    </div>
</div>
@endif

@endsection
