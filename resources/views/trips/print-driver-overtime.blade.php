<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>طباعة تقرير الزمن الإضافي للسائق</title>

    <style>
        body {
            font-family: "Tahoma", sans-serif;
            padding: 20px;
        }

        h2 {
            text-align: center;
            margin-bottom: 20px;
        }

        p {
            font-size: 15px;
            margin: 5px 0;
            font-weight: bold;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }

        table, th, td {
            border: 1px solid #444;
        }

        th, td {
            padding: 8px;
            text-align: center;
            font-size: 14px;
        }

        .danger {
            color: red;
            font-weight: bold;
        }

        @media print {
            body {
                margin: 0;
                padding: 0;
            }
        }
    </style>

    <script>
        window.onload = function () {
            window.print();
            setTimeout(() => window.close(), 500);
        };
    </script>
</head>

<body>

<h2>تقرير الزمن الإضافي الشهري للسائق</h2>

{{-- معلومات السائق --}}
<p><strong>السائق:</strong> {{ $trips->first()->vehicles->first()->driver->name ?? '—' }}</p>
<p><strong>الشهر:</strong> {{ $selectedMonth }}</p>
<p><strong>إجمالي الساعات الإضافية:</strong> {{ $totalOvertimeHours }} ساعة</p>

<table>
    <thead>
        <tr>
            <th>التاريخ</th>
            <th>اليوم</th>
            <th>المركبة</th>
            <th>من</th>
            <th>إلى</th>
            <th>الزمن الإضافي</th>
        </tr>
    </thead>

    <tbody>
        @foreach($trips as $trip)
            <tr>
                <td>{{ $trip->start_time->format('Y-m-d') }}</td>
                <td>{{ $trip->start_time->translatedFormat('l') }}</td>
                <td>{{ $trip->vehicles->first()->vehicle->operational_number ?? '—' }}</td>
                <td>{{ $trip->start_time->format('H:i') }}</td>
                <td>{{ $trip->end_time->format('H:i') }}</td>

                <td class="danger">
                    {{ $trip->overtime_hours }} ساعة
                </td>
            </tr>
        @endforeach
    </tbody>
</table>

</body>
</html>
