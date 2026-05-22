

<?php $__env->startSection('content'); ?>

<div class="page-title mb-3">
    <i class="bi bi-people-fill" style="font-size: 1.7rem; margin-left: 6px;"></i>
    <span style="font-size: 1.9rem; font-weight: 700;">الطلاب</span>
</div>

<?php if(session('success')): ?>
    <div class="alert alert-success"><?php echo session('success'); ?></div>
<?php endif; ?>

<?php if(session('import_errors')): ?>
    <div class="alert alert-danger">
        <ul class="mb-0">
            <?php $__currentLoopData = session('import_errors'); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $err): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <li><?php echo e($err); ?></li>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </ul>
    </div>
<?php endif; ?>

<a href="<?php echo e(route('students.vehiclesReport')); ?>" class="btn btn-info fw-bold mb-3">
    <i class="bi bi-bus-front"></i> استعلام الباصات
</a>


<a href="<?php echo e(route('students.print', request()->query())); ?>" class="btn btn-secondary fw-bold mb-3">
    <i class="bi bi-printer"></i> طباعة
</a>

<form method="GET" class="card p-3 shadow-sm mb-4">
    <div class="row">

        
        <div class="col-md-3 mb-2">
            <label class="fw-bold">الاسم</label>
            <select name="name" class="form-select">
                <option value="">الكل</option>
                <?php $__currentLoopData = $allNames; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $name): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($name); ?>" <?php echo e(request('name') == $name ? 'selected' : ''); ?>>
                        <?php echo e($name); ?>

                    </option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
        </div>

        
        <div class="col-md-3 mb-2">
            <label class="fw-bold">الفرع</label>
            <select name="branch_id" class="form-select">
                <option value="">الكل</option>
                <?php $__currentLoopData = $branches; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $branch): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($branch->id); ?>" <?php echo e(request('branch_id') == $branch->id ? 'selected' : ''); ?>>
                        <?php echo e($branch->name); ?>

                    </option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
        </div>

        
        <div class="col-md-3 mb-2">
            <label class="fw-bold">المرحلة</label>
            <select name="stage" class="form-select">
                <option value="">الكل</option>

                <option value="ابتدائي-دبلومة" <?php echo e(request('stage') == 'ابتدائي-دبلومة' ? 'selected' : ''); ?>>
                    مرحلة الابتدائي الدبلومة
                </option>

                <?php $__currentLoopData = $allStages; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $stage): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($stage); ?>" <?php echo e(request('stage') == $stage ? 'selected' : ''); ?>>
                        <?php echo e($stage); ?>

                    </option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
        </div>

        
        <div class="col-md-3 mb-2">
            <label class="fw-bold">الصف</label>
            <select name="grade" class="form-select">
                <option value="">الكل</option>

                <option value="دبلومة مستوى أول">دبلومة مستوى أول</option>
                <option value="دبلومة مستوى ثاني">دبلومة مستوى ثاني</option>
                <option value="دبلومة مستوى ثالث">دبلومة مستوى ثالث</option>
                <option value="دبلومة مستوى رابع">دبلومة مستوى رابع</option>

                <?php $__currentLoopData = $allGrades; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $grade): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($grade); ?>" <?php echo e(request('grade') == $grade ? 'selected' : ''); ?>>
                        <?php echo e($grade); ?>

                    </option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
        </div>

        
        <div class="col-md-3 mb-2">
            <label class="fw-bold">الحي</label>
            <select name="district" class="form-select">
                <option value="">الكل</option>
                <?php $__currentLoopData = $allDistricts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $district): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($district); ?>" <?php echo e(request('district') == $district ? 'selected' : ''); ?>>
                        <?php echo e($district); ?>

                    </option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
        </div>

        
        <div class="col-md-3 mb-2">
            <label class="fw-bold">المركبة</label>
            <select name="vehicle_id" class="form-select">
                <option value="">الكل</option>
                <?php $__currentLoopData = $allVehicles; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $vehicle): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($vehicle->id); ?>" <?php echo e(request('vehicle_id') == $vehicle->id ? 'selected' : ''); ?>>
                        <?php echo e($vehicle->operational_number); ?>

                    </option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
        </div>

        
        <div class="col-md-3 mb-2">
            <label class="fw-bold">نوع الاشتراك</label>
            <select name="subscription_type" class="form-select">
                <option value="">الكل</option>
                <option value="go" <?php echo e(request('subscription_type') == 'go' ? 'selected' : ''); ?>>ذهاب فقط</option>
                <option value="return" <?php echo e(request('subscription_type') == 'return' ? 'selected' : ''); ?>>عودة فقط</option>
                <option value="both" <?php echo e(request('subscription_type') == 'both' ? 'selected' : ''); ?>>ذهاب وعودة</option>
            </select>
        </div>

        
        <div class="col-md-3 mb-2">
            <label class="fw-bold">حالة الطالب</label>
            <select name="status" class="form-select">
                <option value="">الكل</option>
                <option value="active" <?php echo e(request('status') == 'active' ? 'selected' : ''); ?>>نشط</option>
                <option value="withdrawn" <?php echo e(request('status') == 'withdrawn' ? 'selected' : ''); ?>>منسحب</option>
            </select>
        </div>

    </div>

    <div class="mt-3 text-end">
        <button class="btn btn-primary fw-bold px-4">
            <i class="bi bi-search"></i> بحث
        </button>

        <a href="<?php echo e(route('students.index')); ?>" class="btn btn-secondary fw-bold px-4">
            <i class="bi bi-x-circle"></i> مسح
        </a>
    </div>

