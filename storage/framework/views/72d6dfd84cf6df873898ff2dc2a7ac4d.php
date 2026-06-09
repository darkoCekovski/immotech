<?php $__env->startSection('title','My Visits'); ?>
<?php $__env->startSection('content'); ?>
<div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <h1 class="text-2xl font-bold text-slate-900 dark:text-white mb-8">My Visits</h1>
    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $visits; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $visit): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
    <div class="card p-4 mb-3 flex flex-col sm:flex-row sm:items-center gap-4">
        <div class="w-14 h-14 rounded-xl overflow-hidden flex-shrink-0 bg-slate-200">
            <img src="<?php echo e($visit->property->main_image); ?>" alt="" class="w-full h-full object-cover"/>
        </div>
        <div class="flex-1 min-w-0">
            <a href="<?php echo e(route('properties.show',$visit->property)); ?>" class="font-semibold text-slate-900 dark:text-white hover:text-orange-600 truncate block"><?php echo e($visit->property->title); ?></a>
            <div class="text-sm text-slate-500"><?php echo e($visit->scheduled_at->format('D, d M Y H:i')); ?></div>
        </div>
        <span class="badge <?php echo e($visit->status==='confirmed'?'badge-sale':($visit->status==='done'?'badge-rent':'badge-request')); ?>"><?php echo e(ucfirst($visit->status)); ?></span>
    </div>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
    <div class="text-center py-16"><i class="fa-solid fa-calendar text-6xl text-slate-200 mb-4"></i><p class="text-slate-500">No visits scheduled</p></div>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
    <div class="mt-6"><?php echo e($visits->links()); ?></div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\MyProjects\immotech-final\resources\views/visits/index.blade.php ENDPATH**/ ?>