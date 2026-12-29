<div class="min-h-screen pt-28 pb-24">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        
        <div class="aurora-hero-mesh relative overflow-hidden rounded-3xl border border-white/15 p-8 text-alabaster shadow-2xl sm:p-11">
            <div class="aurora-orb absolute -right-14 -top-14 h-56 w-56 rounded-full bg-aurora-emerald/30"></div>
            <div class="relative z-10 flex flex-col justify-between gap-6 lg:flex-row lg:items-end">
                <div class="max-w-2xl">
                    <span class="rounded-full border border-white/20 bg-white/10 px-3.5 py-1 text-[10px] font-bold uppercase tracking-[0.24em] text-brass-light">
                        <?php echo e(($anyPropertyHasPool ?? true) ? 'Calcutta Kitchen · Tables · Poolside & Activities' : 'Calcutta Kitchen · Tables · Wellness & Activities'); ?>

                    </span>
                    <h1 class="mt-3 font-serif text-3xl font-semibold sm:text-5xl">
                        <?php echo e(($anyPropertyHasPool ?? true) ? 'Sanctuary Dining, Room & Poolside Service' : 'Sanctuary Dining, Room Service & Experiences'); ?>

                    </h1>
                    <p class="mt-2.5 text-sm leading-relaxed text-alabaster/80">
                        <?php echo e(($anyPropertyHasPool ?? true)
                            ? 'Order restaurant food with custom bread variants & stuffings directly to your Checked-In Room, Hostel Pod, Swimming Pool side, or Spa Lounge (post straight to Room Folio), reserve a standalone dining table, or book Swimming Pool & heritage experience slots.'
                            : 'Order restaurant food with custom bread variants & stuffings directly to your Checked-In Room, Hostel Pod, or Spa Lounge (post straight to Room Folio), reserve a standalone dining table, or book wellness & heritage experience slots.'); ?>

                    </p>
                </div>

                <div class="flex flex-wrap gap-2">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = [
                        'food' => ($selectedPropertyHasPool ?? true) ? 'Order Food & Room/Pool Service' : 'Order Food & Room Service',
                        'tables' => 'Book Restaurant Table',
                        'activities' => ($anyPropertyHasPool ?? true) ? 'Swimming Pool & Activities' : 'Wellness & Activities',
                    ]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $tKey => $tLabel): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                        <button
                            type="button"
                            wire:click="$set('activeTab', '<?php echo e($tKey); ?>')"
                            class="rounded-full px-5 py-2.5 text-xs font-bold uppercase tracking-wider transition <?php echo e($activeTab === $tKey ? 'btn-aurora-gold' : 'border border-white/25 bg-white/10 text-alabaster hover:bg-white/20'); ?>"
                        >
                            <?php echo e($tLabel); ?>

                        </button>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                </div>
            </div>
        </div>

        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($flashMessage): ?>
            <div class="mt-6 rounded-2xl border border-emerald-deep/25 bg-emerald-50 px-5 py-4 text-sm font-medium text-emerald-deep shadow-sm">
                <?php echo e($flashMessage); ?>

            </div>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($errorMessage): ?>
            <div class="mt-6 rounded-2xl border border-rose-500/25 bg-rose-50 px-5 py-4 text-sm font-medium text-rose-700 shadow-sm">
                <?php echo e($errorMessage); ?>

            </div>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($activeTab === 'food'): ?>
            <div class="mt-8 grid gap-8 lg:grid-cols-12">
                
                <div class="space-y-6 lg:col-span-8">
                    
                    <div class="glass-card space-y-3 rounded-2xl p-4">
                        <div class="flex flex-wrap items-center justify-between gap-3">
                            <div class="flex flex-wrap items-center gap-2">
                                <select wire:model.live="propertyId" class="rounded-xl border border-sandstone bg-white/80 px-3 py-2 text-xs font-semibold text-obsidian">
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $properties; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $prop): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                                        <option value="<?php echo e($prop->id); ?>"><?php echo e($prop->name); ?> (<?php echo e($prop->area); ?>)</option>
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                                </select>
                            </div>
                            <div class="flex flex-wrap gap-1.5 text-[11px] font-semibold">
                                <?php
                                    $dietChips = ['all' => 'All', 'veg' => 'Pure Veg', 'non_veg' => 'Non-Veg', 'hostel' => 'Hostel Café'];
                                    if ($selectedPropertyHasPool ?? true) {
                                        $dietChips['poolside'] = 'Poolside Ready';
                                    }
                                ?>
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $dietChips; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $dk => $dl): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                                    <button type="button" wire:click="$set('dietFilter', '<?php echo e($dk); ?>')" class="rounded-full px-3 py-1 transition <?php echo e($dietFilter === $dk ? 'bg-obsidian text-alabaster' : 'bg-linen text-obsidian/70 hover:bg-stone-warm'); ?>">
                                        <?php echo e($dl); ?>

                                    </button>
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                            </div>
                        </div>

                        
                        <div class="flex flex-wrap gap-2 border-t border-sandstone/60 pt-3 text-xs">
                            <button
                                type="button"
                                wire:click="$set('categorySlug', '')"
                                class="rounded-full px-3.5 py-1.5 font-semibold transition <?php echo e($categorySlug === '' ? 'bg-emerald-deep text-alabaster shadow-sm' : 'bg-linen text-obsidian/75 hover:bg-stone-warm'); ?>"
                            >
                                All Food Categories
                            </button>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                                <button
                                    type="button"
                                    wire:click="$set('categorySlug', '<?php echo e($cat->slug); ?>')"
                                    class="rounded-full px-3.5 py-1.5 font-semibold transition <?php echo e($categorySlug === $cat->slug ? 'bg-emerald-deep text-alabaster shadow-sm' : 'bg-linen text-obsidian/75 hover:bg-stone-warm'); ?>"
                                >
                                    <?php echo e($cat->name); ?>

                                </button>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                        </div>
                    </div>

                    
                    <div class="grid gap-5 sm:grid-cols-2">
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $menuItems; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $dish): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                            <?php
                                $qty = $dishCartQuantities[$dish->id] ?? 0;
                                $variants = is_array($dish->variants_json) ? $dish->variants_json : [];
                                $addons = is_array($dish->addons_json) ? $dish->addons_json : [];
                                $activeVariant = $selectedVariants[$dish->id] ?? ($variants[0]['name'] ?? null);
                                $activeAddons = $selectedAddons[$dish->id] ?? [];
                                $displayPrice = (float) $dish->price;
                                foreach ($variants as $vRow) {
                                    if (($vRow['name'] ?? '') === $activeVariant) {
                                        $displayPrice = (float) ($vRow['price'] ?? $displayPrice);
                                    }
                                }
                                foreach ($addons as $aRow) {
                                    if (in_array((string) ($aRow['name'] ?? ''), $activeAddons, true)) {
                                        $displayPrice += (float) ($aRow['price'] ?? 0);
                                    }
                                }
                            ?>
                            <div class="glass-card flex flex-col justify-between overflow-hidden rounded-3xl transition duration-300 hover:-translate-y-0.5 hover:shadow-xl">
                                <div>
                                    
                                    <div class="relative h-44 w-full overflow-hidden bg-linen">
                                        <img
                                            src="<?php echo e($dish->displayImageUrl()); ?>"
                                            alt="<?php echo e($dish->name); ?>"
                                            loading="lazy"
                                            class="h-full w-full object-cover transition duration-500 hover:scale-105"
                                        >
                                        <div class="absolute inset-x-3 top-3 flex flex-wrap items-center justify-between gap-2">
                                            <span class="rounded-full px-2.5 py-1 text-[10px] font-bold uppercase shadow-sm backdrop-blur-md <?php echo e(in_array($dish->dietary_type, ['veg', 'vegan'], true) ? 'bg-emerald-950/85 text-emerald-200' : 'bg-rose-950/85 text-rose-200'); ?>">
                                                ● <?php echo e(strtoupper($dish->dietary_type)); ?>

                                            </span>
                                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($dish->badge_text): ?>
                                                <span class="rounded-full bg-obsidian/85 px-2.5 py-1 text-[10px] font-bold text-brass-light backdrop-blur-md"><?php echo e($dish->badge_text); ?></span>
                                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                        </div>
                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($dish->category): ?>
                                            <span class="absolute bottom-2.5 left-3 rounded-lg bg-black/65 px-2.5 py-0.5 text-[10px] font-medium text-alabaster backdrop-blur-sm">
                                                <?php echo e($dish->category->name); ?>

                                            </span>
                                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                    </div>

                                    <div class="p-5 pb-3">
                                        <div class="flex items-start justify-between gap-2">
                                            <h3 class="font-serif text-xl font-bold text-obsidian"><?php echo e($dish->name); ?></h3>
                                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($dish->spice_level): ?>
                                                <span class="shrink-0 rounded bg-amber-500/15 px-2 py-0.5 text-[10px] font-semibold uppercase text-amber-800"><?php echo e($dish->spice_level); ?></span>
                                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                        </div>
                                        <p class="mt-1 text-xs leading-relaxed text-obsidian/70"><?php echo e($dish->description); ?></p>

                                        
                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!empty($variants)): ?>
                                            <div class="mt-3 rounded-2xl border border-sandstone/80 bg-linen/70 p-2.5">
                                                <p class="text-[10px] font-bold uppercase tracking-wider text-obsidian/70">Select Variant</p>
                                                <div class="mt-1.5 flex flex-wrap gap-1.5">
                                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $variants; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $vOpt): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                                                        <?php $vSelected = $activeVariant === ($vOpt['name'] ?? ''); ?>
                                                        <button
                                                            type="button"
                                                            wire:click="chooseVariant(<?php echo e($dish->id); ?>, '<?php echo e(addslashes((string) ($vOpt['name'] ?? ''))); ?>')"
                                                            class="rounded-xl border px-2.5 py-1 text-[11px] font-semibold transition <?php echo e($vSelected ? 'border-obsidian bg-obsidian text-alabaster shadow-sm' : 'border-sandstone bg-white text-obsidian/80 hover:border-obsidian'); ?>"
                                                        >
                                                            <?php echo e($vOpt['name'] ?? 'Option'); ?> · ₹<?php echo e(number_format((float) ($vOpt['price'] ?? $dish->price), 0)); ?>

                                                        </button>
                                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                                                </div>
                                            </div>
                                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                                        
                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!empty($addons)): ?>
                                            <div class="mt-2.5 rounded-2xl border border-brass/30 bg-brass/5 p-2.5">
                                                <p class="text-[10px] font-bold uppercase tracking-wider text-brass">Add Stuffing / Extras (Optional)</p>
                                                <div class="mt-1.5 flex flex-wrap gap-1.5">
                                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $addons; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $adOpt): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                                                        <?php
                                                            $adName = (string) ($adOpt['name'] ?? '');
                                                            $adChecked = in_array($adName, $activeAddons, true);
                                                        ?>
                                                        <button
                                                            type="button"
                                                            wire:click="toggleAddon(<?php echo e($dish->id); ?>, '<?php echo e(addslashes($adName)); ?>')"
                                                            class="rounded-xl border px-2.5 py-1 text-[11px] font-semibold transition <?php echo e($adChecked ? 'border-emerald-deep bg-emerald-deep text-alabaster' : 'border-sandstone bg-white text-obsidian/80 hover:border-emerald-deep'); ?>"
                                                        >
                                                            <?php echo e($adChecked ? '✓ ' : '+ '); ?><?php echo e($adName); ?> (₹<?php echo e(number_format((float) ($adOpt['price'] ?? 0), 0)); ?>)
                                                        </button>
                                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                                                </div>
                                            </div>
                                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                                        <div class="mt-3 flex flex-wrap gap-1.5 text-[10px] text-obsidian/60">
                                            <span>⏱ <?php echo e($dish->prep_minutes); ?>m</span>
                                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($dish->portion_size): ?><span>· <?php echo e($dish->portion_size); ?></span><?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($dish->calories): ?><span>· <?php echo e($dish->calories); ?> kcal</span><?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($dish->is_room_delivery_available): ?><span>· Room/Pod</span><?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($dish->is_poolside_available && ($selectedPropertyHasPool ?? true)): ?><span>· Poolside</span><?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                        </div>
                                    </div>
                                </div>

                                <div class="mx-5 mb-5 flex items-center justify-between border-t border-sandstone/60 pt-3">
                                    <div>
                                        <span class="font-mono text-lg font-bold text-obsidian">₹<?php echo e(number_format($displayPrice, 0)); ?></span>
                                        <span class="block text-[10px] text-obsidian/55">+ <?php echo e(number_format((float) $dish->tax_rate, 0)); ?>% GST</span>
                                    </div>

                                    <div class="flex items-center gap-2">
                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($qty > 0): ?>
                                            <span class="rounded-full bg-emerald-deep/15 px-2.5 py-1 font-mono text-[11px] font-bold text-emerald-deep"><?php echo e($qty); ?> in tray</span>
                                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                        <button type="button" wire:click="addToCart(<?php echo e($dish->id); ?>)" class="btn-aurora rounded-full px-4 py-2 text-xs font-bold uppercase tracking-wider">
                                            + Add Dish
                                        </button>
                                    </div>
                                </div>
                            </div>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                    </div>
                </div>

                
                <div class="space-y-5 lg:col-span-4">
                    <div class="glass-card rounded-3xl p-6 shadow-xl">
                        <p class="text-[10px] font-bold uppercase tracking-[0.22em] text-brass">Multi-Zone Delivery &amp; Folio Checkout</p>
                        <h2 class="mt-1 font-serif text-2xl font-bold text-obsidian">Your Dining Order</h2>

                        
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($eligibleStays->isNotEmpty()): ?>
                            <div class="mt-4 rounded-2xl border border-emerald-deep/25 bg-emerald-50/70 p-3.5 text-xs">
                                <label class="block text-[10px] font-bold uppercase tracking-wider text-emerald-deep">Checked-In / Confirmed Stay Detected</label>
                                <select wire:model.live="stayBookingId" class="mt-1.5 w-full rounded-xl border border-emerald-deep/25 bg-white px-3 py-2 font-mono text-xs">
                                    <option value="">Order as Dining Visitor / Non-Resident</option>
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $eligibleStays; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $es): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                                        <option value="<?php echo e($es['id']); ?>"><?php echo e($es['booking_number']); ?> · <?php echo e($es['unit_label']); ?> (<?php echo e($es['property_code']); ?>)</option>
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                                </select>
                            </div>
                        <?php else: ?>
                            <div class="mt-4 rounded-2xl border border-sandstone bg-linen/70 p-3.5 text-xs">
                                <p class="font-semibold text-obsidian">Staying with us? Link your Room / Hostel Pod</p>
                                <div class="mt-2 flex gap-2">
                                    <input type="text" wire:model="lookupBookingNumber" placeholder="Booking # (HCN-...)" class="w-1/2 rounded-xl border border-sandstone bg-white px-2.5 py-1.5 font-mono text-[11px]">
                                    <input type="text" wire:model="lookupPhone" placeholder="Phone" class="w-1/2 rounded-xl border border-sandstone bg-white px-2.5 py-1.5 font-mono text-[11px]">
                                </div>
                                <button type="button" wire:click="verifyStayReference" class="mt-2 text-[11px] font-bold text-aurora-indigo underline">
                                    Verify Stay for Room/Poolside Delivery &amp; Folio →
                                </button>
                            </div>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                        
                        <form wire:submit="submitFoodOrder" class="mt-4 space-y-3 text-xs">
                            <div>
                                <label class="mb-1 block font-semibold text-obsidian/75">Where should we serve you? *</label>
                                <select wire:model.live="deliveryZoneCode" class="w-full rounded-xl border border-sandstone bg-white px-3 py-2">
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $deliveryZones; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $zk => $zl): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                                        <option value="<?php echo e($zk); ?>"><?php echo e($zl); ?></option>
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                                </select>
                            </div>
                            <div>
                                <label class="mb-1 block font-semibold text-obsidian/75">
                                    <?php echo e(($selectedPropertyHasPool ?? true) ? 'Exact Room / Pod / Swimming Pool Lounger / Activity Spot' : 'Exact Room / Pod / Table / Activity Spot'); ?>

                                </label>
                                <input type="text" wire:model="deliveryLocationLabel" placeholder="<?php echo e(($selectedPropertyHasPool ?? true) ? 'e.g. Swimming Pool Lounger #4 / Room 101' : 'e.g. Room 101 / Courtyard Table #2'); ?>" class="w-full rounded-xl border border-sandstone bg-white px-3 py-2">
                            </div>

                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($stayBookingId === ''): ?>
                                <div class="grid grid-cols-2 gap-2">
                                    <input type="text" wire:model="foodGuestName" placeholder="Full Name *" class="rounded-xl border border-sandstone bg-white px-3 py-2">
                                    <input type="text" wire:model="foodGuestPhone" placeholder="Mobile *" class="rounded-xl border border-sandstone bg-white px-3 py-2 font-mono">
                                </div>
                                <input type="email" wire:model="foodGuestEmail" placeholder="Email for receipt" class="w-full rounded-xl border border-sandstone bg-white px-3 py-2">
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                            <div>
                                <label class="mb-1 block font-semibold text-obsidian/75">Payment Option</label>
                                <select wire:model="foodPaymentMode" class="w-full rounded-xl border border-sandstone bg-white px-3 py-2">
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($stayBookingId !== ''): ?>
                                        <option value="post_to_folio">Post to Room / Hostel Folio (Pay at Checkout)</option>
                                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                    <option value="upi">Instant UPI</option>
                                    <option value="pay_on_delivery">Pay on Delivery</option>
                                </select>
                            </div>

                            <input type="text" wire:model="foodNotes" placeholder="Spice level, allergies, poolside delivery notes..." class="w-full rounded-xl border border-sandstone bg-white px-3 py-2">

                            
                            <div class="rounded-2xl bg-obsidian p-4 text-alabaster">
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $cartItems; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $ci): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                                    <div class="border-b border-white/10 py-2 last:border-b-0">
                                        <div class="flex items-start justify-between gap-2 text-xs">
                                            <div class="min-w-0">
                                                <span class="font-semibold"><?php echo e($ci['item']->name); ?></span>
                                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!empty($ci['variant_name'])): ?>
                                                    <span class="block text-[10px] text-brass-light">Variant: <?php echo e($ci['variant_name']); ?></span>
                                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!empty($ci['addons_label'])): ?>
                                                    <span class="block text-[10px] text-emerald-300">+ <?php echo e($ci['addons_label']); ?></span>
                                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                            </div>
                                            <div class="flex shrink-0 items-center gap-1.5">
                                                <button type="button" wire:click="decrementCartLine('<?php echo e(addslashes($ci['key'])); ?>')" class="flex h-5 w-5 items-center justify-center rounded-full bg-white/15 text-xs hover:bg-white/30">−</button>
                                                <span class="w-4 text-center font-mono text-[11px]"><?php echo e($ci['qty']); ?></span>
                                                <button type="button" wire:click="incrementCartLine('<?php echo e(addslashes($ci['key'])); ?>')" class="flex h-5 w-5 items-center justify-center rounded-full bg-white/15 text-xs hover:bg-white/30">+</button>
                                                <span class="ml-1 font-mono text-xs">₹<?php echo e(number_format($ci['line_total'], 0)); ?></span>
                                            </div>
                                        </div>
                                    </div>
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                                    <p class="py-2 text-center text-xs text-alabaster/60">Add dishes from the menu to start your order.</p>
                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                <div class="mt-2 border-t border-white/15 pt-2 font-mono text-xs">
                                    <div class="flex justify-between text-alabaster/75"><span>Subtotal</span><span>₹<?php echo e(number_format($cartSubtotal, 2)); ?></span></div>
                                    <div class="flex justify-between text-alabaster/75"><span>GST (5%)</span><span>₹<?php echo e(number_format($cartTax, 2)); ?></span></div>
                                    <div class="mt-1 flex justify-between text-base font-bold text-brass-light"><span>Grand Total</span><span>₹<?php echo e(number_format($cartGrandTotal, 2)); ?></span></div>
                                </div>
                            </div>

                            <button type="submit" class="btn-aurora-gold w-full rounded-full py-3 text-xs font-bold uppercase tracking-widest">
                                Confirm Kitchen Order →
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        <?php elseif($activeTab === 'tables'): ?>
            
            <div class="mt-8 grid gap-8 lg:grid-cols-12">
                <div class="glass-card rounded-3xl p-8 lg:col-span-7">
                    <p class="text-[11px] font-bold uppercase tracking-[0.22em] text-brass">Walk-In &amp; Non-Resident Dining Welcome</p>
                    <h2 class="mt-1 font-serif text-3xl font-bold text-obsidian">Reserve a Restaurant Table</h2>
                    <p class="mt-1 text-xs text-obsidian/70">Book our Heritage Courtyard Veranda, Rooftop Terrace, Poolside Cabana, or Salt Lake Café — no hotel room stay required.</p>

                    <form wire:submit="submitTableBooking" class="mt-6 space-y-4 text-xs">
                        <div class="grid gap-4 sm:grid-cols-2">
                            <div>
                                <label class="mb-1 block font-semibold">Select Sanctuary Restaurant *</label>
                                <select wire:model.live="tablePropertyId" class="w-full rounded-xl border border-sandstone bg-white px-3.5 py-2.5">
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $properties; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $prop): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                                        <option value="<?php echo e($prop->id); ?>"><?php echo e($prop->name); ?> (<?php echo e($prop->area); ?>)</option>
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                                </select>
                            </div>
                            <div>
                                <label class="mb-1 block font-semibold">Seating Atmosphere *</label>
                                <select wire:model="tableSeatingZone" class="w-full rounded-xl border border-sandstone bg-white px-3.5 py-2.5">
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $seatingZones; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $zk => $zl): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                                        <option value="<?php echo e($zk); ?>"><?php echo e($zl); ?></option>
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                                </select>
                            </div>
                        </div>

                        <div class="grid gap-4 sm:grid-cols-3">
                            <div>
                                <label class="mb-1 block font-semibold">Date *</label>
                                <input type="date" wire:model="tableDate" class="w-full rounded-xl border border-sandstone bg-white px-3.5 py-2.5 font-mono">
                            </div>
                            <div>
                                <label class="mb-1 block font-semibold">Dining Slot *</label>
                                <select wire:model="tableSlot" class="w-full rounded-xl border border-sandstone bg-white px-3.5 py-2.5 font-mono">
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = ['12:30', '13:30', '18:30', '19:30', '20:30', '21:30']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $ts): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                                        <option value="<?php echo e($ts); ?>"><?php echo e($ts); ?></option>
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                                </select>
                            </div>
                            <div>
                                <label class="mb-1 block font-semibold">Guests *</label>
                                <input type="number" min="1" max="20" wire:model="tablePartySize" class="w-full rounded-xl border border-sandstone bg-white px-3.5 py-2.5 font-mono">
                            </div>
                        </div>

                        <div class="grid gap-4 sm:grid-cols-3">
                            <div>
                                <label class="mb-1 block font-semibold">Guest Name *</label>
                                <input type="text" wire:model="tableGuestName" class="w-full rounded-xl border border-sandstone bg-white px-3.5 py-2.5">
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['tableGuestName'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <span class="text-rose-600"><?php echo e($message); ?></span> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            </div>
                            <div>
                                <label class="mb-1 block font-semibold">Mobile *</label>
                                <input type="text" wire:model="tableGuestPhone" class="w-full rounded-xl border border-sandstone bg-white px-3.5 py-2.5 font-mono">
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['tableGuestPhone'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <span class="text-rose-600"><?php echo e($message); ?></span> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            </div>
                            <div>
                                <label class="mb-1 block font-semibold">Occasion</label>
                                <input type="text" wire:model="tableOccasion" placeholder="Birthday, Business..." class="w-full rounded-xl border border-sandstone bg-white px-3.5 py-2.5">
                            </div>
                        </div>

                        <input type="text" wire:model="tableRequests" placeholder="Candlelight setup, wheelchair table, highchair..." class="w-full rounded-xl border border-sandstone bg-white px-3.5 py-2.5">

                        <button type="submit" class="btn-aurora rounded-full px-7 py-3.5 text-xs font-bold uppercase tracking-widest">
                            Confirm Restaurant Table →
                        </button>
                    </form>
                </div>

                <div class="aurora-hero-mesh rounded-3xl p-8 text-alabaster lg:col-span-5">
                    <span class="rounded-full bg-white/15 px-3 py-1 text-[10px] font-bold uppercase tracking-[0.2em] text-brass-light">Instant Table Confirmation</span>
                    <h3 class="mt-4 font-serif text-2xl font-bold">Five Signature Atmospheres Across Kolkata</h3>
                    <ul class="mt-4 space-y-3 text-xs text-alabaster/80">
                        <li>• <strong>Courtyard Teak Veranda (Ballygunge)</strong> — Open-air heritage dining shaded by century-old trees.</li>
                        <li>• <strong>Swimming Poolside Cabanas</strong> — Order Gondhoraj fizz pitchers &amp; grill platters waterside.</li>
                        <li>• <strong>Sector V Hostel Café Commons</strong> — Productive all-day dining &amp; craft espresso booths.</li>
                    </ul>
                </div>
            </div>
        <?php elseif($activeTab === 'activities'): ?>
            
            <div class="mt-8 grid gap-8 lg:grid-cols-12">
                <div class="grid gap-5 sm:grid-cols-2 lg:col-span-7">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $activities; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $act): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                        <div class="glass-card flex flex-col justify-between rounded-3xl p-6 transition hover:-translate-y-0.5 hover:shadow-xl <?php echo e($selectedActivityId === $act->id ? 'ring-2 ring-emerald-deep' : ''); ?>">
                            <div>
                                <div class="flex items-center justify-between gap-2">
                                    <span class="rounded-full bg-indigo-500/10 px-3 py-0.5 text-[10px] font-bold uppercase text-indigo-800"><?php echo e(str_replace('_', ' ', $act->activity_type)); ?></span>
                                    <span class="font-mono text-[11px] text-obsidian/60"><?php echo e($act->property?->code); ?> · <?php echo e($act->duration_minutes); ?>m</span>
                                </div>
                                <h3 class="mt-3 font-serif text-xl font-bold text-obsidian"><?php echo e($act->name); ?></h3>
                                <p class="mt-1.5 text-xs leading-relaxed text-obsidian/70"><?php echo e($act->description); ?></p>
                                <p class="mt-2 text-[11px] font-semibold text-brass">Delivery Zone Linked: <?php echo e($act->zone_label); ?></p>
                            </div>

                            <div class="mt-4 flex items-center justify-between border-t border-sandstone/70 pt-3">
                                <div class="text-xs font-mono">
                                    <span class="font-bold text-obsidian">₹<?php echo e(number_format($act->price_per_person, 0)); ?>/visitor</span>
                                    <span class="block text-[10px] text-emerald-deep">In-House Guest: <?php echo e($act->checked_in_guest_price <= 0 ? 'COMPLIMENTARY' : '₹'.number_format($act->checked_in_guest_price, 0)); ?></span>
                                </div>
                                <button type="button" wire:click="selectActivity(<?php echo e($act->id); ?>)" class="btn-aurora rounded-full px-4 py-2 text-xs font-bold uppercase tracking-wider">
                                    <?php echo e($selectedActivityId === $act->id ? 'Selected ✓' : 'Select Slot'); ?>

                                </button>
                            </div>
                        </div>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                </div>

                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($selectedActivity): ?>
                    <div class="glass-card rounded-3xl p-6 shadow-xl lg:col-span-5 h-fit">
                        <p class="text-[10px] font-bold uppercase tracking-[0.22em] text-emerald-deep">Reserve Pool / Activity Slot</p>
                        <h2 class="mt-1 font-serif text-2xl font-bold text-obsidian"><?php echo e($selectedActivity->name); ?></h2>
                        <p class="text-xs text-obsidian/65"><?php echo e($selectedActivity->property?->name); ?> · <?php echo e($selectedActivity->operating_hours); ?></p>

                        <form wire:submit="submitActivityBooking" class="mt-5 space-y-3.5 text-xs">
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($eligibleStays->isNotEmpty()): ?>
                                <div>
                                    <label class="mb-1 block font-semibold text-emerald-deep">Link Active Stay (Unlocks Resident Tariff &amp; Folio Posting)</label>
                                    <select wire:model.live="activityStayBookingId" class="w-full rounded-xl border border-emerald-deep/25 bg-white px-3 py-2 font-mono">
                                        <option value="">Day Visitor Rate (₹<?php echo e(number_format($selectedActivity->price_per_person, 0)); ?>)</option>
                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $eligibleStays; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $es): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                                            <option value="<?php echo e($es['id']); ?>"><?php echo e($es['booking_number']); ?> · <?php echo e($es['unit_label']); ?> (<?php echo e($selectedActivity->checked_in_guest_price <= 0 ? 'Complimentary' : '₹'.number_format($selectedActivity->checked_in_guest_price, 0)); ?>)</option>
                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                                    </select>
                                </div>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                            <div class="grid grid-cols-2 gap-3">
                                <div>
                                    <label class="mb-1 block font-semibold">Date *</label>
                                    <input type="date" wire:model="activityDate" class="w-full rounded-xl border border-sandstone bg-white px-3 py-2 font-mono">
                                </div>
                                <div>
                                    <label class="mb-1 block font-semibold">Slot *</label>
                                    <select wire:model="activitySlot" class="w-full rounded-xl border border-sandstone bg-white px-3 py-2 font-mono">
                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = ($selectedActivity->slot_times_json ?? ['04:30 PM']); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $slot): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                                            <option value="<?php echo e($slot); ?>"><?php echo e($slot); ?></option>
                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                                    </select>
                                </div>
                            </div>

                            <div class="grid grid-cols-2 gap-3">
                                <div>
                                    <label class="mb-1 block font-semibold">Participants</label>
                                    <input type="number" min="1" max="<?php echo e($selectedActivity->capacity_per_slot); ?>" wire:model="activityParticipants" class="w-full rounded-xl border border-sandstone bg-white px-3 py-2 font-mono">
                                </div>
                                <div>
                                    <label class="mb-1 block font-semibold">Payment</label>
                                    <select wire:model="activityPaymentMode" class="w-full rounded-xl border border-sandstone bg-white px-3 py-2">
                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($activityStayBookingId !== ''): ?>
                                            <option value="post_to_folio">Post to Room Folio</option>
                                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                        <option value="upi">UPI Instant</option>
                                        <option value="pay_at_desk">Pay at Pool/Activity Desk</option>
                                    </select>
                                </div>
                            </div>

                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($activityStayBookingId === ''): ?>
                                <div class="grid grid-cols-2 gap-3">
                                    <input type="text" wire:model="activityGuestName" placeholder="Guest Name *" class="rounded-xl border border-sandstone bg-white px-3 py-2">
                                    <input type="text" wire:model="activityGuestPhone" placeholder="Mobile *" class="rounded-xl border border-sandstone bg-white px-3 py-2 font-mono">
                                </div>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                            <input type="text" wire:model="activityNotes" placeholder="Cabana preference, life-jacket size, poolside dining request..." class="w-full rounded-xl border border-sandstone bg-white px-3 py-2">

                            <button type="submit" class="btn-aurora-gold w-full rounded-full py-3 text-xs font-bold uppercase tracking-widest">
                                Issue Swimming Pool / Activity Pass →
                            </button>
                        </form>
                    </div>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </div>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
    </div>
</div>
<?php /**PATH C:\abhi_workspace\hcn_new1\hcn\Modules\DiningAndActivities\Resources\views/public-site/dining-and-activities-page.blade.php ENDPATH**/ ?>