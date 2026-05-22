<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>نظام إدارة الأسطول</title>

    <link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@300;400;500;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.rtl.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        :root {
            --main-color: #1e3c72;
            --hover-color: #244a8a;
        }

        body {
            background: #f5f6fa;
            font-family: "Tajawal", sans-serif;
        }

        /* HEADER */
        .top-header {
            height: 55px;
            background: var(--main-color);
            color: #fff;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 25px;
            position: fixed;
            top: 0;
            right: 240px;
            left: 0;
            z-index: 900;
        }

        .user-box {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .user-icon {
            width: 36px;
            height: 36px;
            background: #fff;
            color: var(--main-color);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 18px;
        }

        /* SIDEBAR */
        .sidebar {
            width: 240px;
            height: 100vh;
            background: var(--main-color);
            color: #fff;
            position: fixed;
            top: 0;
            right: 0;
            padding: 20px 0;
            z-index: 1000;
        }

        .sidebar h4 {
            font-size: 1.3rem;
            font-weight: 700;
            text-align: center;
            margin-bottom: 25px;
        }

        .sidebar a {
            color: #fff;
            padding: 12px 20px;
            display: flex;
            align-items: center;
            gap: 12px;
            text-decoration: none;
            font-size: 17px;
            font-weight: 600;
            border-radius: 8px;
            margin: 6px 12px;
            transition: 0.25s ease-in-out;
        }

        .sidebar a:hover {
            background: rgba(255,255,255,0.20);
            transform: translateX(-4px);
        }

        .sidebar a.active {
            background: rgba(255,255,255,0.35) !important;
            transform: translateX(-6px);
            font-weight: 800;
        }

        /* ICON COLORS */
        .sidebar a.dashboard i { color: #4FC3F7 !important; }
        .sidebar a.drivers i { color: #66BB6A !important; }
        .sidebar a.vehicles i { color: #FFA726 !important; }
        .sidebar a.maintenances i { color: #EF5350 !important; }
        .sidebar a.spare i { color: #AB47BC !important; }
        .sidebar a.oil i { color: #FFD54F !important; }
        .sidebar a.wash i { color: #4DD0E1 !important; }
        .sidebar a.users i { color: #26C6DA !important; }
        .sidebar a.reports i { color: #2E7D32 !important; }
        .sidebar a.settings i { color: #CFD8DC !important; }

        .sidebar a i {
            font-size: 1.3rem;
            transition: 0.2s;
        }

        .sidebar a:hover i {
            transform: scale(1.15);
        }

        /* CONTENT */
        .content {
            margin-right: 240px;
            margin-top: 80px;
            padding: 30px;
        }

        .page-title {
            font-size: 1.9rem;
            font-weight: 700;
            color: var(--main-color);
        }

        table thead th {
            background: var(--main-color) !important;
            color: #fff !important;
            font-size: 16px;
            font-weight: 600;
        }

        table tbody tr:hover {
            background: #eef4ff;
        }

        .btn-view,
        .btn-save {
            background: var(--main-color) !important;
            border-color: var(--main-color) !important;
            color: #fff !important;
        }

        .btn-edit {
            background: #ffc107 !important;
            border-color: #e0a800 !important;
            color: #000 !important;
        }

        .btn-delete {
            background: #dc3545 !important;
            border-color: #c82333 !important;
            color: #fff !important;
        }

        .btn-back {
            background: #6c757d !important;
            border-color: #5a6268 !important;
            color: #fff !important;
        }

        .btn-add {
            background: #0A84FF !important;
            border-color: #006FDB !important;
            color: #fff !important;
        }

        .btn-add:hover {
            background: #006FDB !important;
        }

    </style>
</head>

<body>

    <!-- Sidebar -->
    <div class="sidebar">
        <h4>🚗 نظام الأسطول</h4>

        <a href="{{ route('dashboard') }}" class="dashboard {{ request()->routeIs('dashboard') ? 'active' : '' }}">
            <i class="bi bi-speedometer2"></i> لوحة التحكم
        </a>

        {{-- السائقين – للجميع --}}
        <a href="{{ route('drivers.index') }}" class="drivers {{ request()->routeIs('drivers.*') ? 'active' : '' }}">
            <i class="bi bi-people"></i> السائقين
        </a>

        {{-- المركبات – للجميع --}}
        <a href="{{ route('vehicles.index') }}" class="vehicles {{ request()->routeIs('vehicles.*') ? 'active' : '' }}">
            <i class="bi bi-truck"></i> المركبات
        </a>

        {{-- الصيانة – للمشرف + المدير --}}
        @if(in_array(Auth::user()->role, ['admin','supervisor']))
        <a href="{{ route('maintenances.index') }}" class="maintenances {{ request()->routeIs('maintenances.*') ? 'active' : '' }}">
            <i class="bi bi-tools"></i> الصيانة
        </a>
        @endif

        {{-- قطع الغيار --}}
        @if(in_array(Auth::user()->role, ['admin','supervisor']))
        <a href="{{ route('spare_parts.index') }}" class="spare {{ request()->routeIs('spare_parts.*') ? 'active' : '' }}">
            <i class="bi bi-gear"></i> قطع الغيار
        </a>
        @endif

        {{-- تغيير الزيت --}}
        @if(in_array(Auth::user()->role, ['admin','supervisor']))
        <a href="{{ route('oil_changes.index') }}" class="oil {{ request()->routeIs('oil_changes.*') ? 'active' : '' }}">
            <i class="bi bi-droplet"></i> تغيير الزيت
        </a>
        @endif

        {{-- غسيل المركبات --}}
        @if(in_array(Auth::user()->role, ['admin','supervisor']))
        <a href="{{ route('car_washes.index') }}" class="wash {{ request()->routeIs('car_washes.*') ? 'active' : '' }}">
            <i class="bi bi-water"></i> غسيل المركبات
        </a>
        @endif

        {{-- المستخدمين – للمدير فقط --}}
        @if(Auth::user()->role === 'admin')
        <a href="{{ route('users.index') }}" class="users {{ request()->routeIs('users.*') ? 'active' : '' }}">
            <i class="bi bi-person-badge"></i> المستخدمين
        </a>
        @endif

        <hr class="text-light">

        {{-- التقارير – للجميع --}}
        <a href="{{ route('reports.index') }}" class="reports {{ request()->routeIs('reports.*') ? 'active' : '' }}">
            <i class="bi bi-graph-up"></i> التقارير
        </a>

        {{-- الإعدادات – للمدير فقط --}}
        @if(Auth::user()->role === 'admin')
        <a href="{{ route('settings.index') }}" class="settings {{ request()->routeIs('settings.*') ? 'active' : '' }}">
            <i class="bi bi-gear-wide-connected"></i> الإعدادات
        </a>
        @endif
    </div>

    <!-- Header -->
    <div class="top-header">

        <div class="user-box">
            <div class="user-icon">
                <i class="bi bi-person-fill"></i>
            </div>
            <span>{{ Auth::user()->name ?? 'مستخدم' }}</span>
        </div>

        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button class="btn btn-delete">
                <i class="bi bi-box-arrow-right"></i> خروج
            </button>
        </form>

    </div>

    <!-- Content -->
    <div class="content">
        @yield('content')
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
