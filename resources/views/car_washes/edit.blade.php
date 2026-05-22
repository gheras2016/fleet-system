@extends('layout.layout')

@section('content')

<div class="page-title mb-3">
    <i class="bi bi-pencil-square" style="font-size: 1.8rem; margin-left: 6px;"></i>
    <span style="font-size: 2rem; font-weight: 700;">تعديل عملية الغسيل</span>
</div>

<div class="card shadow-sm p-4">

    <form action="{{ route('car_washes.update', $wash->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="row">

            {{-- المركبة --}}
            <div class="col-md-6 mb-3">
                <label class="form-label fw-bold">المركبة</label>
                <select name="vehicle_id" class="form-select" required>
                    @foreach($vehicles as $vehicle)
                        <option value="{{ $vehicle->id }}" {{ $wash->vehicle_id == $vehicle->id ? 'selected' : '' }}>
                            {{ $vehicle->operational_number }}
                        </option>
                    @endforeach
                </select>
            </div>

            {{-- تاريخ الغسيل --}}
            <div class="col-md-6 mb-3">
                <label class="form-label fw-bold">تاريخ الغسيل</label>
                <input type="date" name="date" class="form-control" value="{{ $wash->date }}" required>
            </div>

            {{-- نوع الغسيل --}}
            <div class="col-md-6 mb-3">
                <label class="form-label fw-bold">نوع الغسيل</label>
                <select name="type" class="form-select" required>
                    <option value="manual" {{ $wash->type == 'manual' ? 'selected' : '' }}>غسيل يدوي</option>
                    <option value="automatic" {{ $wash->type == 'automatic' ? 'selected' : '' }}>غسيل آلي</option>
                    <option value="internal" {{ $wash->type == 'internal' ? 'selected' : '' }}>تنظيف داخلي</option>
                </select>
            </div>

            {{-- التكلفة --}}
            <div class="col-md-6 mb-3">
                <label class="form-label fw-bold">التكلفة (اختياري)</label>
                <input type="number" step="0.01" name="cost" class="form-control"
                       value="{{ $wash->cost }}" placeholder="اتركه فارغاً إذا كان الغسيل داخلي">
            </div>

            {{-- ملاحظات --}}
            <div class="col-12 mb-3">
                <label class="form-label fw-bold">ملاحظات</label>
                <textarea name="notes" class="form-control" rows="3">{{ $wash->notes }}</textarea>
            </div>

        </div>

        <div class="d-flex justify-content-between mt-4">

            <a href="{{ route('car_washes.index') }}" class="btn btn-secondary fw-bold">
                <i class="bi bi-arrow-right"></i> رجوع
            </a>

            <button type="submit" class="btn btn-primary fw-bold">
                <i class="bi bi-check-circle"></i> تحديث
            </button>

        </div>

    </form>

</div>

@endsection
