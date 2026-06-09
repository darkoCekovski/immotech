<div>
<?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($submitted): ?>
<div class="text-center py-6">
    <i class="fa-solid fa-check-circle text-4xl text-green-500 mb-3"></i>
    <h4 class="font-semibold text-slate-900 dark:text-white"><?php echo e(__('app.message_sent')); ?></h4>
    <p class="text-sm text-slate-500 mt-1">The agent will contact you shortly.</p>
    <button wire:click="$set('submitted',false)" class="btn-ghost text-sm mt-3">Send another message</button>
</div>
<?php else: ?>
<form wire:submit="submit" class="space-y-3">
    <div class="grid grid-cols-2 gap-3">
        <div class="col-span-2">
            <select wire:model="type" class="select-field text-sm">
                <option value="info">ℹ️ Request information</option>
                <option value="visit">📅 Schedule a visit</option>
                <option value="offer">💰 Make an offer</option>
                <option value="other">✉️ Other</option>
            </select>
        </div>
        <div>
            <input wire:model="sender_name" type="text" placeholder="<?php echo e(__('app.your_name')); ?> *" class="input-field text-sm"/>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['sender_name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><p class="text-red-500 text-xs mt-1"><?php echo e($message); ?></p><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </div>
        <div>
            <input wire:model="sender_email" type="email" placeholder="<?php echo e(__('app.your_email')); ?> *" class="input-field text-sm"/>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['sender_email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><p class="text-red-500 text-xs mt-1"><?php echo e($message); ?></p><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </div>
        <div class="col-span-2">
            <input wire:model="sender_phone" type="tel" placeholder="<?php echo e(__('app.your_phone')); ?>" class="input-field text-sm"/>
        </div>
        <div class="col-span-2">
            <textarea wire:model="message" rows="3" placeholder="<?php echo e(__('app.your_message')); ?> *" class="input-field text-sm resize-none"></textarea>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['message'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><p class="text-red-500 text-xs mt-1"><?php echo e($message); ?></p><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </div>
    </div>
    <button type="submit" class="btn-primary w-full py-3" wire:loading.attr="disabled">
        <span wire:loading.remove><i class="fa-solid fa-paper-plane mr-1"></i> <?php echo e(__('app.send_message')); ?></span>
        <span wire:loading><i class="fa-solid fa-spinner fa-spin mr-1"></i> Sending...</span>
    </button>
    <p class="text-xs text-slate-400 text-center">Your data is protected and will not be shared.</p>
</form>
<?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
</div>
<?php /**PATH C:\MyProjects\immotech-final\resources\views/livewire/inquiry-form.blade.php ENDPATH**/ ?>