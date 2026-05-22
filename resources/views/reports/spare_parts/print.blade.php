<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>طباعة تقرير قطع الغيار</title>

    <style>
        @page { size: A4; margin: 10mm; }
        body { font-family: "Tahoma", sans-serif; margin: 0; padding: 0; color: #000; }

        .header-wrapper { display: flex; justify-content: space-between; align-items: center; margin-bottom: 15px; padding: 0 10px; }
        .header-logo img { width: 110px; }
        .header-center { text-align: center; flex-grow: 1; }
        .header-center h2 { margin: 0; font-size: 22px; font-weight: bold; }
        .header-center h4 { margin: 5px 0; font-size: 16px; color: #444; }
        .header-center p { margin: 0; font-size: 13px; color: #666; }
        .header-qr img { width: 110px; }

        .section-title { margin-top: 20px; font-size: 17px; font-weight: bold; border-bottom: 2px solid #000; padding-bottom: 4px; }

        table { width: 100%; border-collapse: collapse; margin-top: 12px; }
        table th, table td { border: 1px solid #444; padding: 6px; font-size: 13px; }
        table th { background: #eaeaea; font-weight: bold; }

        .total-row { background: #222; color: #fff; font-weight: bold; }

        .footer { margin-top: 25px; text-align: center; font-size: 12px; color: #666; }

        @media print { .no-print { display: none !important; } }
    </style>
</head>

<body>

    {{-- ===========================
            رأس الصفحة
    ============================ --}}
    <div class="header-wrapper">
        <div class="header-logo">
            <img src="{{ asset('logo.png') }}" alt="Logo">
        </div>

        <div class="header-center">
            <h2>تقرير قطع الغيار</h2>

            @if($view == 'consumption')
                <h4>(تقرير الاستهلاك)</h4>
            @elseif($view == 'inventory')
                <h4>(تقرير المخزون)</h4>
            @elseif($view == 'summary')
                <h4>(الملخص المالي)</h4>
            @else
                <h4>(المخزون + الاستهلاك + الملخص)</h4>
            @endif

            <p>تاريخ الطباعة: {{ now()->format('Y-m-d H:i') }}</p>
        </div>

        <div class="header-qr">
            <img src="https://api.qrserver.com/v1/create-qr-code/?size=200x200&data={{ urlencode(url()->full()) }}" alt="QR Code">
        </div>
    </div>

    {{-- ===========================
            الملخص المالي (summary)
    ============================ --}}
    @if($view == 'summary' || $view == 'all')

        @php
            $total_inventory_qty   = $parts->sum('quantity');
            $total_inventory_items = $parts->count();
            $avg_unit_price        = $parts->avg('unit_price');
        @endphp

        <div style="border:1px solid #444; padding:10px; margin-bottom:15px; font-size:14px;">
            <strong>ملخص مالي:</strong><br>
            إجمالي قيمة المخزون: {{ number_format($total_inventory_value, 2) }} ريال<br>
            إجمالي عدد القطع: {{ $total_inventory_items }}<br>
            إجمالي الكميات: {{ $total_inventory_qty }}<br>
            متوسط سعر الوحدة: {{ number_format($avg_unit_price, 2) }} ريال<br>
        </div>

    @endif

    {{-- ===========================
            جدول الاستهلاك
    ============================ --}}
    @if(($view == 'consumption' || $view == 'all') && count($consumption['items']) > 0)

        <div class="section-title">تفاصيل الاستهلاك</div>

        <table>
            <thead>
                <tr>
                    <th>اسم القطعة</th>
                    <th>التصنيف</th>
                    <th>الكمية المستخدمة</th>
                    <th>سعر الوحدة</th>
                    <th>القيمة</th>
                    <th>المصدر</th>
                    <th>المركبة</th>
                    <th>التاريخ</th>
                </tr>
            </thead>

            <tbody>
                @foreach ($consumption['items'] as $item)
                <tr>
                    <td>{{ $item->name }}</td>
                    <td>{{ $item->category_name ?? '—' }}</td>
                    <td>{{ $item->quantity_used }}</td>
                    <td>{{ number_format($item->unit_price, 2) }} ريال</td>
                    <td>{{ number_format($item->total_price, 2) }} ريال</td>
                    <td>{{ $item->source_type == 'stock' ? 'مخزون' : 'خارجي' }}</td>
                    <td>{{ $item->plate_number ?? '—' }}</td>
                    <td>{{ $item->maintenance_date }}</td>
                </tr>
                @endforeach

                <tr class="total-row">
                    <td colspan="4" style="text-align:center;">إجمالي الاستهلاك</td>
                    <td>{{ number_format($consumption['total_consumption'], 2) }}</td>
                    <td colspan="3"></td>
                </tr>

            </tbody>
        </table>

    @endif

    {{-- ===========================
            جدول المخزون
    ============================ --}}
    @if($view == 'inventory' || $view == 'all')

        <div class="section-title">المخزون الحالي</div>

        <table>
            <thead>
                <tr>
                    <th>اسم القطعة</th>
                    <th>التصنيف</th>
                    <th>الكمية</th>
                    <th>الحد الأدنى</th>
                    <th>سعر الوحدة</th>
                    <th>القيمة</th>
                    <th>الموقع</th>
                </tr>
            </thead>

            <tbody>
                @foreach ($parts as $part)
                <tr>
                    <td>{{ $part->name }}</td>
                    <td>{{ $part->category?->name ?? '—' }}</td>
                    <td>{{ $part->quantity }}</td>
                    <td>{{ $part->min_quantity }}</td>
                    <td>{{ number_format($part->unit_price, 2) }} ريال</td>
                    <td>{{ number_format($part->total_value, 2) }} ريال</td>
                    <td>{{ $part->location ?? '—' }}</td>
                </tr>
                @endforeach

                <tr class="total-row">
                    <td colspan="4" style="text-align:center;">إجمالي قيمة المخزون</td>
                    <td>{{ number_format($total_inventory_value, 2) }}</td>
                    <td colspan="2"></td>
                </tr>

            </tbody>
        </table>

    @endif

    {{-- ===========================
            تذييل الصفحة
    ============================ --}}
    <div class="footer">
        نظام إدارة الحرة والنقل — صفحة الطباعة  
    </div>

    {{-- ===========================
            الطباعة + الرجوع التلقائي
    ============================ --}}
    <script>
        window.onload = function () {
            window.print();
        };

        // يرجع للتقرير بعد الطباعة أو الإلغاء
        window.onafterprint = function () {
            window.location.href = "{{ route('reports.spare_parts', request()->query()) }}";
        };
    </script>

</body>
</html>
