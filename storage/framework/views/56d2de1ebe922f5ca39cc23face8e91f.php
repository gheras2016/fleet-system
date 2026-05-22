

<?php $__env->startSection('content'); ?>

<h3 class="fw-bold mb-4 text-primary">تسجيل الغياب</h3>

<div class="mb-3">
    <a href="<?php echo e(route('attendance.dashboard')); ?>" class="btn btn-secondary fw-bold px-4">
        <i class="bi bi-arrow-right-circle"></i> رجوع
    </a>
</div>

<div class="card p-4 shadow-sm mb-4 border-primary">

    <div class="row g-3">

        
        <?php if(!isset($employeeMode)): ?>
        <div class="col-md-3">
            <label class="fw-bold text-primary">الفرع</label>
            <select id="branchSelect" class="form-select">
                <?php $__currentLoopData = $branches; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $branch): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($branch->id); ?>" <?php echo e($branch_id == $branch->id ? 'selected' : ''); ?>>
                        <?php echo e($branch->name); ?>

                    </option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
        </div>
        <?php endif; ?>

        
        <div class="col-md-3">
            <label class="fw-bold text-primary">المرحلة</label>
            <select id="stageSelect" class="form-select">
                <option value="">اختر المرحلة</option>
                <?php $__currentLoopData = $stages; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $stageItem): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($stageItem); ?>" <?php echo e($stage == $stageItem ? 'selected' : ''); ?>>
                        <?php echo e($stageItem); ?>

                    </option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
        </div>

        
        <div class="col-md-3">
            <label class="fw-bold text-primary">الصف</label>
            <select id="gradeSelect" class="form-select">
                <option value="">اختر الصف</option>
                <?php $__currentLoopData = $grades; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $gradeItem): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($gradeItem); ?>" <?php echo e($grade == $gradeItem ? 'selected' : ''); ?>>
                        <?php echo e($gradeItem); ?>

                    </option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
        </div>

        
        <div class="col-md-3">
            <label class="fw-bold text-primary">الجنس</label>
            <select id="genderFilter" class="form-select">

                <?php if(!isset($employeeMode)): ?>
                    <option value="">— الكل —</option>
                    <option value="male"   <?php echo e(request('gender')=='male' ? 'selected' : ''); ?>>بنين</option>
                    <option value="female" <?php echo e(request('gender')=='female' ? 'selected' : ''); ?>>بنات</option>

                <?php else: ?>
                    <?php $scope = auth()->user()->gender_scope; ?>

                    <?php if($scope === 'both'): ?>
                        <option value="">— الكل —</option>
                        <option value="male"   <?php echo e(request('gender')=='male' ? 'selected' : ''); ?>>بنين</option>
                        <option value="female" <?php echo e(request('gender')=='female' ? 'selected' : ''); ?>>بنات</option>

                    <?php elseif($scope === 'male'): ?>
                        <option value="male" selected>بنين</option>

                    <?php elseif($scope === 'female'): ?>
                        <option value="female" selected>بنات</option>
                    <?php endif; ?>
                <?php endif; ?>

            </select>
        </div>

        
        <div class="col-md-3">
            <label class="fw-bold text-primary">الحي</label>
            <input type="text" id="districtSelect" class="form-control" placeholder="اكتب الحي (اختياري)" value="<?php echo e(request('district')); ?>">
        </div>

        
        <div class="col-md-3">
            <label class="fw-bold text-primary">التاريخ</label>
            <input type="date" id="dateSelect" class="form-control" value="<?php echo e($date); ?>">
        </div>

        
        <div class="col-md-3">
            <label class="fw-bold text-primary">الباص</label>
            <select id="busSelect" class="form-select">
                <option value="">— كل الباصات —</option>
                <?php $__currentLoopData = $buses; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $bus): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($bus->id); ?>" <?php echo e($vehicle_id == $bus->id ? 'selected' : ''); ?>>
                        باص <?php echo e($bus->operational_number); ?>

                    </option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
        </div>

    </div>

    <div class="text-end mt-3">
        <button id="applyFilters" class="btn btn-primary fw-bold px-4">
            <i class="bi bi-search"></i> تطبيق الفلاتر
        </button>
    </div>

