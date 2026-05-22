@extends('layout.layout')

@section('content')

{{-- ===========================
        Toast Notifications
=========================== --}}
@if(session('success'))
<div class="toast-container position-fixed bottom-0 end-0 p-3">
    <div class="toast show bg-success text-white">
        <div class="toast-body">
            {{ session('success') }}
        </div>
    </div>
</div>
@endif

@if(session('error'))
<div class="toast-container position-fixed bottom-0 end-0 p-3">
    <div class="toast show bg-danger text-white">
        <div class="toast-body">
            {{ session('error') }}
        </div>
    </div>
</div>
@endif


<div class="page-title mb-3">
    <i class="bi bi-droplet-half" style="font-size: 1.8rem; margin-left: 6px;"></i>
    <span style="font-size: 2rem; font-weight: 700;">إضافة غيار زيت</span>
</div>

{{-- ===========================
        Dashboard Mini
=========================== --}}
<div class="row mb-4">

    <div class="col-md-3">
        <div class="card p-3 shadow-sm text-center" style="border-left: 6px solid #6f42c1;">
            <h6 class="fw-bold" style="color:#6f42c1;">إجمالي الإضافات</h6>
            <div class="fs-4 fw-bold" style="color:#6f42c1;">
                {{ $total_added ?? 0 }} لتر
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card p-3 shadow-sm text-center" style="border-left: 6px solid #198754;">
            <h6 class="fw-bold text-success">المتاح فعليًا</h6>
            <div class="fs-4 fw-bold text-success">
                {{ $available_stock ?? 0 }} لتر
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card p-3 shadow-sm text-center" style="border-left: 6px solid #fd7e14;">
            <h6 class="fw-bold text-warning">الزيت منخفض</h6>
            <div class="fs-4 fw-bold text-warning">
                {{ $low_stock ?? 0 }} لتر
            </div>
        </div>
    </div>

</div>

{{-- ===========================
        Form
=========================== --}}
<div class="card p-4 shadow-sm">

    <form action="{{ route('oil_changes.store') }}" method="POST">
        @csrf

        <div class="row mb-3">

            {{-- المركبة --}}
<div class="col-md-4">
    <label class="fw-bold">المركبة</label>
    <select name="vehicle_id" class="form-select" required>
        <option value="">— اختر المركبة —</option>
        @foreach($vehicles as $v)
            <option value="{{ $v->id }}">
                {{ $v->operational_number }}
            </option>
        @endforeach
    </select>
</div>


            {{-- نوع الزيت --}}
            <div class="col-md-4">
                <label class="fw-bold">نوع الزيت</label>
                <select name="oil_type_id" id="oil_type_id" class="form-select" required>
                    <option value="">— اختر نوع الزيت —</option>
                    @foreach($oil_types as $t)
                        <option value="{{ $t->id }}" data-barrel="{{ $t->liter_per_barrel }}">
                            {{ $t->name }} ({{ $t->liter_per_barrel }} لتر/برميل)
                        </option>
                    @endforeach
                </select>
            </div>

            {{-- تغيير الفلتر --}}
            <div class="col-md-4">
                <label class="fw-bold">هل تم تغيير الفلتر؟</label>
                <select name="filter_changed" class="form-select">
                    <option value="0">لا</option>
                    <option value="1">نعم</option>
                </select>
            </div>

        </div>

        <div class="row mb-3">

            {{-- العداد الحالي --}}
            <div class="col-md-4">
                <label class="fw-bold">العداد الحالي</label>
                <input type="number" name="mileage_at_change" class="form-control" placeholder="مثال: 150000" required>
            </div>

            {{-- الكمية --}}
            <div class="col-md-4">
                <label class="fw-bold">الكمية</label>
                <input type="number" step="0.1" name="oil_quantity_used" id="oil_quantity_used" class="form-control" placeholder="مثال: 4" required>
            </div>

            {{-- الوحدة --}}
            <div class="col-md-4">
                <label class="fw-bold">الوحدة</label>
                <select name="unit" id="unit" class="form-select" required>
                    <option value="liter">لتر</option>
                    <option value="barrel">برميل</option>
                </select>
            </div>

        </div>

        {{-- الكمية المحسوبة باللتر --}}
        <div class="mb-3">
            <label class="fw-bold">الكمية باللتر (تحسب تلقائيًا)</label>
            <input type="number" step="0.1" name="oil_quantity_liters" id="oil_quantity_liters" class="form-control" readonly>
        </div>

        {{-- تحذير عند نقص المخزون --}}
        <div id="stockWarning" class="alert alert-danger d-none fw-bold"></div>

        {{-- التاريخ --}}
        <div class="mb-3">
            <label class="fw-bold">تاريخ التغيير</label>
            <input type="date" name="date" class="form-control" required>
        </div>

        {{-- التاريخ المتوقع للتغيير (الجديد) --}}
        <div class="mb-3">
            <label class="fw-bold">التاريخ المتوقع للتغيير</label>
            <input type="date" name="expected_change_date" class="form-control">
        </div>

        {{-- التكلفة --}}
        <div class="mb-3">
            <label class="fw-bold">التكلفة</label>
            <input type="number" step="0.1" name="cost" class="form-control" placeholder="مثال: 150">
        </div>

        {{-- ملاحظات --}}
        <div class="mb-3">
            <label class="fw-bold">ملاحظات</label>
            <textarea name="notes" class="form-control" rows="3"></textarea>
        </div>

        <div class="d-flex gap-2 mt-4">
            <button class="btn btn-primary fw-bold px-4" id="submitBtn">
                <i class="bi bi-save"></i> حفظ
            </button>

            <a href="{{ route('oil_changes.index') }}" class="btn btn-secondary fw-bold px-4">
                <i class="bi bi-x-circle"></i> إلغاء
            </a>
        </div>

    </form>

</div>

{{-- ===========================
        Auto Calculation Script
=========================== --}}
<script>
    document.addEventListener('DOMContentLoaded', function () {

        let availableStock = {{ $available_stock ?? 0 }};

        function calculateLiters() {
            let qty = parseFloat(document.getElementById('oil_quantity_used').value) || 0;
            let unit = document.getElementById('unit').value;
            let type = document.getElementById('oil_type_id');
            let barrelLiters = type.options[type.selectedIndex]?.dataset.barrel || 0;

            let result = (unit === 'liter') ? qty : qty * barrelLiters;

            document.getElementById('oil_quantity_liters').value = result;

            // تحذير عند نقص المخزون
            let warning = document.getElementById('stockWarning');
            let submitBtn = document.getElementById('submitBtn');

            if (result > availableStock) {
                warning.classList.remove('d-none');
                warning.innerHTML = "⚠ الكمية المطلوبة (" + result + " لتر) أكبر من المخزون المتاح (" + availableStock + " لتر)";
                submitBtn.disabled = true;
            } else {
                warning.classList.add('d-none');
                submitBtn.disabled = false;
            }
        }

        document.getElementById('oil_quantity_used').addEventListener('input', calculateLiters);
        document.getElementById('unit').addEventListener('change', calculateLiters);
        document.getElementById('oil_type_id').addEventListener('change', calculateLiters);
    });
</script>

@endsection
