@extends('layout.layout')

@section('content')

<style>
    .page-title i {
        outline: none !important;
        box-shadow: none !important;
        pointer-events: none !important;
    }
</style>

<div class="page-title mb-4 d-flex align-items-center">
    <i class="bi bi-wrench-adjustable-circle text-primary" style="font-size: 2.2rem; margin-left: 10px;"></i>
    <span style="font-size: 2rem; font-weight: 800;">تعديل قطعة غيار</span>
</div>

<form action="{{ route('spare_parts.update', $sparePart) }}" method="POST">
    @csrf
    @method('PUT')

    <div class="row g-4">

        {{-- ===========================
                البطاقة الأولى
        ============================ --}}
        <div class="col-md-6">
            <div class="card shadow-sm border-0" style="border-top: 4px solid #0d6efd;">
                <div class="card-body">

                    <h5 class="fw-bold mb-3 text-secondary">
                        <i class="bi bi-info-circle"></i> المعلومات الأساسية
                    </h5>

                    {{-- اسم القطعة --}}
                    <div class="mb-3">
                        <label class="form-label fw-bold">اسم القطعة</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-tag"></i></span>
                            <input type="text" name="name"
                                   value="{{ old('name', $sparePart->name) }}"
                                   class="form-control @error('name') is-invalid @enderror"
                                   placeholder="مثال: فلتر زيت، سير مكينة...">
                        </div>
                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- رقم القطعة --}}
                    <div class="mb-3">
                        <label class="form-label fw-bold">رقم القطعة (اختياري)</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-upc-scan"></i></span>
                            <input type="text" name="part_number"
                                   value="{{ old('part_number', $sparePart->part_number) }}"
                                   class="form-control">
                        </div>
                    </div>

                    {{-- التصنيف --}}
                    <div class="mb-3">
                        <label class="form-label fw-bold">التصنيف</label>
                        <select name="category_id" class="form-select">
                            <option value="">— اختر التصنيف —</option>
                            @foreach($categories as $cat)
                                <option value="{{ $cat->id }}"
                                    {{ $sparePart->category_id == $cat->id ? 'selected' : '' }}>
                                    {{ $cat->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                </div>
            </div>
        </div>

        {{-- ===========================
                البطاقة الثانية
        ============================ --}}
        <div class="col-md-6">
            <div class="card shadow-sm border-0" style="border-top: 4px solid #198754;">
                <div class="card-body">

                    <h5 class="fw-bold mb-3 text-secondary">
                        <i class="bi bi-box-seam"></i> بيانات المخزون والسعر
                    </h5>

                    {{-- الكمية --}}
                    <div class="mb-3">
                        <label class="form-label fw-bold">الكمية</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-hash"></i></span>
                            <input type="number" name="quantity"
                                   value="{{ old('quantity', $sparePart->quantity) }}"
                                   class="form-control">
                        </div>
                    </div>

                    {{-- الحد الأدنى --}}
                    <div class="mb-3">
                        <label class="form-label fw-bold">الحد الأدنى للمخزون</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-exclamation-triangle"></i></span>
                            <input type="number" name="min_quantity"
                                   value="{{ old('min_quantity', $sparePart->min_quantity) }}"
                                   class="form-control">
                        </div>
                    </div>

                    {{-- السعر --}}
                    <div class="mb-3">
                        <label class="form-label fw-bold">سعر الوحدة</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-currency-dollar"></i></span>
                            <input type="number" name="unit_price" step="0.01"
                                   value="{{ old('unit_price', $sparePart->unit_price) }}"
                                   class="form-control">
                        </div>
                    </div>

                    {{-- الموقع --}}
                    <div class="mb-3">
                        <label class="form-label fw-bold">موقع التخزين</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-geo-alt"></i></span>
                            <input type="text" name="location"
                                   value="{{ old('location', $sparePart->location) }}"
                                   class="form-control"
                                   placeholder="مثال: رف A3 – مستودع 1">
                        </div>
                    </div>

                </div>
            </div>
        </div>

    </div>

    {{-- ===========================
            الأزرار
    ============================ --}}
    <div class="mt-4 d-flex gap-2">
        <button class="btn btn-primary fw-bold px-4">
            <i class="bi bi-check-circle"></i> تحديث
        </button>

        <a href="{{ route('spare_parts.index') }}" class="btn btn-secondary fw-bold px-4">
            <i class="bi bi-x-circle"></i> إلغاء
        </a>
    </div>

</form>

@endsection
