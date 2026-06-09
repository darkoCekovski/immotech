<?php $__env->startSection('title', __('app.dashboard')); ?>

<?php $__env->startSection('content'); ?>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">

        <div class="flex items-center justify-between mb-8">
            <div>
                <h1 class="text-2xl font-bold text-slate-900 dark:text-white"><?php echo e(__('app.dashboard')); ?></h1>
                <p class="text-slate-500 text-sm mt-1">Welcome back, <?php echo e(auth()->user()->name); ?>!</p>
            </div>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(auth()->user()->canManageListings()): ?>
                <a href="<?php echo e(route('properties.create')); ?>" class="btn-primary">
                    <i class="fa-solid fa-plus"></i> <?php echo e(__('app.new_listing')); ?>

                </a>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </div>

        
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = [
                ['fa-house',    'My Listings',      count($myProperties),                    'orange'],
                ['fa-envelope', 'Unread Messages',   $unreadInquiries,                        'blue'],
                ['fa-calendar', 'Upcoming Visits',   $upcomingVisits->count(),                'green'],
                ['fa-heart',    'Saved Properties',  auth()->user()->favorites()->count(),    'red'],
            ]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as [$icon, $label, $value, $color]): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="card p-4 text-center">
                    <div class="inline-flex items-center justify-center w-10 h-10 rounded-xl
                        bg-<?php echo e($color); ?>-100 dark:bg-<?php echo e($color); ?>-900/30 mb-2">
                        <i class="fa-solid <?php echo e($icon); ?> text-<?php echo e($color); ?>-500"></i>
                    </div>
                    <div class="text-2xl font-bold text-slate-900 dark:text-white"><?php echo e($value); ?></div>
                    <div class="text-xs text-slate-500 mt-0.5"><?php echo e($label); ?></div>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </div>

        <div class="grid lg:grid-cols-2 gap-6">

            
            <div class="card p-5">
                <div class="flex items-center justify-between mb-4">
                    <h2 class="font-bold text-slate-900 dark:text-white"><?php echo e(__('app.my_listings')); ?></h2>
                    <a href="<?php echo e(route('properties.my-listings')); ?>" class="text-sm text-orange-600 hover:underline">View all</a>
                </div>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $myProperties; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $property): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <div class="flex items-center gap-3 py-3 border-b border-slate-100 dark:border-slate-700 last:border-0">

                        
                        <a href="<?php echo e(route('properties.show', $property)); ?>"
                           class="w-14 h-14 rounded-xl overflow-hidden flex-shrink-0 block">
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!empty($property->main_image)): ?>
                                <img src="<?php echo e($property->main_image); ?>" alt="<?php echo e($property->title); ?>"
                                     class="w-full h-full object-cover"/>
                            <?php else: ?>
                                <div class="w-full h-full bg-slate-100 dark:bg-slate-800 flex items-center justify-center">
                                    <i class="fa-solid fa-house text-xl text-slate-300 dark:text-slate-600"></i>
                                </div>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </a>

                        <div class="flex-1 min-w-0">
                            <a href="<?php echo e(route('properties.show', $property)); ?>"
                               class="text-sm font-medium text-slate-900 dark:text-white hover:text-orange-600 dark:hover:text-orange-400 transition-colors truncate block">
                                <?php echo e($property->title); ?>

                            </a>
                            <div class="text-xs text-slate-500 mt-0.5">
                                <?php echo e($property->formatted_price); ?>

                                &nbsp;·&nbsp;
                                <span class="capitalize"><?php echo e($property->status); ?></span>
                            </div>
                        </div>

                        <a href="<?php echo e(route('properties.edit', $property)); ?>"
                           class="btn-ghost p-1.5 rounded-lg text-xs flex-shrink-0">
                            <i class="fa-solid fa-pencil text-slate-400 hover:text-orange-500"></i>
                        </a>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <div class="text-center py-6">
                        <i class="fa-solid fa-house text-3xl text-slate-200 dark:text-slate-700 mb-2 block"></i>
                        <p class="text-sm text-slate-500">No listings yet.</p>
                        <a href="<?php echo e(route('properties.create')); ?>" class="text-sm text-orange-600 hover:underline mt-1 inline-block">
                            Create one →
                        </a>
                    </div>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </div>

            
            <div class="card p-5">
                <div class="flex items-center justify-between mb-4">
                    <h2 class="font-bold text-slate-900 dark:text-white">Upcoming Visits</h2>
                    <a href="<?php echo e(route('visits.index')); ?>" class="text-sm text-orange-600 hover:underline">View all</a>
                </div>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $upcomingVisits; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $visit): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <div class="flex items-center gap-3 py-3 border-b border-slate-100 dark:border-slate-700 last:border-0">
                        <div class="w-10 h-10 rounded-xl bg-orange-100 dark:bg-orange-900/30 flex items-center justify-center flex-shrink-0">
                            <i class="fa-solid fa-calendar text-orange-500"></i>
                        </div>
                        <div class="flex-1 min-w-0">
                            <div class="text-sm font-medium text-slate-900 dark:text-white truncate">
                                <?php echo e($visit->property->title); ?>

                            </div>
                            <div class="text-xs text-slate-500">
                                <?php echo e($visit->scheduled_at->format('D, d M Y H:i')); ?>

                            </div>
                        </div>
                        <span class="badge <?php echo e($visit->status === 'confirmed' ? 'badge-sale' : 'badge-request'); ?> text-xs flex-shrink-0 capitalize">
                    <?php echo e($visit->status); ?>

                </span>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <div class="text-center py-6">
                        <i class="fa-solid fa-calendar text-3xl text-slate-200 dark:text-slate-700 mb-2 block"></i>
                        <p class="text-sm text-slate-500">No upcoming visits.</p>
                    </div>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </div>

            
            <div class="card p-5">
                <div class="flex items-center justify-between mb-4">
                    <h2 class="font-bold text-slate-900 dark:text-white">My Valuations</h2>
                    <a href="<?php echo e(route('valuations.index')); ?>" class="text-sm text-orange-600 hover:underline">View all</a>
                </div>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $myValuations; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $val): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <div class="flex items-center gap-3 py-3 border-b border-slate-100 dark:border-slate-700 last:border-0">
                        <div class="w-10 h-10 rounded-xl bg-blue-100 dark:bg-blue-900/30 flex items-center justify-center flex-shrink-0">
                            <i class="fa-solid fa-calculator text-blue-500"></i>
                        </div>
                        <div class="flex-1 min-w-0">
                            <div class="text-sm font-medium text-slate-900 dark:text-white truncate">
                                <?php echo e($val->property_address); ?>

                            </div>
                            <div class="text-xs text-slate-500">
                                <?php echo e($val->city); ?> &nbsp;·&nbsp; <span class="capitalize"><?php echo e($val->status); ?></span>
                            </div>
                        </div>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($val->status === 'completed'): ?>
                            <span class="badge badge-sale text-xs flex-shrink-0">Done</span>
                        <?php else: ?>
                            <span class="badge badge-request text-xs flex-shrink-0 capitalize"><?php echo e($val->status); ?></span>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <div class="text-center py-6">
                        <i class="fa-solid fa-calculator text-3xl text-slate-200 dark:text-slate-700 mb-2 block"></i>
                        <p class="text-sm text-slate-500">No valuations yet.</p>
                        <a href="<?php echo e(route('valuations.create')); ?>" class="text-sm text-orange-600 hover:underline mt-1 inline-block">
                            Request one →
                        </a>
                    </div>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </div>

            
            <div class="card p-5">
                <div class="flex items-center justify-between mb-4">
                    <h2 class="font-bold text-slate-900 dark:text-white"><?php echo e(__('app.favorites')); ?></h2>
                    <a href="<?php echo e(route('favorites')); ?>" class="text-sm text-orange-600 hover:underline">View all</a>
                </div>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $savedProperties; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $property): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <div class="flex items-center gap-3 py-3 border-b border-slate-100 dark:border-slate-700 last:border-0">

                        
                        <a href="<?php echo e(route('properties.show', $property)); ?>"
                           class="w-14 h-10 rounded-lg overflow-hidden flex-shrink-0 block">
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!empty($property->main_image)): ?>
                                <img src="<?php echo e($property->main_image); ?>" alt="<?php echo e($property->title); ?>"
                                     class="w-full h-full object-cover"/>
                            <?php else: ?>
                                <div class="w-full h-full bg-slate-100 dark:bg-slate-800 flex items-center justify-center">
                                    <i class="fa-solid fa-house text-base text-slate-300 dark:text-slate-600"></i>
                                </div>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </a>

                        <div class="flex-1 min-w-0">
                            <a href="<?php echo e(route('properties.show', $property)); ?>"
                               class="text-sm font-medium text-slate-900 dark:text-white hover:text-orange-600 dark:hover:text-orange-400 transition-colors truncate block">
                                <?php echo e($property->title); ?>

                            </a>
                            <div class="text-xs font-semibold text-orange-600 mt-0.5">
                                <?php echo e($property->formatted_price); ?>

                            </div>
                        </div>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <div class="text-center py-6">
                        <i class="fa-regular fa-heart text-3xl text-slate-200 dark:text-slate-700 mb-2 block"></i>
                        <p class="text-sm text-slate-500">No saved properties.</p>
                        <a href="<?php echo e(route('properties.index')); ?>" class="text-sm text-orange-600 hover:underline mt-1 inline-block">
                            Browse properties →
                        </a>
                    </div>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </div>

        </div>
    </div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\MyProjects\immotech-final\resources\views/dashboard/index.blade.php ENDPATH**/ ?>