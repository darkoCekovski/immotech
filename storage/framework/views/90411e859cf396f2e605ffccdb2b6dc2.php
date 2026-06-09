<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames((['property', 'layout' => 'grid']));

foreach ($attributes->all() as $__key => $__value) {
    if (in_array($__key, $__propNames)) {
        $$__key = $$__key ?? $__value;
    } else {
        $__newAttributes[$__key] = $__value;
    }
}

$attributes = new \Illuminate\View\ComponentAttributeBag($__newAttributes);

unset($__propNames);
unset($__newAttributes);

foreach (array_filter((['property', 'layout' => 'grid']), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars); ?>

<?php
    $badgeClass = match($property->listing_type) { 'sale' => 'badge-sale', 'rental' => 'badge-rent', default => 'badge-request' };
    $badgeLabel = match($property->listing_type) { 'sale' => __('app.for_sale'), 'rental' => __('app.for_rent'), default => __('app.purchase_requests') };
    $hasImage = !empty($property->main_image);
?>

<?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($layout === 'list'): ?>
    <a href="<?php echo e(route('properties.show', $property)); ?>"
       class="card flex gap-0 overflow-hidden group hover:border-orange-200 dark:hover:border-orange-900 transition-all">
        <div class="w-44 sm:w-52 lg:w-60 h-36 flex-shrink-0 relative overflow-hidden">
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($hasImage): ?>
                <img src="<?php echo e($property->main_image); ?>" alt="<?php echo e($property->title); ?>"
                     class="w-full h-full object-cover transition-transform duration-300 group-hover:scale-105"
                     loading="lazy"/>
            <?php else: ?>
                <div class="w-full h-full bg-slate-100 dark:bg-slate-800 flex flex-col items-center justify-center gap-1.5">
                    <i class="fa-solid fa-house text-3xl text-slate-300 dark:text-slate-600"></i>
                    <span class="text-xs text-slate-400">No photo</span>
                </div>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            <span class="badge <?php echo e($badgeClass); ?> absolute top-2 left-2 shadow-sm text-[10px]"><?php echo e($badgeLabel); ?></span>
        </div>
        <div class="flex-1 p-4 flex flex-col justify-between min-w-0">
            <div>
                <div class="text-xs text-slate-500 dark:text-slate-400 mb-1">
                    <?php echo e($property->city); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($property->zip_code): ?>
                        , <?php echo e($property->zip_code); ?>

                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </div>
                <h3 class="font-semibold text-slate-900 dark:text-white group-hover:text-orange-600 dark:group-hover:text-orange-400 transition-colors truncate text-sm sm:text-base">
                    <?php echo e($property->title); ?>

                </h3>
            </div>
            <div class="mt-3">
                <div class="text-xl font-bold text-orange-600">
                    <?php echo e($property->formatted_price); ?>

                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($property->is_rental): ?>
                        <span class="text-sm font-normal text-slate-500"><?php echo e(__('app.per_month')); ?></span>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </div>
                <div class="flex flex-wrap gap-3 mt-1.5 text-xs text-slate-500 dark:text-slate-400">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($property->bedrooms > 0): ?>
                        <span class="flex items-center gap-1"><i class="fa-solid fa-bed text-slate-400"></i> <?php echo e($property->bedrooms); ?></span>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($property->bathrooms > 0): ?>
                        <span class="flex items-center gap-1"><i class="fa-solid fa-shower text-slate-400"></i> <?php echo e($property->bathrooms); ?></span>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($property->surface_area): ?>
                        <span class="flex items-center gap-1"><i class="fa-solid fa-expand text-slate-400"></i> <?php echo e(number_format($property->surface_area)); ?> m²</span>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </div>
            </div>
        </div>
    </a>

<?php else: ?>
    <div class="card overflow-hidden group flex flex-col hover:border-orange-200 dark:hover:border-orange-900 transition-all">

        
        <div class="relative h-52 overflow-hidden flex-shrink-0">
            <a href="<?php echo e(route('properties.show', $property)); ?>" class="absolute inset-0 z-0 block">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($hasImage): ?>
                    <img src="<?php echo e($property->main_image); ?>" alt="<?php echo e($property->title); ?>"
                         class="w-full h-full object-cover transition-transform duration-300 group-hover:scale-105"
                         loading="lazy"/>
                <?php else: ?>
                    <div class="w-full h-full bg-slate-100 dark:bg-slate-800 flex flex-col items-center justify-center gap-2">
                        <i class="fa-solid fa-house text-4xl text-slate-300 dark:text-slate-600"></i>
                        <span class="text-xs text-slate-400 dark:text-slate-500">No photo</span>
                    </div>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </a>

            <span class="badge <?php echo e($badgeClass); ?> absolute top-3 left-3 shadow-sm z-10 pointer-events-none text-[10px]"><?php echo e($badgeLabel); ?></span>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($property->is_featured): ?>
                <span class="badge badge-new absolute top-3 right-12 shadow-sm z-10 pointer-events-none text-[10px]">⭐</span>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(auth()->guard()->check()): ?>
                <button type="button"
                        data-url="<?php echo e(route('properties.favorite', $property->id)); ?>"
                        data-favorited="<?php echo e(auth()->user()->hasFavorited($property) ? 'true' : 'false'); ?>"
                        onclick="event.stopPropagation(); toggleFav(this)"
                        class="fav-btn absolute top-3 right-3 z-20 w-8 h-8 rounded-full bg-white/90 dark:bg-slate-800/90 backdrop-blur-sm flex items-center justify-center shadow-md hover:scale-110 transition-transform">
                    <i class="<?php echo e(auth()->user()->hasFavorited($property) ? 'fa-solid text-red-500' : 'fa-regular text-slate-400'); ?> fa-heart text-sm"></i>
                </button>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($property->views_count > 100): ?>
                <div class="absolute bottom-2 right-2 z-10 bg-black/60 text-white text-xs px-2 py-0.5 rounded-full pointer-events-none">
                    <i class="fa-solid fa-eye mr-1"></i><?php echo e(number_format($property->views_count)); ?>

                </div>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </div>

        <a href="<?php echo e(route('properties.show', $property)); ?>" class="p-4 flex flex-col flex-1">
            <div class="text-xs text-slate-500 dark:text-slate-400 flex items-center gap-1 mb-1">
                <i class="fa-solid fa-location-dot text-orange-400 text-[10px]"></i>
                <?php echo e($property->city); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($property->zip_code): ?>
                    , <?php echo e($property->zip_code); ?>

                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </div>
            <h3 class="font-semibold text-slate-900 dark:text-white group-hover:text-orange-600 dark:group-hover:text-orange-400 transition-colors text-sm leading-snug line-clamp-2 flex-1">
                <?php echo e($property->title); ?>

            </h3>
            <div class="mt-3 pt-3 border-t border-slate-100 dark:border-slate-700">
                <div class="text-lg font-bold text-orange-600">
                    <?php echo e($property->formatted_price); ?>

                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($property->is_rental): ?>
                        <span class="text-xs font-normal text-slate-500"><?php echo e(__('app.per_month')); ?></span>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </div>
                <div class="flex flex-wrap gap-2 mt-1.5 text-xs text-slate-500 dark:text-slate-400">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($property->bedrooms > 0): ?>
                        <span class="flex items-center gap-1"><i class="fa-solid fa-bed"></i> <?php echo e($property->bedrooms); ?></span>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($property->surface_area): ?>
                        <span class="flex items-center gap-1"><i class="fa-solid fa-expand"></i> <?php echo e(number_format($property->surface_area)); ?>m²</span>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($property->floor_number !== null): ?>
                        <span class="flex items-center gap-1"><i class="fa-solid fa-layer-group"></i> Fl.<?php echo e($property->floor_number); ?></span>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </div>
            </div>
        </a>
    </div>
<?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?><?php /**PATH C:\MyProjects\immotech-final\resources\views/components/property-card.blade.php ENDPATH**/ ?>