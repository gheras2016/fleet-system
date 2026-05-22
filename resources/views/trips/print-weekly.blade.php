<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>طباعة تقرير الرحلات الأسبوعية</title>

    <style>
        body {
            font-family: "Tahoma", sans-serif;
            padding: 20px;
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

        h2 {
            text-align: center;
            margin-bottom: 20px;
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

            // إغلاق الصفحة بعد الطباعة
            setTimeout(() => {
                window.close();
            }, 500);
        };
    </script>
</head>

<body>

<h2>تقرير الرحلات الأسبوعية</h2>

<table>
    <thead>
        <tr>
            <th>#</th>
            <th>السائق</th>
            <th>المركبة</th>
            <th>نوع الرحلة</th>
            <th>من</th>
            <th>إلى</th>
            <th>المدة</th>
        </tr>
    </thead>

    <tbody>
        @foreach($trips as $trip)
            @php
                $duration = $trip->start_time->diffInMinutes($trip->end_time);
            @endphp

            <tr>
                <td>{{ $trip->id }}</td>
                <td>{{ $trip->vehicles->first()->driver->name ?? '—' }}</td>
                <td>{{ $trip->vehicles->first()->vehicle->operational_number ?? '—' }}</td>
                <td>{{ $trip->type == 'mission' ? 'مشوار' : 'مدرسية' }}</td>
                <td>{{ $trip->start_time }}</td>
                <td>{{ $trip->end_time }}</td>
                <td>{{ round($duration / 60, 2) }} ساعة</td>
            </tr>
        @endforeach
    </tbody>
</table>

</body>
</html>
