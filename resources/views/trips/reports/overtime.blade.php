@extends('layout.layout')

@section('content')

<h2 class="mb-4">تقرير الرحلات التي تجاوزت الدوام</h2>

@include('trips.reports.filters')

<table class="table table-bordered text-center">
    <thead>
        <tr>
            <th>السائق</th>
            <th>المركبة</th>
            <th>من</th>
            <th>إلى</th>
            <th>اليوم</th>
            <th>الزمن الإضافي</th>
        </tr>
    </thead>

    <tbody>
        @foreach($trips as $trip)
            @php
                // نهاية الدوام (2 ظهرًا)
                $shiftEnd = $trip->start_time->copy()->setTime(14, 0);

                // اليوم بالعربي
                $day = $trip->start_time->translatedFormat('l');

                // الزمن الإضافي الحقيقي (بعد 2 ظهرًا فقط)
                $overtimeMinutes = 0;

                if ($trip->end_time->greaterThan($shiftEnd)) {
                    $overtimeMinutes = $shiftEnd->diffInMinutes($trip->end_time);
                }

                $overtimeHours = round($overtimeMinutes / 60, 2);
            @endphp

            <tr>
                <td>{{ $trip->vehicles->first()->driver->name ?? '—' }}</td>

                <td>{{ $trip->vehicles->first()->vehicle->operational_number ?? '—' }}</td>

                <td>{{ $trip->start_time }}</td>

                <td>{{ $trip->end_time }}</td>

                <td>{{ $day }}</td>

                <td class="fw-bold">
                    @if($overtimeMinutes > 0)
                        <span class="text-danger">الزمن الإضافي: {{ $overtimeHours }} ساعة</span>
                    @else
                        <span class="text-success">أثناء الدوام</span>
                    @endif
                </td>
            </tr>
        @endforeach
    </tbody>
</table>

@endsection
