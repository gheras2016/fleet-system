

<?php $__env->startSection('content'); ?>

<div class="page-title mb-3">
    <i class="bi bi-person-badge" style="font-size: 1.8rem; margin-left: 6px;"></i>
    <span style="font-size: 2rem; font-weight: 700;">المستخدمين</span>
</div>


<div class="row mb-4">

    
    <div class="col-md-3">
        <div class="card p-3 shadow-sm text-center" style="border-left: 6px solid #0d6efd;">
            <h6 class="fw-bold text-primary">
                <i class="bi bi-people-fill"></i> إجمالي المستخدمين
            </h6>
            <div class="fs-4 fw-bold text-primary">
                <?php echo e($users->count()); ?>

            </div>
        </div>
    </div>

    
    <div class="col-md-3">
        <div class="card p-3 shadow-sm text-center" style="border-left: 6px solid #198754;">
            <h6 class="fw-bold text-success">
                <i class="bi bi-check-circle-fill"></i> موثقين
            </h6>
            <div class="fs-4 fw-bold text-success">
                <?php echo e($users->whereNotNull('email_verified_at')->count()); ?>

            </div>
        </div>
    </div>

    
    <div class="col-md-3">
        <div class="card p-3 shadow-sm text-center" style="border-left: 6px solid #dc3545;">
            <h6 class="fw-bold text-danger">
                <i class="bi bi-x-circle-fill"></i> غير موثقين
            </h6>
            <div class="fs-4 fw-bold text-danger">
                <?php echo e($users->whereNull('email_verified_at')->count()); ?>

            </div>
        </div>
    </div>

</div>


<div class="card p-4 shadow-sm">

    <div class="d-flex justify-content-between mb-3">
        <h5 class="fw-bold mb-0">قائمة المستخدمين</h5>

        
        <?php if(Auth::user()->role === 'admin'): ?>
        <a href="<?php echo e(route('users.create')); ?>" class="btn btn-success fw-bold">
            <i class="bi bi-plus-circle"></i> إضافة مستخدم
        </a>
        <?php endif; ?>
    </div>

    <table class="table table-hover align-middle">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>الاسم</th>
                <th>البريد الإلكتروني</th>
                <th>الدور</th>
                <th>الفرع</th>
                <th>الجنس</th>
                <th>الصلاحيات (المراحل والصفوف)</th>
                <th>تاريخ الإنشاء</th>
                <th width="180">الإجراءات</th>
            </tr>
        </thead>

        <tbody>
            <?php $__currentLoopData = $users; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $user): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>

            <tr>
                <td><?php echo e($user->id); ?></td>

                <td><?php echo e($user->name); ?></td>

                <td><?php echo e($user->email); ?></td>

                
                <td>
                    <?php if($user->role === 'admin'): ?>
                        <span class="badge bg-primary">مدير نظام</span>
                    <?php elseif($user->role === 'supervisor'): ?>
                        <span class="badge bg-warning text-dark">مشرف</span>
                    <?php else: ?>
                        <span class="badge bg-secondary">موظف</span>
                    <?php endif; ?>
                </td>

                
                <td>
                    <?php if($user->branch): ?>
                        <span class="badge bg-info text-dark"><?php echo e($user->branch->name); ?></span>
                    <?php else: ?>
                        <span class="text-muted">—</span>
                    <?php endif; ?>
                </td>

                
                <td>
                    <?php if($user->gender_scope === 'male'): ?>
                        <span class="badge bg-primary">بنين</span>
                    <?php elseif($user->gender_scope === 'female'): ?>
                        <span class="badge bg-danger">بنات</span>
                    <?php else: ?>
                        <span class="badge bg-success">بنين + بنات</span>
                    <?php endif; ?>
                </td>

                
                <td>
                    <?php if($user->role === 'employee'): ?>

                        
                        <div>
                            <strong>المراحل:</strong>
                            <?php if($user->assigned_stages): ?>
                                <span class="badge bg-info text-dark">
                                    <?php echo e(implode('، ', $user->assigned_stages)); ?>

                                </span>
                            <?php else: ?>
                                <span class="text-muted">—</span>
                            <?php endif; ?>
                        </div>

                        
                        <div class="mt-1">
                            <strong>الصفوف:</strong>
                            <?php if($user->assigned_grades): ?>
                                <span class="badge bg-success">
                                    <?php echo e(implode('، ', $user->assigned_grades)); ?>

                                </span>
                            <?php else: ?>
                                <span class="text-muted">—</span>
                            <?php endif; ?>
                        </div>

                    <?php else: ?>
                        <span class="text-muted">—</span>
                    <?php endif; ?>
                </td>

                <td><?php echo e($user->created_at); ?></td>

                <td>

                    
                    <a href="<?php echo e(route('users.show', $user)); ?>" 
                       class="btn btn-sm text-white"
                       style="background:#0d6efd;">
                        <i class="bi bi-eye"></i>
                    </a>

                    
                    <?php if(Auth::user()->role === 'admin'): ?>
                    <a href="<?php echo e(route('users.edit', $user)); ?>" class="btn btn-sm btn-warning">
                        <i class="bi bi-pencil"></i>
                    </a>
                    <?php endif; ?>

                    
                    <?php if(Auth::user()->role === 'admin' && $user->role !== 'admin'): ?>
                    <form action="<?php echo e(route('users.destroy', $user)); ?>" method="POST" class="d-inline">
                        <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                        <button class="btn btn-sm btn-danger" onclick="return confirm('هل أنت متأكد من الحذف؟')">
                            <i class="bi bi-trash"></i>
                        </button>
                    </form>
                    <?php endif; ?>

                </td>

            </tr>

            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </tbody>

    </table>

</div>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layout.layout', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Users\A\Desktop\fleet-system\resources\views/users/index.blade.php ENDPATH**/ ?>