<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>
        @if($tab == 'stock')
            مخزون الزيت
        @elseif($tab == 'consumption')
            استهلاك الزيت
        @elseif($tab == 'cost')
            تكاليف الزيت
        @else
            تقرير الزيت
        @endif
    </title>

    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700;800&family=Tajawal:wght@400;500;700&display=swap" rel="stylesheet">

    <style>
        * { -webkit-print-color-adjust: exact !important; print-color-adjust: exact !important; }
        body { font-family: "Cairo", "Tajawal", sans-serif; margin: 25px; font-size: 16px; color: #222; }
        .header-container { display: flex; justify-content: space-between; align-items: center; margin-bottom: 15px; }
        .header-right, .header-left { width: 120px; text-align: center; }
        .header-center { flex-grow: 1; text-align: center; }
        .header img.logo { width: 110px; }
        .header img.qr { width: 75px; }
        h2 { margin: 0; font-size: 26px; font-weight: 800; }
        .export-date { font-size: 14px; font-weight: 600; margin-top: 5px; color: #444; }
        .section-title { font-size: 20px; font-weight: 800; margin: 20px 0 10px; border-bottom: 3px solid #000; padding-bottom: 4px; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 25px; font-size: 15px; }
        table th, table td { border: 1px solid #444; padding: 10px; text-align: center; }
        table th { background: #e9ecef !important; font-weight: 800; font-size: 16px; }
        .no-print { display: none !important; }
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
                <h2>
                    @if($tab == 'stock')
                        مخزون الزيت
                    @elseif($tab == 'consumption')
                        استهلاك الزيت
                    @elseif($tab == 'cost')
                        تكاليف الزيت
                    @else
                        تقرير الزيت
                    @endif
                </h2>

                <div class="export-date">
                    تاريخ التصدير: {{ now()->format('Y-m-d H:i') }}
                </div>
            </div>

            <div class="header-left">
                <img src="https://api.qrserver.com/v1/create-qr-code/?size=130x130&data={{ urlencode(url()->full()) }}" class="qr">
            </div>

        </div>
    </div>

    {{-- ملخص --}}
    <div class="section-title">ملخص سريع</div>
    <table>
        <tr>
            <th>إجمالي المخزون</th>
            <th>إجمالي الاستهلاك</th>
            <th>المتوفر</th>
        </tr>
        <tr>
            <td>{{ number_format($cards['total_stock'], 2) }} لتر</td>
            <td>{{ number_format($cards['total_used'], 2) }} لتر</td>
            <td>{{ number_format($cards['available'], 2) }} لتر</td>
        </tr>
    </table>

    {{-- مخزون --}}
    @if($tab == 'stock')
        <div class="section-title">مخزون الزيت</div>
        @include('reports.oil.stock-print', ['stock' => $stock])
    @endif

    {{-- استهلاك --}}
    @if($tab == 'consumption')
        <div class="section-title">استهلاك الزيت</div>
        @include('reports.oil.consumption-print', ['consumption' => $consumption])
    @endif

    {{-- تكاليف --}}
    @if($tab == 'cost')
        <div class="section-title">تكاليف الزيت</div>
        @include('reports.oil.cost-print', ['cost' => $cost])
    @endif

<script>
    window.onload = function () {
        window.print();
    };

    window.onafterprint = function () {
        window.location.href = "{{ url()->previous() }}";
    };
</script>

</body>
</html>
