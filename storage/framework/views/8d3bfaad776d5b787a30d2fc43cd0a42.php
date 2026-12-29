

<?php $__env->startSection('code', '500'); ?>
<?php $__env->startSection('tone', 'rose'); ?>
<?php $__env->startSection('badge', 'BOOKINGHAI ENGINEERING TELEMETRY'); ?>
<?php $__env->startSection('code_label', 'UNEXPECTED SERVER INTERRUPTION'); ?>
<?php $__env->startSection('title', 'Our Concierge Engine Hit a Temporary Snag'); ?>
<?php $__env->startSection('message', 'Your reservation ledger and payment records remain completely safe, but our server encountered an unexpected issue completing this request. Please retry in a moment or reach our 24×7 Kolkata desk.'); ?>

<?php $__env->startSection('actions'); ?>
    <button type="button" onclick="window.location.reload()" class="bh-btn-gold">
        <span>Retry Request Now</span>
        <span aria-hidden="true">&#8635;</span>
    </button>
    <a href="<?php echo e(url('/')); ?>" class="bh-btn-glass">
        <span>Return Home</span>
    </a>
    <a href="<?php echo e(url('/contact')); ?>" class="bh-btn-glass">
        <span>24×7 Desk Support</span>
    </a>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('errors.layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\abhi_workspace\hcn_new1\hcn\resources\views/errors/500.blade.php ENDPATH**/ ?>