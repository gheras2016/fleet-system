<div class="top-header">

    <div class="user-box">
        <div class="user-icon">
            <i class="bi bi-person-fill"></i>
        </div>
        <span><?php echo e(Auth::user()->name ?? 'مستخدم'); ?></span>
    </div>

    <form action="<?php echo e(route('logout')); ?>" method="POST">
        <?php echo csrf_field(); ?>
        <button class="btn btn-delete">
            <i class="bi bi-box-arrow-right"></i> خروج
        </button>
    </form>

</div>
<?php /**PATH C:\Users\A\Desktop\fleet-system\resources\views/layouts/header.blade.php ENDPATH**/ ?>