@extends('layout.layout')

@section('content')

<div class="page-title mb-3">
    <i class="bi bi-pencil-square" style="font-size: 1.8rem; margin-left: 6px;"></i>
    <span style="font-size: 2rem; font-weight: 700;">تعديل غيار زيت</span>
</div>

<div class="card p-4 shadow-sm">

    <form action="{{ route('oil_changes.update', $oilChange) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="row mb-3">

            {{-- المركبة --}}
<div class="col-md-4">
    <label class="fw-bold">المركبة</label>
    <select name="vehicle_id" class="form-select" required>
        @foreach($vehicles as $v)
            <option value="{{ $v->id }}" {{ $oilChange->vehicle_id == $v->id ? 'selected' : '' }}>
                {{ $v->operational_number }}
            </option>
        @endforeach
    </select>
</div>


            {{-- نوع الزيت --}}
            <div class="col-md-4">
                <label class="fw-bold">نوع الزيت</label>
                <select name="oil_type_id" id="oil_type_id" class="form-select" required>
                    @foreach($oil_types as $t)
                        <option value="{{ $t->id }}"
                            data-barrel="{{ $t->liter_per_barrel }}"
                            {{ $oilChange->oil_type_id == $t->id ? 'selected' : '' }}>
                            {{ $t->name }} ({{ $t->liter_per_barrel }} لتر/برميل)
                        </option>
                    @endforeach
                </select>
            </div>

            {{-- تغيير الفلتر --}}
            <div class="col-md-4">
                <label class="fw-bold">هل تم تغيير الفلتر؟</label>
                <select name="filter_changed" class="form-select">
                    <option value="0" {{ $oilChange->filter_changed == 0 ? 'selected' : '' }}>لا</option>
                    <option value="1" {{ $oilChange->filter_changed == 1 ? 'selected' : '' }}>نعم</option>
                </select>
            </div>

        </div>

        <div class="row mb-3">

            {{-- العداد --}}
            <div class="col-md-4">
                <label class="fw-bold">العداد عند التغيير</label>
                <input type="number" name="mileage_at_change" value="{{ $oilChange->mileage_at_change }}" class="form-control" required>
            </div>

            {{-- الكمية --}}
            <div class="col-md-4">
                <label class="fw-bold">الكمية</label>
                <input type="number" step="0.1" name="oil_quantity_used" id="oil_quantity_used"
                       value="{{ $oilChange->oil_quantity_used }}" class="form-control" required>
            </div>

            {{-- الوحدة --}}
            <div class="col-md-4">
                <label class="fw-bold">الوحدة</label>
                <select name="unit" id="unit" class="form-select" required>
                    <option value="liter" {{ $oilChange->unit == 'liter' ? 'selected' : '' }}>لتر</option>
                    <option value="barrel" {{ $oilChange->unit == 'barrel' ? 'selected' : '' }}>برميل</option>
                </select>
            </div>

        </div>

        {{-- الكمية المحسوبة --}}
        <div class="mb-3">
            <label class="fw-bold">الكمية باللتر (تحسب تلقائيًا)</label>
            <input type="number" step="0.1" name="oil_quantity_liters" id="oil_quantity_liters"
                   value="{{ $oilChange->oil_quantity_liters }}" class="form-control" readonly>
        </div>

        {{-- التاريخ --}}
        <div class="mb-3">
            <label class="fw-bold">تاريخ التغيير</label>
            <input type="date" name="date" value="{{ $oilChange->date }}" class="form-control" required>
        </div>

        {{-- التاريخ المتوقع للتغيير (الجديد) --}}
        <div class="mb-3">
            <label class="fw-bold">التاريخ المتوقع للتغيير</label>
            <input type="date" name="expected_change_date"
                   value="{{ $oilChange->expected_change_date }}"
                   class="form-control">
        </div>

        {{-- التكلفة --}}
        <div class="mb-3">
            <label class="fw-bold">التكلفة</label>
            <input type="number" step="0.1" name="cost" value="{{ $oilChange->cost }}" class="form-control">
        </div>

        {{-- ملاحظات --}}
        <div class="mb-3">
            <label class="fw-bold">ملاحظات</label>
            <textarea name="notes" class="form-control" rows="3">{{ $oilChange->notes }}</textarea>
        </div>

        <div class="d-flex gap-2 mt-4">
            <button class="btn btn-warning fw-bold px-4">
                <i class="bi bi-save"></i> تحديث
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

        function calculateLiters() {
            let qty = parseFloat(document.getElementById('oil_quantity_used').value) || 0;
            let unit = document.getElementById('unit').value;
            let type = document.getElementById('oil_type_id');
            let barrelLiters = type.options[type.selectedIndex]?.dataset.barrel || 0;

            let result = 0;

            if (unit === 'liter') {
                result = qty;
            } else if (unit === 'barrel') {
                result = qty * barrelLiters;
            }

            document.getElementById('oil_quantity_liters').value = result;
        }

        document.getElementById('oil_quantity_used').addEventListener('input', calculateLiters);
        document.getElementById('unit').addEventListener('change', calculateLiters);
        document.getElementById('oil_type_id').addEventListener('change', calculateLiters);
    });
</script>

@endsection
