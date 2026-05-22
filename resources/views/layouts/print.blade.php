<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'طباعة')</title>

    <!-- خط Cairo الاحترافي -->
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@300;400;600;700&display=swap" rel="stylesheet">

    <!-- Bootstrap RTL -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.rtl.min.css" rel="stylesheet">

    <style>
        body {
            font-family: 'Cairo', sans-serif !important;
            padding: 30px;
            background: #fff;
            font-size: 15px;
        }

        h2, h3, h4 {
            font-weight: 700;
        }

        table th {
            background: #f2f2f2;
            font-weight: 700;
        }

        /* تحسين الطباعة */
        @media print {
            .no-print { display: none !important; }
        }
    </style>
</head>

<body>

    @yield('content')

    <!-- طباعة تلقائية + إغلاق النافذة -->
    <script>
        window.onload = function () {
            window.print();
            window.onafterprint = function () {
                window.close();
            };
        };
    </script>

</body>
</html>
