{{-- كل المراحل --}}
@if($order_by == 'stage')
    @foreach($grouped as $stage => $grades)
        <h3>المرحلة: {{ $stage }}</h3>
        @foreach($grades as $grade => $students)
            <h4>الصف: {{ $grade }}</h4>
            @include('attendz.print-table', ['students' => $students])
        @endforeach
    @endforeach
@endif

{{-- مرحلة واحدة --}}
@if($order_by == 'stage_single')
    <h3>المرحلة: {{ $stage }}</h3>
    @foreach($grouped as $grade => $students)
        <h4>الصف: {{ $grade }}</h4>
        @include('attendz.print-table', ['students' => $students])
    @endforeach
@endif

{{-- باص واحد --}}
@if($order_by == 'bus')
    <h3>الباص: {{ $bus->operational_number }}</h3>
    @include('attendz.print-table', ['students' => $students])
@endif

{{-- كل الباصات --}}
@if($order_by == 'all_buses')
    @foreach($buses as $bus)
        <h3>الباص: {{ $bus->operational_number }}</h3>
        @include('attendz.print-table', ['students' => $bus->students])
        <hr style="margin:40px 0;">
    @endforeach
@endif
