<table>
    <thead>
        <tr>
            <th>المركبة</th>
            <th>الحالة</th>
            <th>النوع</th>
            <th>تاريخ الطلب</th>
            <th>تاريخ الإغلاق</th>
            <th>التكلفة</th>
        </tr>
    </thead>

    <tbody>
        @foreach($filtered as $m)
        <tr>
            <td>{{ $m->vehicle?->plate_number }}</td>
            <td>{{ $m->status }}</td>
            <td>{{ $m->type }}</td>
            <td>{{ $m->requested_at?->format('Y-m-d') }}</td>
            <td>{{ $m->completed_at?->format('Y-m-d') }}</td>
            <td>{{ $m->total_cost }}</td>
        </tr>
        @endforeach
    </tbody>
</table>
