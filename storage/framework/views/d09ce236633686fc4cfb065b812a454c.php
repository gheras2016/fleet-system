

<?php $__env->startSection('content'); ?>

<?php
    $user = auth()->user();
    $isEmployee = ($user->role === 'employee');

    // صلاحيات الموظف
    $allowedStages = $user->assigned_stages ?? [];
    $allowedGrades = $user->assigned_grades ?? [];
    $genderScope   = $user->gender_scope ?? 'both';

    // هل الموظف عنده أكثر من صف؟
    $hasMultipleGrades = is_array($allowedGrades) && count($allowedGrades) > 1;
?>

<div class="page-title mb-3 d-flex align-items-center justify-content-between">

    <div>
        <i class="bi bi-printer"></i>
        <span style="font-size: 2rem; font-weight: 700;">خيارات الطباعة</span>
    </div>

    <a href="<?php echo e(route('attendance.dashboard')); ?>" class="btn btn-secondary fw-bold px-4">
        <i class="bi bi-arrow-right"></i> رجوع
    </a>

</div>

<div class="card p-4 shadow-sm">

<form method="GET" action="<?php echo e(route('attendance.print.view')); ?>" class="row g-3">

    
    <div class="col-md-4">
        <label class="fw-bold">الفرع</label>
        <select name="branch_id" id="branchFilter" class="form-select">

            <?php if(!$isEmployee): ?>
                <option value="">— كل الفروع —</option>
                <?php $__currentLoopData = \App\Models\Branch::all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $branch): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($branch->id); ?>"><?php echo e($branch->name); ?></option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            <?php else: ?>
                
                <option value="<?php echo e($user->branch_id); ?>" selected>
                    <?php echo e(\App\Models\Branch::find($user->branch_id)->name); ?>

                </option>
            <?php endif; ?>

        </select>
    </div>

    
    <div class="col-md-4">
        <label class="fw-bold">التاريخ</label>
        <input type="date" name="date" value="<?php echo e(today()->toDateString()); ?>" class="form-control">
    </div>

    
    <div class="col-md-4">
        <label class="fw-bold">نوع التقرير</label>
        <select name="order_by" id="order_by" class="form-select">

            
            <?php if(!$isEmployee): ?>
                <option value="stage">كل المراحل</option>
            <?php endif; ?>

            
            <option value="stage_single">مرحلة معيّنة</option>

            
            

            <option value="bus">باص معيّن</option>
            <option value="all_buses">كل الباصات</option>

        </select>
    </div>

    
    <div class="col-md-4 d-none" id="stage_select">
        <label class="fw-bold">اختر المرحلة</label>
        <select name="stage" id="stageFilter" class="form-select">

            <?php if(!$isEmployee): ?>
                <option value="">— اختر المرحلة —</option>
                <?php $__currentLoopData = \App\Models\Student::select('stage')->distinct()->pluck('stage'); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $stage): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($stage); ?>"><?php echo e($stage); ?></option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            <?php else: ?>
                
                <?php $__currentLoopData = $allowedStages; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $stage): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($stage); ?>"><?php echo e($stage); ?></option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            <?php endif; ?>

        </select>
    </div>

    
    <div class="col-md-4 d-none" id="grade_select">
        <label class="fw-bold">اختر الصف</label>
        <select name="grade" id="gradeFilter" class="form-select">
            <option value="">— اختر الصف —</option>

            <?php if($isEmployee): ?>
                <?php $__currentLoopData = $allowedGrades; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $grade): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($grade); ?>"><?php echo e($grade); ?></option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            <?php endif; ?>
        </select>
    </div>

    
    <div class="col-md-4 d-none" id="gender_select">
        <label class="fw-bold">الجنس</label>
        <select name="gender" class="form-select">

            <?php if(!$isEmployee): ?>
                <option value="">— الكل —</option>
                <option value="male">بنين</option>
                <option value="female">بنات</option>
            <?php else: ?>
                <?php if($genderScope === 'both'): ?>
                    <option value="">— الكل —</option>
                    <option value="male">بنين</option>
                    <option value="female">بنات</option>
                <?php elseif($genderScope === 'male'): ?>
                    <option value="male" selected>بنين</option>
                <?php elseif($genderScope === 'female'): ?>
                    <option value="female" selected>بنات</option>
                <?php endif; ?>
            <?php endif; ?>

        </select>
    </div>

    
    <div class="col-md-4 d-none" id="bus_select">
        <label class="fw-bold">اختر الباص</label>
        <select name="vehicle_id" class="form-select">

            <?php
                $buses = $isEmployee
                    ? \App\Models\Vehicle::whereIn('id',
                        \App\Models\Student::whereIn('grade', $allowedGrades)
                            ->whereIn('stage', $allowedStages)
                            ->pluck('vehicle_id')
                    )->get()
                    : \App\Models\Vehicle::all();
            ?>

            <?php $__currentLoopData = $buses; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $bus): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <option value="<?php echo e($bus->id); ?>"><?php echo e($bus->operational_number); ?></option>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

        </select>
    </div>

    <div class="col-md-12 d-flex justify-content-end mt-3">
        <button class="btn btn-primary fw-bold px-4">
            <i class="bi bi-eye"></i> عرض التقرير
        </button>
    </div>

</form>

</div>


<script>

// 🔥 إظهار/إخفاء الفلاتر حسب نوع التقرير
document.getElementById('order_by').addEventListener('change', function() {

    let isStage = this.value === 'stage_single';
    let isBus   = this.value === 'bus';

    document.getElementById('stage_select').classList.toggle('d-none', !isStage);
    document.getElementById('grade_select').classList.toggle('d-none', !isStage);
    document.getElementById('gender_select').classList.toggle('d-none', !isStage);

    document.getElementById('bus_select').classList.toggle('d-none', !isBus);
});


// 🔥 الصفوف حسب المرحلة
const gradesByStage = {
    "KG": ["أول تمهيدي","ثاني تمهيدي","ثالث تمهيدي"],
    "KG-International": ["KG1 International","KG2 International","KG3 International"],
    "ابتدائي": ["أول ابتدائي","ثاني ابتدائي","ثالث ابتدائي","رابع ابتدائي","خامس ابتدائي","سادس ابتدائي"],
    "ابتدائي-دبلومة": ["دبلومة مستوى أول","دبلومة مستوى ثاني","دبلومة مستوى ثالث","دبلومة مستوى رابع"],
    "متوسط": ["أول متوسط","ثاني متوسط","ثالث متوسط"],
    "ثانوي": ["أول ثانوي","ثاني ثانوي","ثالث ثانوي"]
};


// 🔥 عند اختيار المرحلة → عرض الصفوف الخاصة بها
document.getElementById('stageFilter')?.addEventListener('change', function () {

    let stage = this.value;
    let gradeSelect = document.getElementById('gradeFilter');

    gradeSelect.innerHTML = '<option value="">— اختر الصف —</option>';

    if (gradesByStage[stage]) {
        gradesByStage[stage].forEach(g => {
            gradeSelect.innerHTML += `<option value="${g}">${g}</option>`;
        });
    }
});

</script>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layout.layout', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Users\A\Desktop\fleet-system\resources\views/attendz/print-options.blade.php ENDPATH**/ ?>