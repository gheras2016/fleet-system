@extends('layout.layout')

@section('content')

<h2 class="mb-4">تقرير الرحلات الأسبوعية</h2>

{{-- زر الطباعة --}}
<a href="{{ route('trips.weekly.print') }}" 
   target="_blank" 
   class="btn btn-dark mb-3">
    🖨️ طباعة التقرير
</a>

@include('trips.reports.filters')

<table class="table table-bordered text-center">
    <thead>
        <tr>
            <th>#</th>
            <th>السائق</th>
            <th>المركبة</th>
            <th>نوع الرحلة</th>
            <th>من</th>
            <th>إلى</th>
            <th>المدة</th>
        </tr>
    </thead>

    <tbody>
        @foreach($trips as $trip)
            @php
                $duration = $trip->start_time->diffInMinutes($trip->end_time);
            @endphp

            <tr>
                <td>{{ $trip->id }}</td>
                <td>{{ $trip->vehicles->first()->driver->name ?? '—' }}</td>
                <td>{{ $trip->vehicles->first()->vehicle->operational_number ?? '—' }}</td>
                <td>{{ $trip->type == 'mission' ? 'مشوار' : 'مدرسية' }}</td>
                <td>{{ $trip->start_time }}</td>
                <td>{{ $trip->end_time }}</td>
                <td>{{ round($duration / 60, 2) }} ساعة</td>
            </tr>
        @endforeach
    </tbody>
</table>

@endsection
