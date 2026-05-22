{{-- تقرير تكاليف الزيت --}}

<div class="card shadow-sm p-4">

    <table class="table table-hover align-middle">
        <thead class="table-dark">
            <tr>
                <th>نوع الزيت</th>
                <th>متوسط سعر اللتر</th>
                <th>الكمية المضافة</th>
                <th>تكلفة المضاف</th>
                <th>الكمية المستخدمة</th>
                <th>تكلفة المستخدم</th>
                <th>المتبقي</th>
                <th>تكلفة المتبقي</th>
            </tr>
        </thead>

        <tbody>
            @foreach($costData as $row)
            <tr>
                {{-- نوع الزيت --}}
                <td>{{ $row['type'] }}</td>

                {{-- متوسط سعر اللتر --}}
                <td>
                    {{ number_format($row['avg_price'], 2) }}
                    <span class="text-muted">ر.س</span>
                </td>

                {{-- الكمية المضافة --}}
                <td>{{ $row['added_qty'] }} لتر</td>

                {{-- تكلفة المضاف --}}
                <td>
                    {{ number_format($row['added_cost'], 2) }}
                    <span class="text-muted">ر.س</span>
                </td>

                {{-- الكمية المستخدمة --}}
                <td>{{ $row['used_qty'] }} لتر</td>

                {{-- تكلفة المستخدم --}}
                <td>
                    {{ number_format($row['used_cost'], 2) }}
                    <span class="text-muted">ر.س</span>
                </td>

                {{-- المتبقي --}}
                <td>{{ $row['remaining_qty'] }} لتر</td>

                {{-- تكلفة المتبقي --}}
                <td>
                    {{ number_format($row['remaining_cost'], 2) }}
                    <span class="text-muted">ر.س</span>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>

</div>
