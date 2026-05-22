<style>
    @page {
        size: A4 landscape;
        margin: 8mm;
    }

    table {
        width: 100%;
        border-collapse: collapse;
        font-size: 11px;
    }

    th, td {
        border: 1px solid #ccc;
        padding: 4px 6px;
        text-align: center;
        word-wrap: break-word;
        white-space: normal;
    }

    th {
        background: #e9f1ff;
        font-weight: bold;
    }

    .present  { color: #198754; font-weight: bold; }
    .absent   { color: #dc3545; font-weight: bold; }
    .excused  { color: #ffc107; font-weight: bold; }
</style>

<table class="table">
    <thead>
        <tr>
            <th>الطالب</th>
            <th>الفرع</th>
            <th>المرحلة</th>
            <th>الصف</th>
            <th>ولي الأمر</th>
            <th>أرقام التواصل</th>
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

                
                <td><?php echo e($s->stage); ?></td>
                <td><?php echo e($s->grade); ?></td>

                
                <td><?php echo e($s->guardian_name ?? '-'); ?></td>

                
                <td style="text-align:right">
                    أب: <?php echo e($s->father_phone ?? '-'); ?><br>
                    أم: <?php echo e($s->mother_phone ?? '-'); ?><br>
                    إضافي: <?php echo e($s->extra_phone ?? '-'); ?>

                </td>

                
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
<?php /**PATH C:\Users\A\Desktop\fleet-system\resources\views/attendz/print-table.blade.php ENDPATH**/ ?>