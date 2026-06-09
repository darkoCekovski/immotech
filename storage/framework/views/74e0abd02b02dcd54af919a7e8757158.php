<?php $__env->startSection('title', __('app.tagline')); ?>

<?php $__env->startSection('content'); ?>

    
    <section class="relative bg-slate-900 text-white overflow-hidden" style="height: 100vh; min-height: 500px; max-height: 900px;">

        <div class="swiper hero-swiper absolute inset-0 h-full">
            <div class="swiper-wrapper">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $heroProperties; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $property): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <div class="swiper-slide relative h-full">
                        
                        <a href="<?php echo e(route('properties.show', $property)); ?>" class="absolute inset-0 z-0 block">
                            <img src="<?php echo e($property->main_image); ?>"
                                 alt="<?php echo e($property->title); ?>"
                                 class="w-full h-full object-cover"/>
                        </a>

                        
                        <div class="absolute inset-0 z-10 pointer-events-none"
                             style="background: linear-gradient(to top, rgba(0,0,0,0.75) 0%, rgba(0,0,0,0.25) 50%, rgba(0,0,0,0.35) 100%);"></div>

                        
                        <a href="<?php echo e(route('properties.show', $property)); ?>"
                           class="absolute bottom-20 right-4 sm:bottom-24 sm:right-8 z-20
                          max-w-[240px] sm:max-w-xs
                          bg-black/50 backdrop-blur-md border border-white/20
                          rounded-2xl p-3 sm:p-4
                          hover:bg-black/70 transition-colors group/chip">
                            <div class="flex items-center gap-2 mb-1.5 flex-wrap">
                                <?php
                                    $bc = match($property->listing_type) { 'sale' => 'badge-sale', 'rental' => 'badge-rent', default => 'badge-request' };
                                    $bl = match($property->listing_type) { 'sale' => __('app.for_sale'), 'rental' => __('app.for_rent'), default => __('app.purchase_requests') };
                                ?>
                                <span class="badge <?php echo e($bc); ?> text-[10px]"><?php echo e($bl); ?></span>
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($property->is_featured): ?>
                                    <span class="badge badge-new text-[10px]">⭐ Featured</span>
                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            </div>
                            <h3 class="text-white font-semibold text-sm sm:text-base leading-tight line-clamp-2 group-hover/chip:text-orange-300 transition-colors">
                                <?php echo e($property->title); ?>

                            </h3>
                            <div class="flex items-center gap-1.5 mt-1.5 text-white/70 text-xs">
                                <i class="fa-solid fa-location-dot text-orange-400 text-[10px]"></i>
                                <?php echo e($property->city); ?>, <?php echo e($property->country); ?>

                            </div>
                            <div class="text-orange-400 font-bold text-base sm:text-lg mt-1 leading-none">
                                <?php echo e($property->formatted_price); ?>

                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($property->is_rental): ?>
                                    <span class="text-xs font-normal text-white/60"><?php echo e(__('app.per_month')); ?></span>
                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            </div>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($property->surface_area || $property->bedrooms > 0): ?>
                                <div class="flex gap-3 mt-1.5 text-white/60 text-xs">
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($property->bedrooms > 0): ?>
                                        <span><i class="fa-solid fa-bed mr-1"></i><?php echo e($property->bedrooms); ?></span>
                                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($property->surface_area): ?>
                                        <span><i class="fa-solid fa-expand mr-1"></i><?php echo e(number_format($property->surface_area)); ?>m²</span>
                                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                </div>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </a>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = [
                        'https://images.unsplash.com/photo-1600596542815-ffad4c1539a9?w=1600',
                        'https://images.unsplash.com/photo-1580587771525-78b9dba3b914?w=1600',
                        'https://images.unsplash.com/photo-1512917774080-9991f1c4c750?w=1600',
                    ]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $img): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <div class="swiper-slide relative h-full">
                            <img src="<?php echo e($img); ?>" alt="ImmoTech" class="w-full h-full object-cover"/>
                            <div class="absolute inset-0 bg-black/40 z-10 pointer-events-none"></div>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </div>

            
            <div class="swiper-pagination z-30"></div>

            
            <div class="swiper-button-prev z-30
                    !w-11 !h-11 !rounded-full
                    !bg-black/30 hover:!bg-black/60
                    backdrop-blur-sm !text-white
                    !left-4 sm:!left-6
                    transition-colors
                    after:!text-sm after:!font-bold"></div>
            <div class="swiper-button-next z-30
                    !w-11 !h-11 !rounded-full
                    !bg-black/30 hover:!bg-black/60
                    backdrop-blur-sm !text-white
                    !right-4 sm:!right-6
                    transition-colors
                    after:!text-sm after:!font-bold"></div>
        </div>

        
        <div class="relative z-20 h-full flex flex-col items-center justify-center px-4 pointer-events-none pb-16">
            <h1 class="text-4xl sm:text-5xl md:text-6xl lg:text-7xl font-bold text-center leading-tight drop-shadow-2xl max-w-4xl">
                <?php echo e(__('app.tagline')); ?>

            </h1>
            <p class="text-white/80 text-base sm:text-xl mt-4 text-center drop-shadow max-w-xl">
                Explore thousands of properties across the Balkans
            </p>
            
            <div class="absolute bottom-8 left-1/2 -translate-x-1/2 flex flex-col items-center gap-1 animate-bounce pointer-events-none">
                <span class="text-white/50 text-xs uppercase tracking-widest">Search below</span>
                <i class="fa-solid fa-chevron-down text-white/50"></i>
            </div>
        </div>
    </section>

    
    <section class="bg-white dark:bg-slate-900 py-10 sm:py-14 border-b border-slate-200 dark:border-slate-800 shadow-sm">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">

            
            <div class="text-center mb-8">
                <div class="inline-flex items-center gap-2 px-4 py-1.5 bg-orange-100 dark:bg-orange-900/30 text-orange-600 dark:text-orange-400 rounded-full text-xs font-bold uppercase tracking-wider mb-4">
                    <i class="fa-solid fa-magnifying-glass"></i> Property Search
                </div>
                <h2 class="text-3xl sm:text-4xl font-bold text-slate-900 dark:text-white">
                    Find your <span class="text-orange-500">perfect home</span>
                </h2>
                <p class="text-slate-500 dark:text-slate-400 mt-2 text-base">
                    Search across Macedonia, Greece, Serbia, Croatia, Bulgaria and more
                </p>
            </div>

            
            <div class="card p-0 overflow-hidden shadow-xl"
                 x-data="{ tab: '<?php echo e(request('tab', 'sale')); ?>' }">

                
                <div class="flex border-b border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-800/50">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = [
                        'sale'             => ['icon' => 'fa-house',          'label' => __('app.buy')],
                        'rental'           => ['icon' => 'fa-key',             'label' => __('app.rent')],
                        'purchase_request' => ['icon' => 'fa-magnifying-glass','label' => __('app.purchase_requests')],
                    ]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $val => $tab): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <button @click="tab='<?php echo e($val); ?>'"
                                :class="tab==='<?php echo e($val); ?>'
                        ? 'border-b-2 border-orange-500 text-orange-600 dark:text-orange-400 bg-white dark:bg-slate-900'
                        : 'text-slate-500 dark:text-slate-400 hover:text-slate-700 dark:hover:text-slate-200 hover:bg-slate-100 dark:hover:bg-slate-700/50'"
                                class="flex-1 flex items-center justify-center gap-2 py-3.5 px-3 text-sm font-semibold transition-all whitespace-nowrap">
                            <i class="fa-solid <?php echo e($tab['icon']); ?> text-sm"></i>
                            <span class="hidden sm:inline"><?php echo e($tab['label']); ?></span>
                            <span class="sm:hidden text-xs"><?php echo e($tab['label']); ?></span>
                        </button>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </div>

                
                <form action="<?php echo e(route('properties.index')); ?>" method="GET" class="p-5 sm:p-7">
                    <input type="hidden" name="listing_type" :value="tab"/>

                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-4">

                        
                        <div class="lg:col-span-2">
                            <label class="block text-xs font-semibold text-slate-500 dark:text-slate-400 mb-1.5 uppercase tracking-wide">
                                <?php echo e(__('app.city')); ?> or Keyword
                            </label>
                            <div class="relative">
                                <i class="fa-solid fa-location-dot absolute left-3.5 top-1/2 -translate-y-1/2 text-orange-400 text-sm pointer-events-none"></i>
                                <input type="text"
                                       name="city"
                                       value="<?php echo e(request('city')); ?>"
                                       placeholder="<?php echo e(__('app.search_placeholder')); ?>"
                                       class="input-field pl-10 py-3 text-sm"/>
                            </div>
                        </div>

                        
                        <div>
                            <label class="block text-xs font-semibold text-slate-500 dark:text-slate-400 mb-1.5 uppercase tracking-wide">
                                <?php echo e(__('app.property_type')); ?>

                            </label>
                            <div class="relative">
                                <select name="property_type" class="select-field py-3 pr-9 text-sm">
                                    <option value=""><?php echo e(__('app.all_types')); ?></option>
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = config('immo.property_types'); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $t): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <option value="<?php echo e($t); ?>" <?php echo e(request('property_type')===$t ? 'selected' : ''); ?>>
                                            <?php echo e(__("app.$t")); ?>

                                        </option>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                </select>
                                <i class="fa-solid fa-chevron-down absolute right-3 top-1/2 -translate-y-1/2 text-slate-400 text-xs pointer-events-none"></i>
                            </div>
                        </div>

                        
                        <div>
                            <label class="block text-xs font-semibold text-slate-500 dark:text-slate-400 mb-1.5 uppercase tracking-wide">
                                Max <?php echo e(__('app.price')); ?>

                            </label>
                            <div class="relative">
                                <select name="max_price" class="select-field py-3 pr-9 text-sm">
                                    <option value=""><?php echo e(__('app.any')); ?></option>
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = [50000,100000,200000,350000,500000,750000,1000000,2000000]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <option value="<?php echo e($p); ?>" <?php echo e(request('max_price')==$p ? 'selected' : ''); ?>>
                                            <?php echo e(number_format($p, 0, ',', ' ')); ?> €
                                        </option>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                </select>
                                <i class="fa-solid fa-chevron-down absolute right-3 top-1/2 -translate-y-1/2 text-slate-400 text-xs pointer-events-none"></i>
                            </div>
                        </div>
                    </div>

                    
                    <div class="flex flex-wrap gap-2 mt-4">
                        <span class="text-xs text-slate-400 dark:text-slate-500 self-center font-medium">Quick:</span>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = [
                            ['Apartments', ['property_type' => 'apartment']],
                            ['Houses',     ['property_type' => 'house']],
                            ['Villas',     ['property_type' => 'villa']],
                            ['Skopje',     ['city' => 'Skopje']],
                            ['Athens',     ['city' => 'Athens']],
                            ['Belgrade',   ['city' => 'Belgrade']],
                            ['Dubrovnik',  ['city' => 'Dubrovnik']],
                        ]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as [$qlabel, $qparams]): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <a href="<?php echo e(route('properties.index', $qparams)); ?>"
                               class="px-3 py-1 rounded-full bg-slate-100 dark:bg-slate-800 hover:bg-orange-100 dark:hover:bg-orange-900/30 hover:text-orange-600 dark:hover:text-orange-400 text-slate-600 dark:text-slate-300 text-xs font-medium transition-colors border border-slate-200 dark:border-slate-700 hover:border-orange-300">
                                <?php echo e($qlabel); ?>

                            </a>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </div>

                    
                    <div class="flex gap-3 mt-5">
                        <button type="submit"
                                class="btn-primary flex-1 sm:flex-none sm:px-10 py-3 text-base font-semibold">
                            <i class="fa-solid fa-magnifying-glass mr-2"></i><?php echo e(__('app.search')); ?>

                        </button>
                        <a href="<?php echo e(route('properties.index')); ?>"
                           class="btn-secondary py-3 px-5 text-sm">
                            <?php echo e(__('app.view_all')); ?> <i class="fa-solid fa-arrow-right ml-1 text-xs"></i>
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </section>

    
    <section class="bg-orange-600 text-white py-5">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4 text-center">
                <div>
                    <div class="text-2xl sm:text-3xl font-bold"><?php echo e(number_format($stats['listings'])); ?>+</div>
                    <div class="text-orange-100 text-xs mt-0.5"><?php echo e(__('app.stats_listings')); ?></div>
                </div>
                <div>
                    <div class="text-2xl sm:text-3xl font-bold"><?php echo e($stats['agents']); ?>+</div>
                    <div class="text-orange-100 text-xs mt-0.5"><?php echo e(__('app.stats_agents')); ?></div>
                </div>
                <div>
                    <div class="text-2xl sm:text-3xl font-bold"><?php echo e(number_format($stats['sold'])); ?>+</div>
                    <div class="text-orange-100 text-xs mt-0.5"><?php echo e(__('app.stats_sold')); ?></div>
                </div>
                <div>
                    <div class="text-2xl sm:text-3xl font-bold">9</div>
                    <div class="text-orange-100 text-xs mt-0.5">Countries</div>
                </div>
            </div>
        </div>
    </section>

    
    <section class="py-12 lg:py-16 bg-slate-50 dark:bg-slate-900/50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between mb-8">
                <div>
                    <div class="text-xs font-bold uppercase tracking-widest text-orange-500 mb-1">⭐ <?php echo e(__('app.featured')); ?></div>
                    <h2 class="text-2xl md:text-3xl font-bold text-slate-900 dark:text-white"><?php echo e(__('app.latest_properties')); ?></h2>
                </div>
                <a href="<?php echo e(route('properties.index')); ?>" class="btn-secondary text-sm hidden sm:inline-flex">
                    <?php echo e(__('app.view_all')); ?> <i class="fa-solid fa-arrow-right ml-1"></i>
                </a>
            </div>
            <div class="swiper featured-swiper lg:hidden">
                <div class="swiper-wrapper pb-8">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $featured; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $property): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <div class="swiper-slide"><?php if (isset($component)) { $__componentOriginal58439408c0a13a2b2db6109a4cd58e23 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal58439408c0a13a2b2db6109a4cd58e23 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.property-card','data' => ['property' => $property]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('property-card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['property' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($property)]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal58439408c0a13a2b2db6109a4cd58e23)): ?>
