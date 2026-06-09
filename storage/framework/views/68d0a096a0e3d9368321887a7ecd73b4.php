<?php $__env->startSection('title', __('app.login')); ?>
<?php $__env->startSection('content'); ?>
<div class="min-h-screen bg-gradient-to-br from-slate-50 to-orange-50 dark:from-slate-900 dark:to-slate-800 flex items-center justify-center py-12 px-4">
<div class="w-full max-w-md">
    <div class="text-center mb-8">
        <a href="<?php echo e(route('home')); ?>" class="inline-flex items-center gap-2 mb-6">
            <div class="w-10 h-10 bg-orange-500 rounded-xl flex items-center justify-center text-white font-bold">IT</div>
            <span class="text-2xl font-bold">Immo<span class="text-orange-500">Tech</span></span>
        </a>
        <h1 class="text-2xl font-bold text-slate-900 dark:text-white"><?php echo e(__('app.login')); ?></h1>
        <p class="text-slate-500 mt-1">Welcome back! Sign in to your account.</p>
    </div>
    <div class="card p-8">
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($errors->any()): ?>
        <div class="bg-red-50 dark:bg-red-900/30 text-red-700 dark:text-red-300 rounded-xl p-3 mb-4 text-sm">
            <?php echo e($errors->first()); ?>

        </div>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        <form method="POST" action="<?php echo e(route('login.post')); ?>" class="space-y-4">
            <?php echo csrf_field(); ?>
            <div>
                <label class="block text-xs font-medium text-slate-500 mb-1">Email</label>
                <input type="email" name="email" value="<?php echo e(old('email')); ?>" required class="input-field" placeholder="you@example.com" autofocus/>
            </div>
            <div>
                <label class="block text-xs font-medium text-slate-500 mb-1">Password</label>
                <input type="password" name="password" required class="input-field" placeholder="••••••••"/>
            </div>
            <div class="flex items-center justify-between">
                <label class="flex items-center gap-2 cursor-pointer">
                    <input type="checkbox" name="remember" class="w-4 h-4 text-orange-500 rounded"/>
                    <span class="text-sm text-slate-600 dark:text-slate-300">Remember me</span>
                </label>
            </div>
            <button type="submit" class="btn-primary w-full py-3 text-base"><?php echo e(__('app.login')); ?></button>
        </form>
        <p class="text-center text-sm text-slate-500 mt-6">
            Don't have an account?
            <a href="<?php echo e(route('register')); ?>" class="text-orange-600 hover:underline font-medium"><?php echo e(__('app.register')); ?></a>
        </p>
        <div class="mt-4 pt-4 border-t border-slate-100 dark:border-slate-700 text-center text-xs text-slate-400">
            Demo: admin@immotech.com / password
        </div>
    </div>
</div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\MyProjects\immotech-final\resources\views/auth/login.blade.php ENDPATH**/ ?>