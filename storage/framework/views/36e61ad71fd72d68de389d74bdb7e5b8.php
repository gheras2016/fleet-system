

<?php $__env->startSection('content'); ?>

<div class="page-title mb-3">
    <i class="bi bi-pencil-square" style="font-size: 1.8rem; margin-left: 6px;"></i>
    <span style="font-size: 2rem; font-weight: 700;">تعديل بيانات المستخدم</span>
</div>

<div class="card p-4 shadow-sm">

    <h5 class="fw-bold mb-4">بيانات المستخدم</h5>

    
    <?php if($errors->any()): ?>
        <div class="alert alert-danger">
            <ul class="mb-0">
                <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <li><?php echo e($error); ?></li>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </ul>
        </div>
    <?php endif; ?>

    <form action="<?php echo e(route('users.update', $user->id)); ?>" method="POST" autocomplete="off">
        <?php echo csrf_field(); ?>
        <?php echo method_field('PUT'); ?>

        <div class="row g-3">

            
            <div class="col-md-6">
                <label class="form-label fw-bold">الاسم</label>
                <input type="text" name="name" class="form-control"
                       value="<?php echo e(old('name', $user->name)); ?>" required>
            </div>

            
            <div class="col-md-6">
                <label class="form-label fw-bold">البريد الإلكتروني</label>
                <input type="email" name="email" class="form-control"
                       value="<?php echo e(old('email', $user->email)); ?>" required>
            </div>

            
            <div class="col-md-6">
                <label class="form-label fw-bold">كلمة مرور جديدة (اختياري)</label>
                <input type="password" name="password" class="form-control"
                       autocomplete="new-password"
                       placeholder="اتركه فارغًا إذا لا تريد التغيير">
            </div>

            
            <div class="col-md-6">
                <label class="form-label fw-bold">تأكيد كلمة المرور</label>
                <input type="password" name="password_confirmation" class="form-control"
                       autocomplete="new-password"
                       placeholder="اتركه فارغًا إذا لا تريد التغيير">
            </div>

            
            <div class="col-md-6">
                <label class="form-label fw-bold">الدور / الصلاحية</label>
                <select name="role" id="roleSelect" class="form-select" required>
                    <option value="admin" <?php echo e($user->role === 'admin' ? 'selected' : ''); ?>>مدير نظام</option>
                    <option value="supervisor" <?php echo e($user->role === 'supervisor' ? 'selected' : ''); ?>>مشرف</option>
                    <option value="employee" <?php echo e($user->role === 'employee' ? 'selected' : ''); ?>>موظف (مراقب غياب)</option>
                </select>
            </div>

            
            <?php if(auth()->user()->role !== 'employee'): ?>
            <div class="col-md-6">
                <label class="form-label fw-bold">الفرع</label>
                <select name="branch_id" class="form-select" required>
                    <?php $__currentLoopData = \App\Models\Branch::all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $branch): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($branch->id); ?>"
                            <?php echo e($user->branch_id == $branch->id ? 'selected' : ''); ?>>
                            <?php echo e($branch->name); ?>

                        </option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
            </div>
            <?php endif; ?>

            
            <div class="col-md-6">
                <label class="form-label fw-bold">صلاحية الجنس</label>
                <select name="gender_scope" class="form-select" required>
                    <option value="male"   <?php echo e($user->gender_scope == 'male' ? 'selected' : ''); ?>>بنين فقط</option>
                    <option value="female" <?php echo e($user->gender_scope == 'female' ? 'selected' : ''); ?>>بنات فقط</option>
                </select>
            </div>

        </div>

        
        <div id="employeeFields" class="mt-4 p-3 border rounded"
             style="display: <?php echo e($user->role === 'employee' ? 'block' : 'none'); ?>;">

            <h5 class="fw-bold text-primary mb-3">تحديد المراحل والصفوف المسموح بها</h5>

            <div class="row g-3">

                
                <div class="col-md-6">
                    <label class="form-label fw-bold">المراحل</label>

                    <?php
                        $selectedStages = $user->assigned_stages ?? [];
                        $selectedGrades = $user->assigned_grades ?? [];
                    ?>

                    <select name="assigned_stages[]" id="stageSelect" class="form-select" multiple size="6">
                        <option value="KG" <?php echo e(in_array('KG', $selectedStages) ? 'selected' : ''); ?>>التمهيدي</option>
                        <option value="KG-International" <?php echo e(in_array('KG-International', $selectedStages) ? 'selected' : ''); ?>>التمهيدي الدولي</option>
                        <option value="ابتدائي" <?php echo e(in_array('ابتدائي', $selectedStages) ? 'selected' : ''); ?>>المرحلة الابتدائية</option>
                        <option value="ابتدائي-دبلومة" <?php echo e(in_array('ابتدائي-دبلومة', $selectedStages) ? 'selected' : ''); ?>>مرحلة الابتدائي الدبلومة</option>
                        <option value="متوسط" <?php echo e(in_array('متوسط', $selectedStages) ? 'selected' : ''); ?>>المرحلة المتوسطة</option>
                        <option value="ثانوي" <?php echo e(in_array('ثانوي', $selectedStages) ? 'selected' : ''); ?>>المرحلة الثانوية</option>
                    </select>
                </div>

                
                <div class="col-md-6">
                    <label class="form-label fw-bold">الصفوف</label>

                    <div id="gradesContainer" class="border rounded p-2"
                         style="max-height: 260px; overflow-y: auto;">
                    </div>
                </div>

            </div>

        </div>

        <div class="mt-4 d-flex gap-2">

            <button type="submit" class="btn btn-primary fw-bold px-4">
                <i class="bi bi-check-circle"></i> تحديث
            </button>

            <a href="<?php echo e(route('users.index')); ?>" class="btn btn-secondary fw-bold px-4">
                <i class="bi bi-arrow-right"></i> إلغاء
            </a>

        </div>

    </form>

