@extends('layout.layout')

@section('content')

<div class="page-title mb-3">
    <i class="bi bi-plus-circle" style="font-size: 1.8rem; margin-left: 6px;"></i>
    <span style="font-size: 2rem; font-weight: 700;">إضافة عملية غسيل</span>
</div>

<div class="card shadow-sm p-4">

    <form action="{{ route('car_washes.store') }}" method="POST">
        @csrf

        <div class="row">

            {{-- المركبة --}}
            <div class="col-md-6 mb-3">
                <label class="form-label fw-bold">المركبة</label>
                <select name="vehicle_id" class="form-select" required>
                    <option value="">اختر المركبة</option>
                    @foreach($vehicles as $vehicle)
                        <option value="{{ $vehicle->id }}">
                            {{ $vehicle->operational_number }}
                        </option>
                    @endforeach
                </select>
            </div>

            {{-- تاريخ الغسيل --}}
            <div class="col-md-6 mb-3">
                <label class="form-label fw-bold">تاريخ الغسيل</label>
                <input type="date" name="date" class="form-control" required>
            </div>

            {{-- نوع الغسيل --}}
            <div class="col-md-6 mb-3">
                <label class="form-label fw-bold">نوع الغسيل</label>
                <select name="type" class="form-select" required>
                    <option value="manual">غسيل يدوي</option>
                    <option value="automatic">غسيل آلي</option>
                    <option value="internal">تنظيف داخلي</option>
                </select>
            </div>

            {{-- التكلفة (اختياري) --}}
            <div class="col-md-6 mb-3">
                <label class="form-label fw-bold">التكلفة (اختياري)</label>
                <input type="number" step="0.01" name="cost" class="form-control" placeholder="اتركه فارغاً إذا كان الغسيل داخلي">
            </div>

            {{-- ملاحظات --}}
            <div class="col-12 mb-3">
                <label class="form-label fw-bold">ملاحظات</label>
                <textarea name="notes" class="form-control" rows="3" placeholder="ملاحظات إضافية (اختياري)"></textarea>
            </div>

        </div>

        <div class="d-flex justify-content-between mt-4">

            <a href="{{ route('car_washes.index') }}" class="btn btn-secondary fw-bold">
                <i class="bi bi-arrow-right"></i> رجوع
            </a>

            <button type="submit" class="btn btn-primary fw-bold">
                <i class="bi bi-check-circle"></i> حفظ
            </button>

        </div>

    </form>

</div>

@endsection
