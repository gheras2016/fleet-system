@extends('layouts.layout')

@section('content')
<div class="container">

    <h2 class="mb-4 fw-bold">استعلام الباصات</h2>

    {{-- 🔥 الفلاتر --}}
    <form method="GET" class="card p-3 mb-4 shadow-sm">

        <div class="row">

            {{-- فلترة حسب الحي --}}
            <div class="col-md-4 mb-2">
                <label class="fw-bold">الحي</label>
                <select name="district" class="form-select">
                    <option value="">الكل</option>
                    @foreach($districts as $d)
                        <option value="{{ $d }}" {{ request('district') == $d ? 'selected' : '' }}>
                            {{ $d }}
                        </option>
                    @endforeach
                </select>
            </div>

            {{-- فلترة حسب السائق --}}
            <div class="col-md-4 mb-2">
                <label class="fw-bold">السائق</label>
                <select name="driver_id" class="form-select">
                    <option value="">الكل</option>
                    @foreach($drivers as $driver)
                        <option value="{{ $driver->id }}" {{ request('driver_id') == $driver->id ? 'selected' : '' }}>
                            {{ $driver->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            {{-- فلترة حسب حالة الباص --}}
            <div class="col-md-4 mb-2">
                <label class="fw-bold">الحالة</label>
                <select name="status" class="form-select">
                    <option value="">الكل</option>
                    <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>نشط</option>
                    <option value="maintenance" {{ request('status') == 'maintenance' ? 'selected' : '' }}>صيانة</option>
                    <option value="inactive" {{ request('status') == 'inactive' ? 'selected' : '' }}>غير نشط</option>
                </select>
            </div>

        </div>

        <div class="mt-3 text-end">
            <button class="btn btn-primary fw-bold px-4">بحث</button>
            <a href="{{ route('students.vehiclesReport') }}" class="btn btn-secondary fw-bold px-4">مسح</a>
        </div>

    </form>

    {{-- 🔥 جدول الباصات --}}
    <div class="card shadow-sm p-3">

        <table class="table table-bordered table-striped text-center align-middle">
            <thead class="table-dark">
                <tr>
                    <th>الرقم التشغيلي</th>
                    <th>السائق</th>
                    <th>السعة</th>
                    <th>الطلاب النشطين</th>
                    <th>المتبقي</th>
                    <th>الأحياء التي يخدمها</th>
                    <th>الحالة</th>
                </tr>
            </thead>

            <tbody>
                @foreach($vehicles as $v)
                    @php
                        $active = $v->active_students_count;   // ← يأتي من الكنترولر
                        $capacity = $v->capacity;
                        $remaining = $capacity - $active;

                        // استخراج الأحياء من الطلاب
                        $districtsList = $v->students
                            ->pluck('district')
                            ->filter()
                            ->unique()
                            ->implode('، ');
                    @endphp

                    <tr class="{{ $remaining == 0 ? 'table-danger' : '' }}">
                        <td class="fw-bold">{{ $v->operational_number }}</td>

                        <td>{{ $v->driver->name ?? '—' }}</td>

                        <td class="fw-bold">{{ $capacity }}</td>

                        <td>{{ $active }}</td>

                        <td class="fw-bold {{ $remaining == 0 ? 'text-danger' : 'text-success' }}">
                            {{ $remaining }}
                        </td>

                        <td class="fw-bold">
                            {{ $districtsList ?: '—' }}
                        </td>

                        <td>
                            @if($v->status == 'active')
                                <span class="badge bg-success">نشط</span>
                            @elseif($v->status == 'maintenance')
                                <span class="badge bg-warning text-dark">صيانة</span>
                            @else
                                <span class="badge bg-secondary">غير نشط</span>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>

        </table>

    </div>

</div>
@endsection