</form>

<div class="card p-4 shadow-sm">

    <div class="d-flex justify-content-between mb-3">
        <h5 class="fw-bold mb-0">قائمة الطلاب</h5>

        <div>
            <button class="btn btn-primary fw-bold me-2" data-bs-toggle="modal" data-bs-target="#importStudentsModal">
                <i class="bi bi-file-earmark-excel"></i> استيراد الطلاب
            </button>

            <a href="<?php echo e(route('students.create')); ?>" class="btn btn-success fw-bold">
                <i class="bi bi-plus-circle"></i> إضافة طالب جديد
            </a>
        </div>
    </div>

    <div style="max-height: 600px; overflow-y: auto; border: 1px solid #ddd;">

        <table class="table table-hover align-middle">
            <thead class="table-dark">
                <tr>
                    <th>الاسم</th>
                    <th>الفرع</th>
                    <th>المرحلة</th>
                    <th>الصف</th>
                    <th>الحي</th>
                    <th>المركبة</th>
                    <th>نوع الرحلة</th>
                    <th>الحالة</th>
                    <th>تاريخ الانضمام</th>
                    <th width="150">الإجراءات</th>
                </tr>
            </thead>

            <tbody>
                <?php $__currentLoopData = $students; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $student): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <tr>

                    <td><?php echo e($student->name); ?></td>

                    <td><?php echo e($student->branch?->name ?? '—'); ?></td>

                    <td><?php echo e($student->stage); ?></td>
                    <td><?php echo e($student->grade); ?></td>

                    <td><?php echo e($student->district); ?></td>

                    
                    <td>
                        <?php
                            $go = $student->vehicles->where('pivot.type', 'go')->first();
                            $ret = $student->vehicles->where('pivot.type', 'return')->first();
                            $both = $student->vehicles->where('pivot.type', 'both')->first();
                        ?>

                        <?php if($both): ?>
                            <?php echo e($both->operational_number); ?>

                        <?php elseif($go || $ret): ?>
                            <?php echo e($go?->operational_number ?? '—'); ?> /
                            <?php echo e($ret?->operational_number ?? '—'); ?>

                        <?php else: ?>
                            —
                        <?php endif; ?>
                    </td>

                    
                    <td>
                        <?php if($both): ?>
                            رحلة عادية
                        <?php elseif($go && $ret): ?>
                            رحلة استثنائية
                        <?php else: ?>
                            —
                        <?php endif; ?>
                    </td>

                    
                    <td>
                        <?php if($student->status == 'active'): ?>
                            <span class="badge bg-success">نشط</span>
                        <?php else: ?>
                            <span class="badge bg-danger">منسحب</span>
                        <?php endif; ?>
                    </td>

                    <td><?php echo e($student->join_date ?? '—'); ?></td>

                    <td>
                        <a href="<?php echo e(route('students.show', $student)); ?>" class="btn btn-sm btn-primary">
                            <i class="bi bi-eye"></i>
                        </a>

                        <a href="<?php echo e(route('students.edit', $student)); ?>" class="btn btn-sm btn-warning">
                            <i class="bi bi-pencil"></i>
                        </a>

                        <form action="<?php echo e(route('students.destroy', $student)); ?>" method="POST" class="d-inline">
                            <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                            <button class="btn btn-sm btn-danger" onclick="return confirm('هل أنت متأكد؟')">
                                <i class="bi bi-trash"></i>
                            </button>
                        </form>
                    </td>

                </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </tbody>

        </table>

    </div>

</div>


<div class="modal fade" id="importStudentsModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title fw-bold">استيراد الطلاب من Excel</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <form action="<?php echo e(route('students.import')); ?>" method="POST" enctype="multipart/form-data">
                <?php echo csrf_field(); ?>

                <div class="modal-body">

                    <div class="mb-3">
                        <label class="form-label fw-bold">اختر ملف Excel</label>
                        <input type="file" name="file" class="form-control" required>
                        <small class="text-muted">الملفات المسموحة: xlsx, xls</small>
                    </div>

                </div>

                <div class="modal-footer">
                    <button class="btn btn-primary fw-bold">
                        <i class="bi bi-upload"></i> استيراد
                    </button>
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">إغلاق</button>
                </div>

            </form>

        </div>
    </div>
</div>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.layout', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Users\A\Desktop\fleet-system\resources\views/students/index.blade.php ENDPATH**/ ?>