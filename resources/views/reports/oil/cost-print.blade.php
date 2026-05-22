<table>
    <thead>
        <tr>
            <th>نوع الزيت</th>
            <th>متوسط سعر اللتر</th>
            <th>المضاف</th>
            <th>تكلفة المضاف</th>
            <th>المستخدم</th>
            <th>تكلفة المستخدم</th>
            <th>المتبقي</th>
            <th>تكلفة المتبقي</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($cost as $row)
            <tr>
                <td>{{ $row['type'] }}</td>
                <td>{{ number_format($row['avg_price'], 2) }} ر.س</td>
                <td>{{ number_format($row['added_qty'], 2) }} لتر</td>
                <td>{{ number_format($row['added_cost'], 2) }} ر.س</td>
                <td>{{ number_format($row['used_qty'], 2) }} لتر</td>
                <td>{{ number_format($row['used_cost'], 2) }} ر.س</td>
                <td>{{ number_format($row['remaining_qty'], 2) }} لتر</td>
                <td>{{ number_format($row['remaining_cost'], 2) }} ر.س</td>
            </tr>
        @endforeach
    </tbody>
</table>
