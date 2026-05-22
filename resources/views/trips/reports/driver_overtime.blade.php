@extends('layout.layout')

@section('content')

<h2 class="mb-4">تقرير الزمن الإضافي للسائقين</h2>

{{-- فلتر السائق + الشهر --}}
<form method="GET" class="row mb-4">

    <div class="col-md-4">
        <label>السائق</label>
        <select name="driver_id" class="form-control">
            <option value="">اختر السائق</option>
            @foreach($drivers as $d)
                <option value="{{ $d->id }}" {{ $selectedDriver == $d->id ? 'selected' : '' }}>
                    {{ $d->name }}
                </option>
            @endforeach
        </select>
    </div>

    <div class="col-md-4">
        <label>الشهر</label>
        <input type="month" name="month" class="form-control" value="{{ $selectedMonth }}">
    </div>

    <div class="col-md-4 d-flex align-items-end">
        <button class="btn btn-dark w-100 fw-bold">عرض التقرير</button>
    </div>

</form>

@if($selectedDriver)

{{-- زر الطباعة --}}
<div class="mb-3 text-end">
    <a href="{{ route('reports.driver.overtime.print', request()->all()) }}"
       target="_blank"
       class="btn btn-outline-primary fw-bold">
        <i class="bi bi-printer"></i> طباعة التقرير
    </a>
</div>

{{-- ملخص --}}
<div class="alert alert-info fw-bold">
    <div>عدد الرحلات: {{ $totalTrips }}</div>
    <div>إجمالي الزمن الإضافي: {{ $totalOvertimeHours }} ساعة</div>
</div>

{{-- جدول الرحلات --}}
<table class="table table-bordered text-center">
    <thead>
        <tr>
            <th>التاريخ</th>
            <th>اليوم</th>
            <th>المركبة</th>
            <th>من</th>
            <th>إلى</th>
            <th>الزمن الإضافي</th>
        </tr>
    </thead>

    <tbody>
        @foreach($trips as $trip)
            @php
                $shiftEnd = $trip->start_time->copy()->setTime(14, 0);
                $overtime = 0;

                if ($trip->end_time->greaterThan($shiftEnd)) {
                    $overtime = $shiftEnd->diffInMinutes($trip->end_time);
                }

                $overtimeHours = round($overtime / 60, 2);
                $day = $trip->start_time->translatedFormat('l');
            @endphp

            <tr>
                <td>{{ $trip->start_time->format('Y-m-d') }}</td>
                <td>{{ $day }}</td>
                <td>{{ $trip->vehicles->first()->vehicle->operational_number ?? '—' }}</td>
                <td>{{ $trip->start_time->format('H:i') }}</td>
                <td>{{ $trip->end_time->format('H:i') }}</td>

                <td class="fw-bold">
                    @if($overtime > 0)
                        <span class="text-danger">{{ $overtimeHours }} ساعة</span>
                    @else
                        <span class="text-success">أثناء الدوام</span>
                    @endif
                </td>
            </tr>
        @endforeach
    </tbody>
</table>

@endif

@endsection
