@extends('layout.layout')

@section('content')

<h2 class="mb-4">تقرير الرحلات التي تجاوزت الدوام</h2>

{{-- زر الطباعة --}}
<a href="{{ route('trips.overtime.print') }}" 
   target="_blank" 
   class="btn btn-dark mb-3">
    🖨️ طباعة التقرير
</a>

<table class="table table-bordered text-center">
    <thead>
        <tr>
            <th>السائق</th>
            <th>المركبة</th>
            <th>من</th>
            <th>إلى</th>
            <th>مدة الرحلة</th>
            <th>التجاوز</th>
        </tr>
    </thead>

    <tbody>
        @foreach($trips as $trip)
            @php
                $duration = $trip->start_time->diffInMinutes($trip->end_time);
                $overtime = $duration - $shiftMinutes;
            @endphp

            <tr>
                <td>{{ $trip->vehicles->first()->driver->name ?? '—' }}</td>
                <td>{{ $trip->vehicles->first()->vehicle->operational_number ?? '—' }}</td>
                <td>{{ $trip->start_time }}</td>
                <td>{{ $trip->end_time }}</td>
                <td>{{ round($duration / 60, 2) }} ساعة</td>

                <td class="fw-bold text-danger">
                    @if($overtime > 0)
                        {{ round($overtime / 60, 2) }} ساعة
                    @else
                        تجاوز بعد 2 ظهرًا
                    @endif
                </td>
            </tr>
        @endforeach
    </tbody>
</table>

@endsection
