<?php $__env->startSection('title', __('app.favorites')); ?>

<?php $__env->startSection('content'); ?>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">

        <div class="flex items-center justify-between mb-8">
            <h1 class="text-2xl font-bold text-slate-900 dark:text-white">
                <i class="fa-solid fa-heart text-red-500 mr-2"></i><?php echo e(__('app.favorites')); ?>

            </h1>
            <span class="text-sm text-slate-500"><?php echo e($properties->total()); ?> saved</span>
        </div>

        <ul class="space-y-4">
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $properties; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $property): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <li id="fav-card-<?php echo e($property->id); ?>">
                    <div class="card flex gap-0 overflow-hidden group hover:border-orange-200 dark:hover:border-orange-900 transition-all">

                        
                        <a href="<?php echo e(route('properties.show', $property)); ?>"
                           class="w-48 sm:w-56 lg:w-72 flex-shrink-0 relative block overflow-hidden">
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!empty($property->main_image)): ?>
                                <img src="<?php echo e($property->main_image); ?>" alt="<?php echo e($property->title); ?>"
                                     class="w-full h-full object-cover transition-transform duration-300 group-hover:scale-105" loading="lazy"/>
                            <?php else: ?>
                                <div class="w-full h-full min-h-[150px] bg-slate-100 dark:bg-slate-800 flex flex-col items-center justify-center gap-2">
                                    <i class="fa-solid fa-house text-4xl text-slate-300 dark:text-slate-600"></i>
                                    <span class="text-xs text-slate-400 dark:text-slate-500">No photo</span>
                                </div>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            <?php
                                $badgeClass = match($property->listing_type) { 'sale' => 'badge-sale', 'rental' => 'badge-rent', default => 'badge-request' };
                                $badgeLabel = match($property->listing_type) { 'sale' => __('app.for_sale'), 'rental' => __('app.for_rent'), default => __('app.purchase_requests') };
                            ?>
                            <span class="badge <?php echo e($badgeClass); ?> absolute top-2 left-2 shadow-sm"><?php echo e($badgeLabel); ?></span>
                        </a>

                        
                        <div class="flex-1 p-4 sm:p-5 flex flex-col justify-between min-w-0">
                            <div>
                                <div class="text-xs text-slate-500 dark:text-slate-400 flex items-center gap-1 mb-1">
                                    <i class="fa-solid fa-location-dot text-orange-400"></i>
                                    <?php echo e($property->city); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($property->zip_code): ?>, <?php echo e($property->zip_code); ?><?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                </div>
                                <a href="<?php echo e(route('properties.show', $property)); ?>"
                                   class="font-semibold text-slate-900 dark:text-white hover:text-orange-600 dark:hover:text-orange-400 transition-colors block truncate text-base">
                                    <?php echo e($property->title); ?>

                                </a>
                                <div class="flex flex-wrap gap-3 mt-2 text-xs text-slate-500 dark:text-slate-400">
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($property->bedrooms > 0): ?>
                                        <span class="flex items-center gap-1"><i class="fa-solid fa-bed text-slate-400"></i> <?php echo e($property->bedrooms); ?> bed</span>
                                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($property->bathrooms > 0): ?>
                                        <span class="flex items-center gap-1"><i class="fa-solid fa-shower text-slate-400"></i> <?php echo e($property->bathrooms); ?> bath</span>
                                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($property->surface_area): ?>
                                        <span class="flex items-center gap-1"><i class="fa-solid fa-expand text-slate-400"></i> <?php echo e(number_format($property->surface_area)); ?> m²</span>
                                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($property->floor_number !== null): ?>
                                        <span class="flex items-center gap-1"><i class="fa-solid fa-layer-group text-slate-400"></i> Floor <?php echo e($property->floor_number); ?></span>
                                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                </div>
                            </div>

                            <div class="flex items-center justify-between mt-4 pt-3 border-t border-slate-100 dark:border-slate-700">
                                <div>
                                    <div class="text-xl font-bold text-orange-600">
                                        <?php echo e($property->formatted_price); ?>

                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($property->is_rental): ?>
                                            <span class="text-sm font-normal text-slate-500"><?php echo e(__('app.per_month')); ?></span>
                                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                    </div>
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($property->price_negotiable): ?>
                                        <div class="text-xs text-green-600 font-medium"><?php echo e(__('app.negotiable')); ?></div>
                                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                </div>
                                <button
                                        type="button"
                                        data-url="<?php echo e(route('properties.favorite', $property->id)); ?>"
                                        data-card-id="<?php echo e($property->id); ?>"
                                        onclick="removeFav(this)"
                                        class="flex items-center gap-2 px-4 py-2 rounded-lg border border-red-200 dark:border-red-800 text-red-500 hover:bg-red-50 dark:hover:bg-red-900/20 text-sm font-medium transition-colors">
                                    <i class="fa-solid fa-heart-crack"></i>
                                    <span class="hidden sm:inline">Remove</span>
                                </button>
                            </div>
                        </div>

                    </div>
                </li>

            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <li class="text-center py-20">
                    <i class="fa-regular fa-heart text-7xl text-slate-200 dark:text-slate-700 mb-5 block"></i>
                    <h3 class="text-xl font-semibold text-slate-600 dark:text-slate-400 mb-2">No saved properties yet</h3>
                    <p class="text-slate-500 mb-6">Click the heart icon on any property to save it here.</p>
                    <a href="<?php echo e(route('properties.index')); ?>" class="btn-primary">
                        <i class="fa-solid fa-magnifying-glass"></i> Browse Properties
                    </a>
                </li>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </ul>

        <div class="mt-8">
            <?php echo e($properties->withQueryString()->links()); ?>

        </div>
    </div>

    <script>
        async function removeFav(btn) {
            const url    = btn.dataset.url;
            const cardId = btn.dataset.cardId;
            const csrf   = document.querySelector('meta[name="csrf-token"]').content;

            btn.disabled = true;
            btn.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i>';

            try {
                const resp = await fetch(url, {
                    method: 'POST',
                    headers: { 'X-CSRF-TOKEN': csrf, 'Accept': 'application/json', 'Content-Type': 'application/json' },
                });
                if (!resp.ok) throw new Error();
                const data = await resp.json();
                if (!data.favorited) {
                    const card = document.getElementById('fav-card-' + cardId);
                    card.style.transition = 'opacity 0.3s, transform 0.3s';
                    card.style.opacity = '0';
                    card.style.transform = 'translateX(20px)';
                    setTimeout(() => {
                        card.remove();
                        if (!document.querySelector('[id^="fav-card-"]')) window.location.reload();
                    }, 300);
                }
            } catch {
                btn.disabled = false;
                btn.innerHTML = '<i class="fa-solid fa-heart-crack"></i><span class="hidden sm:inline ml-2">Remove</span>';
            }
        }
    </script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\MyProjects\immotech-final\resources\views/properties/favorites.blade.php ENDPATH**/ ?>