<?php $attributes = $__attributesOriginal58439408c0a13a2b2db6109a4cd58e23; ?>
<?php unset($__attributesOriginal58439408c0a13a2b2db6109a4cd58e23); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal58439408c0a13a2b2db6109a4cd58e23)): ?>
<?php $component = $__componentOriginal58439408c0a13a2b2db6109a4cd58e23; ?>
<?php unset($__componentOriginal58439408c0a13a2b2db6109a4cd58e23); ?>
<?php endif; ?></div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </div>
                <div class="featured-pagination flex justify-center"></div>
            </div>
            <div class="hidden lg:grid grid-cols-3 xl:grid-cols-4 gap-5">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $featured; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $property): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if (isset($component)) { $__componentOriginal58439408c0a13a2b2db6109a4cd58e23 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal58439408c0a13a2b2db6109a4cd58e23 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.property-card','data' => ['property' => $property]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('property-card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['property' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($property)]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal58439408c0a13a2b2db6109a4cd58e23)): ?>
<?php $attributes = $__attributesOriginal58439408c0a13a2b2db6109a4cd58e23; ?>
<?php unset($__attributesOriginal58439408c0a13a2b2db6109a4cd58e23); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal58439408c0a13a2b2db6109a4cd58e23)): ?>
<?php $component = $__componentOriginal58439408c0a13a2b2db6109a4cd58e23; ?>
<?php unset($__componentOriginal58439408c0a13a2b2db6109a4cd58e23); ?>
<?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </div>
            <div class="mt-6 text-center sm:hidden">
                <a href="<?php echo e(route('properties.index')); ?>" class="btn-secondary text-sm"><?php echo e(__('app.view_all')); ?> →</a>
            </div>
        </div>
    </section>

    
    <section class="py-10 bg-white dark:bg-slate-900">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <h2 class="text-xl font-bold text-slate-900 dark:text-white mb-6 text-center">Browse by Type</h2>
            <div class="grid grid-cols-4 sm:grid-cols-8 gap-2 sm:gap-3">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = config('immo.property_types'); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $type): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <?php $icons = ['apartment'=>'fa-building','house'=>'fa-house','villa'=>'fa-crown','studio'=>'fa-door-open','commercial'=>'fa-store','land'=>'fa-mountain-sun','office'=>'fa-briefcase','warehouse'=>'fa-warehouse']; ?>
                    <a href="<?php echo e(route('properties.index', ['property_type' => $type])); ?>"
                       class="flex flex-col items-center gap-1.5 p-3 sm:p-4 rounded-xl border border-slate-200 dark:border-slate-700 hover:border-orange-300 hover:bg-orange-50 dark:hover:bg-orange-900/20 transition-all group text-center">
                        <i class="fa-solid <?php echo e($icons[$type] ?? 'fa-home'); ?> text-xl sm:text-2xl text-slate-400 group-hover:text-orange-500 transition-colors"></i>
                        <span class="text-[10px] sm:text-xs font-medium text-slate-600 dark:text-slate-300 group-hover:text-orange-600 leading-tight"><?php echo e(__("app.$type")); ?></span>
                    </a>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </div>
        </div>
    </section>

    
    <section class="py-12 lg:py-16 bg-slate-50 dark:bg-slate-900/50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid lg:grid-cols-2 gap-8 lg:gap-12">
                <div>
                    <div class="flex items-center justify-between mb-5">
                        <h2 class="text-xl font-bold text-slate-900 dark:text-white">
                            <i class="fa-solid fa-house text-orange-500 mr-2"></i><?php echo e(__('app.for_sale')); ?>

                        </h2>
                        <a href="<?php echo e(route('properties.index', ['listing_type' => 'sale'])); ?>" class="text-sm text-orange-600 hover:text-orange-700 font-medium"><?php echo e(__('app.view_all')); ?> →</a>
                    </div>
                    <div class="space-y-3">
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $forSale; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if (isset($component)) { $__componentOriginal58439408c0a13a2b2db6109a4cd58e23 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal58439408c0a13a2b2db6109a4cd58e23 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.property-card','data' => ['property' => $p,'layout' => 'list']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('property-card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['property' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($p),'layout' => 'list']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal58439408c0a13a2b2db6109a4cd58e23)): ?>
<?php $attributes = $__attributesOriginal58439408c0a13a2b2db6109a4cd58e23; ?>
<?php unset($__attributesOriginal58439408c0a13a2b2db6109a4cd58e23); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal58439408c0a13a2b2db6109a4cd58e23)): ?>
<?php $component = $__componentOriginal58439408c0a13a2b2db6109a4cd58e23; ?>
<?php unset($__componentOriginal58439408c0a13a2b2db6109a4cd58e23); ?>
<?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </div>
                </div>
                <div>
                    <div class="flex items-center justify-between mb-5">
                        <h2 class="text-xl font-bold text-slate-900 dark:text-white">
                            <i class="fa-solid fa-key text-blue-500 mr-2"></i><?php echo e(__('app.for_rent')); ?>

                        </h2>
                        <a href="<?php echo e(route('properties.index', ['listing_type' => 'rental'])); ?>" class="text-sm text-orange-600 hover:text-orange-700 font-medium"><?php echo e(__('app.view_all')); ?> →</a>
                    </div>
                    <div class="space-y-3">
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $forRent; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if (isset($component)) { $__componentOriginal58439408c0a13a2b2db6109a4cd58e23 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal58439408c0a13a2b2db6109a4cd58e23 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.property-card','data' => ['property' => $p,'layout' => 'list']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('property-card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['property' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($p),'layout' => 'list']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal58439408c0a13a2b2db6109a4cd58e23)): ?>
<?php $attributes = $__attributesOriginal58439408c0a13a2b2db6109a4cd58e23; ?>
<?php unset($__attributesOriginal58439408c0a13a2b2db6109a4cd58e23); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal58439408c0a13a2b2db6109a4cd58e23)): ?>
<?php $component = $__componentOriginal58439408c0a13a2b2db6109a4cd58e23; ?>
<?php unset($__componentOriginal58439408c0a13a2b2db6109a4cd58e23); ?>
<?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </section>

    
    <section class="py-12 lg:py-16 bg-gradient-to-br from-orange-500 to-orange-700 text-white">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid md:grid-cols-2 gap-10 items-center">
                <div>
                    <div class="text-orange-200 text-sm font-bold uppercase tracking-wider mb-3">Free Service</div>
                    <h2 class="text-3xl lg:text-4xl font-bold mb-4"><?php echo e(__('app.valuation_title')); ?></h2>
                    <p class="text-orange-100 text-lg mb-6"><?php echo e(__('app.valuation_subtitle')); ?></p>
                    <ul class="space-y-2 text-orange-100 text-sm mb-8">
                        <li class="flex items-center gap-2"><i class="fa-solid fa-check-circle text-orange-200"></i> Expert analysis of your property</li>
                        <li class="flex items-center gap-2"><i class="fa-solid fa-check-circle text-orange-200"></i> Balkan market comparison report</li>
                        <li class="flex items-center gap-2"><i class="fa-solid fa-check-circle text-orange-200"></i> Results within 48 hours</li>
                        <li class="flex items-center gap-2"><i class="fa-solid fa-check-circle text-orange-200"></i> 100% free, no commitment</li>
                    </ul>
                    <a href="<?php echo e(route('valuations.create')); ?>" class="inline-flex items-center gap-2 bg-white text-orange-600 hover:bg-orange-50 font-semibold px-6 py-3 rounded-xl transition-colors shadow-lg">
                        <i class="fa-solid fa-calculator"></i> <?php echo e(__('app.hero_cta_valuation')); ?>

                    </a>
                </div>
                <div class="hidden md:block">
                    <div class="bg-white/10 backdrop-blur-sm rounded-2xl p-6 border border-white/20">
                        <div class="text-center mb-5">
                            <div class="text-5xl mb-3">🏠</div>
                            <div class="text-xl font-bold">Quick Estimate</div>
                            <div class="text-orange-200 text-sm mt-1">Tell us about your property</div>
                        </div>
                        <div class="space-y-3">
                            <input type="text" placeholder="<?php echo e(__('app.address')); ?>..."
                                   class="w-full px-4 py-2.5 rounded-xl bg-white/20 border border-white/30 placeholder-white/60 text-white text-sm focus:outline-none"/>
                            <select class="w-full px-4 py-2.5 rounded-xl bg-white/20 border border-white/30 text-white text-sm focus:outline-none appearance-none">
                                <option><?php echo e(__('app.property_type')); ?>...</option>
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = config('immo.property_types'); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $t): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option><?php echo e(__("app.$t")); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            </select>
                            <a href="<?php echo e(route('valuations.create')); ?>"
                               class="block w-full py-3 text-center rounded-xl bg-white text-orange-600 hover:bg-orange-50 font-bold transition-colors">
                                <?php echo e(__('app.estimate')); ?> →
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    
    <section class="py-12 lg:py-16 bg-white dark:bg-slate-900">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-10">
                <div class="text-xs font-bold uppercase tracking-widest text-orange-500 mb-2"><?php echo e(__('app.why_us')); ?></div>
                <h2 class="text-2xl md:text-3xl font-bold text-slate-900 dark:text-white">Why thousands trust ImmoTech</h2>
            </div>
            <div class="grid grid-cols-2 lg:grid-cols-4 gap-6">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = [
                    ['fa-shield-halved','Verified Listings','Every property verified before going live.'],
                    ['fa-user-tie','Expert Agents','Certified agents with local Balkan market knowledge.'],
                    ['fa-bolt','Fast & Easy','Advanced search and instant alerts.'],
                    ['fa-handshake','Full Support','From first viewing to final signing.'],
                ]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as [$icon,$title,$desc]): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div class="text-center group">
                        <div class="w-14 h-14 rounded-2xl bg-orange-100 dark:bg-orange-900/30 flex items-center justify-center mx-auto mb-4 group-hover:bg-orange-500 transition-colors">
                            <i class="fa-solid <?php echo e($icon); ?> text-2xl text-orange-500 group-hover:text-white transition-colors"></i>
                        </div>
                        <h3 class="font-semibold text-slate-900 dark:text-white mb-2 text-sm"><?php echo e($title); ?></h3>
                        <p class="text-xs text-slate-500 dark:text-slate-400 leading-relaxed"><?php echo e($desc); ?></p>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </div>
        </div>
    </section>

    
    <section class="py-12 lg:py-16 bg-slate-50 dark:bg-slate-900/50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <h2 class="text-2xl md:text-3xl font-bold text-slate-900 dark:text-white text-center mb-10"><?php echo e(__('app.testimonials')); ?></h2>
            <div class="swiper testimonials-swiper">
                <div class="swiper-wrapper pb-8">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = [
                        ['Ana M.','Skopje','Found our dream apartment in just 2 weeks! The service was incredible.','5'],
                        ['Nikola P.','Belgrade','The valuation tool was spot-on. Saved us a lot of time and money.','5'],
                        ['Ivana K.','Zagreb','Best real estate platform in the region. Clean and easy to use.','5'],
                        ['Georgi S.','Sofia','Listed my house and had 5 serious inquiries within the first week!','4'],
                        ['Maria T.','Athens','The agent was professional and transparent. Highly recommend!','5'],
                        ['Lejla H.','Sarajevo','Finally found a reliable platform for the Balkan market.','5'],
                    ]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as [$name,$city,$text,$rating]): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <div class="swiper-slide">
                            <div class="card p-6 h-full">
                                <div class="flex text-yellow-400 mb-3">
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php for($i=0;$i<(int)$rating;$i++): ?><i class="fa-solid fa-star text-sm"></i><?php endfor; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                </div>
                                <p class="text-slate-600 dark:text-slate-300 text-sm leading-relaxed mb-4 italic">"<?php echo e($text); ?>"</p>
                                <div class="flex items-center gap-3 pt-3 border-t border-slate-100 dark:border-slate-700">
                                    <div class="w-9 h-9 rounded-full bg-gradient-to-br from-orange-400 to-orange-600 flex items-center justify-center text-white font-bold text-sm shrink-0"><?php echo e(substr($name,0,1)); ?></div>
                                    <div>
                                        <div class="font-semibold text-sm text-slate-900 dark:text-white"><?php echo e($name); ?></div>
                                        <div class="text-xs text-slate-500"><?php echo e($city); ?></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </div>
                <div class="testimonials-pagination flex justify-center mt-4"></div>
            </div>
        </div>
    </section>

    
    <section class="py-12 lg:py-16 bg-white dark:bg-slate-900">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-8">
                <h2 class="text-2xl font-bold text-slate-900 dark:text-white">Search by City</h2>
                <p class="text-slate-500 text-sm mt-1">
                    Find your ideal property in these thriving real estate markets
                </p>
            </div>
            <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-6 gap-3">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $popularCities; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $city): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <a href="<?php echo e(route('properties.index', ['city' => $city['name']])); ?>"
                       class="group relative rounded-2xl overflow-hidden aspect-[4/3] shadow-md hover:shadow-xl transition-all duration-300 block">

                        
                        <div class="w-full h-full">
                            <?php echo $city['svg']; ?>

                        </div>

                        
                        <div class="absolute inset-0 bg-orange-600/0 group-hover:bg-orange-500/20 transition-colors duration-300"></div>

                        
                        <div class="absolute bottom-0 left-0 right-0 p-2.5 sm:p-3
                    bg-gradient-to-t from-black/70 to-transparent">
                            <div class="font-bold text-white text-xs sm:text-sm leading-tight drop-shadow">
                                <?php echo e($city['name']); ?>

                            </div>
                            <div class="text-white/70 text-[10px] sm:text-xs"><?php echo e($city['country']); ?></div>
                        </div>

                        
                        <div class="absolute inset-x-0 top-1/2 -translate-y-1/2 flex items-center justify-center
                    opacity-0 group-hover:opacity-100 transition-opacity duration-300">
            <span class="bg-white text-orange-600 text-[10px] font-bold px-2.5 py-1 rounded-full shadow-lg whitespace-nowrap">
                View Properties
            </span>
                        </div>
                    </a>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </div>
        </div>
    </section>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\MyProjects\immotech-final\resources\views/pages/home.blade.php ENDPATH**/ ?>