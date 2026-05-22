<table>
    <thead>
        <tr>
            <th>رقم المركبة</th>
            <th>عدد تغييرات الزيت</th>
            <th>إجمالي اللترات</th>
            <th>المسافة المقطوعة</th>
            <th>الاستهلاك لكل 1000 كم</th>
            <th>الحالة</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($consumption as $row)
            <tr>
                <td>{{ $row['vehicle'] }}</td>
                <td>{{ $row['changes'] }}</td>
                <td>{{ number_format($row['total_oil'], 2) }} لتر</td>
                <td>{{ $row['distance'] }}</td>
                <td>{{ $row['consumption'] }}</td>
                <td>{{ $row['status']['label'] }}</td>
            </tr>
        @endforeach
    </tbody>
</table>
