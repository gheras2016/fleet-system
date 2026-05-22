<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>تقرير المركبات</title>

    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700;800&family=Tajawal:wght@400;500;700&display=swap" rel="stylesheet">

    <style>
        * { -webkit-print-color-adjust: exact !important; print-color-adjust: exact !important; }
        @page { size: landscape; }

        body { font-family: "Cairo", "Tajawal", sans-serif; margin: 25px; font-size: 16px; color: #222; }
        .header-container { display: flex; justify-content: space-between; align-items: center; margin-bottom: 15px; }
        .header-right, .header-left { width: 120px; text-align: center; }
        .header-center { flex-grow: 1; text-align: center; }
        .header img.logo { width: 110px; }
        .header img.qr { width: 75px; }
        h2 { margin: 0; font-size: 26px; font-weight: 800; }
        .export-date { font-size: 14px; font-weight: 600; margin-top: 5px; color: #444; }
        .section-title { font-size: 20px; font-weight: 800; margin: 20px 0 10px; border-bottom: 3px solid #000; padding-bottom: 4px; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 25px; font-size: 14px; }
        table th, table td { border: 1px solid #444; padding: 8px; text-align: center; }
        table th { background: #e9ecef !important; font-weight: 800; font-size: 15px; }
    </style>
</head>

<body>

    {{-- الهيدر --}}
    <div class="header">
        <div class="header-container">

            <div class="header-right">
                <img src="{{ asset('logo.png') }}" class="logo">
            </div>

            <div class="header-center">
                <h2>تقرير المركبات</h2>

                <div class="export-date">
                    تاريخ الطباعة: {{ now()->format('Y-m-d H:i') }}
                </div>

                {{-- عرض الفلاتر المستخدمة --}}
                <div style="font-size: 13px; margin-top: 5px;">
                    @if(request('operational_number')) الرقم التشغيلي: {{ request('operational_number') }} — @endif
                    @if(request('branch')) الفرع: {{ request('branch') }} — @endif
                    @if(request('route_line')) خط السير: {{ request('route_line') }} — @endif
                    @if(request('driver_id')) السائق: {{ request('driver_id') }} — @endif
                    @if(request('document_status')) حالة المستندات: {{ request('document_status') }} @endif
                </div>
            </div>

            <div class="header-left">
                <img src="https://api.qrserver.com/v1/create-qr-code/?size=130x130&data={{ urlencode(url()->full()) }}" class="qr">
            </div>

        </div>
    </div>

    {{-- جدول المركبات --}}
    <div class="section-title">بيانات المركبات</div>

    <table>
        <thead>
            <tr>
                <th>م</th>
                <th>رقم اللوحة</th>
                <th>الموديل</th>
                <th>سنة الصنع</th>
                <th>السائق</th>
                <th>الفرع</th>
                <th>خط السير</th>
                <th>الحالة</th>
                <th>الرقم التشغيلي</th>
            </tr>
        </thead>

        <tbody>
            @foreach($rows as $i => $row)

                {{-- الصف الأول --}}
                <tr style="background:#f1f1f1;">
                    <td rowspan="2">{{ $i+1 }}</td>
                    <td>{{ $row['plate_number'] }}</td>
                    <td>{{ $row['model'] }}</td>
                    <td>{{ $row['year'] }}</td>
                    <td>
                        {{ optional(\App\Models\Driver::find($row['driver_id']))->name }}
                    </td>
                    <td>{{ $row['branch'] }}</td>
                    <td>{{ $row['route_line'] }}</td>
                    <td>{{ $row['status'] }}</td>
                    <td>{{ $row['operational_number'] }}</td>
                </tr>

                {{-- الصف الثاني --}}
                <tr>
                    <td colspan="2">الشاصي: {{ $row['chassis_number'] }}</td>
                    <td>الرخصة: {{ $row['license_number'] }}</td>
                    <td>انتهاء الرخصة: {{ $row['license_expiry_date'] }}</td>
                    <td>الفحص: {{ $row['periodic_inspection'] }}</td>
                    <td>التأمين: {{ $row['insurance_expiry'] }}</td>
                    <td>بطاقة التشغيل: {{ $row['operation_card_expiry'] }}</td>
                    <td>العداد: {{ $row['current_mileage'] }}</td>
                </tr>

            @endforeach
        </tbody>
    </table>

<script>
    window.onload = function () {
        window.print();
    };

    // العودة للصفحة السابقة مع الاحتفاظ بالفلاتر
    window.onafterprint = function () {
        window.history.back();
    };
</script>

</body>
</html>
