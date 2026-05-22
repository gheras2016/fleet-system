{{-- تقرير استهلاك الزيت --}}

<div class="card shadow-sm p-4">

    <table class="table table-hover align-middle">
        <thead class="table-dark">
            <tr>
                <th>المركبة (الرقم التشغيلي)</th>
                <th>عدد عمليات التغيير</th>
                <th>إجمالي الزيت المستخدم</th>
                <th>المسافة المقطوعة</th>
                <th>معدل الاستهلاك (لتر/1000كم)</th>
                <th>الحالة</th>
            </tr>
        </thead>

        <tbody>
            @foreach($consumptionData as $row)
            <tr>

                {{-- الرقم التشغيلي بدل رقم اللوحة --}}
                <td>{{ $row['operational_number'] ?? $row['vehicle'] }}</td>

                <td>{{ $row['changes'] }}</td>
                <td>{{ $row['total_oil'] }} لتر</td>
                <td>{{ $row['distance'] }}</td>
                <td>{{ $row['consumption'] }}</td>

                <td>
                    <span class="badge bg-{{ $row['status']['color'] }}">
                        {{ $row['status']['label'] }}
                    </span>
                </td>

            </tr>
            @endforeach
        </tbody>
    </table>

</div>
