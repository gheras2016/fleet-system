

<?php $__env->startSection('content'); ?>

<div class="page-title mb-3">
    <i class="bi bi-person-plus-fill" style="font-size: 1.8rem; margin-left: 6px;"></i>
    <span style="font-size: 2rem; font-weight: 700;">إضافة مستخدم جديد</span>
</div>

<div class="card p-4 shadow-sm">

    <h5 class="fw-bold mb-4">بيانات المستخدم</h5>

    <form action="<?php echo e(route('users.store')); ?>" method="POST">
        <?php echo csrf_field(); ?>

        <div class="row g-3">

            
            <div class="col-md-6">
                <label class="form-label fw-bold">الاسم</label>
                <input type="text" name="name" class="form-control" required placeholder="أدخل اسم المستخدم">
            </div>

            
            <div class="col-md-6">
                <label class="form-label fw-bold">البريد الإلكتروني</label>
                <input type="email" name="email" class="form-control" required placeholder="example@mail.com">
            </div>

            
            <div class="col-md-6">
                <label class="form-label fw-bold">كلمة المرور</label>
                <input type="password" name="password" class="form-control" required placeholder="••••••••">
            </div>

            
            <div class="col-md-6">
                <label class="form-label fw-bold">تأكيد كلمة المرور</label>
                <input type="password" name="password_confirmation" class="form-control" required placeholder="••••••••">
            </div>

            
            <div class="col-md-6">
                <label class="form-label fw-bold">الدور / الصلاحية</label>
                <select name="role" id="roleSelect" class="form-select" required>
                    <option value="admin">مدير نظام</option>
                    <option value="supervisor">مشرف</option>
                    <option value="employee">موظف (مراقب غياب)</option>
                </select>
            </div>

            
            <?php if(auth()->user()->role !== 'employee'): ?>
            <div class="col-md-6">
                <label class="form-label fw-bold">الفرع</label>
                <select name="branch_id" class="form-select" required>
                    <?php $__currentLoopData = \App\Models\Branch::all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $branch): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($branch->id); ?>"><?php echo e($branch->name); ?></option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
            </div>
            <?php endif; ?>

            
            <div class="col-md-6">
                <label class="form-label fw-bold">صلاحية الجنس</label>
                <select name="gender_scope" class="form-select" required>
                    <option value="male">بنين فقط</option>
                    <option value="female">بنات فقط</option>
                </select>
            </div>

        </div>

        
        <div id="employeeFields" class="mt-4 p-3 border rounded" style="display: none;">

            <h5 class="fw-bold text-primary mb-3">تحديد المراحل والصفوف المسموح بها</h5>

            <div class="row g-3">

                
                <div class="col-md-6">
                    <label class="form-label fw-bold">المراحل</label>
                    <select name="assigned_stages[]" id="stageSelect" class="form-select" multiple size="6">

                        <option value="KG">التمهيدي</option>
                        <option value="KG-International">التمهيدي الدولي</option>
                        <option value="ابتدائي">المرحلة الابتدائية</option>
                        <option value="ابتدائي-دبلومة">مرحلة الابتدائي الدبلومة</option>
                        <option value="متوسط">المرحلة المتوسطة</option>
                        <option value="ثانوي">المرحلة الثانوية</option>

                    </select>
                    <small class="text-muted">يمكن اختيار أكثر من مرحلة</small>
                </div>

                
                <div class="col-md-6">
                    <label class="form-label fw-bold">الصفوف</label>

                    <div id="gradesContainer" class="border rounded p-2"
                         style="max-height: 260px; overflow-y: auto;">
                        
                    </div>

                    <small class="text-muted">اختر عدد الصفوف الذي تريده</small>
                </div>

            </div>

        </div>

        <div class="mt-4 d-flex gap-2">

            <button class="btn btn-success fw-bold px-4">
                <i class="bi bi-check-circle"></i> حفظ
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

// ------------------------------
// 🔥 إظهار حقول الموظف عند اختيار role = employee
// ------------------------------
document.getElementById('roleSelect').addEventListener('change', function () {
    document.getElementById('employeeFields').style.display =
        this.value === 'employee' ? 'block' : 'none';
});

// ------------------------------
// 🔥 سيناريو المراحل والصفوف (Checkboxes)
// ------------------------------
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

document.getElementById('stageSelect').addEventListener('change', function () {

    let selectedStages = Array.from(this.selectedOptions).map(o => o.value);
    let container = document.getElementById('gradesContainer');

    container.innerHTML = ""; // مسح القديم

    selectedStages.forEach(stage => {
        if (gradesByStage[stage]) {

            container.innerHTML += `<h6 class="fw-bold mt-2">${stage}</h6>`;

            gradesByStage[stage].forEach(grade => {

                container.innerHTML += `
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox"
                               name="assigned_grades[]" value="${grade}" id="${grade}">
                        <label class="form-check-label" for="${grade}">
                            ${grade}
                        </label>
                    </div>
                `;
            });
        }
    });
});

</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layout.layout', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Users\A\Desktop\fleet-system\resources\views/users/create.blade.php ENDPATH**/ ?>