@extends('layout.print')

@section('title', 'طباعة الصيانة')

@section('content')

@php
    $status = strtolower($maintenance->status);
    $type   = strtolower($maintenance->type);

    $statusText = [
        'open' => 'مفتوح',
        'in_progress' => 'قيد التنفيذ',
        'closed' => 'مغلق'
    ][$status] ?? '—';

    $typeText = [
        'internal' => 'داخلية',
        'external' => 'خارجية'
    ][$type] ?? '—';

    // هل الصفحة مفتوحة من زر الطباعة؟
    $autoPrint = request()->query('print') == 1;
@endphp

{{-- ===========================
        الهيدر الاحترافي
=========================== --}}
<table style="width:100%; margin-bottom:25px;">
    <tr>

        {{-- الشعار --}}
        <td style="width:30%; text-align:right;">
            <img src="{{ asset('logo.png') }}" style="width:110px;">
        </td>

        {{-- بيانات المؤسسة --}}
        <td style="width:40%; text-align:center;">
            <h2 style="margin:0; font-size:18px; font-weight:700;">مدارس غراس الأخلاق التعليمية</h2>
            <h4 style="margin:0; font-size:13px; font-weight:600;">قسم الحركة والنقل</h4>

            <p style="margin:0; margin-top:6px; font-size:14px;">تقرير صيانة مركبة</p>

            <p style="margin:0; font-size:14px;">
                رقم الفاتورة:
                <strong>{{ $maintenance->id }}</strong>
            </p>

            <p style="margin:0; font-size:14px;">
                تاريخ الطباعة:
                <strong>{{ now()->format('Y-m-d') }}</strong>
            </p>
        </td>

        {{-- QR --}}
        <td style="width:30%; text-align:left;">
            {!! QrCode::size(80)->generate(url('/maintenances/'.$maintenance->id)) !!}
        </td>

    </tr>
</table>

<hr style="border:1px solid #000; margin-bottom:25px;">


{{-- ===========================
        بيانات التذكرة
=========================== --}}
<h4 style="font-weight:700; margin-bottom:10px; font-size:17px;">بيانات التذكرة</h4>

<table class="table table-bordered" style="width:100%; border-collapse: collapse;">
    <tr>
        <th style="width:200px;">المركبة (الرقم التشغيلي)</th>
        <td>{{ $maintenance->vehicle?->operational_number }}</td>
    </tr>

    <tr>
        <th>الحالة</th>
        <td>
            {{ $statusText }}

            @if($status === 'closed' && $maintenance->completed_at)
                <span style="color:#555; margin-right:10px;">
                    (تاريخ الإغلاق: {{ $maintenance->completed_at->format('Y-m-d H:i') }})
                </span>
            @endif
        </td>
    </tr>

    <tr>
        <th>نوع الصيانة</th>
        <td>{{ $typeText }}</td>
    </tr>

    <tr>
        <th>تاريخ الطلب</th>
        <td>{{ $maintenance->requested_at ? $maintenance->requested_at->format('Y-m-d H:i') : '—' }}</td>
    </tr>

    <tr>
        <th>تاريخ الإنجاز</th>
        <td>{{ $maintenance->completed_at ? $maintenance->completed_at->format('Y-m-d H:i') : '—' }}</td>
    </tr>
</table>


{{-- ===========================
        الوصف
=========================== --}}
<h4 style="font-weight:700; margin-top:25px; font-size:17px;">الوصف</h4>
<p>{{ $maintenance->problem_description ?: '—' }}</p>


{{-- ===========================
        التشخيص
=========================== --}}
@if($maintenance->diagnosis)
    <h4 style="font-weight:700; margin-top:25px;">التشخيص</h4>
    <p>{{ $maintenance->diagnosis }}</p>
@endif


{{-- ===========================
        الأعمال المنجزة
=========================== --}}
@if($maintenance->work_done)
    <h4 style="font-weight:700; margin-top:25px;">الأعمال المنجزة</h4>
    <p>{{ $maintenance->work_done }}</p>
@endif


{{-- ===========================
        قطع الغيار
=========================== --}}
<h4 style="font-weight:700; margin-top:25px;font-size:17px;">القطع المستخدمة</h4>

@if($maintenance->spareParts->count())
    <table class="table table-bordered" style="width:100%; border-collapse: collapse;">
        <thead>
            <tr>
                <th>اسم القطعة</th>
                <th>الكمية</th>
                <th>السعر للوحدة</th>
                <th>الإجمالي</th>
                <th>النوع</th>
            </tr>
        </thead>
        <tbody>
            @foreach($maintenance->spareParts as $p)
            <tr>
                <td>{{ $p->sparePart?->name ?? $p->external_name }}</td>
                <td>{{ $p->quantity_used }}</td>
                <td>{{ number_format($p->unit_price, 2) }}</td>
                <td>{{ number_format($p->total_price, 2) }}</td>
                <td>{{ $p->source_type == 'stock' ? 'من المخزون' : 'شراء خارجي' }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
@else
    <p style="color:#777;">لا توجد قطع غيار مسجلة</p>
@endif


{{-- ===========================
        التكاليف
=========================== --}}
<h4 style="font-weight:700; margin-top:25px;font-size:17px;">التكاليف</h4>

<table class="table table-bordered" style="width:100%; border-collapse: collapse;">
    <tr>
        <th>تكلفة العمالة</th>
        <td>{{ number_format($maintenance->labor_cost ?? 0, 2) }}</td>
    </tr>

    <tr>
        <th>تكلفة قطع الغيار</th>
        <td>{{ number_format($maintenance->spare_parts_cost ?? 0, 2) }}</td>
    </tr>

    <tr>
        <th>الإجمالي</th>
        <td><strong>{{ number_format($maintenance->total_cost ?? 0, 2) }}</strong></td>
    </tr>
</table>


{{-- ===========================
        الطباعة التلقائية
=========================== --}}
@if($autoPrint)
<script>
    window.onload = function () {
        window.print();
        window.onafterprint = function () {
            window.close();
        };
    };
</script>
@endif

@endsection