</div>

<?php $__env->stopSection(); ?>

<?php $__env->startSection('scripts'); ?>
<script>

document.getElementById('roleSelect').addEventListener('change', function () {
    document.getElementById('employeeFields').style.display =
        this.value === 'employee' ? 'block' : 'none';
});

const gradesByStage = {
    "KG": ["أول تمهيدي","ثاني تمهيدي","ثالث تمهيدي"],
    "KG-International": ["KG1 International","KG2 International","KG3 International"],
    "ابتدائي": ["أول ابتدائي","ثاني ابتدائي","ثالث ابتدائي","رابع ابتدائي","خامس ابتدائي","سادس ابتدائي"],
    "ابتدائي-دبلومة": [
        "دبلومة مستوى أول",
        "دبلومة مستوى ثاني",
        "دبلومة مستوى ثالث",
        "دبلومة مستوى رابع"
    ],
    "متوسط": ["أول متوسط","ثاني متوسط","ثالث متوسط"],
    "ثانوي": ["أول ثانوي","ثاني ثانوي","ثالث ثانوي"]
};

function loadGrades() {
    let selectedStages = Array.from(document.getElementById('stageSelect').selectedOptions).map(o => o.value);
    let container = document.getElementById('gradesContainer');

    container.innerHTML = "";

    selectedStages.forEach(stage => {
        if (gradesByStage[stage]) {

            container.innerHTML += `<h6 class="fw-bold mt-2">${stage}</h6>`;

            gradesByStage[stage].forEach(grade => {

                let checked = <?php echo json_encode($selectedGrades, 15, 512) ?>.includes(grade) ? 'checked' : '';

                container.innerHTML += `
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox"
                               name="assigned_grades[]" value="${grade}" id="${grade}" ${checked}>
                        <label class="form-check-label" for="${grade}">
                            ${grade}
                        </label>
                    </div>
                `;
            });
        }
    });
}

document.getElementById('stageSelect').addEventListener('change', loadGrades);
window.addEventListener('load', loadGrades);

</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layout.layout', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Users\A\Desktop\fleet-system\resources\views/users/edit.blade.php ENDPATH**/ ?>