</div>

<?php if($students->count() > 0): ?>

    <div class="card p-3 shadow-sm mb-4">
        <input id="searchInput" type="text" class="form-control" placeholder="ابحث عن طالب...">
    </div>

    
    <table class="table table-bordered text-center align-middle shadow-sm" id="studentsTable">
        <thead class="table-primary">
            <tr>
                <th style="width: 130px;">الحالة</th>
                <th>الطالب</th>
                <th>المرحلة</th>
                <th>الصف</th>
                <th>الفرع</th>
                <th>الحي</th>
                <th>ولي الأمر</th>
                <th>رقم الأب</th>
                <th>المركبة</th>
            </tr>
        </thead>

        <tbody>
            <?php $__currentLoopData = $students; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $student): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <tr>

                
                <td>
                    <select class="form-select form-select-sm status-select fw-bold" data-id="<?php echo e($student->id); ?>">
                        <option value="present">حاضر</option>
                        <option value="absent">غائب</option>
                        <option value="excused">مستأذن</option>
                    </select>
                </td>

                
                <td class="fw-bold student-name"><?php echo e($student->name); ?></td>

                
                <td><?php echo e($student->stage); ?></td>

                
                <td><?php echo e($student->grade); ?></td>

                
                <td><?php echo e($student->branch->name ?? '-'); ?></td>

                
                <td><?php echo e($student->district ?? '-'); ?></td>

                
                <td><?php echo e($student->guardian_name ?? '-'); ?></td>

                
                <td><?php echo e($student->father_phone ?? '-'); ?></td>

                
                <td><?php echo e($student->vehicle->operational_number ?? '-'); ?></td>

            </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </tbody>
    </table>

    <div class="text-center mt-4">
        <button id="saveAbsence" class="btn btn-success fw-bold px-5 py-2">
            حفظ الغياب
        </button>
    </div>

<?php endif; ?>

<?php $__env->stopSection(); ?>

<?php $__env->startSection('styles'); ?>
<style>
    td select.status-select {
        min-width: 120px !important;
    }
</style>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('scripts'); ?>
<script>

document.getElementById('applyFilters').addEventListener('click', function () {

    let branch = document.getElementById('branchSelect')?.value ?? "<?php echo e($branch_id); ?>";
    let stage  = document.getElementById('stageSelect').value;
    let grade  = document.getElementById('gradeSelect').value;
    let gender = document.getElementById('genderFilter').value;
    let district = document.getElementById('districtSelect').value;
    let date   = document.getElementById('dateSelect').value;
    let bus    = document.getElementById('busSelect').value;

    let url = `/attendance/bus?branch_id=${branch}&stage=${stage}&grade=${grade}&gender=${gender}&district=${district}&vehicle_id=${bus}&date=${date}`;

    window.location.href = url;
});

document.getElementById('searchInput')?.addEventListener('keyup', function () {
    let value = this.value.toLowerCase();
    document.querySelectorAll('#studentsTable tbody tr').forEach(row => {
        let name = row.querySelector('.student-name').textContent.toLowerCase();
        row.style.display = name.includes(value) ? '' : 'none';
    });
});

$(document).on('click', '#saveAbsence', function () {

    let data = [];

    $('#studentsTable .status-select').each(function () {
        data.push({
            student_id: $(this).data('id'),
            status: $(this).val()
        });
    });

    $.post("<?php echo e(route('attendance.mark')); ?>", {
        _token: "<?php echo e(csrf_token()); ?>",
        date: $('#dateSelect').val(),
        records: data
    })
    .done(() => alert("تم حفظ الغياب بنجاح"))
    .fail((xhr) => {
        console.log("STATUS:", xhr.status);
        console.log("RESPONSE:", xhr.responseText);
        console.log("HEADERS:", xhr.getAllResponseHeaders());
        alert("حدث خطأ أثناء الحفظ");
    });
});

</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layout.layout', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Users\A\Desktop\fleet-system\resources\views/attendz/bus.blade.php ENDPATH**/ ?>