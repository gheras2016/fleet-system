

<?php $__env->startSection('content'); ?>

<style>
    .dash-card {
        transition: transform .2s ease, box-shadow .2s ease;
    }
    .dash-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 6px 20px rgba(0,0,0,0.15);
    }
</style>

<div class="page-title mb-3 d-flex justify-content-between align-items-center">
    <div>
        <i class="bi bi-graph-up"></i>
        <span style="font-size: 2rem; font-weight: 700;">لوحة الغياب</span>
    </div>

    <a href="<?php echo e(route('attendance.print.options')); ?>" class="btn btn-dark fw-bold px-4">
        <i class="bi bi-printer"></i> خيارات الطباعة
    </a>
</div>

<div class="mb-3 d-flex justify-content-end">
    <a href="<?php echo e(route('attendance.bus')); ?>" class="btn btn-primary fw-bold px-4">
        <i class="bi bi-plus-circle"></i> إضافة الغياب
    </a>
</div>

<div class="card p-4 shadow-sm mb-4">
    <form method="GET" class="row g-3">

        <div class="col-md-3">
            <label class="fw-bold">الفرع</label>
            <select name="branch_id" class="form-select">
                <?php $__currentLoopData = $branches; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $branch): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($branch->id); ?>" <?php echo e($branch_id == $branch->id ? 'selected' : ''); ?>>
                        <?php echo e($branch->name); ?>

                    </option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
        </div>

        <div class="col-md-3">
            <label class="fw-bold">التاريخ</label>
            <input type="date" name="date" value="<?php echo e($date); ?>" class="form-control">
        </div>

        <div class="col-md-3 d-flex align-items-end">
            <button class="btn btn-primary fw-bold px-4">
                <i class="bi bi-search"></i> تحديث
            </button>
        </div>

    </form>
</div>

<?php
    $rateColor = $absenceRate > 20 ? '#dc3545' : ($absenceRate >= 10 ? '#ffc107' : '#198754');
?>

<div class="row g-3 mb-4">

    <div class="col-md-3">
        <div class="card shadow-sm p-3 text-white dash-card" style="background:#0d6efd;">
            <h6 class="fw-bold">إجمالي الطلاب</h6>
            <h2 class="fw-bold"><?php echo e($totalStudents); ?></h2>
            <small>فرع <?php echo e($selectedBranch?->name ?? '—'); ?></small>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card shadow-sm p-3 text-white dash-card" style="background:#dc3545;">
            <h6 class="fw-bold">الغياب اليوم</h6>
            <h2 class="fw-bold"><?php echo e($absentToday); ?></h2>
            <small><?php echo e($date); ?></small>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card shadow-sm p-3 text-white dash-card" style="background: <?php echo e($rateColor); ?>;">
            <h6 class="fw-bold">نسبة الغياب</h6>
            <h2 class="fw-bold"><?php echo e($absenceRate); ?>%</h2>
            <small>من إجمالي طلاب الفرع</small>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card shadow-sm p-3 text-white dash-card" style="background:#6610f2;">
            <h6 class="fw-bold">أعلى باص غياب</h6>
            <?php if($topBus): ?>
                <h2 class="fw-bold">باص <?php echo e($topBus->operational_number); ?></h2>
                <small><?php echo e($topBus->total); ?> غياب</small>
            <?php else: ?>
                <h2 class="fw-bold">—</h2>
                <small>لا يوجد غياب</small>
            <?php endif; ?>
        </div>
    </div>

</div>

<div class="card shadow-sm p-4 mb-4">
    <h5 class="fw-bold mb-3">تحليل الغياب حسب الباص</h5>

    <table class="table table-hover">
        <thead class="table-dark">
            <tr>
                <th>الباص</th>
                <th>عدد الطلاب</th>
                <th>الغياب اليوم</th>
                <th>النسبة</th>
            </tr>
        </thead>
        <tbody>
            <?php $__currentLoopData = $busAbsence; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $bus): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <?php
                    $rate = $bus->total_students > 0
                        ? round(($bus->absent_today / $bus->total_students) * 100, 1)
                        : 0;

                    $color = $rate > 20 ? 'text-danger fw-bold'
                           : ($rate >= 10 ? 'text-warning fw-bold'
                           : 'text-success fw-bold');
                ?>

                <tr>
                    <td>
                        <i class="bi bi-bus-front-fill text-primary me-1"></i>
                        <?php echo e($bus->operational_number ?? '—'); ?>

                    </td>

                    <td><?php echo e($bus->total_students); ?></td>

                    <td>
                        <span class="badge bg-<?php echo e($bus->absent_today > 0 ? 'danger' : 'success'); ?> px-3 py-2">
                            <?php echo e($bus->absent_today); ?>

                        </span>
                    </td>

                    <td class="<?php echo e($color); ?>"><?php echo e($rate); ?>%</td>
                </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </tbody>
    </table>
</div>

<div class="card shadow-sm p-4 mb-4">
    <h5 class="fw-bold mb-3">تحليل الغياب حسب المرحلة والصف</h5>

    <table class="table table-hover">
        <thead class="table-dark">
            <tr>
                <th>المرحلة</th>
                <th>الصف</th>
                <th>عدد الطلاب</th>
                <th>الغياب اليوم</th>
            </tr>
        </thead>
        <tbody>
            <?php $__currentLoopData = $levelAbsence; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $row): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <tr>
                    <td><?php echo e($row->stage); ?></td>
                    <td><?php echo e($row->grade); ?></td>
                    <td><?php echo e($row->total_students); ?></td>
                    <td>
                        <span class="badge bg-<?php echo e($row->absent_today > 0 ? 'danger' : 'success'); ?> px-3 py-2">
                            <?php echo e($row->absent_today); ?>

                        </span>
                    </td>
                </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </tbody>
    </table>
</div>

<div class="card shadow-sm p-4 mb-4" style="background:#f8f9fa;">
    <h5 class="fw-bold mb-3">📌 تحليل ذكي</h5>

    <ul class="mb-0">
        <li>
            <i class="bi bi-activity text-primary"></i>
            نسبة الغياب في فرع <strong><?php echo e($selectedBranch?->name); ?></strong> هي
            <strong class="<?php echo e($absenceRate > 20 ? 'text-danger' : 'text-success'); ?>">
                <?php echo e($absenceRate); ?>%
            </strong>
        </li>

        <?php if($topBus): ?>
        <li>
            <i class="bi bi-bus-front-fill text-warning"></i>
            أعلى باص غياب هو <strong>باص <?php echo e($topBus->operational_number); ?></strong>
            بعدد <strong><?php echo e($topBus->total); ?></strong> غياب.
        </li>
        <?php endif; ?>

        <?php if($absentToday > ($totalStudents * 0.1)): ?>
            <li class="text-danger fw-bold">⚠ الغياب اليوم أعلى من المعدل الطبيعي.</li>
        <?php else: ?>
            <li class="text-success fw-bold">✔ الغياب اليوم ضمن المعدل الطبيعي.</li>
        <?php endif; ?>
    </ul>
</div>

<?php $__env->stopSection(); ?>

<?php $__env->startSection('scripts'); ?>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function () {
    var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'))
    tooltipTriggerList.map(function (tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl)
    })
});
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layout.layout', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Users\A\Desktop\fleet-system\resources\views/attendz/attendz.blade.php ENDPATH**/ ?>