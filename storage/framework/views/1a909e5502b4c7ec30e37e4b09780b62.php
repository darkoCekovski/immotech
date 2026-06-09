<?php $__env->startSection('title', $property->title); ?>

<?php $__env->startSection('content'); ?>

    <?php
        $isOwner     = auth()->check() && (auth()->id() === $property->user_id || auth()->user()->isAdmin());
        $galleryImgs = $property->gallery_images; // fully resolved URLs
        $hasImages   = count($galleryImgs) > 0;
    ?>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">

        
        <nav class="flex flex-wrap items-center gap-2 text-sm text-slate-500 mb-6">
            <a href="<?php echo e(route('home')); ?>" class="hover:text-orange-600">Home</a>
            <i class="fa-solid fa-chevron-right text-xs"></i>
            <a href="<?php echo e(route('properties.index')); ?>" class="hover:text-orange-600"><?php echo e(__('app.all_properties')); ?></a>
            <i class="fa-solid fa-chevron-right text-xs"></i>
            <a href="<?php echo e(route('properties.index', ['city' => $property->city])); ?>"
               class="hover:text-orange-600"><?php echo e($property->city); ?></a>
            <i class="fa-solid fa-chevron-right text-xs"></i>
            <span class="text-slate-900 dark:text-white truncate max-w-xs"><?php echo e($property->title); ?></span>
        </nav>

        
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($isOwner): ?>
            <div class="mb-6 flex flex-wrap items-center justify-between gap-4 p-4 bg-orange-50 dark:bg-orange-900/20 border border-orange-200 dark:border-orange-800 rounded-xl">
                <div class="flex items-center gap-3">
                    <i class="fa-solid fa-house-user text-orange-500 text-xl"></i>
                    <div>
                        <p class="font-semibold text-orange-800 dark:text-orange-200 text-sm">This is your listing</p>
                        <p class="text-xs text-orange-600 dark:text-orange-400">
                            Status: <span class="font-semibold capitalize"><?php echo e($property->status); ?></span>
                            &nbsp;·&nbsp; <?php echo e(number_format($property->views_count)); ?> views
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($property->published_at): ?>
                                &nbsp;·&nbsp; Published <?php echo e($property->published_at->format('d M Y, H:i')); ?>

                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </p>
                    </div>
                </div>
                <div class="flex items-center gap-2">
                    <a href="<?php echo e(route('properties.edit', $property)); ?>" class="btn-primary text-sm">
                        <i class="fa-solid fa-pencil"></i> Edit Listing
                    </a>
                    <form method="POST" action="<?php echo e(route('properties.destroy', $property)); ?>"
                          onsubmit="return confirm('Delete this listing? This cannot be undone.')">
                        <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                        <button type="submit"
                                class="btn-secondary text-sm text-red-500 hover:bg-red-50 dark:hover:bg-red-900/20 border-red-200 dark:border-red-800">
                            <i class="fa-solid fa-trash"></i> Delete
                        </button>
                    </form>
                </div>
            </div>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

        <div class="grid lg:grid-cols-3 gap-6 lg:gap-8">

            
            <div class="lg:col-span-2 space-y-6">

                
                <div x-data="{
                    open: false,
                    current: 0,
                    images: <?php echo e(Js::from($galleryImgs)); ?>,
                    prev() { this.current = (this.current - 1 + this.images.length) % this.images.length },
                    next() { this.current = (this.current + 1) % this.images.length },
                    openAt(i) { this.current = i; this.open = true }
                 }"
                     @keydown.escape.window="open = false"
                     @keydown.arrow-left.window="if(open) prev()"
                     @keydown.arrow-right.window="if(open) next()">

                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($hasImages): ?>
                        
                        <div class="swiper gallery-main-swiper rounded-xl overflow-hidden relative">
                            <div class="swiper-wrapper">
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $galleryImgs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $img): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <div class="swiper-slide cursor-zoom-in" @click="openAt(<?php echo e($i); ?>)">
                                        <div class="aspect-[16/9] bg-slate-200 dark:bg-slate-800">
                                            <img src="<?php echo e($img); ?>" alt="<?php echo e($property->title); ?>"
                                                 class="w-full h-full object-cover"/>
                                        </div>
                                    </div>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            </div>
                            <button class="gallery-prev absolute left-3 top-1/2 -translate-y-1/2 z-10 w-10 h-10 bg-white/80 dark:bg-slate-800/80 rounded-full flex items-center justify-center shadow hover:bg-white transition-colors">
                                <i class="fa-solid fa-chevron-left text-slate-700 dark:text-slate-200"></i>
                            </button>
                            <button class="gallery-next absolute right-3 top-1/2 -translate-y-1/2 z-10 w-10 h-10 bg-white/80 dark:bg-slate-800/80 rounded-full flex items-center justify-center shadow hover:bg-white transition-colors">
                                <i class="fa-solid fa-chevron-right text-slate-700 dark:text-slate-200"></i>
                            </button>

                            
                            <?php
                                $badgeClass = match($property->listing_type) { 'sale' => 'badge-sale', 'rental' => 'badge-rent', default => 'badge-request' };
                                $badgeLabel = match($property->listing_type) { 'sale' => __('app.for_sale'), 'rental' => __('app.for_rent'), default => __('app.purchase_requests') };
                            ?>
                            <div class="absolute top-3 left-3 z-10 flex gap-2 pointer-events-none">
                                <span class="badge <?php echo e($badgeClass); ?> shadow"><?php echo e($badgeLabel); ?></span>
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($property->is_featured): ?>
                                    <span class="badge badge-new shadow">⭐ <?php echo e(__('app.featured')); ?></span>
                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            </div>
                            <div class="absolute bottom-3 right-3 z-10 bg-black/60 text-white text-xs px-2.5 py-1 rounded-full pointer-events-none flex items-center gap-1.5">
                                <i class="fa-solid fa-images"></i> <?php echo e(count($galleryImgs)); ?> photos
                                <span class="text-white/60 ml-1">· click to expand</span>
                            </div>
                        </div>

                        
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(count($galleryImgs) > 1): ?>
                            <div class="swiper gallery-thumbs-swiper mt-2">
                                <div class="swiper-wrapper">
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $galleryImgs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $img): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <div class="swiper-slide cursor-pointer rounded-lg overflow-hidden opacity-50 hover:opacity-90 transition-opacity"
                                             @click="openAt(<?php echo e($i); ?>)">
                                            <img src="<?php echo e($img); ?>" alt="" class="w-full aspect-[4/3] object-cover"/>
                                        </div>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                </div>
                            </div>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                    <?php else: ?>
                        
                        <div class="aspect-[16/9] bg-slate-100 dark:bg-slate-800 rounded-xl flex flex-col items-center justify-center border-2 border-dashed border-slate-300 dark:border-slate-600">
                            <i class="fa-solid fa-house text-6xl text-slate-300 dark:text-slate-600 mb-3"></i>
                            <p class="text-sm text-slate-400 dark:text-slate-500 font-medium">No photos available</p>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($isOwner): ?>
                                <a href="<?php echo e(route('properties.edit', $property)); ?>"
                                   class="mt-3 text-xs text-orange-500 hover:text-orange-600 font-medium flex items-center gap-1">
                                    <i class="fa-solid fa-plus-circle"></i> Add photos by editing the listing
                                </a>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </div>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                    
                    <div x-show="open"
                         x-cloak
                         x-transition:enter="transition ease-out duration-200"
                         x-transition:enter-start="opacity-0"
                         x-transition:enter-end="opacity-100"
                         x-transition:leave="transition ease-in duration-150"
                         x-transition:leave-start="opacity-100"
                         x-transition:leave-end="opacity-0"
                         class="fixed inset-0 z-[999] bg-black/95 flex items-center justify-center"
                         @click.self="open = false">

                        
                        <button @click="open = false"
                                class="absolute top-4 right-4 w-10 h-10 rounded-full bg-white/10 hover:bg-white/20 flex items-center justify-center text-white transition-colors z-10">
                            <i class="fa-solid fa-xmark text-lg"></i>
                        </button>

                        
                        <div class="absolute top-4 left-1/2 -translate-x-1/2 text-white/60 text-sm z-10">
                            <span x-text="current + 1"></span> / <span x-text="images.length"></span>
                        </div>

                        
                        <button @click.stop="prev()"
                                class="absolute left-3 sm:left-6 top-1/2 -translate-y-1/2 w-12 h-12 rounded-full bg-white/10 hover:bg-white/25 flex items-center justify-center text-white transition-colors z-10">
                            <i class="fa-solid fa-chevron-left text-xl"></i>
                        </button>

                        
                        <div class="w-full h-full flex items-center justify-center px-20 py-16">
                            <img :src="images[current]"
                                 :alt="'Photo ' + (current + 1)"
                                 class="max-w-full max-h-full object-contain rounded-lg shadow-2xl select-none"
                                 draggable="false"/>
                        </div>

                        
                        <button @click.stop="next()"
                                class="absolute right-3 sm:right-6 top-1/2 -translate-y-1/2 w-12 h-12 rounded-full bg-white/10 hover:bg-white/25 flex items-center justify-center text-white transition-colors z-10">
                            <i class="fa-solid fa-chevron-right text-xl"></i>
                        </button>

                        
                        <div class="absolute bottom-5 left-1/2 -translate-x-1/2 flex gap-1.5 z-10">
                            <template x-for="(img, i) in images" :key="i">
                                <button @click.stop="current = i"
                                        :class="i === current ? 'bg-white w-5' : 'bg-white/40 w-2'"
                                        class="h-2 rounded-full transition-all duration-200"></button>
                            </template>
                        </div>
                    </div>

                </div>

                
                <div class="card p-5 sm:p-6">
                    <div class="flex flex-wrap items-start justify-between gap-4 mb-4">
                        <div>
                            <h1 class="text-xl sm:text-2xl font-bold text-slate-900 dark:text-white"><?php echo e($property->title); ?></h1>
                            <div class="flex items-center gap-1.5 text-slate-500 text-sm mt-1">
                                <i class="fa-solid fa-location-dot text-orange-400"></i>
                                <?php echo e($property->address); ?>

                                , <?php echo e($property->city); ?><?php echo e($property->zip_code ? ', '.$property->zip_code : ''); ?>

                            </div>
                            
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($property->published_at): ?>
                                <div class="flex items-center gap-1.5 text-xs text-slate-400 mt-1.5">
                                    <i class="fa-regular fa-clock"></i>
                                    Listed on <?php echo e($property->published_at->format('d M Y')); ?>

                                    at <?php echo e($property->published_at->format('H:i')); ?>

                                    <span class="text-slate-300">·</span>
                                    <?php echo e($property->published_at->diffForHumans()); ?>

                                </div>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </div>
                        <div class="text-right shrink-0">
                            <div class="text-2xl sm:text-3xl font-bold text-orange-600"><?php echo e($property->formatted_price); ?></div>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($property->is_rental): ?>
                                <div class="text-sm text-slate-500 mt-0.5"><?php echo e(__('app.per_month')); ?></div>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($property->price_negotiable): ?>
                                <div class="text-xs text-green-600 font-medium mt-0.5"><?php echo e(__('app.negotiable')); ?></div>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($property->price_per_sqm && $property->surface_area): ?>
                                <div class="text-xs text-slate-400 mt-1"><?php echo e(number_format($property->price_per_sqm)); ?>

                                    €/m²
                                </div>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </div>
                    </div>

                    <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($property->surface_area): ?>
                            <div class="bg-slate-50 dark:bg-slate-800/60 rounded-xl p-3 text-center">
                                <i class="fa-solid fa-expand text-orange-400 mb-1 block"></i>
                                <div class="text-lg font-bold"><?php echo e(number_format($property->surface_area)); ?></div>
                                <div class="text-xs text-slate-500">m²</div>
                            </div>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($property->bedrooms > 0): ?>
                            <div class="bg-slate-50 dark:bg-slate-800/60 rounded-xl p-3 text-center">
                                <i class="fa-solid fa-bed text-orange-400 mb-1 block"></i>
                                <div class="text-lg font-bold"><?php echo e($property->bedrooms); ?></div>
                                <div class="text-xs text-slate-500"><?php echo e(__('app.bedrooms')); ?></div>
                            </div>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($property->bathrooms > 0): ?>
                            <div class="bg-slate-50 dark:bg-slate-800/60 rounded-xl p-3 text-center">
                                <i class="fa-solid fa-shower text-orange-400 mb-1 block"></i>
                                <div class="text-lg font-bold"><?php echo e($property->bathrooms); ?></div>
                                <div class="text-xs text-slate-500"><?php echo e(__('app.bathrooms')); ?></div>
                            </div>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($property->parking_spaces > 0): ?>
                            <div class="bg-slate-50 dark:bg-slate-800/60 rounded-xl p-3 text-center">
                                <i class="fa-solid fa-car text-orange-400 mb-1 block"></i>
                                <div class="text-lg font-bold"><?php echo e($property->parking_spaces); ?></div>
                                <div class="text-xs text-slate-500"><?php echo e(__('app.parking')); ?></div>
                            </div>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </div>
                </div>

                
                <div class="card p-5 sm:p-6">
                    <h2 class="text-lg font-bold text-slate-900 dark:text-white mb-3"><?php echo e(__('app.description')); ?></h2>
                    <div class="text-slate-600 dark:text-slate-300 text-sm leading-relaxed">
                        <?php echo nl2br(e($property->description)); ?>

                    </div>
                </div>

                
                <div class="card p-5 sm:p-6">
                    <h2 class="text-lg font-bold text-slate-900 dark:text-white mb-4">Property Details</h2>
                    <dl class="grid grid-cols-1 sm:grid-cols-2 gap-x-8">
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = [
                            ['Type',                        __("app.{$property->property_type}")],
                            [$property->surface_area        ? 'Surface'              : null, $property->surface_area    ? number_format($property->surface_area).' m²'  : null],
                            [$property->land_area           ? 'Land Area'            : null, $property->land_area       ? number_format($property->land_area).' m²'      : null],
                            [$property->floor_number !== null ? __('app.floor')      : null, $property->floor_number !== null ? $property->floor_number.($property->total_floors ? '/'.$property->total_floors : '') : null],
                            [$property->construction_year   ? __('app.year_built')   : null, $property->construction_year],
                            [$property->energy_class        ? __('app.energy_class') : null, $property->energy_class],
                            [$property->parking_spaces      ? __('app.parking')      : null, $property->parking_spaces.' spaces'],
                            ['Reference',                   '#'.str_pad($property->id, 6, '0', STR_PAD_LEFT)],
                            ['Views',                       number_format($property->views_count)],
                        ]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as [$label, $value]): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($label && $value): ?>
                                <div class="flex justify-between items-center py-2.5 border-b border-slate-100 dark:border-slate-700 last:border-0">
                                    <dt class="text-sm text-slate-500"><?php echo e($label); ?></dt>
                                    <dd class="text-sm font-medium text-slate-900 dark:text-white"><?php echo e($value); ?></dd>
                                </div>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </dl>
                </div>

                
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($property->is_rental && $property->rentalDetail): ?>
                    <?php $rd = $property->rentalDetail; ?>
                    <div class="card p-5 sm:p-6">
                        <h2 class="text-lg font-bold text-slate-900 dark:text-white mb-4">Rental Information</h2>
                        <dl class="grid grid-cols-1 sm:grid-cols-2 gap-x-8">
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = [
                                ['Monthly Rent',         number_format($rd->monthly_rent).' €'],
                                [$rd->charges > 0   ? __('app.charges')       : null, $rd->charges > 0   ? number_format($rd->charges).' €/month'  : null],
                                [$rd->deposit > 0   ? __('app.deposit')       : null, $rd->deposit > 0   ? number_format($rd->deposit).' €'        : null],
                                [$rd->agency_fees > 0 ? __('app.agency_fees') : null, $rd->agency_fees > 0 ? number_format($rd->agency_fees).' €' : null],
                                [__('app.furnished'),    $rd->furnished    ? '✅ Yes' : '❌ No'],
                                [__('app.pets_allowed'), $rd->pets_allowed ? '✅ Yes' : '❌ No'],
                                [$rd->available_from ? __('app.available_from') : null, $rd->available_from?->format('d/m/Y')],
                            ]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as [$label, $value]): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($label && $value): ?>
                                    <div class="flex justify-between items-center py-2.5 border-b border-slate-100 dark:border-slate-700 last:border-0">
                                        <dt class="text-sm text-slate-500"><?php echo e($label); ?></dt>
                                        <dd class="text-sm font-medium text-slate-900 dark:text-white"><?php echo e($value); ?></dd>
                                    </div>
                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </dl>
                    </div>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($property->features && count($property->features) > 0): ?>
                    <div class="card p-5 sm:p-6">
                        <h2 class="text-lg font-bold text-slate-900 dark:text-white mb-4"><?php echo e(__('app.features')); ?></h2>
                        <div class="flex flex-wrap gap-2">
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $property->features; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $feature): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <span class="flex items-center gap-1.5 px-3 py-1.5 bg-orange-50 dark:bg-orange-900/20 text-orange-700 dark:text-orange-300 rounded-full text-sm font-medium">
                        <i class="fa-solid fa-check text-xs"></i> <?php echo e(__("app.$feature")); ?>

                    </span>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </div>
                    </div>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($property->energy_class): ?>
                    <div class="card p-5 sm:p-6">
                        <h2 class="text-lg font-bold text-slate-900 dark:text-white mb-4"><?php echo e(__('app.energy_class')); ?></h2>
                        <div class="flex items-end gap-2">
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = ['A','B','C','D','E','F','G']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $class): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <?php
                                    $colors   = ['A'=>'bg-green-500','B'=>'bg-lime-500','C'=>'bg-yellow-400','D'=>'bg-amber-500','E'=>'bg-orange-500','F'=>'bg-red-500','G'=>'bg-red-700'];
                                    $isActive = $property->energy_class === $class;
                                ?>
                                <div class="flex flex-col items-center gap-1">
                                    <span class="text-xs font-bold <?php echo e($isActive ? 'text-slate-900 dark:text-white' : 'text-slate-400'); ?>"><?php echo e($class); ?></span>
                                    <div class="<?php echo e($colors[$class]); ?> <?php echo e($isActive ? 'scale-110 ring-2 ring-offset-2 ring-slate-400 dark:ring-slate-600 shadow-md' : 'opacity-40'); ?> rounded-sm w-8 transition-all"
                                         style="height: <?php echo e(20 + $i * 6); ?>px;"></div>
                                </div>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </div>
                    </div>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!$isOwner): ?>
                    <div class="card p-5 sm:p-6" id="contact-form">
                        <h2 class="text-lg font-bold text-slate-900 dark:text-white mb-4">
                            <i class="fa-solid fa-envelope text-orange-500 mr-2"></i><?php echo e(__('app.contact_form_title')); ?>

                        </h2>
                        <?php
