<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames((['transparent' => false]));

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

foreach (array_filter((['transparent' => false]), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars); ?>

<header
        x-data="{
        scrolled: window.scrollY > 40,
        mobileMenu: false,
        themeOpen: false,
        langOpen: false,
        userOpen: false,
        theme: localStorage.getItem('immotech_theme') || 'system'
    }"
        @scroll.window="scrolled = window.scrollY > 40"
        :class="(scrolled || !<?php echo e($transparent ? 'true' : 'false'); ?>)
        ? 'bg-white/95 dark:bg-slate-900/95 border-b border-slate-200 dark:border-slate-800 shadow-sm'
        : 'bg-transparent border-b border-white/10'"
        class="fixed top-0 left-0 right-0 z-50 backdrop-blur-md transition-all duration-300">

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between h-16">

            
            <a href="<?php echo e(route('home')); ?>" class="flex items-center gap-2 flex-shrink-0">
                <div class="w-8 h-8 bg-orange-500 rounded-lg flex items-center justify-center text-white font-bold text-sm shadow-md">
                    IT
                </div>
                <span class="font-bold text-xl"
                      :class="(scrolled || !<?php echo e($transparent ? 'true' : 'false'); ?>)
                          ? 'text-slate-900 dark:text-white'
                          : 'text-white'">
                    Immo<span class="text-orange-400">Tech</span>
                </span>
            </a>

            
            <nav class="hidden md:flex items-center gap-0.5">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = [
                    [route('properties.index', ['listing_type'=>'sale']),    __('app.buy')],
                    [route('properties.index', ['listing_type'=>'rental']),  __('app.rent')],
                    [route('properties.create'),                             __('app.sell')],
                    [route('valuations.create'),                             __('app.estimate')],
                ]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as [$href, $label]): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <a href="<?php echo e($href); ?>"
                       :class="(scrolled || !<?php echo e($transparent ? 'true' : 'false'); ?>)
                       ? 'text-slate-600 dark:text-slate-300 hover:text-orange-600 dark:hover:text-orange-400 hover:bg-slate-100 dark:hover:bg-slate-800'
                       : 'text-white/90 hover:text-white hover:bg-white/10'"
                       class="px-3 py-2 rounded-lg font-medium text-sm transition-all">
                        <?php echo e($label); ?>

                    </a>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </nav>

            
            <div class="flex items-center gap-1">

                
                <div class="relative hidden sm:block" @click.away="langOpen=false">
                    <button @click="langOpen=!langOpen"
                            :class="(scrolled || !<?php echo e($transparent ? 'true' : 'false'); ?>)
                ? 'text-slate-600 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800'
                : 'text-white/90 hover:bg-white/10'"
                            class="flex items-center gap-1.5 px-2.5 py-1.5 rounded-lg transition-all">
                        <span class="fi fi-<?php echo e(config('immo.supported_locales')[app()->getLocale()]['country_code'] ?? 'gb'); ?> fis rounded-sm text-base w-5 h-5 inline-block"></span>
                        <span class="text-xs font-semibold uppercase"><?php echo e(app()->getLocale()); ?></span>
                        <i class="fa-solid fa-chevron-down text-[10px] opacity-60 transition-transform duration-200"
                           :class="{'rotate-180': langOpen}"></i>
                    </button>

                    <div x-show="langOpen"
                         x-transition:enter="transition ease-out duration-150"
                         x-transition:enter-start="opacity-0 scale-95 -translate-y-1"
                         x-transition:enter-end="opacity-100 scale-100 translate-y-0"
                         x-transition:leave="transition ease-in duration-100"
                         x-transition:leave-end="opacity-0 scale-95"
                         class="absolute right-0 mt-2 w-52 bg-white dark:bg-slate-800 rounded-2xl shadow-2xl border border-slate-200 dark:border-slate-700 py-2 z-50 overflow-hidden">

                        <div class="px-4 pb-2 mb-1 border-b border-slate-100 dark:border-slate-700">
                            <p class="text-[10px] font-bold uppercase tracking-widest text-slate-400"><?php echo e(__('app.language')); ?></p>
                        </div>

                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = config('immo.supported_locales'); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $code => $info): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <button onclick="setLocale('<?php echo e($code); ?>')"
                                    class="w-full flex items-center gap-3 px-4 py-2.5 transition-colors
                       <?php echo e(app()->getLocale() === $code
                           ? 'bg-orange-50 dark:bg-orange-900/20 text-orange-600 dark:text-orange-400'
                           : 'text-slate-700 dark:text-slate-200 hover:bg-slate-50 dark:hover:bg-slate-700'); ?>">
            <span class="fi fi-<?php echo e($info['country_code']); ?> fis rounded-sm flex-shrink-0"
                  style="width:24px; height:24px; background-size:cover;"></span>
                                <span class="flex flex-col items-start min-w-0">
                <span class="text-sm font-semibold leading-tight"><?php echo e($info['native']); ?></span>
                <span class="text-xs opacity-50 leading-tight"><?php echo e($info['name']); ?></span>
            </span>
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(app()->getLocale() === $code): ?>
                                    <i class="fa-solid fa-check ml-auto text-orange-500 text-xs flex-shrink-0"></i>
                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            </button>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </div>
                </div>

                
                <div class="relative hidden sm:block" @click.away="themeOpen=false">
                    <button @click="themeOpen=!themeOpen"
                            :class="(scrolled || !<?php echo e($transparent ? 'true' : 'false'); ?>)
                                ? 'text-slate-600 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800'
                                : 'text-white/90 hover:bg-white/10'"
                            class="w-9 h-9 flex items-center justify-center rounded-lg transition-all">
                        <i class="fa-solid text-sm"
                           :class="{ 'fa-sun': theme==='light', 'fa-moon': theme==='dark', 'fa-circle-half-stroke': theme==='system' }"></i>
                    </button>
                    <div x-show="themeOpen" x-transition
                         class="absolute right-0 mt-2 w-40 bg-white dark:bg-slate-800 rounded-xl shadow-xl border border-slate-200 dark:border-slate-700 py-1 z-50">
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = ['light'=>['fa-sun',__('app.theme_light')],'dark'=>['fa-moon',__('app.theme_dark')],'system'=>['fa-circle-half-stroke',__('app.theme_system')]]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $t=>[$ic,$lbl]): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <button @click="theme='<?php echo e($t); ?>'; setTheme('<?php echo e($t); ?>'); themeOpen=false"
                                    class="w-full flex items-center gap-3 px-4 py-2 text-sm text-slate-700 dark:text-slate-200 hover:bg-slate-50 dark:hover:bg-slate-700 transition-colors">
                                <i class="fa-solid <?php echo e($ic); ?> w-4 text-slate-400"></i> <?php echo e($lbl); ?>

                                <i x-show="theme==='<?php echo e($t); ?>'"
                                   class="fa-solid fa-check ml-auto text-orange-500 text-xs"></i>
                            </button>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </div>
                </div>

                
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(auth()->guard()->check()): ?>
                    <div class="relative" @click.away="userOpen=false">
                        <button @click="userOpen=!userOpen"
                                class="flex items-center gap-2 rounded-full pl-1 pr-2 py-1 transition-all"
                                :class="(scrolled || !<?php echo e($transparent ? 'true' : 'false'); ?>)
                                ? 'hover:bg-slate-100 dark:hover:bg-slate-800'
                                : 'hover:bg-white/10'">
                            <img src="<?php echo e(auth()->user()->avatar_url); ?>" alt="<?php echo e(auth()->user()->name); ?>"
                                 class="w-8 h-8 rounded-full object-cover ring-2 ring-orange-400/60"/>
                            <span class="hidden sm:block text-sm font-medium max-w-[110px] truncate"
                                  :class="(scrolled || !<?php echo e($transparent ? 'true' : 'false'); ?>)
                                  ? 'text-slate-700 dark:text-slate-200'
                                  : 'text-white'">
                            <?php echo e(auth()->user()->name); ?>

                        </span>
                            <i class="fa-solid fa-chevron-down text-[10px] opacity-60 hidden sm:block"
                               :class="(scrolled || !<?php echo e($transparent ? 'true' : 'false'); ?>) ? 'text-slate-400' : 'text-white/70'"
                               :style="userOpen ? 'transform:rotate(180deg)' : ''"></i>
                        </button>
                        <div x-show="userOpen" x-transition
                             class="absolute right-0 mt-2 w-52 bg-white dark:bg-slate-800 rounded-xl shadow-xl border border-slate-200 dark:border-slate-700 py-1 z-50">
                            <div class="px-4 py-2.5 border-b border-slate-100 dark:border-slate-700">
                                <p class="text-sm font-semibold text-slate-900 dark:text-white truncate"><?php echo e(auth()->user()->name); ?></p>
                                <p class="text-xs text-slate-500 capitalize"><?php echo e(auth()->user()->role); ?></p>
                            </div>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = [
                                [route('dashboard'),               'fa-gauge',               __('app.dashboard')],
                                [route('properties.my-listings'),  'fa-list',                __('app.my_listings')],
                                [route('favorites'),               'fa-heart',               __('app.favorites')],
                            ]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as [$href, $icon, $lbl]): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <a href="<?php echo e($href); ?>"
                                   class="flex items-center gap-3 px-4 py-2 text-sm text-slate-700 dark:text-slate-200 hover:bg-slate-50 dark:hover:bg-slate-700 transition-colors">
                                    <i class="fa-solid <?php echo e($icon); ?> w-4 text-slate-400"></i> <?php echo e($lbl); ?>

                                </a>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            <div class="border-t border-slate-100 dark:border-slate-700 mt-1 pt-1">
                                <form method="POST" action="<?php echo e(route('logout')); ?>"><?php echo csrf_field(); ?>
                                    <button type="submit"
                                            class="w-full flex items-center gap-3 px-4 py-2 text-sm text-red-600 hover:bg-red-50 dark:hover:bg-red-900/20 transition-colors">
                                        <i class="fa-solid fa-right-from-bracket w-4"></i> <?php echo e(__('app.logout')); ?>

                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                <?php else: ?>
                    <a href="<?php echo e(route('login')); ?>"
                       :class="(scrolled || !<?php echo e($transparent ? 'true' : 'false'); ?>)
                       ? 'text-slate-600 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800'
                       : 'text-white/90 hover:bg-white/10'"
                       class="hidden sm:inline-flex items-center px-3 py-2 rounded-lg text-sm font-medium transition-all">
                        <?php echo e(__('app.login')); ?>

                    </a>
                    <a href="<?php echo e(route('register')); ?>" class="btn-primary text-sm hidden sm:inline-flex">
                        <?php echo e(__('app.register')); ?>

                    </a>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                
                <button @click="mobileMenu=!mobileMenu"
                        :class="(scrolled || !<?php echo e($transparent ? 'true' : 'false'); ?>)
                            ? 'text-slate-600 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800'
                            : 'text-white/90 hover:bg-white/10'"
                        class="md:hidden w-9 h-9 flex items-center justify-center rounded-lg transition-all ml-1">
                    <i class="fa-solid text-base" :class="mobileMenu ? 'fa-xmark' : 'fa-bars'"></i>
                </button>
            </div>
        </div>
    </div>

    
    <div x-show="mobileMenu"
         x-transition:enter="transition ease-out duration-200"
         x-transition:enter-start="opacity-0 -translate-y-2"
         x-transition:enter-end="opacity-100 translate-y-0"
         x-transition:leave="transition ease-in duration-150"
         x-transition:leave-end="opacity-0 -translate-y-2"
         class="md:hidden bg-white dark:bg-slate-900 border-t border-slate-200 dark:border-slate-800 px-4 py-4 space-y-1 shadow-lg">

        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = [
            [route('properties.index', ['listing_type'=>'sale']),   'fa-house',          __('app.buy')],
            [route('properties.index', ['listing_type'=>'rental']), 'fa-key',            __('app.rent')],
            [route('properties.create'),                            'fa-tag',            __('app.sell')],
            [route('valuations.create'),                            'fa-calculator',     __('app.estimate')],
        ]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as [$href, $icon, $lbl]): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <a href="<?php echo e($href); ?>" @click="mobileMenu=false"
               class="flex items-center gap-3 px-3 py-2.5 rounded-xl hover:bg-slate-100 dark:hover:bg-slate-800 text-slate-700 dark:text-slate-200 text-sm font-medium transition-colors">
                <i class="fa-solid <?php echo e($icon); ?> w-5 text-orange-500 text-center"></i> <?php echo e($lbl); ?>

            </a>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

        <div class="pt-3 border-t border-slate-200 dark:border-slate-700 grid grid-cols-2 gap-2">
            <select onchange="setLocale(this.value)" class="select-field text-sm">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = config('immo.supported_locales'); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $code => $info): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($code); ?>" <?php echo e(app()->getLocale()===$code ? 'selected' : ''); ?>>
                        <?php echo e(strtoupper($code)); ?> — <?php echo e($info['native']); ?>

                    </option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </select>
            <select x-data onchange="setTheme(this.value)" class="select-field text-sm">
                <option value="light" :selected="theme==='light'">☀️ <?php echo e(__('app.theme_light')); ?></option>
                <option value="dark" :selected="theme==='dark'">🌙 <?php echo e(__('app.theme_dark')); ?></option>
                <option value="system" :selected="theme==='system'">⚙️ <?php echo e(__('app.theme_system')); ?></option>
            </select>
        </div>

        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(auth()->guard()->check()): ?>
            <div class="pt-2 border-t border-slate-200 dark:border-slate-700 space-y-1">
                <a href="<?php echo e(route('dashboard')); ?>"
                   class="flex items-center gap-3 px-3 py-2.5 rounded-xl hover:bg-slate-100 dark:hover:bg-slate-800 text-sm text-slate-700 dark:text-slate-200 transition-colors">
                    <i class="fa-solid fa-gauge w-5 text-slate-400 text-center"></i> <?php echo e(__('app.dashboard')); ?>

                </a>
                <form method="POST" action="<?php echo e(route('logout')); ?>"><?php echo csrf_field(); ?>
                    <button type="submit"
                            class="w-full flex items-center gap-3 px-3 py-2.5 rounded-xl hover:bg-red-50 dark:hover:bg-red-900/20 text-sm text-red-600 transition-colors">
                        <i class="fa-solid fa-right-from-bracket w-5 text-center"></i> <?php echo e(__('app.logout')); ?>

                    </button>
                </form>
            </div>
        <?php else: ?>
            <div class="pt-2 border-t border-slate-200 dark:border-slate-700 flex gap-2">
                <a href="<?php echo e(route('login')); ?>"
                   class="btn-secondary flex-1 text-center text-sm py-2.5"><?php echo e(__('app.login')); ?></a>
                <a href="<?php echo e(route('register')); ?>"
                   class="btn-primary  flex-1 text-center text-sm py-2.5"><?php echo e(__('app.register')); ?></a>
            </div>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
    </div>
</header><?php /**PATH C:\MyProjects\immotech-final\resources\views/components/layout/header.blade.php ENDPATH**/ ?>