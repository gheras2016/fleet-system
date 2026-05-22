<table>
    <thead>
        <tr>
            <th>نوع الزيت</th>
            <th>المضاف</th>
            <th>المستخدم</th>
            <th>المتبقي</th>
            <th>النسبة</th>
            <th>آخر إضافة</th>
            <th>الحالة</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($stock as $row)
            <tr>
                <td>{{ $row['type'] }}</td>
                <td>{{ number_format($row['added'], 2) }} لتر</td>
                <td>{{ number_format($row['used'], 2) }} لتر</td>
                <td>{{ number_format($row['available'], 2) }} لتر</td>
                <td>{{ $row['percent'] }}%</td>
                <td>{{ $row['last_date'] }}</td>
                <td>{{ $row['status']['label'] }}</td>
            </tr>
        @endforeach
    </tbody>
</table>
