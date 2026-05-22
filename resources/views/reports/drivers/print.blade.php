<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>تقرير السائقين</title>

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
                <h2>تقرير السائقين</h2>

                <div class="export-date">
                    تاريخ الطباعة: {{ now()->format('Y-m-d H:i') }}
                </div>

                {{-- عرض الفلاتر المستخدمة --}}
                <div style="font-size: 13px; margin-top: 5px;">
                    @if(request('name')) الاسم: {{ request('name') }} — @endif
                    @if(request('doc_status')) حالة الوثائق: {{ request('doc_status') }} — @endif
                    @if(request('from')) من: {{ request('from') }} — @endif
                    @if(request('to')) إلى: {{ request('to') }} @endif
                </div>
            </div>

            <div class="header-left">
                <img src="https://api.qrserver.com/v1/create-qr-code/?size=130x130&data={{ urlencode(url()->full()) }}" class="qr">
            </div>

        </div>
    </div>

    {{-- جدول السائقين --}}
    <div class="section-title">بيانات السائقين</div>

    <table>
        <thead>
            <tr>
                <th>م</th>
                <th>الاسم</th>
                <th>رقم الهوية</th>
                <th>حالة الهوية</th>
                <th>رقم الرخصة</th>
                <th>حالة الرخصة</th>
                <th>بطاقة التشغيل</th>
            </tr>
        </thead>

        <tbody>
            @foreach($drivers as $i => $driver)
            <tr>
                <td>{{ $i+1 }}</td>
                <td>{{ $driver->name }}</td>
                <td>{{ $driver->id_number }}</td>

                <td>
                    <span style="background: {{ $driver->idColor }}; color:#fff; padding:4px 8px; border-radius:4px;">
                        {{ $driver->idStatus }}
                    </span>
                    <div style="font-size:0.75rem; color:#6c757d;">
                        {{ $driver->id_expiry_date }}
                    </div>
                </td>

                <td>{{ $driver->license_number }}</td>

                <td>
                    <span style="background: {{ $driver->licenseColor }}; color:#fff; padding:4px 8px; border-radius:4px;">
                        {{ $driver->licenseStatus }}
                    </span>
                    <div style="font-size:0.75rem; color:#6c757d;">
                        {{ $driver->license_expiry_date }}
                    </div>
                </td>

                <td>
                    <span style="background: {{ $driver->operationColor }}; color:#fff; padding:4px 8px; border-radius:4px;">
                        {{ $driver->operationStatus }}
                    </span>
                    <div style="font-size:0.75rem; color:#6c757d;">
                        {{ $driver->operation_card_expiry }}
                    </div>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>

<script>
    window.onload = function () {
        window.print();
    };

    window.onafterprint = function () {
        window.history.back();
    };
</script>

</body>
</html>
