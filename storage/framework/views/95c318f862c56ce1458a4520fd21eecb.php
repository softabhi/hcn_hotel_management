<div>
    <label for="property-switcher-select" class="mb-1.5 flex items-center justify-between text-[10px] font-semibold uppercase tracking-[0.2em] text-brass-light/85">
        <span>Active Property Scope</span>
        <span class="h-1.5 w-1.5 rounded-full bg-aurora-emerald"></span>
    </label>
    <select
        id="property-switcher-select"
        wire:model.live="selectedPropertyId"
        class="w-full rounded-xl border border-white/15 bg-white/10 px-3 py-2 text-xs font-medium text-alabaster backdrop-blur-md transition focus:border-brass-light focus:bg-midnight focus:outline-none"
    >
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($canUseGlobalScope): ?>
            <option value="" class="bg-midnight text-alabaster">All Properties (Consolidated)</option>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $properties; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $prop): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
            <option value="<?php echo e($prop->id); ?>" class="bg-midnight text-alabaster">
                <?php echo e($prop->code); ?> — <?php echo e($prop->name); ?>

            </option>
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
    </select>
</div>
<?php /**PATH C:\abhi_workspace\hcn_new1\hcn\resources\views/livewire/admin/property-switcher.blade.php ENDPATH**/ ?>