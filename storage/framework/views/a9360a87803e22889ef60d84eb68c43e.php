<div class="space-y-6" wire:poll.15s>
    <div class="flex flex-col justify-between gap-4 border-b border-sandstone pb-5 sm:flex-row sm:items-end">
        <div>
            <p class="text-[11px] font-semibold uppercase tracking-[0.22em] text-emerald-deep">Steward &amp; Room-Service Running Order Terminal</p>
            <h1 class="mt-1 font-serif text-3xl font-semibold text-obsidian">Table &amp; Room Order POS (KOT + 80mm Bill)</h1>
            <p class="mt-1 text-sm text-obsidian/70">Take orders from any Restaurant Table or Room, append extra items anytime via Add-On KOTs, apply % / ₹ discounts, and print 80mm bills.</p>
        </div>

        <div class="flex flex-wrap items-center gap-2.5 text-xs">
            <select wire:model.live="propertyId" class="rounded-xl border border-sandstone bg-alabaster px-3.5 py-2 font-semibold text-obsidian focus:border-brass focus:outline-none">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $properties; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $prop): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                    <option value="<?php echo e($prop->id); ?>"><?php echo e($prop->code); ?> — <?php echo e($prop->name); ?></option>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
            </select>
        </div>
    </div>

    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($flashMessage): ?>
        <div class="flex flex-wrap items-center justify-between gap-3 rounded-2xl border border-emerald-deep/30 bg-emerald-deep/10 px-4 py-3 text-xs font-semibold text-emerald-deep">
            <span><?php echo e($flashMessage); ?></span>
            <div class="flex flex-wrap gap-2">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($lastKotPrintId): ?>
                    <a href="<?php echo e(route('admin.dining-activities.kot.print', $lastKotPrintId)); ?>" target="_blank" class="rounded-lg bg-obsidian px-3 py-1.5 font-mono text-[11px] text-alabaster hover:bg-brass hover:text-obsidian">
                        🖨 Print 80mm KOT ↗
                    </a>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($lastBillOrderId): ?>
                    <a href="<?php echo e(route('admin.dining-activities.order.print-bill', $lastBillOrderId)); ?>" target="_blank" class="rounded-lg bg-emerald-deep px-3 py-1.5 font-mono text-[11px] text-white hover:bg-obsidian">
                        🖨 Print 80mm Thermal Bill ↗
                    </a>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </div>
        </div>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($errorMessage): ?>
        <div class="rounded-2xl border border-rose-500/35 bg-rose-500/10 px-4 py-3 text-xs font-semibold text-rose-700">
            <?php echo e($errorMessage); ?>

        </div>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

    
    <div class="grid gap-6 lg:grid-cols-12">
        
        <div class="space-y-4 lg:col-span-7">
            <div class="flex flex-wrap items-center justify-between gap-3 rounded-2xl border border-sandstone bg-alabaster p-4">
                <div class="flex flex-wrap gap-1.5 text-xs">
                    <button type="button" wire:click="$set('categoryFilter', '')" class="rounded-full px-3 py-1.5 font-semibold <?php echo e($categoryFilter === '' ? 'bg-obsidian text-alabaster' : 'border border-sandstone bg-white text-obsidian'); ?>">
                        All Dishes
                    </button>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                        <button type="button" wire:click="$set('categoryFilter', '<?php echo e($cat->id); ?>')" class="rounded-full px-3 py-1.5 font-semibold <?php echo e((string) $categoryFilter === (string) $cat->id ? 'bg-obsidian text-alabaster' : 'border border-sandstone bg-white text-obsidian'); ?>">
                            <?php echo e($cat->name); ?>

                        </button>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                </div>
                <input type="search" wire:model.live.debounce.200ms="dishSearch" placeholder="Search roti, thali, prawns, tea..." class="w-full rounded-xl border border-sandstone bg-white px-3.5 py-2 text-xs sm:w-60 focus:border-brass focus:outline-none">
            </div>

            
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($configuringDish): ?>
                <div class="rounded-3xl border-2 border-aurora-indigo bg-white p-5 shadow-lg">
                    <div class="flex items-start justify-between gap-3">
                        <div>
                            <span class="text-[10px] font-bold uppercase tracking-widest text-aurora-indigo">Customize Variant &amp; Stuffing</span>
                            <h3 class="font-serif text-xl font-bold text-obsidian"><?php echo e($configuringDish->name); ?></h3>
                        </div>
                        <button type="button" wire:click="$set('configuringDishId', 0)" class="rounded-lg px-2 py-1 text-xs font-semibold text-obsidian/60 hover:bg-linen">✕ Cancel</button>
                    </div>

                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!empty($configuringDish->variants_json)): ?>
                        <div class="mt-3">
                            <label class="block text-[11px] font-bold uppercase tracking-wider text-obsidian/70">Select Variant</label>
                            <div class="mt-1.5 flex flex-wrap gap-2">
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $configuringDish->variants_json; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $v): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                                    <button type="button" wire:click="$set('configVariant', '<?php echo e($v['name']); ?>')" class="rounded-xl border px-3 py-1.5 text-xs font-semibold <?php echo e($configVariant === ($v['name'] ?? '') ? 'border-obsidian bg-obsidian text-alabaster' : 'border-sandstone bg-linen text-obsidian'); ?>">
                                        <?php echo e($v['name']); ?> · ₹<?php echo e(number_format((float) ($v['price'] ?? $configuringDish->price), 0)); ?>

                                    </button>
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                            </div>
                        </div>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!empty($configuringDish->addons_json)): ?>
                        <div class="mt-3">
                            <label class="block text-[11px] font-bold uppercase tracking-wider text-obsidian/70">Extra Stuffings / Toppings (Optional)</label>
                            <div class="mt-1.5 flex flex-wrap gap-2">
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $configuringDish->addons_json; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $ad): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                                    <label class="inline-flex cursor-pointer items-center gap-1.5 rounded-xl border border-sandstone bg-linen px-3 py-1.5 text-xs font-medium text-obsidian">
                                        <input type="checkbox" wire:model="configAddons" value="<?php echo e($ad['name']); ?>" class="rounded text-emerald-deep">
                                        <span>+ <?php echo e($ad['name']); ?> (₹<?php echo e(number_format((float) ($ad['price'] ?? 0), 0)); ?>)</span>
                                    </label>
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                            </div>
                        </div>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                    <div class="mt-4 grid gap-3 sm:grid-cols-12">
                        <div class="sm:col-span-3">
                            <label class="block text-[10px] font-bold uppercase text-obsidian/65">Quantity</label>
                            <input type="number" min="1" max="30" wire:model="configQty" class="mt-1 w-full rounded-xl border border-sandstone bg-linen px-3 py-2 font-mono text-xs">
                        </div>
                        <div class="sm:col-span-6">
                            <label class="block text-[10px] font-bold uppercase text-obsidian/65">Chef Note (Less spicy, jain, crisp...)</label>
                            <input type="text" wire:model="configNotes" placeholder="Optional kitchen note" class="mt-1 w-full rounded-xl border border-sandstone bg-linen px-3 py-2 text-xs">
                        </div>
                        <div class="flex items-end sm:col-span-3">
                            <button type="button" wire:click="commitDishToCart" class="w-full rounded-xl bg-emerald-deep px-4 py-2 text-xs font-bold text-white hover:bg-obsidian">
                                + Add to Order
                            </button>
                        </div>
                    </div>
                </div>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

            
            <div class="grid gap-3 sm:grid-cols-2 xl:grid-cols-3">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $dishes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $dish): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                    <button type="button" wire:click="openDishConfigurator(<?php echo e($dish->id); ?>)" class="group flex flex-col justify-between rounded-2xl border border-sandstone bg-alabaster p-3.5 text-left shadow-xs transition hover:-translate-y-0.5 hover:border-aurora-indigo">
                        <div>
                            <div class="flex items-start justify-between gap-2">
                                <span class="rounded-md px-1.5 py-0.5 text-[9px] font-bold uppercase <?php echo e($dish->dietary_type === 'non_veg' ? 'bg-rose-500/15 text-rose-700' : 'bg-emerald-500/15 text-emerald-800'); ?>">
                                    <?php echo e(str_replace('_', ' ', $dish->dietary_type)); ?>

                                </span>
                                <span class="font-mono text-sm font-bold text-obsidian">₹<?php echo e(number_format((float) $dish->price, 0)); ?></span>
                            </div>
                            <p class="mt-2 font-serif text-base font-bold leading-snug text-obsidian group-hover:text-aurora-indigo"><?php echo e($dish->name); ?></p>
                            <p class="mt-0.5 text-[10px] text-obsidian/55"><?php echo e($dish->category?->name); ?> · ~<?php echo e($dish->prep_minutes); ?>m</p>
                        </div>
                        <div class="mt-3 flex items-center justify-between border-t border-sandstone/60 pt-2 text-[10px]">
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!empty($dish->variants_json) || !empty($dish->addons_json)): ?>
                                <span class="font-semibold text-aurora-indigo">Variants / Stuffings →</span>
                            <?php else: ?>
                                <span class="font-semibold text-emerald-deep">1-Tap Add +</span>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </div>
                    </button>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
            </div>
        </div>

        
        <div class="space-y-4 lg:col-span-5">
            <div class="rounded-3xl border border-sandstone bg-alabaster p-5 shadow-sm">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($appendTargetOrder): ?>
                    <div class="mb-4 rounded-2xl border-2 border-aurora-indigo bg-aurora-indigo/10 p-3.5 text-xs">
                        <div class="flex items-center justify-between gap-2">
                            <span class="font-bold uppercase tracking-wider text-aurora-indigo">⚡ Appending to Running Order</span>
                            <button type="button" wire:click="cancelAppendMode" class="rounded-lg bg-white px-2.5 py-1 text-[11px] font-semibold text-obsidian hover:bg-rose-50">
                                Switch to New Order ✕
                            </button>
                        </div>
                        <p class="mt-1 font-serif text-lg font-bold text-obsidian"><?php echo e($appendTargetOrder->order_number); ?> · <?php echo e($appendTargetOrder->delivery_location_label); ?></p>
                        <p class="text-[11px] text-obsidian/70">Current Running Total: ₹<?php echo e(number_format((float) $appendTargetOrder->total_amount, 2)); ?> · Guest: <?php echo e($appendTargetOrder->guest_name); ?></p>
                    </div>
                <?php else: ?>
                    <div class="flex gap-1.5 rounded-2xl bg-linen p-1 text-xs font-semibold">
                        <button type="button" wire:click="setOrderSource('table')" class="flex-1 rounded-xl px-3 py-2 transition <?php echo e($orderSource === 'table' ? 'bg-obsidian text-alabaster shadow-xs' : 'text-obsidian/75 hover:text-obsidian'); ?>">
                            🍽 Restaurant Table
                        </button>
                        <button type="button" wire:click="setOrderSource('room')" class="flex-1 rounded-xl px-3 py-2 transition <?php echo e($orderSource === 'room' ? 'bg-obsidian text-alabaster shadow-xs' : 'text-obsidian/75 hover:text-obsidian'); ?>">
                            🛏 Room / Pod
                        </button>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($selectedPropertyHasPool ?? true): ?>
                            <button type="button" wire:click="setOrderSource('poolside')" class="flex-1 rounded-xl px-3 py-2 transition <?php echo e($orderSource === 'poolside' ? 'bg-obsidian text-alabaster shadow-xs' : 'text-obsidian/75 hover:text-obsidian'); ?>">
                                🏊 Poolside
                            </button>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </div>

                    <div class="mt-4 space-y-3 text-xs">
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($orderSource === 'table'): ?>
                            <div>
                                <label class="block text-[10px] font-bold uppercase tracking-wider text-obsidian/70">Select Restaurant Table</label>
                                <select wire:model.live="selectedTableId" class="mt-1 w-full rounded-xl border border-sandstone bg-white px-3 py-2.5 font-semibold text-obsidian">
                                    <option value="">Choose Table...</option>
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $tables; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $tb): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                                        <option value="<?php echo e($tb->id); ?>"><?php echo e($tb->table_code); ?> — <?php echo e($tb->name); ?> (<?php echo e($tb->capacity); ?> pax)</option>
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                                </select>
                            </div>
                        <?php elseif($orderSource === 'room'): ?>
                            <div>
                                <label class="block text-[10px] font-bold uppercase tracking-wider text-obsidian/70">Checked-In Resident Stay (Recommended for Room Folio)</label>
                                <select wire:model.live="selectedStayBookingId" class="mt-1 w-full rounded-xl border border-sandstone bg-white px-3 py-2.5 font-semibold text-obsidian">
                                    <option value="">Select Checked-In Guest / Stay...</option>
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $activeStays; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $st): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                                        <?php
                                            $al = $st->items->first();
                                            $uLbl = $al?->bed ? 'Pod '.$al->bed->bed_code : ($al?->room ? 'Room '.$al->room->room_number : 'Unassigned');
                                        ?>
                                        <option value="<?php echo e($st->id); ?>"><?php echo e($uLbl); ?> · <?php echo e($st->guest?->full_name); ?> (#<?php echo e($st->booking_number); ?>)</option>
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                                </select>
                            </div>
                            <div>
                                <label class="block text-[10px] font-bold uppercase tracking-wider text-obsidian/70">Or Pick Physical Room Directly</label>
                                <select wire:model.live="selectedRoomId" class="mt-1 w-full rounded-xl border border-sandstone bg-white px-3 py-2 text-obsidian">
                                    <option value="">Optional Room Override...</option>
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $rooms; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $rm): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                                        <option value="<?php echo e($rm->id); ?>">Room <?php echo e($rm->room_number); ?></option>
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                                </select>
                            </div>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                        <div>
                            <label class="block text-[10px] font-bold uppercase tracking-wider text-obsidian/70">Exact Table / Room / Spot Label *</label>
                            <input type="text" wire:model="locationLabel" placeholder="e.g. Table MUK-T01 or Room 101" class="mt-1 w-full rounded-xl border border-sandstone bg-white px-3 py-2 font-semibold text-obsidian">
                        </div>

                        <div class="grid gap-2.5 sm:grid-cols-2">
                            <input type="text" wire:model="guestName" placeholder="Guest Name (optional)" class="rounded-xl border border-sandstone bg-white px-3 py-2 text-obsidian">
                            <input type="text" wire:model="guestPhone" placeholder="Guest Phone (optional)" class="rounded-xl border border-sandstone bg-white px-3 py-2 font-mono text-obsidian">
                        </div>
                    </div>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                
                <div class="mt-4 border-t border-sandstone pt-4">
                    <div class="flex items-center justify-between text-xs">
                        <span class="font-bold uppercase tracking-wider text-obsidian">KOT Cart (<?php echo e(count($cart)); ?> item<?php echo e(count($cart) === 1 ? '' : 's'); ?>)</span>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!empty($cart)): ?>
                            <button type="button" wire:click="clearCart" class="text-[11px] font-semibold text-rose-600 hover:underline">Clear Cart</button>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </div>

                    <div class="mt-2.5 space-y-2">
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $cart; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $idx => $line): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                            <div class="flex items-center justify-between gap-2 rounded-xl border border-sandstone/80 bg-white px-3 py-2 text-xs">
                                <div class="min-w-0">
                                    <p class="truncate font-bold text-obsidian"><?php echo e($line['name']); ?></p>
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($line['variant_name'] !== ''): ?>
                                        <p class="text-[10px] font-semibold text-aurora-indigo"><?php echo e($line['variant_name']); ?></p>
                                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!empty($line['selected_addons'])): ?>
                                        <p class="text-[10px] text-emerald-deep">+ <?php echo e(implode(', ', $line['selected_addons'])); ?></p>
                                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($line['notes'] !== ''): ?>
                                        <p class="text-[10px] italic text-amber-800">Note: <?php echo e($line['notes']); ?></p>
                                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                </div>
                                <div class="flex shrink-0 items-center gap-1.5">
                                    <button type="button" wire:click="adjustCartQty(<?php echo e($idx); ?>, -1)" class="h-6 w-6 rounded-lg border border-sandstone bg-linen font-mono font-bold">−</button>
                                    <span class="w-5 text-center font-mono font-bold"><?php echo e($line['quantity']); ?></span>
                                    <button type="button" wire:click="adjustCartQty(<?php echo e($idx); ?>, 1)" class="h-6 w-6 rounded-lg border border-sandstone bg-linen font-mono font-bold">+</button>
                                    <span class="ml-1 w-14 text-right font-mono font-semibold text-obsidian">₹<?php echo e(number_format(($line['unit_price'] + $line['addons_price']) * $line['quantity'], 0)); ?></span>
                                </div>
                            </div>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                            <p class="rounded-xl border border-dashed border-sandstone bg-white/60 px-4 py-5 text-center text-xs text-obsidian/55">
                                Tap any dish on the left to build a Table or Room KOT.
                            </p>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </div>

                    <input type="text" wire:model="orderInstructions" placeholder="Kitchen KOT note (e.g. Rush starter, serve warm, room bell gentle)..." class="mt-3 w-full rounded-xl border border-sandstone bg-white px-3 py-2 text-xs">

                    <div class="mt-3 flex items-center justify-between text-sm font-bold text-obsidian">
                        <span>Cart Subtotal (Excl. 5% GST)</span>
                        <span class="font-mono text-base">₹<?php echo e(number_format($cartSubtotal, 2)); ?></span>
                    </div>

                    <button type="button" wire:click="submitOrderOrAppend" class="btn-aurora mt-3 w-full rounded-2xl px-5 py-3 text-xs font-bold uppercase tracking-wider text-white">
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($appendTargetOrder): ?>
                            ⚡ Fire Add-On KOT to <?php echo e($appendTargetOrder->order_number); ?>

                        <?php else: ?>
                            🔥 Fire Initial KOT &amp; Open Running Order
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </button>
                </div>
            </div>
        </div>
    </div>

    
    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($billingOrder): ?>
        <div class="rounded-3xl border-2 border-emerald-deep bg-white p-6 shadow-xl">
            <div class="flex flex-wrap items-start justify-between gap-4 border-b border-sandstone pb-4">
                <div>
                    <span class="text-[10px] font-bold uppercase tracking-widest text-emerald-deep">Final F&amp;B Bill Generation &amp; Discount</span>
                    <h2 class="font-serif text-2xl font-bold text-obsidian">Settle Order <?php echo e($billingOrder->order_number); ?> — <?php echo e($billingOrder->delivery_location_label); ?></h2>
                    <p class="text-xs text-obsidian/65">Subtotal ₹<?php echo e(number_format((float) $billingOrder->subtotal_amount, 2)); ?> · Tax ₹<?php echo e(number_format((float) $billingOrder->tax_amount, 2)); ?> · Current Total ₹<?php echo e(number_format((float) $billingOrder->total_amount, 2)); ?></p>
                </div>
                <button type="button" wire:click="cancelBillSettlement" class="rounded-xl border border-sandstone px-3 py-1.5 text-xs font-semibold text-obsidian hover:bg-linen">Close ✕</button>
            </div>

            <div class="mt-4 grid gap-4 sm:grid-cols-2 lg:grid-cols-4 text-xs">
                <div>
                    <label class="block font-bold uppercase tracking-wider text-obsidian/70">Payment / Folio Settlement</label>
                    <select wire:model="billPaymentMode" class="mt-1 w-full rounded-xl border border-sandstone bg-linen px-3 py-2.5 font-semibold text-obsidian">
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($billingOrder->stay_booking_id): ?>
                            <option value="post_to_folio">Post to Room Stay Folio (#<?php echo e($billingOrder->stayBooking?->booking_number); ?>)</option>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        <option value="upi">UPI QR / Instant Collect</option>
                        <option value="cash">Cash Counter Settlement</option>
                        <option value="card">POS Card Machine</option>
                    </select>
                </div>

                <div>
                    <label class="block font-bold uppercase tracking-wider text-obsidian/70">Discount Type</label>
                    <select wire:model.live="billDiscountType" class="mt-1 w-full rounded-xl border border-sandstone bg-linen px-3 py-2.5 font-semibold text-obsidian">
                        <option value="none">No Discount</option>
                        <option value="percentage">Percentage (%)</option>
                        <option value="fixed">Fixed Amount (₹)</option>
                    </select>
                </div>

                <div>
                    <label class="block font-bold uppercase tracking-wider text-obsidian/70">Discount Value (<?php echo e($billDiscountType === 'percentage' ? '%' : '₹'); ?>)</label>
                    <input type="number" step="0.01" min="0" wire:model="billDiscountValue" <?php if($billDiscountType === 'none'): echo 'disabled'; endif; ?> class="mt-1 w-full rounded-xl border border-sandstone bg-linen px-3 py-2.5 font-mono font-semibold text-obsidian disabled:opacity-50">
                </div>

                <div>
                    <label class="block font-bold uppercase tracking-wider text-obsidian/70">Discount Comment (Prints on Bill)</label>
                    <input type="text" wire:model="billDiscountComment" placeholder="e.g. Resident Privilege / Manager Courtesy" class="mt-1 w-full rounded-xl border border-sandstone bg-linen px-3 py-2.5 text-obsidian">
                </div>
            </div>

            <div class="mt-5 flex justify-end gap-3">
                <button type="button" wire:click="cancelBillSettlement" class="rounded-xl border border-sandstone px-4 py-2.5 text-xs font-semibold text-obsidian">Cancel</button>
                <button type="button" wire:click="generateFinalBill" class="rounded-xl bg-emerald-deep px-6 py-2.5 text-xs font-bold uppercase tracking-wider text-white hover:bg-obsidian">
                    ✓ Generate Final Bill &amp; Complete Order
                </button>
            </div>
        </div>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

    
    <div class="space-y-3">
        <div class="flex items-center justify-between">
            <h2 class="font-serif text-2xl font-semibold text-obsidian">Active Running Orders (<?php echo e($runningOrders->count()); ?> Open)</h2>
            <span class="text-xs text-obsidian/60">Add items anytime before generating final bill</span>
        </div>

        <div class="grid gap-4 md:grid-cols-2 xl:grid-cols-3">
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $runningOrders; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $ro): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                <div class="flex flex-col justify-between rounded-3xl border border-sandstone bg-alabaster p-5 shadow-sm">
                    <div>
                        <div class="flex items-start justify-between gap-2">
                            <div>
                                <span class="font-mono text-xs font-bold text-obsidian"><?php echo e($ro->order_number); ?></span>
                                <span class="ml-1.5 rounded-full bg-emerald-500/15 px-2 py-0.5 text-[10px] font-bold uppercase text-emerald-800"><?php echo e(strtoupper($ro->status)); ?></span>
                                <p class="mt-1 font-serif text-xl font-bold text-obsidian"><?php echo e($ro->delivery_location_label); ?></p>
                                <p class="text-[11px] text-obsidian/65"><?php echo e($ro->guest_name); ?> <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($ro->stayBooking): ?> · Stay #<?php echo e($ro->stayBooking->booking_number); ?> <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?></p>
                            </div>
                            <span class="font-mono text-lg font-bold text-emerald-deep">₹<?php echo e(number_format((float) $ro->total_amount, 2)); ?></span>
                        </div>

                        <div class="mt-3 space-y-1 rounded-2xl border border-sandstone/70 bg-white px-3 py-2 text-xs">
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $ro->items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $it): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                                <div class="flex items-center justify-between gap-2">
                                    <span class="truncate text-obsidian">
                                        <strong><?php echo e($it->quantity); ?>×</strong> <?php echo e($it->item_name); ?>

                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($it->variant_name): ?> <span class="text-[10px] text-aurora-indigo">(<?php echo e($it->variant_name); ?>)</span> <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($it->batch_no > 1): ?> <span class="rounded bg-aurora-indigo/15 px-1 font-mono text-[9px] font-bold text-aurora-indigo">B#<?php echo e($it->batch_no); ?></span> <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                    </span>
                                    <span class="font-mono text-[11px]">₹<?php echo e(number_format((float) $it->line_total, 0)); ?></span>
                                </div>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                        </div>

                        
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($ro->kots->isNotEmpty()): ?>
                            <div class="mt-3 flex flex-wrap gap-1.5">
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $ro->kots; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                                    <a href="<?php echo e(route('admin.dining-activities.kot.print', $k->id)); ?>" target="_blank" class="inline-flex items-center gap-1 rounded-lg border border-sandstone bg-white px-2 py-1 font-mono text-[10px] font-semibold text-obsidian hover:border-obsidian">
                                        🖨 KOT #<?php echo e($k->batch_no); ?> (<?php echo e(strtoupper($k->status)); ?>)
                                    </a>
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                            </div>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </div>

                    <div class="mt-4 flex flex-wrap gap-2 border-t border-sandstone/70 pt-3 text-xs">
                        <button type="button" wire:click="selectRunningOrderForAppend(<?php echo e($ro->id); ?>)" class="flex-1 rounded-xl border border-aurora-indigo bg-aurora-indigo/10 px-3 py-2 font-bold text-aurora-indigo hover:bg-aurora-indigo hover:text-white">
                            + Add More Items
                        </button>
                        <button type="button" wire:click="openBillSettlement(<?php echo e($ro->id); ?>)" class="flex-1 rounded-xl bg-obsidian px-3 py-2 font-bold text-alabaster hover:bg-emerald-deep">
                            🧾 Generate Final Bill
                        </button>
                        <a href="<?php echo e(route('admin.dining-activities.order.print-bill', $ro->id)); ?>" target="_blank" class="rounded-xl border border-sandstone bg-white px-3 py-2 font-mono text-[11px] font-semibold text-obsidian hover:border-obsidian" title="Print Running / Proforma Check">
                            🖨 Bill
                        </a>
                    </div>
                </div>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                <div class="col-span-full rounded-2xl border border-sandstone bg-alabaster p-6 text-center text-xs text-obsidian/65">
                    No open running orders right now. Select a Table or Checked-In Room above to fire an initial KOT.
                </div>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </div>
    </div>

    
    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($recentBilledOrders->isNotEmpty()): ?>
        <div class="rounded-3xl border border-sandstone bg-alabaster p-5 shadow-sm">
            <h3 class="font-serif text-xl font-semibold text-obsidian">Recently Settled &amp; Billed Orders</h3>
            <div class="mt-3 overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead>
                        <tr class="border-b border-sandstone text-[10px] font-bold uppercase tracking-wider text-obsidian/65">
                            <th class="px-3 py-2.5">Bill / Order #</th>
                            <th class="px-3 py-2.5">Table / Room</th>
                            <th class="px-3 py-2.5">Discount &amp; Comment</th>
                            <th class="px-3 py-2.5">Mode</th>
                            <th class="px-3 py-2.5 text-right">Final Total</th>
                            <th class="px-3 py-2.5 text-right">80mm Print</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-sandstone/60">
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $recentBilledOrders; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $bo): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                            <tr>
                                <td class="px-3 py-2.5 font-mono font-semibold text-obsidian">
                                    <?php echo e($bo->bill_number ?? $bo->order_number); ?>

                                    <span class="block text-[10px] text-obsidian/55"><?php echo e($bo->order_number); ?></span>
                                </td>
                                <td class="px-3 py-2.5">
                                    <span class="font-semibold text-obsidian"><?php echo e($bo->delivery_location_label); ?></span>
                                    <span class="block text-[10px] text-obsidian/60"><?php echo e($bo->guest_name); ?></span>
                                </td>
                                <td class="px-3 py-2.5">
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if((float) $bo->discount_amount > 0): ?>
                                        <span class="font-mono font-semibold text-amber-burnt">-₹<?php echo e(number_format((float) $bo->discount_amount, 2)); ?> (<?php echo e($bo->discountSummaryLabel()); ?>)</span>
                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($bo->discount_comment): ?>
                                            <span class="block text-[10px] text-obsidian/65"><?php echo e($bo->discount_comment); ?></span>
                                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                    <?php else: ?>
                                        <span class="text-obsidian/45">—</span>
                                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                </td>
                                <td class="px-3 py-2.5 font-mono uppercase"><?php echo e(str_replace('_', ' ', $bo->payment_mode)); ?></td>
                                <td class="px-3 py-2.5 text-right font-mono font-bold text-emerald-deep">₹<?php echo e(number_format((float) $bo->total_amount, 2)); ?></td>
                                <td class="px-3 py-2.5 text-right">
                                    <a href="<?php echo e(route('admin.dining-activities.order.print-bill', $bo->id)); ?>" target="_blank" class="inline-flex rounded-lg border border-sandstone bg-white px-2.5 py-1 font-mono text-[11px] font-semibold text-obsidian hover:border-obsidian">
                                        🖨 80mm Bill
                                    </a>
                                </td>
                            </tr>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
</div>
<?php /**PATH C:\abhi_workspace\hcn_new1\hcn\Modules\DiningAndActivities\Resources\views/admin/steward-pos.blade.php ENDPATH**/ ?>