

<?php $__env->startSection('code', '404'); ?>
<?php $__env->startSection('tone', 'amber'); ?>
<?php $__env->startSection('badge', 'BOOKINGHAI WAYFINDING DESK'); ?>
<?php $__env->startSection('code_label', 'UNMAPPED SUITE OR URL'); ?>
<?php $__env->startSection('title', 'This Kolkata Address Could Not Be Found'); ?>
<?php $__env->startSection('message', 'The room link, journal story, or page you followed may have moved or been updated. Explore our live Mukundapur, Salt Lake Sector V, and Ballygunge inventory below.'); ?>

<?php $__env->startSection('actions'); ?>
    <a href="<?php echo e(url('/properties')); ?>" class="bh-btn-gold">
        <span>Browse Kolkata Properties</span>
        <span aria-hidden="true">&rarr;</span>
    </a>
    <a href="<?php echo e(url('/')); ?>" class="bh-btn-glass">
        <span>BookingHai Home</span>
    </a>
    <button type="button" onclick="if(window.history.length > 1){ window.history.back(); } else { window.location.href='/'; }" class="bh-btn-glass">
        <span>&larr; Previous Page</span>
    </button>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('errors.layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\abhi_workspace\hcn_new1\hcn\resources\views/errors/404.blade.php ENDPATH**/ ?>