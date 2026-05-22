<table>
    <tr>
        <th colspan="10" style="font-size:18px; font-weight:bold; text-align:center;">
            تقرير قطع الغيار
        </th>
    </tr>

    <tr>
        <td colspan="10" style="text-align:center;">
            @if($view == 'consumption')
                تقرير الاستهلاك
            @elseif($view == 'inventory')
                تقرير المخزون
            @elseif($view == 'summary')
                الملخص المالي
            @else
                تقرير شامل (المخزون + الاستهلاك + الملخص)
            @endif
        </td>
    </tr>

    <tr><td colspan="10"></td></tr>

    {{-- ===========================
            الملخص المالي
    ============================ --}}
    @if($view == 'summary' || $view == 'all')

        @php
            $total_inventory_qty   = $parts->sum('quantity');
            $total_inventory_items = $parts->count();
            $avg_unit_price        = $parts->avg('unit_price');
        @endphp

        <tr><th colspan="10">الملخص المالي</th></tr>

        <tr><td>إجمالي قيمة المخزون</td><td>{{ number_format($total_inventory_value, 2) }}</td></tr>
        <tr><td>عدد القطع</td><td>{{ $total_inventory_items }}</td></tr>
        <tr><td>إجمالي الكميات</td><td>{{ $total_inventory_qty }}</td></tr>
        <tr><td>متوسط سعر الوحدة</td><td>{{ number_format($avg_unit_price, 2) }}</td></tr>

        <tr><td colspan="10"></td></tr>

    @endif

    {{-- ===========================
            الاستهلاك
    ============================ --}}
    @if($view == 'consumption' || $view == 'all')

        <tr><th colspan="10">تفاصيل الاستهلاك</th></tr>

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

        @foreach ($consumption['items'] as $item)
        <tr>
            <td>{{ $item->name }}</td>
            <td>{{ $item->category_name ?? '—' }}</td>
            <td>{{ $item->quantity_used }}</td>
            <td>{{ number_format($item->unit_price, 2) }}</td>
            <td>{{ number_format($item->total_price, 2) }}</td>
            <td>{{ $item->source_type == 'stock' ? 'مخزون' : 'خارجي' }}</td>
            <td>{{ $item->plate_number ?? '—' }}</td>
            <td>{{ $item->maintenance_date }}</td>
        </tr>
        @endforeach

        <tr>
            <th colspan="4" style="text-align:center;">إجمالي الاستهلاك</th>
            <th>{{ number_format($consumption['total_consumption'], 2) }}</th>
            <th colspan="4"></th>
        </tr>

        <tr><td colspan="10"></td></tr>

    @endif

    {{-- ===========================
            المخزون
    ============================ --}}
    @if($view == 'inventory' || $view == 'all')

        <tr><th colspan="10">المخزون الحالي</th></tr>

        <tr>
            <th>اسم القطعة</th>
            <th>التصنيف</th>
            <th>الكمية</th>
            <th>الحد الأدنى</th>
            <th>سعر الوحدة</th>
            <th>القيمة</th>
            <th>الموقع</th>
        </tr>

        @foreach ($parts as $part)
        <tr>
            <td>{{ $part->name }}</td>
            <td>{{ $part->category?->name ?? '—' }}</td>
            <td>{{ $part->quantity }}</td>
            <td>{{ $part->min_quantity }}</td>
            <td>{{ number_format($part->unit_price, 2) }}</td>
            <td>{{ number_format($part->total_value, 2) }}</td>
            <td>{{ $part->location ?? '—' }}</td>
        </tr>
        @endforeach

        <tr>
            <th colspan="4" style="text-align:center;">إجمالي قيمة المخزون</th>
            <th>{{ number_format($total_inventory_value, 2) }}</th>
            <th colspan="2"></th>
        </tr>

    @endif

</table>
