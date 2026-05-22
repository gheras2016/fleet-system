<div class="sidebar">
    <h4>🚗 نظام الأسطول</h4>

    
    <?php if(Auth::user()->role === 'admin'): ?>
        <a href="<?php echo e(route('dashboard')); ?>" class="dashboard <?php echo e(request()->routeIs('dashboard') ? 'active' : ''); ?>">
            <i class="bi bi-speedometer2"></i> لوحة التحكم
        </a>
    <?php endif; ?>


    
    <?php if(in_array(Auth::user()->role, ['admin','supervisor'])): ?>
        <a href="<?php echo e(route('drivers.index')); ?>" class="drivers <?php echo e(request()->routeIs('drivers.*') ? 'active' : ''); ?>">
            <i class="bi bi-people"></i> السائقين
        </a>

        <a href="<?php echo e(route('vehicles.index')); ?>" class="vehicles <?php echo e(request()->routeIs('vehicles.*') ? 'active' : ''); ?>">
            <i class="bi bi-truck"></i> المركبات
        </a>
    <?php endif; ?>


    
    <?php if(Auth::user()->role === 'admin'): ?>
        <a href="<?php echo e(route('maintenances.index')); ?>" class="maintenances <?php echo e(request()->routeIs('maintenances.*') ? 'active' : ''); ?>">
            <i class="bi bi-tools"></i> الصيانة
        </a>

        <a href="<?php echo e(route('spare_parts.index')); ?>" class="spare <?php echo e(request()->routeIs('spare_parts.*') ? 'active' : ''); ?>">
            <i class="bi bi-gear"></i> قطع الغيار
        </a>

        <a href="<?php echo e(route('oil_changes.index')); ?>" class="oil <?php echo e(request()->routeIs('oil_changes.*') ? 'active' : ''); ?>">
            <i class="bi bi-droplet"></i> تغيير الزيت
        </a>

        <a href="<?php echo e(route('car_washes.index')); ?>" class="wash <?php echo e(request()->routeIs('car_washes.*') ? 'active' : ''); ?>">
            <i class="bi bi-water"></i> غسيل المركبات
        </a>
    <?php endif; ?>


    
    <?php if(Auth::user()->role === 'admin'): ?>
        <a href="<?php echo e(route('users.index')); ?>" class="users <?php echo e(request()->routeIs('users.*') ? 'active' : ''); ?>">
            <i class="bi bi-person-badge"></i> المستخدمين
        </a>
    <?php endif; ?>

    <hr class="text-light">


    
    <?php if(in_array(Auth::user()->role, ['admin','supervisor','employee'])): ?>
        <a href="<?php echo e(route('students.index')); ?>" class="students <?php echo e(request()->routeIs('students.*') ? 'active' : ''); ?>">
            <i class="bi bi-people-fill"></i> الطلاب
        </a>
    <?php endif; ?>


    
    <?php if(in_array(Auth::user()->role, ['admin','supervisor'])): ?>
        <a href="<?php echo e(route('supervisors.index')); ?>" class="supervisors <?php echo e(request()->routeIs('supervisors.*') ? 'active' : ''); ?>">
            <i class="bi bi-person-vcard"></i> المرافقين 
        </a>
    <?php endif; ?>


    
    <?php if(in_array(Auth::user()->role, ['admin','supervisor'])): ?>
        <a href="<?php echo e(route('memos.index')); ?>" class="memos <?php echo e(request()->routeIs('memos.*') ? 'active' : ''); ?>">
            <i class="bi bi-file-earmark-text"></i> المحاضر
        </a>
    <?php endif; ?>


    
    <?php if(in_array(Auth::user()->role, ['admin','supervisor','employee'])): ?>
        <a href="<?php echo e(route('attendance.dashboard')); ?>" class="attendance <?php echo e(request()->routeIs('attendance.dashboard') ? 'active' : ''); ?>">
            <i class="bi bi-calendar-x-fill"></i> الغياب
        </a>
    <?php endif; ?>


    
    <?php if(in_array(Auth::user()->role, ['admin','supervisor'])): ?>
        <a href="<?php echo e(route('trips.index')); ?>" class="trips <?php echo e(request()->routeIs('trips.*') ? 'active' : ''); ?>">
            <i class="bi bi-bus-front-fill"></i> الرحلات
        </a>
    <?php endif; ?>

    <hr class="text-light">


    
    <?php if(Auth::user()->role === 'admin'): ?>
        <a href="<?php echo e(route('reports.index')); ?>" class="reports <?php echo e(request()->routeIs('reports.*') ? 'active' : ''); ?>">
            <i class="bi bi-graph-up"></i> التقارير
        </a>
    <?php endif; ?>


    
    <?php if(in_array(Auth::user()->role, ['admin','supervisor'])): ?>
        <a href="<?php echo e(route('settings.index')); ?>" class="settings <?php echo e(request()->routeIs('settings.*') ? 'active' : ''); ?>">
            <i class="bi bi-gear-wide-connected"></i> الإعدادات
        </a>
    <?php endif; ?>

</div>
<?php /**PATH C:\Users\A\Desktop\fleet-system\resources\views/layouts/sidebar.blade.php ENDPATH**/ ?>