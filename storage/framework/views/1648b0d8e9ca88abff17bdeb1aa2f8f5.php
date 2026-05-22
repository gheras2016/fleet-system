

<?php $__env->startSection('content'); ?>

<style>
@media print {
    .sidebar,
    .navbar,
    .page-title,
    .no-print,
    .btn,
    .back-btn {
        display: none !important;
    }

    body {
        margin: 0;
        padding: 0;
    }

    .print-container {
        margin: 0 !important;
        padding: 0 !important;
    }
}

/* تلوين الحالات */
.present  { color: #198754; font-weight: bold; }   /* أخضر */
.absent   { color: #dc3545; font-weight: bold; }   /* أحمر */
.excused  { color: #ffc107; font-weight: bold; }   /* أصفر */

/* تنسيق الجدول */
.table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 20px;
}
.table th, .table td {
    border: 1px solid #ccc;
    padding: 8px;
    text-align: center;
}
.table th {
    background: #e9f1ff;
    font-weight: bold;
}
</style>

<div class="print-container">

    <a href="<?php echo e(route('attendance.print.options')); ?>" 
       class="btn btn-secondary fw-bold px-4 mb-3 back-btn no-print">
        <i class="bi bi-arrow-right"></i> رجوع
    </a>

    <a href="<?php echo e(route('attendance.print.raw', request()->all())); ?>" 
       target="_blank"
       class="btn btn-dark fw-bold px-4 mb-3 no-print">
        <i class="bi bi-printer"></i> طباعة
    </a>

    <h2 class="fw-bold mb-4" style="font-size:22px;">تقرير الغياب ليوم <?php echo e($date); ?></h2>


    
    
    
    <?php if($order_by == 'stage'): ?>

        <?php $__currentLoopData = $grouped; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $stage => $grades): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <h3 class="fw-bold mt-4" style="font-size:20px;">المرحلة: <?php echo e($stage); ?></h3>

            <?php $__currentLoopData = $grades; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $grade => $students): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <h4 class="fw-bold mt-3" style="font-size:18px;">الصف: <?php echo e($grade); ?></h4>

                <table class="table">
                    <thead>
                        <tr>
                            <th>الطالب</th>
                            <th>الفرع</th>
                            <th>ولي الأمر</th>
                            <th>رقم الأب</th>
                            <th>رقم الأم</th>
                            <th>رقم إضافي</th>
                            <th>الحي</th>
                            <th>الباص</th>
                            <th>الاشتراك</th>
                            <th>الحالة</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $__currentLoopData = $students; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $s): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <tr>
                                <td><?php echo e($s->name); ?></td>
                                <td><?php echo e($s->branch->name ?? '-'); ?></td>
                                <td><?php echo e($s->guardian_name ?? '-'); ?></td>
                                <td><?php echo e($s->father_phone ?? '-'); ?></td>
                                <td><?php echo e($s->mother_phone ?? '-'); ?></td>
                                <td><?php echo e($s->extra_phone ?? '-'); ?></td>
                                <td><?php echo e($s->district ?? '-'); ?></td>
                                <td><?php echo e($s->vehicle->operational_number ?? '-'); ?></td>
                                <td>
                                    <?php if($s->subscription_type == 'go'): ?> ذهاب فقط
                                    <?php elseif($s->subscription_type == 'return'): ?> عودة فقط
                                    <?php else: ?> ذهاب وعودة <?php endif; ?>
                                </td>
                                <td class="<?php echo e($s->status_class); ?>"><?php echo e($s->status_text); ?></td>
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </tbody>
                </table>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

    <?php endif; ?>



    
    
    
    <?php if($order_by == 'stage_single'): ?>

        <h3 class="fw-bold mt-4" style="font-size:20px;">المرحلة: <?php echo e($stage); ?></h3>

        <?php $__currentLoopData = $grouped; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $grade => $students): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <h4 class="fw-bold mt-3" style="font-size:18px;">الصف: <?php echo e($grade); ?></h4>

            <table class="table">
                <thead>
                    <tr>
                        <th>الطالب</th>
                        <th>الفرع</th>
                        <th>ولي الأمر</th>
                        <th>رقم الأب</th>
                        <th>رقم الأم</th>
                        <th>رقم إضافي</th>
                        <th>الحي</th>
                        <th>الباص</th>
                        <th>الاشتراك</th>
                        <th>الحالة</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $__currentLoopData = $students; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $s): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <tr>
                            <td><?php echo e($s->name); ?></td>
                            <td><?php echo e($s->branch->name ?? '-'); ?></td>
                            <td><?php echo e($s->guardian_name ?? '-'); ?></td>
                            <td><?php echo e($s->father_phone ?? '-'); ?></td>
                            <td><?php echo e($s->mother_phone ?? '-'); ?></td>
                            <td><?php echo e($s->extra_phone ?? '-'); ?></td>
                            <td><?php echo e($s->district ?? '-'); ?></td>
                            <td><?php echo e($s->vehicle->operational_number ?? '-'); ?></td>
                            <td>
                                <?php if($s->subscription_type == 'go'): ?> ذهاب فقط
                                <?php elseif($s->subscription_type == 'return'): ?> عودة فقط
                                <?php else: ?> ذهاب وعودة <?php endif; ?>
                            </td>
                            <td class="<?php echo e($s->status_class); ?>"><?php echo e($s->status_text); ?></td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </tbody>
            </table>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

    <?php endif; ?>



    
    
    
    <?php if($order_by == 'bus'): ?>

        <h3 class="fw-bold mt-4" style="font-size:20px;">الباص: <?php echo e($bus->operational_number); ?></h3>

        <table class="table">
            <thead>
                <tr>
                    <th>الطالب</th>
                    <th>الفرع</th>
                    <th>ولي الأمر</th>
                    <th>رقم الأب</th>
                    <th>رقم الأم</th>
                    <th>رقم إضافي</th>
                    <th>الحي</th>
                    <th>الاشتراك</th>
                    <th>الحالة</th>
                </tr>
            </thead>
            <tbody>
                <?php $__currentLoopData = $students; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $s): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <tr>
                        <td><?php echo e($s->name); ?></td>
                        <td><?php echo e($s->branch->name ?? '-'); ?></td>
                        <td><?php echo e($s->guardian_name ?? '-'); ?></td>
                        <td><?php echo e($s->father_phone ?? '-'); ?></td>
                        <td><?php echo e($s->mother_phone ?? '-'); ?></td>
                        <td><?php echo e($s->extra_phone ?? '-'); ?></td>
                        <td><?php echo e($s->district ?? '-'); ?></td>
                        <td>
                            <?php if($s->subscription_type == 'go'): ?> ذهاب فقط
                            <?php elseif($s->subscription_type == 'return'): ?> عودة فقط
                            <?php else: ?> ذهاب وعودة <?php endif; ?>
                        </td>
                        <td class="<?php echo e($s->status_class); ?>"><?php echo e($s->status_text); ?></td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </tbody>
        </table>

    <?php endif; ?>



    
    
    
    <?php if($order_by == 'all_buses'): ?>

        <?php $__currentLoopData = $buses; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $bus): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <h3 class="fw-bold mt-4" style="font-size:20px;">الباص: <?php echo e($bus->operational_number); ?></h3>

            <table class="table">
                <thead>
                    <tr>
                        <th>الطالب</th>
                        <th>الفرع</th>
                        <th>ولي الأمر</th>
                        <th>رقم الأب</th>
                        <th>رقم الأم</th>
                        <th>رقم إضافي</th>
                        <th>الحي</th>
                        <th>الاشتراك</th>
                        <th>الحالة</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $__currentLoopData = $bus->students; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $s): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <tr>
                            <td><?php echo e($s->name); ?></td>
                            <td><?php echo e($s->branch->name ?? '-'); ?></td>
                            <td><?php echo e($s->guardian_name ?? '-'); ?></td>
                            <td><?php echo e($s->father_phone ?? '-'); ?></td>
                            <td><?php echo e($s->mother_phone ?? '-'); ?></td>
                            <td><?php echo e($s->extra_phone ?? '-'); ?></td>
                            <td><?php echo e($s->district ?? '-'); ?></td>
                            <td>
                                <?php if($s->subscription_type == 'go'): ?> ذهاب فقط
                                <?php elseif($s->subscription_type == 'return'): ?> عودة فقط
                                <?php else: ?> ذهاب وعودة <?php endif; ?>
                            </td>
                            <td class="<?php echo e($s->status_class); ?>"><?php echo e($s->status_text); ?></td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </tbody>
            </table>

            <hr style="margin:40px 0;">
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

    <?php endif; ?>

</div>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layout.layout', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Users\A\Desktop\fleet-system\resources\views/attendz/print-view.blade.php ENDPATH**/ ?>