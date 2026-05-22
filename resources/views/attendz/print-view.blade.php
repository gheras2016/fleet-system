@extends('layout.layout')

@section('content')

<style>
@media print {
    .sidebar,
    .navbar,
    .page-title,
    .no-print,
    .btn,
    .back-btn {
        display: none !important;
    }

    body {
        margin: 0;
        padding: 0;
    }

    .print-container {
        margin: 0 !important;
        padding: 0 !important;
    }
}

/* تلوين الحالات */
.present  { color: #198754; font-weight: bold; }   /* أخضر */
.absent   { color: #dc3545; font-weight: bold; }   /* أحمر */
.excused  { color: #ffc107; font-weight: bold; }   /* أصفر */

/* تنسيق الجدول */
.table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 20px;
}
.table th, .table td {
    border: 1px solid #ccc;
    padding: 8px;
    text-align: center;
}
.table th {
    background: #e9f1ff;
    font-weight: bold;
}
</style>

<div class="print-container">

    <a href="{{ route('attendance.print.options') }}" 
       class="btn btn-secondary fw-bold px-4 mb-3 back-btn no-print">
        <i class="bi bi-arrow-right"></i> رجوع
    </a>

    <a href="{{ route('attendance.print.raw', request()->all()) }}" 
       target="_blank"
       class="btn btn-dark fw-bold px-4 mb-3 no-print">
        <i class="bi bi-printer"></i> طباعة
    </a>

    <h2 class="fw-bold mb-4" style="font-size:22px;">تقرير الغياب ليوم {{ $date }}</h2>


    {{-- ========================================================= --}}
    {{-- 1) كل المراحل --}}
    {{-- ========================================================= --}}
    @if($order_by == 'stage')

        @foreach($grouped as $stage => $grades)
            <h3 class="fw-bold mt-4" style="font-size:20px;">المرحلة: {{ $stage }}</h3>

            @foreach($grades as $grade => $students)
                <h4 class="fw-bold mt-3" style="font-size:18px;">الصف: {{ $grade }}</h4>

                <table class="table">
                    <thead>
                        <tr>
                            <th>الطالب</th>
                            <th>الفرع</th>
                            <th>ولي الأمر</th>
                            <th>رقم الأب</th>
                            <th>رقم الأم</th>
                            <th>رقم إضافي</th>
                            <th>الحي</th>
                            <th>الباص</th>
                            <th>الاشتراك</th>
                            <th>الحالة</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($students as $s)
                            <tr>
                                <td>{{ $s->name }}</td>
                                <td>{{ $s->branch->name ?? '-' }}</td>
                                <td>{{ $s->guardian_name ?? '-' }}</td>
                                <td>{{ $s->father_phone ?? '-' }}</td>
                                <td>{{ $s->mother_phone ?? '-' }}</td>
                                <td>{{ $s->extra_phone ?? '-' }}</td>
                                <td>{{ $s->district ?? '-' }}</td>
                                <td>{{ $s->vehicle->operational_number ?? '-' }}</td>
                                <td>
                                    @if($s->subscription_type == 'go') ذهاب فقط
                                    @elseif($s->subscription_type == 'return') عودة فقط
                                    @else ذهاب وعودة @endif
                                </td>
                                <td class="{{ $s->status_class }}">{{ $s->status_text }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @endforeach
        @endforeach

    @endif



    {{-- ========================================================= --}}
    {{-- 2) مرحلة واحدة --}}
    {{-- ========================================================= --}}
    @if($order_by == 'stage_single')

        <h3 class="fw-bold mt-4" style="font-size:20px;">المرحلة: {{ $stage }}</h3>

        @foreach($grouped as $grade => $students)
            <h4 class="fw-bold mt-3" style="font-size:18px;">الصف: {{ $grade }}</h4>

            <table class="table">
                <thead>
                    <tr>
                        <th>الطالب</th>
                        <th>الفرع</th>
                        <th>ولي الأمر</th>
                        <th>رقم الأب</th>
                        <th>رقم الأم</th>
                        <th>رقم إضافي</th>
                        <th>الحي</th>
                        <th>الباص</th>
                        <th>الاشتراك</th>
                        <th>الحالة</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($students as $s)
                        <tr>
                            <td>{{ $s->name }}</td>
                            <td>{{ $s->branch->name ?? '-' }}</td>
                            <td>{{ $s->guardian_name ?? '-' }}</td>
                            <td>{{ $s->father_phone ?? '-' }}</td>
                            <td>{{ $s->mother_phone ?? '-' }}</td>
                            <td>{{ $s->extra_phone ?? '-' }}</td>
                            <td>{{ $s->district ?? '-' }}</td>
                            <td>{{ $s->vehicle->operational_number ?? '-' }}</td>
                            <td>
                                @if($s->subscription_type == 'go') ذهاب فقط
                                @elseif($s->subscription_type == 'return') عودة فقط
                                @else ذهاب وعودة @endif
                            </td>
                            <td class="{{ $s->status_class }}">{{ $s->status_text }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endforeach

    @endif



    {{-- ========================================================= --}}
    {{-- 3) باص واحد --}}
    {{-- ========================================================= --}}
    @if($order_by == 'bus')

        <h3 class="fw-bold mt-4" style="font-size:20px;">الباص: {{ $bus->operational_number }}</h3>

        <table class="table">
            <thead>
                <tr>
                    <th>الطالب</th>
                    <th>الفرع</th>
                    <th>ولي الأمر</th>
                    <th>رقم الأب</th>
                    <th>رقم الأم</th>
                    <th>رقم إضافي</th>
                    <th>الحي</th>
                    <th>الاشتراك</th>
                    <th>الحالة</th>
                </tr>
            </thead>
            <tbody>
                @foreach($students as $s)
                    <tr>
                        <td>{{ $s->name }}</td>
                        <td>{{ $s->branch->name ?? '-' }}</td>
                        <td>{{ $s->guardian_name ?? '-' }}</td>
                        <td>{{ $s->father_phone ?? '-' }}</td>
                        <td>{{ $s->mother_phone ?? '-' }}</td>
                        <td>{{ $s->extra_phone ?? '-' }}</td>
                        <td>{{ $s->district ?? '-' }}</td>
                        <td>
                            @if($s->subscription_type == 'go') ذهاب فقط
                            @elseif($s->subscription_type == 'return') عودة فقط
                            @else ذهاب وعودة @endif
                        </td>
                        <td class="{{ $s->status_class }}">{{ $s->status_text }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

    @endif



    {{-- ========================================================= --}}
    {{-- 4) كل الباصات --}}
    {{-- ========================================================= --}}
    @if($order_by == 'all_buses')

        @foreach($buses as $bus)
            <h3 class="fw-bold mt-4" style="font-size:20px;">الباص: {{ $bus->operational_number }}</h3>

            <table class="table">
                <thead>
                    <tr>
                        <th>الطالب</th>
                        <th>الفرع</th>
                        <th>ولي الأمر</th>
                        <th>رقم الأب</th>
                        <th>رقم الأم</th>
                        <th>رقم إضافي</th>
                        <th>الحي</th>
                        <th>الاشتراك</th>
                        <th>الحالة</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($bus->students as $s)
                        <tr>
                            <td>{{ $s->name }}</td>
                            <td>{{ $s->branch->name ?? '-' }}</td>
                            <td>{{ $s->guardian_name ?? '-' }}</td>
                            <td>{{ $s->father_phone ?? '-' }}</td>
                            <td>{{ $s->mother_phone ?? '-' }}</td>
                            <td>{{ $s->extra_phone ?? '-' }}</td>
                            <td>{{ $s->district ?? '-' }}</td>
                            <td>
                                @if($s->subscription_type == 'go') ذهاب فقط
                                @elseif($s->subscription_type == 'return') عودة فقط
                                @else ذهاب وعودة @endif
                            </td>
                            <td class="{{ $s->status_class }}">{{ $s->status_text }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            <hr style="margin:40px 0;">
        @endforeach

    @endif

</div>

@endsection
