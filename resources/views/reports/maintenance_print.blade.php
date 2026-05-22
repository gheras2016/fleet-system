<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>طباعة تقرير الصيانة</title>

    <style>
        @page {
            size: A4;
            margin: 10mm;
        }

        body {
            font-family: "Tahoma", sans-serif;
            margin: 0;
            padding: 0;
            color: #000;
        }

        /* ====== الهيدر ====== */
        .header-wrapper {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 15px;
            padding: 0 10px;
        }

        .header-logo img {
            width: 110px;
        }

        .header-center {
            text-align: center;
            flex-grow: 1;
        }

        .header-center h2 {
            margin: 0;
            font-size: 22px;
            font-weight: bold;
        }

        .header-center h4 {
            margin: 5px 0;
            font-size: 16px;
            color: #444;
        }

        .header-center p {
            margin: 0;
            font-size: 13px;
            color: #666;
        }

        .header-qr img {
            width: 110px;
        }

        /* ====== العناوين ====== */
        .section-title {
            margin-top: 20px;
            font-size: 17px;
            font-weight: bold;
            border-bottom: 2px solid #000;
            padding-bottom: 4px;
        }

        /* ====== الجداول ====== */
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 12px;
        }

        table th, table td {
            border: 1px solid #444;
            padding: 6px;
            font-size: 13px;
        }

        table th {
            background: #eaeaea;
            font-weight: bold;
        }

        .total-row {
            background: #222;
            color: #fff;
            font-weight: bold;
        }

        /* ====== الفوتر ====== */
        .footer {
            margin-top: 25px;
            text-align: center;
            font-size: 12px;
            color: #666;
        }

        @media print {
            .no-print {
                display: none !important;
            }
        }
    </style>
</head>

<body>

    {{-- ===========================
            رأس الصفحة + اللوقو + QR
    ============================ --}}
    <div class="header-wrapper">

        {{-- اللوقو --}}
        <div class="header-logo">
            <img src="{{ asset('logo.png') }}" alt="Logo">
        </div>

        {{-- العنوان --}}
        <div class="header-center">
            <h2>تقرير الصيانة</h2>
            <h4>
                @if($mode == 'status')
                    (عرض الحالات)
                @else
                    (عرض التكاليف)
                @endif
            </h4>
            <p>تاريخ الطباعة: {{ now()->format('Y-m-d H:i') }}</p>
        </div>

        {{-- QR Code --}}
        <div class="header-qr">
            <img src="https://api.qrserver.com/v1/create-qr-code/?size=200x200&data={{ urlencode(url()->full()) }}" alt="QR Code">
        </div>

    </div>

    {{-- ===========================
            جدول الحالات
    ============================ --}}
    @if($mode == 'status')

        <div class="section-title">نتائج التقرير</div>

        <table>
            <thead>
                <tr>
                    <th>المركبة</th>
                    <th>الحالة</th>
                    <th>النوع</th>
                    <th>تاريخ الطلب</th>
                    <th>تاريخ الإغلاق</th>
                    <th>التكلفة</th>
                </tr>
            </thead>

            <tbody>
                @foreach($filtered as $m)
                <tr>
                    <td>{{ $m->vehicle?->plate_number }}</td>
                    <td>{{ $m->status=='open'?'مفتوح':($m->status=='in_progress'?'قيد التنفيذ':'مغلق') }}</td>
                    <td>{{ $m->type=='internal'?'داخلي':'خارجي' }}</td>
                    <td>{{ $m->requested_at?->format('Y-m-d') }}</td>
                    <td>{{ $m->completed_at?->format('Y-m-d') ?? '—' }}</td>
                    <td>{{ number_format($m->total_cost, 2) }} ريال</td>
                </tr>
                @endforeach
            </tbody>
        </table>

    @endif

    {{-- ===========================
            جدول التكاليف
    ============================ --}}
    @if($mode == 'cost')

        <div class="section-title">تكاليف الصيانة حسب الأشهر</div>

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
                    <td>{{ number_format($row['total'], 2) }} ريال</td>
                </tr>
                @endforeach

                <tr class="total-row">
                    <td>الإجمالي الكلي</td>
                    <td>{{ number_format($totalCost, 2) }} ريال</td>
                </tr>
            </tbody>
        </table>

    @endif

    {{-- ===========================
            تذييل الصفحة
    ============================ --}}
    <div class="footer">
        نظام إدارة الحرة والنقل — صفحة الطباعة  
    </div>

    {{-- ===========================
            الطباعة التلقائية + الرجوع
    ============================ --}}
    <script>
        window.onload = function () {
            window.print();

            setTimeout(function () {
                window.location.href = "{{ route('reports.maintenance') }}";
            }, 500);
        };
    </script>

</body>
</html>
