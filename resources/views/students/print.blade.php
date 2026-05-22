<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>كشف بيانات الطلاب</title>

    <style>
        body {
            font-family: "Tahoma";
            padding: 25px;
            background: #f5f7fa;
        }

        /* ====== رأس الصفحة ====== */
        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
        }

        .center-title {
            text-align: center;
            flex: 1;
        }

        .school-title {
            font-size: 28px;
            font-weight: bold;
            color: #003366;
        }

        .sub-title {
            font-size: 20px;
            margin-top: 5px;
            color: #444;
        }

        .date {
            font-size: 14px;
            margin-top: 5px;
            color: #555;
        }

        .logo img {
            width: 150px;
            height: auto;
        }

        .qr img {
            width: 110px;
            height: 110px;
        }

        /* ====== الجدول ====== */
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 25px;
            background: white;
        }

        th {
            background: #003366;
            color: white;
            padding: 10px;
            border: 1px solid #ddd;
            font-size: 14px;
        }

        td {
            border: 1px solid #ddd;
            padding: 8px;
            font-size: 13px;
            text-align: center;
        }

        tr:nth-child(even) {
            background: #eef3ff;
        }

        @media print {
            body {
                background: white;
                padding: 0;
            }
        }
    </style>

    <script>
        window.onload = function () {
            window.print();
            window.onafterprint = function () {
                window.location.href = "{{ route('students.index') }}";
            };
        };
    </script>
</head>

<body>

<!-- ====== رأس الصفحة ====== -->
<div class="header">

    <!-- الباركود على اليمين -->
    <div class="qr">
        <img src="https://api.qrserver.com/v1/create-qr-code/?size=110x110&data={{ urlencode(url()->current()) }}" alt="QR Code">
    </div>

    <!-- العنوان في المنتصف -->
    <div class="center-title">
        <div class="school-title">مدارس غراس الأخلاق التعليمية</div>
        <div class="sub-title">كشف بيانات الطلاب</div>
        <div class="date">تاريخ الطباعة: {{ date('Y-m-d') }}</div>
    </div>

    <!-- اللوجو على الشمال -->
    <div class="logo">
        <img src="{{ asset('logo.png') }}" alt="School Logo">
    </div>

</div>

<!-- ====== الجدول ====== -->
<table>
    <thead>
        <tr>
            <th>الاسم</th>
            <th>الفرع</th>
            <th>المرحلة</th>
            <th>الصف</th>
            <th>الحي</th>
            <th>نوع الرحلة</th>
            <th>المركبة</th>
        </tr>
    </thead>

    <tbody>
        @foreach($students as $student)

            @php
                $go   = $student->vehicles->where('pivot.type', 'go')->first();
                $ret  = $student->vehicles->where('pivot.type', 'return')->first();
                $both = $student->vehicles->where('pivot.type', 'both')->first();
            @endphp

            <tr>
                <td>{{ $student->name }}</td>
                <td>{{ $student->branch?->name ?? '—' }}</td>
                <td>{{ $student->stage }}</td>
                <td>{{ $student->grade }}</td>
                <td>{{ $student->district }}</td>

                <td>
                    @if($both)
                        رحلة عادية
                    @elseif($go && $ret)
                        رحلة استثنائية
                    @else
                        —
                    @endif
                </td>

                <td>
                    @if($both)
                        {{ $both->operational_number }}
                    @elseif($go || $ret)
                        {{ $go?->operational_number ?? '—' }} /
                        {{ $ret?->operational_number ?? '—' }}
                    @else
                        —
                    @endif
                </td>
            </tr>

        @endforeach
    </tbody>
</table>

</body>
</html>
