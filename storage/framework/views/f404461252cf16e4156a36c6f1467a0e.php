<footer class="bg-slate-900 dark:bg-slate-950 text-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8 mb-10">

            
            <div class="sm:col-span-2 lg:col-span-1">
                <a href="<?php echo e(route('home')); ?>" class="flex items-center gap-2 mb-4">
                    <div class="w-9 h-9 bg-orange-500 rounded-xl flex items-center justify-center font-bold shadow-md">IT</div>
                    <span class="font-bold text-xl">Immo<span class="text-orange-400">Tech</span></span>
                </a>
                <p class="text-slate-400 text-sm leading-relaxed mb-5">
                    Your trusted real estate platform across the Balkans — Macedonia, Greece, Serbia, Croatia and more.
                </p>
                <div class="flex gap-2">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = [
                        ['fab fa-facebook-f',  '#'],
                        ['fab fa-instagram',   '#'],
                        ['fab fa-linkedin-in', '#'],
                        ['fab fa-youtube',     '#'],
                    ]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as [$icon, $href]): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <a href="<?php echo e($href); ?>"
                           class="w-9 h-9 rounded-xl bg-slate-800 hover:bg-orange-500 flex items-center justify-center transition-colors">
                            <i class="<?php echo e($icon); ?> text-sm"></i>
                        </a>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </div>
            </div>

            
            <div>
                <h4 class="font-semibold text-sm uppercase tracking-wider text-slate-300 mb-4">Properties</h4>
                <ul class="space-y-2.5 text-sm">
                    <li><a href="<?php echo e(route('properties.index', ['listing_type'=>'sale'])); ?>"    class="text-slate-400 hover:text-orange-400 transition-colors"><?php echo e(__('app.for_sale')); ?></a></li>
                    <li><a href="<?php echo e(route('properties.index', ['listing_type'=>'rental'])); ?>"  class="text-slate-400 hover:text-orange-400 transition-colors"><?php echo e(__('app.for_rent')); ?></a></li>
                    <li><a href="<?php echo e(route('properties.index', ['listing_type'=>'purchase_request'])); ?>" class="text-slate-400 hover:text-orange-400 transition-colors"><?php echo e(__('app.purchase_requests')); ?></a></li>
                    <li><a href="<?php echo e(route('properties.create')); ?>"                             class="text-slate-400 hover:text-orange-400 transition-colors"><?php echo e(__('app.new_listing')); ?></a></li>
                </ul>
            </div>

            
            <div>
                <h4 class="font-semibold text-sm uppercase tracking-wider text-slate-300 mb-4">Services</h4>
                <ul class="space-y-2.5 text-sm">
                    <li><a href="<?php echo e(route('valuations.create')); ?>" class="text-slate-400 hover:text-orange-400 transition-colors"><?php echo e(__('app.estimate')); ?></a></li>
                    <li><a href="#" class="text-slate-400 hover:text-orange-400 transition-colors">Mortgage Calculator</a></li>
                    <li><a href="#" class="text-slate-400 hover:text-orange-400 transition-colors">Market Reports</a></li>
                    <li><a href="#" class="text-slate-400 hover:text-orange-400 transition-colors">Find an Agent</a></li>
                </ul>
            </div>

            
            <div>
                <h4 class="font-semibold text-sm uppercase tracking-wider text-slate-300 mb-4">Company</h4>
                <ul class="space-y-2.5 text-sm">
                    <li><a href="#" class="text-slate-400 hover:text-orange-400 transition-colors"><?php echo e(__('app.footer_about')); ?></a></li>
                    <li><a href="#" class="text-slate-400 hover:text-orange-400 transition-colors"><?php echo e(__('app.footer_contact')); ?></a></li>
                    <li><a href="#" class="text-slate-400 hover:text-orange-400 transition-colors"><?php echo e(__('app.footer_privacy')); ?></a></li>
                    <li><a href="#" class="text-slate-400 hover:text-orange-400 transition-colors"><?php echo e(__('app.footer_terms')); ?></a></li>
                </ul>
            </div>
        </div>

        
        <div class="border-t border-slate-800 pt-6 pb-4">
            <p class="text-xs text-slate-500 text-center mb-3">Serving properties across</p>
            <div class="flex flex-wrap justify-center gap-x-6 gap-y-2 text-xs text-slate-500">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = config('immo.balkan_countries'); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <a href="<?php echo e(route('properties.index', ['country' => $key])); ?>" class="hover:text-orange-400 transition-colors"><?php echo e($label); ?></a>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </div>
        </div>

        
        <div class="border-t border-slate-800 pt-5 flex flex-col sm:flex-row items-center justify-between gap-4">
            <p class="text-xs text-slate-500">
                <?php echo e(str_replace(':year', date('Y'), __('app.footer_copyright'))); ?>

            </p>

            <div class="flex items-center flex-wrap gap-2 justify-center">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = config('immo.supported_locales'); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $code => $info): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <button onclick="setLocale('<?php echo e($code); ?>')"
                            title="<?php echo e($info['native']); ?> — <?php echo e($info['name']); ?>"
                            class="transition-all duration-200 hover:scale-125 rounded-md overflow-hidden
                       <?php echo e(app()->getLocale() === $code
                           ? 'ring-2 ring-orange-400 ring-offset-2 ring-offset-slate-900 scale-110'
                           : 'opacity-60 hover:opacity-100'); ?>"
                            style="width:28px; height:20px;">
            <span class="fi fi-<?php echo e($info['country_code']); ?> block w-full h-full"
                  style="background-size:cover; border-radius:2px;"></span>
                    </button>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </div>
        </div>

    </div>
</footer><?php /**PATH C:\MyProjects\immotech-final\resources\views/components/layout/footer.blade.php ENDPATH**/ ?>