$__split = function ($name, $params = []) {
    return [$name, $params];
};
[$__name, $__params] = $__split('inquiry-form', ['property' => $property]);

$__key = null;

$__key ??= \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::generateKey('lw-2426525568-0', $__key);

$__html = app('livewire')->mount($__name, $__params, $__key);

echo $__html;

unset($__html);
unset($__key);
unset($__name);
unset($__params);
unset($__split);
if (isset($__slots)) unset($__slots);
?>
                    </div>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($similar->isNotEmpty()): ?>
                    <div>
                        <h2 class="text-lg font-bold text-slate-900 dark:text-white mb-4"><?php echo e(__('app.similar_properties')); ?></h2>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $similar; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $prop): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <?php if (isset($component)) { $__componentOriginal58439408c0a13a2b2db6109a4cd58e23 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal58439408c0a13a2b2db6109a4cd58e23 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.property-card','data' => ['property' => $prop]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('property-card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['property' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($prop)]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal58439408c0a13a2b2db6109a4cd58e23)): ?>
<?php $attributes = $__attributesOriginal58439408c0a13a2b2db6109a4cd58e23; ?>
<?php unset($__attributesOriginal58439408c0a13a2b2db6109a4cd58e23); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal58439408c0a13a2b2db6109a4cd58e23)): ?>
<?php $component = $__componentOriginal58439408c0a13a2b2db6109a4cd58e23; ?>
<?php unset($__componentOriginal58439408c0a13a2b2db6109a4cd58e23); ?>
<?php endif; ?>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </div>
                    </div>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

            </div>

            
            <div>
                <div class="sticky top-20 space-y-5">

                    
                    <div class="card p-5">
                        <div class="text-center mb-4">
                            <div class="text-3xl font-bold text-orange-600"><?php echo e($property->formatted_price); ?></div>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($property->is_rental): ?>
                                <div class="text-slate-500 text-sm mt-0.5"><?php echo e(__('app.per_month')); ?></div>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($property->price_per_sqm && $property->surface_area): ?>
                                <div class="text-xs text-slate-400 mt-1"><?php echo e(number_format($property->price_per_sqm)); ?>

                                    €/m²
                                </div>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($property->price_negotiable): ?>
                                <div class="text-xs text-green-600 font-medium mt-1"><?php echo e(__('app.negotiable')); ?></div>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </div>

                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($isOwner): ?>
                            
                            <div class="space-y-2">
                                <a href="<?php echo e(route('properties.edit', $property)); ?>"
                                   class="btn-primary w-full text-center py-3">
                                    <i class="fa-solid fa-pencil"></i> Edit This Listing
                                </a>
                                <div class="flex gap-2">
                                    <a href="<?php echo e(route('properties.index', ['city' => $property->city])); ?>"
                                       class="btn-secondary flex-1 text-center text-sm py-2.5">
                                        <i class="fa-solid fa-magnifying-glass"></i> See Similar
                                    </a>
                                    <form method="POST" action="<?php echo e(route('properties.destroy', $property)); ?>"
                                          onsubmit="return confirm('Delete this listing?')" class="flex-1">
                                        <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                                        <button type="submit"
                                                class="w-full btn-secondary text-red-500 hover:bg-red-50 dark:hover:bg-red-900/20 border-red-200 dark:border-red-800 text-sm py-2.5">
                                            <i class="fa-solid fa-trash"></i> Delete
                                        </button>
                                    </form>
                                </div>
                            </div>

                            
                            <div class="mt-4 pt-4 border-t border-slate-100 dark:border-slate-700 grid grid-cols-3 gap-2 text-center">
                                <div>
                                    <div class="text-lg font-bold text-slate-900 dark:text-white"><?php echo e(number_format($property->views_count)); ?></div>
                                    <div class="text-xs text-slate-500">Views</div>
                                </div>
                                <div>
                                    <div class="text-lg font-bold text-slate-900 dark:text-white"><?php echo e($property->favorites_count); ?></div>
                                    <div class="text-xs text-slate-500">Saved</div>
                                </div>
                                <div>
                                    <div class="text-lg font-bold text-slate-900 dark:text-white"><?php echo e($property->inquiries()->count()); ?></div>
                                    <div class="text-xs text-slate-500">Inquiries</div>
                                </div>
                            </div>

                            
                            <div class="mt-3 pt-3 border-t border-slate-100 dark:border-slate-700 flex items-center justify-between text-sm">
                                <span class="text-slate-500">Status</span>
                                <span class="badge capitalize <?php echo e(match($property->status) {
                            'active'        => 'badge-sale',
                            'under_offer'   => 'badge-rent',
                            'sold','rented' => 'bg-slate-100 text-slate-600 dark:bg-slate-700 dark:text-slate-300',
                            default         => 'badge-request',
                        }); ?>"><?php echo e($property->status); ?></span>
                            </div>

                        <?php else: ?>
                            
                            <div class="space-y-2">
                                <a href="#contact-form" class="btn-primary w-full text-center py-3">
                                    <i class="fa-solid fa-envelope"></i> <?php echo e(__('app.contact_agent')); ?>

                                </a>
                                <a href="#contact-form" class="btn-secondary w-full text-center py-3">
                                    <i class="fa-solid fa-calendar"></i> <?php echo e(__('app.schedule_visit')); ?>

                                </a>
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(auth()->guard()->check()): ?>
                                    <button type="button"
                                            data-url="<?php echo e(route('properties.favorite', $property->id)); ?>"
                                            data-favorited="<?php echo e(auth()->user()->hasFavorited($property) ? 'true' : 'false'); ?>"
                                            onclick="toggleFav(this)"
                                            class="fav-btn btn-ghost w-full py-3 border border-slate-300 dark:border-slate-600 rounded-lg">
                                        <i class="<?php echo e(auth()->user()->hasFavorited($property) ? 'fa-solid text-red-500' : 'fa-regular text-slate-400'); ?> fa-heart mr-2"></i>
                                        <span class="fav-label"><?php echo e(auth()->user()->hasFavorited($property) ? 'Saved' : __('app.favorites')); ?></span>
                                    </button>
                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            </div>

                            
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($property->owner): ?>
                                <div class="mt-4 pt-4 border-t border-slate-100 dark:border-slate-700">
                                    <div class="flex items-center gap-3">
                                        <img src="<?php echo e($property->owner->avatar_url); ?>" alt="<?php echo e($property->owner->name); ?>"
                                             class="w-11 h-11 rounded-full object-cover shrink-0"/>
                                        <div class="min-w-0">
                                            <div class="font-semibold text-sm text-slate-900 dark:text-white truncate"><?php echo e($property->owner->name); ?></div>
                                            <div class="text-xs text-slate-500 truncate"><?php echo e($property->owner->agency_name ?? ucfirst($property->owner->role)); ?></div>
                                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($property->owner->is_verified): ?>
                                                <div class="text-xs text-green-600 flex items-center gap-1 mt-0.5">
                                                    <i class="fa-solid fa-circle-check text-xs"></i> Verified
                                                </div>
                                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                        </div>
                                    </div>
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($property->owner->phone): ?>
                                        <a href="tel:<?php echo e($property->owner->phone); ?>"
                                           class="flex items-center gap-2 mt-3 text-sm text-slate-600 dark:text-slate-300 hover:text-orange-600 transition-colors">
                                            <i class="fa-solid fa-phone text-orange-400"></i> <?php echo e($property->owner->phone); ?>

                                        </a>
                                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                </div>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                            
                            <div class="mt-4 pt-4 border-t border-slate-100 dark:border-slate-700 grid grid-cols-2 gap-3 text-center text-xs text-slate-500">
                                <div>
                                    <i class="fa-solid fa-eye text-slate-300 block text-lg mb-1"></i><?php echo e(number_format($property->views_count)); ?>

                                    views
                                </div>
                                <div>
                                    <i class="fa-solid fa-heart text-slate-300 block text-lg mb-1"></i><?php echo e($property->favorites_count); ?>

                                    saved
                                </div>
                            </div>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </div>

                    
                    <div class="card p-4">
                        <p class="text-sm font-semibold text-slate-700 dark:text-slate-300 mb-3">Share this property</p>
                        <div class="flex gap-2">
                            <a href="https://www.facebook.com/sharer/sharer.php?u=<?php echo e(urlencode(request()->url())); ?>"
                               target="_blank"
                               class="flex-1 flex items-center justify-center gap-1.5 py-2 rounded-lg bg-blue-600 text-white text-xs font-medium hover:bg-blue-700 transition-colors">
                                <i class="fab fa-facebook-f"></i> Facebook
                            </a>
                            <a href="https://wa.me/?text=<?php echo e(urlencode($property->title.' '.request()->url())); ?>"
                               target="_blank"
                               class="flex-1 flex items-center justify-center gap-1.5 py-2 rounded-lg bg-green-500 text-white text-xs font-medium hover:bg-green-600 transition-colors">
                                <i class="fab fa-whatsapp"></i> WhatsApp
                            </a>
                            <button onclick="navigator.clipboard.writeText('<?php echo e(request()->url()); ?>').then(() => { this.innerHTML = '<i class=\'fa-solid fa-check\'></i>'; setTimeout(() => this.innerHTML = '<i class=\'fa-solid fa-link\'></i>', 2000) })"
                                    class="flex-1 flex items-center justify-center py-2 rounded-lg bg-slate-200 dark:bg-slate-700 text-slate-700 dark:text-slate-200 text-xs font-medium hover:bg-slate-300 dark:hover:bg-slate-600 transition-colors">
                                <i class="fa-solid fa-link"></i>
                            </button>
                        </div>
                    </div>

                </div>
            </div>

        </div>
    </div>

    <style>[x-cloak] {
            display: none !important;
        }</style>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\MyProjects\immotech-final\resources\views/properties/show.blade.php ENDPATH**/ ?>