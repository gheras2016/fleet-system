@extends('layout.layout')

@section('content')

<div class="container">

    {{-- الهيدر --}}
    <div class="card shadow-sm mb-4" style="border-radius: 10px;">
        <div class="card-body d-flex justify-content-between align-items-center">

            @php
                $status = strtolower(trim($maintenance->status));
                $type   = strtolower(trim($maintenance->type));

                $statusText = [
                    'open' => 'مفتوح',
                    'in_progress' => 'قيد التنفيذ',
                    'closed' => 'مغلق'
                ][$status] ?? '—';

                $typeText = [
                    'internal' => 'داخلية',
                    'external' => 'خارجية'
                ][$type] ?? '—';
            @endphp

            <div>
                <h4 class="fw-bold mb-1">
                    <i class="bi bi-receipt-cutoff" style="margin-left:6px;"></i>
                    فاتورة الصيانة رقم {{ $maintenance->id }}
                </h4>

                <div class="text-muted" style="font-size: 0.9rem;">

                    {{-- تاريخ الطلب --}}
                    <span class="me-3">
                        <i class="bi bi-calendar-event"></i>
                        تاريخ الطلب:
                        {{ $maintenance->requested_at ? $maintenance->requested_at->format('Y-m-d H:i') : '—' }}
                    </span>

                    {{-- الحالة + تاريخ الإغلاق --}}
                    <span class="me-3">
                        <i class="bi bi-info-circle"></i>
                        الحالة:
                        <strong>{{ $statusText }}</strong>

                        @if($status === 'closed' && $maintenance->completed_at)
                            <span class="text-muted ms-2" style="font-size: 0.85rem;">
                                (تاريخ الإغلاق: {{ $maintenance->completed_at->format('Y-m-d H:i') }})
                            </span>
                        @endif
                    </span>

                </div>
            </div>

            <div class="d-flex gap-2">

                {{-- زر الطباعة --}}
                <a href="{{ route('maintenances.print', $maintenance->id) }}?print=1"
                   target="_blank"
                   class="btn btn-dark px-4 py-2 fw-bold">
                    <i class="bi bi-printer"></i> طباعة
                </a>

                {{-- زر PDF --}}
                <a href="{{ route('maintenances.pdf.view', $maintenance->id) }}"
                   target="_blank"
                   class="btn btn-danger px-4 py-2 fw-bold">
                    <i class="bi bi-file-earmark-pdf"></i> PDF
                </a>

            </div>

        </div>
    </div>

    {{-- معلومات المركبة --}}
    <div class="card mb-4">
        <div class="card-header fw-bold">معلومات المركبة</div>
        <div class="card-body">

            <p><strong>الرقم التشغيلي:</strong> {{ $maintenance->vehicle->operational_number }}</p>

            {{-- نترك رقم اللوحة مخفيًا لأنه حكومي فقط --}}
            {{-- <p><strong>رقم اللوحة:</strong> {{ $maintenance->vehicle->plate_number }}</p> --}}

            {{-- نترك الموديل مخفيًا لأنه غير مهم في العمليات الداخلية --}}
            {{-- <p><strong>الموديل:</strong> {{ $maintenance->vehicle->model }}</p> --}}

            <p>
                <strong>نوع الصيانة:</strong>
                {{ $typeText }}
            </p>

        </div>
    </div>

    {{-- الوصف --}}
    <div class="card mb-4">
        <div class="card-header fw-bold">الوصف</div>
        <div class="card-body">
            <p>{{ $maintenance->problem_description ?: '—' }}</p>
        </div>
    </div>

    {{-- جدول قطع الغيار --}}
    <div class="card mb-4">
        <div class="card-header fw-bold">تفاصيل قطع الغيار</div>

        <div class="card-body">

            <table class="table table-bordered table-striped">
                <thead class="table-light">
                    <tr>
                        <th>القطعة</th>
                        <th>الكمية</th>
                        <th>سعر الوحدة</th>
                        <th>الإجمالي</th>
                        <th>النوع</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach($maintenance->spareParts as $part)
                        <tr>
                            <td>{{ $part->sparePart?->name ?? $part->external_name }}</td>
                            <td>{{ $part->quantity_used }}</td>
                            <td>{{ number_format($part->unit_price, 2) }}</td>
                            <td>{{ number_format($part->total_price, 2) }}</td>
                            <td>{{ $part->source_type == 'stock' ? 'مخزون' : 'شراء خارجي' }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

        </div>
    </div>

    {{-- التكاليف --}}
    <div class="card mb-4">
        <div class="card-header fw-bold">التكاليف</div>

        <div class="card-body">

            @php
                $partsCost = floatval($maintenance->spareParts->sum('total_price'));
                $labor = floatval($maintenance->labor_cost ?? 0);
                $total = $partsCost + $labor;
            @endphp

            <table class="table table-bordered">

                <tr>
                    <th>تكلفة قطع الغيار</th>
                    <td>{{ number_format($partsCost, 2) }} ريال</td>
                </tr>

                @if($labor > 0)
                <tr>
                    <th>تكلفة المصنعية</th>
                    <td>{{ number_format($labor, 2) }} ريال</td>
                </tr>
                @endif

                <tr class="table-dark fw-bold">
                    <th>الإجمالي النهائي</th>
                    <td>{{ number_format($total, 2) }} ريال</td>
                </tr>

            </table>

        </div>
    </div>

    {{-- الأزرار --}}
    <div class="d-flex gap-2 mt-3">

        <a href="{{ route('maintenances.index') }}" class="btn btn-secondary fw-bold px-4">
            <i class="bi bi-arrow-right-circle"></i> رجوع
        </a>

        <a href="{{ route('maintenances.edit', $maintenance) }}" class="btn btn-primary fw-bold px-4">
            <i class="bi bi-pencil-square"></i> تعديل
        </a>

        <a href="{{ route('maintenances.confirm-delete', $maintenance) }}"
           class="btn btn-danger fw-bold px-4">
            <i class="bi bi-trash"></i> حذف
        </a>

    </div>

</div>

@endsection
