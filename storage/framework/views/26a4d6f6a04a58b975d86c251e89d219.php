<?php $__env->startSection('title', __('app.my_listings')); ?>

<?php $__env->startSection('content'); ?>
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-8">

        <div class="flex items-center justify-between mb-8">
            <h1 class="text-2xl font-bold text-slate-900 dark:text-white"><?php echo e(__('app.my_listings')); ?></h1>
            <a href="<?php echo e(route('properties.create')); ?>" class="btn-primary">
                <i class="fa-solid fa-plus"></i> <?php echo e(__('app.new_listing')); ?>

            </a>
        </div>

        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $properties; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $property): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <div class="card flex flex-col sm:flex-row gap-0 overflow-hidden mb-4 group hover:border-orange-200 dark:hover:border-orange-900 transition-all">

                
                <a href="<?php echo e(route('properties.show', $property)); ?>"
                   class="w-full sm:w-40 h-36 sm:h-auto flex-shrink-0 block relative overflow-hidden">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!empty($property->main_image)): ?>
                        <img src="<?php echo e($property->main_image); ?>" alt="<?php echo e($property->title); ?>"
                             class="w-full h-full object-cover transition-transform duration-300 group-hover:scale-105"/>
                    <?php else: ?>
                        <div class="w-full h-full bg-slate-100 dark:bg-slate-800 flex flex-col items-center justify-center gap-2 min-h-[140px]">
                            <i class="fa-solid fa-house text-3xl text-slate-300 dark:text-slate-600"></i>
                            <span class="text-xs text-slate-400 dark:text-slate-500">No photo</span>
                        </div>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </a>

                
                <div class="flex-1 p-4 flex flex-col sm:flex-row sm:items-center gap-3 min-w-0">
                    <div class="flex-1 min-w-0">
                        <div class="flex flex-wrap items-center gap-2 mb-1">
                    <span class="badge <?php echo e($property->status === 'active' ? 'badge-sale' : 'badge-request'); ?> text-xs capitalize">
                        <?php echo e($property->status); ?>

                    </span>
                            <span class="badge badge-rent text-xs"><?php echo e(__("app.{$property->listing_type}")); ?></span>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($property->is_featured): ?>
                                <span class="badge badge-new text-xs">⭐ Featured</span>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </div>
                        <a href="<?php echo e(route('properties.show', $property)); ?>"
                           class="font-semibold text-slate-900 dark:text-white hover:text-orange-600 dark:hover:text-orange-400 transition-colors block truncate">
                            <?php echo e($property->title); ?>

                        </a>
                        <div class="text-sm text-slate-500 dark:text-slate-400 mt-0.5 flex flex-wrap items-center gap-x-2 gap-y-0.5">
                            <span><?php echo e($property->city); ?></span>
                            <span class="text-slate-300 dark:text-slate-600">·</span>
                            <span class="font-medium text-orange-600"><?php echo e($property->formatted_price); ?></span>
                            <span class="text-slate-300 dark:text-slate-600">·</span>
                            <span><?php echo e($property->inquiries_count ?? 0); ?> inquiries</span>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($property->views_count > 0): ?>
                                <span class="text-slate-300 dark:text-slate-600">·</span>
                                <span><?php echo e(number_format($property->views_count)); ?> views</span>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </div>
                    </div>

                    
                    <div class="flex items-center gap-2 shrink-0">
                        <a href="<?php echo e(route('properties.show', $property)); ?>"
                           class="btn-ghost text-xs p-2 rounded-lg" title="View">
                            <i class="fa-solid fa-eye"></i>
                        </a>
                        <a href="<?php echo e(route('properties.edit', $property)); ?>"
                           class="btn-secondary text-xs px-3 py-1.5">
                            <i class="fa-solid fa-pencil"></i> <?php echo e(__('app.edit')); ?>

                        </a>
                        <form method="POST" action="<?php echo e(route('properties.destroy', $property)); ?>"
                              onsubmit="return confirm('Delete this listing?')">
                            <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                            <button type="submit"
                                    class="btn-ghost text-red-500 hover:bg-red-50 dark:hover:bg-red-900/20 text-xs p-2 rounded-lg"
                                    title="Delete">
                                <i class="fa-solid fa-trash"></i>
                            </button>
                        </form>
                    </div>
                </div>
            </div>

        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <div class="text-center py-16">
                <i class="fa-solid fa-house text-6xl text-slate-200 dark:text-slate-700 mb-4 block"></i>
                <h3 class="text-lg font-semibold text-slate-600 dark:text-slate-400 mb-2">No listings yet</h3>
                <p class="text-slate-500 mb-6">Create your first property listing to get started.</p>
                <a href="<?php echo e(route('properties.create')); ?>" class="btn-primary">
                    <i class="fa-solid fa-plus"></i> <?php echo e(__('app.new_listing')); ?>

                </a>
            </div>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

        <div class="mt-6"><?php echo e($properties->links()); ?></div>
    </div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\MyProjects\immotech-final\resources\views/properties/my-listings.blade.php ENDPATH**/ ?>