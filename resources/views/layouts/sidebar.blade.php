<div class="sidebar">
    <h4>🚗 نظام الأسطول</h4>

    {{-- ⭐ لوحة التحكم (للأدمن فقط) --}}
    @if(Auth::user()->role === 'admin')
        <a href="{{ route('dashboard') }}" class="dashboard {{ request()->routeIs('dashboard') ? 'active' : '' }}">
            <i class="bi bi-speedometer2"></i> لوحة التحكم
        </a>
    @endif


    {{-- ⭐ السائقين + المركبات (للأدمن + المشرف فقط) --}}
    @if(in_array(Auth::user()->role, ['admin','supervisor']))
        <a href="{{ route('drivers.index') }}" class="drivers {{ request()->routeIs('drivers.*') ? 'active' : '' }}">
            <i class="bi bi-people"></i> السائقين
        </a>

        <a href="{{ route('vehicles.index') }}" class="vehicles {{ request()->routeIs('vehicles.*') ? 'active' : '' }}">
            <i class="bi bi-truck"></i> المركبات
        </a>
    @endif


    {{-- ⭐ الصيانة + قطع الغيار + الزيت + الغسيل (للأدمن فقط) --}}
    @if(Auth::user()->role === 'admin')
        <a href="{{ route('maintenances.index') }}" class="maintenances {{ request()->routeIs('maintenances.*') ? 'active' : '' }}">
            <i class="bi bi-tools"></i> الصيانة
        </a>

        <a href="{{ route('spare_parts.index') }}" class="spare {{ request()->routeIs('spare_parts.*') ? 'active' : '' }}">
            <i class="bi bi-gear"></i> قطع الغيار
        </a>

        <a href="{{ route('oil_changes.index') }}" class="oil {{ request()->routeIs('oil_changes.*') ? 'active' : '' }}">
            <i class="bi bi-droplet"></i> تغيير الزيت
        </a>

        <a href="{{ route('car_washes.index') }}" class="wash {{ request()->routeIs('car_washes.*') ? 'active' : '' }}">
            <i class="bi bi-water"></i> غسيل المركبات
        </a>
    @endif


    {{-- ⭐ المستخدمين (للأدمن فقط) --}}
    @if(Auth::user()->role === 'admin')
        <a href="{{ route('users.index') }}" class="users {{ request()->routeIs('users.*') ? 'active' : '' }}">
            <i class="bi bi-person-badge"></i> المستخدمين
        </a>
    @endif

    <hr class="text-light">


    {{-- ⭐ الطلاب (للأدمن + المشرف + الموظف) --}}
    @if(in_array(Auth::user()->role, ['admin','supervisor','employee']))
        <a href="{{ route('students.index') }}" class="students {{ request()->routeIs('students.*') ? 'active' : '' }}">
            <i class="bi bi-people-fill"></i> الطلاب
        </a>
    @endif


    {{-- ⭐ المشرفين (للأدمن + المشرف) --}}
    @if(in_array(Auth::user()->role, ['admin','supervisor']))
        <a href="{{ route('supervisors.index') }}" class="supervisors {{ request()->routeIs('supervisors.*') ? 'active' : '' }}">
            <i class="bi bi-person-vcard"></i> المرافقين 
        </a>
    @endif


    {{-- ⭐ المحاضر (للأدمن + المشرف) --}}
    @if(in_array(Auth::user()->role, ['admin','supervisor']))
        <a href="{{ route('memos.index') }}" class="memos {{ request()->routeIs('memos.*') ? 'active' : '' }}">
            <i class="bi bi-file-earmark-text"></i> المحاضر
        </a>
    @endif


    {{-- ⭐ الغياب (للأدمن + المشرف + الموظف) --}}
    @if(in_array(Auth::user()->role, ['admin','supervisor','employee']))
        <a href="{{ route('attendance.dashboard') }}" class="attendance {{ request()->routeIs('attendance.dashboard') ? 'active' : '' }}">
            <i class="bi bi-calendar-x-fill"></i> الغياب
        </a>
    @endif


    {{-- ⭐ الرحلات (للأدمن + المشرف فقط) --}}
    @if(in_array(Auth::user()->role, ['admin','supervisor']))
        <a href="{{ route('trips.index') }}" class="trips {{ request()->routeIs('trips.*') ? 'active' : '' }}">
            <i class="bi bi-bus-front-fill"></i> الرحلات
        </a>
    @endif

    <hr class="text-light">


    {{-- ⭐ التقارير (للأدمن فقط) --}}
    @if(Auth::user()->role === 'admin')
        <a href="{{ route('reports.index') }}" class="reports {{ request()->routeIs('reports.*') ? 'active' : '' }}">
            <i class="bi bi-graph-up"></i> التقارير
        </a>
    @endif


    {{-- ⭐ الإعدادات (للأدمن + المشرف) --}}
    @if(in_array(Auth::user()->role, ['admin','supervisor']))
        <a href="{{ route('settings.index') }}" class="settings {{ request()->routeIs('settings.*') ? 'active' : '' }}">
            <i class="bi bi-gear-wide-connected"></i> الإعدادات
        </a>
    @endif

</div>
