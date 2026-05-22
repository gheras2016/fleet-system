<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
<meta charset="UTF-8">
<title>تقرير الغياب</title>

<style>
    @page {
        size: A4 landscape;
        margin: 0;
    }

    body {
        font-family: "Cairo", "Tahoma", sans-serif;
        background: #f5f7fa;
        margin: 0;
        padding: 0;
    }

    /* ====== الإطار الخارجي ====== */
    .page-frame {
        border: 4px solid #002b5c;
        margin: 10px;
        padding: 20px 25px;
        min-height: 95vh;
        box-sizing: border-box;
        position: relative;
    }

    /* ====== الهيدر ====== */
    .header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 15px;
    }

    .logo img {
        width: 140px;
    }

    .qr img {
        width: 110px;
    }

    .center-title {
        text-align: center;
        flex: 1;
    }

    .school-title {
        font-size: 30px;
        font-weight: 900;
        color: #002b5c;
    }

    .sub-title {
        font-size: 20px;
        font-weight: 600;
        color: #444;
    }

    .date {
        font-size: 14px;
        margin-top: 5px;
        color: #666;
    }

    /* ====== العنوان الرئيسي ====== */
    .big-title {
        text-align: center;
        font-size: 32px;
        font-weight: 800;
        color: #002b5c;
        margin: 20px 0 10px 0;
    }

    .sub-title2 {
        text-align: center;
        font-size: 20px;
        font-weight: 600;
        color: #444;
        margin-bottom: 10px;
    }

    .divider {
        width: 60%;
        height: 3px;
        background: #002b5c;
        margin: 10px auto 20px auto;
        border-radius: 5px;
    }

    /* ====== الجدول ====== */
    table {
        width: 100%;
        border-collapse: collapse;
        table-layout: fixed;
        font-size: 12px;
        direction: rtl;
        background: white;
    }

    th, td {
        border: 1px solid #d0d7e2;
        padding: 7px 8px;
        text-align: right;
        white-space: normal;
        word-wrap: break-word;
    }

    th {
        background: #002b5c;
        color: white;
        font-weight: bold;
        font-size: 13px;
    }

    tr:nth-child(even) {
        background: #f4f7fb;
    }

    /* توزيع الأعمدة */
    th:nth-child(1), td:nth-child(1) { width: 12%; }
    th:nth-child(2), td:nth-child(2) { width: 8%; }
    th:nth-child(3), td:nth-child(3) { width: 8%; }
    th:nth-child(4), td:nth-child(4) { width: 8%; }
    th:nth-child(5), td:nth-child(5) { width: 12%; }
    th:nth-child(6), td:nth-child(6) { width: 18%; }
    th:nth-child(7), td:nth-child(7) { width: 8%; }
    th:nth-child(8), td:nth-child(8) { width: 8%; }
    th:nth-child(9), td:nth-child(9) { width: 8%; }
    th:nth-child(10), td:nth-child(10) { width: 8%; }

    /* ====== Footer ====== */
    .footer {
        position: absolute;
        bottom: 10px;
        left: 0;
        width: 100%;
        text-align: center;
        font-size: 12px;
        color: #555;
    }

    .page-number {
        font-weight: bold;
        color: #002b5c;
    }

    /* ====== Page Break ====== */
    .page-break {
        page-break-before: always;
    }

</style>

<script>
    window.onload = function () {
        window.print();
    };
    window.onafterprint = function () {
        window.close();
        history.back();
    };
</script>

</head>
<body>

<!-- ====== الصفحة الأولى ====== -->
<div class="page-frame">

    <div class="header">
        <div class="qr">
            <img src="https://api.qrserver.com/v1/create-qr-code/?size=110x110&data=<?php echo e(urlencode(url()->current())); ?>">
        </div>

        <div class="center-title">
            <div class="school-title">مدارس غراس الأخلاق التعليمية</div>
            <div class="sub-title">كشف الغياب</div>
            <div class="date">تاريخ الطباعة: <?php echo e(date('Y-m-d')); ?></div>
        </div>

        <div class="logo">
            <img src="<?php echo e(asset('logo.png')); ?>">
        </div>
    </div>

    <div class="big-title">تقرير الغياب ليوم <?php echo e($date); ?></div>
    <div class="divider"></div>

</div>


<?php if($order_by == 'bus'): ?>

    <div class="page-break"></div>

    <div class="page-frame">

        <div class="big-title">الباص: <?php echo e($students->first()->vehicle->operational_number ?? '-'); ?></div>
        <div class="divider"></div>

        <?php echo $__env->make('attendz.print-table', ['students' => $students], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

        <div class="footer">
            مدارس غراس الأخلاق التعليمية — صفحة <span class="page-number"></span>
        </div>

    </div>

<?php endif; ?>



<?php if($order_by == 'all_buses'): ?>

    <?php $__currentLoopData = $buses; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $bus): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>

        <div class="page-break"></div>

        <div class="page-frame">

            <div class="big-title">الباص: <?php echo e($bus->operational_number); ?></div>
            <div class="divider"></div>

            <?php echo $__env->make('attendz.print-table', ['students' => $bus->students], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

            <div class="footer">
                مدارس غراس الأخلاق التعليمية — صفحة <span class="page-number"></span>
            </div>

        </div>

    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

<?php endif; ?>



<?php if($order_by == 'stage_single'): ?>

    <?php $__currentLoopData = $grouped; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $grade => $students): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>

        <div class="page-break"></div>

        <div class="page-frame">

            <div class="big-title">المرحلة: <?php echo e($stage); ?></div>
            <div class="sub-title2">الصف: <?php echo e($grade); ?></div>
            <div class="divider"></div>

            <?php echo $__env->make('attendz.print-table', ['students' => $students], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

            <div class="footer">
                مدارس غراس الأخلاق التعليمية — صفحة <span class="page-number"></span>
            </div>

        </div>

    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

<?php endif; ?>



<?php if($order_by == 'stage'): ?>

    <?php $__currentLoopData = $grouped; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $stage => $grades): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>

        <?php $__currentLoopData = $grades; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $grade => $students): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>

            <div class="page-break"></div>

            <div class="page-frame">

                <div class="big-title">المرحلة: <?php echo e($stage); ?></div>
                <div class="sub-title2">الصف: <?php echo e($grade); ?></div>
                <div class="divider"></div>

                <?php echo $__env->make('attendz.print-table', ['students' => $students], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

                <div class="footer">
                    مدارس غراس الأخلاق التعليمية — صفحة <span class="page-number"></span>
                </div>

            </div>

        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

<?php endif; ?>



<?php if($order_by == 'grade_all'): ?>

    <?php $__currentLoopData = $grouped; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $grade => $students): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>

        <div class="page-break"></div>

        <div class="page-frame">

            <div class="big-title">الصف: <?php echo e($grade); ?></div>
            <div class="divider"></div>

            <?php echo $__env->make('attendz.print-table', ['students' => $students], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

            <div class="footer">
                مدارس غراس الأخلاق التعليمية — صفحة <span class="page-number"></span>
            </div>

        </div>

    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

<?php endif; ?>

</body>
</html>
<?php /**PATH C:\Users\A\Desktop\fleet-system\resources\views/attendz/print-view-raw.blade.php ENDPATH**/ ?>