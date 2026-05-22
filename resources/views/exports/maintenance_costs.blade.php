<table>
    <thead>
        <tr>
            <th>الشهر</th>
            <th>إجمالي التكلفة</th>
        </tr>
    </thead>

    <tbody>
        @foreach($monthlyCosts as $row)
        <tr>
            <td>{{ $row['month'] }}</td>
            <td>{{ $row['total'] }}</td>
        </tr>
        @endforeach

        <tr>
            <td><strong>الإجمالي الكلي</strong></td>
            <td><strong>{{ $totalCost }}</strong></td>
        </tr>
    </tbody>
</table>
