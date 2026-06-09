<?php $__env->startSection('title', __('app.new_listing')); ?>

<?php $__env->startSection('content'); ?>
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8">

        <div class="flex items-center gap-4 mb-8">
            <a href="<?php echo e(route('properties.my-listings')); ?>" class="btn-ghost p-2 rounded-xl">
                <i class="fa-solid fa-arrow-left"></i>
            </a>
            <h1 class="text-2xl font-bold text-slate-900 dark:text-white"><?php echo e(__('app.new_listing')); ?></h1>
        </div>

        <div class="card p-6 sm:p-8">
            <?php echo $__env->make('properties._form', [
                'action'   => route('properties.store'),
                'method'   => 'POST',
                'property' => null,
            ], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
        </div>
    </div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\MyProjects\immotech-final\resources\views/properties/create.blade.php ENDPATH**/ ?>