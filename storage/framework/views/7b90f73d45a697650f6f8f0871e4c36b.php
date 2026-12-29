<div class="space-y-8">
    <div class="flex flex-col justify-between gap-4 border-b border-sandstone pb-5 sm:flex-row sm:items-end">
        <div>
            <p class="text-[11px] font-semibold uppercase tracking-[0.22em] text-brass">Dynamic Pricing & Compliance</p>
            <h1 class="mt-1 font-serif text-3xl font-semibold text-obsidian">Rate Plans, Seasonal Rules, Coupons & GST</h1>
            <p class="mt-1 text-sm text-obsidian/70">Configure meal plans, festive/weekend tariffs, promo codes, and database-driven GST tax slabs.</p>
        </div>

        <select wire:model.live="propertyId" class="rounded-xl border border-sandstone bg-alabaster px-3.5 py-2 text-xs font-semibold text-obsidian focus:border-brass focus:outline-none">
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $properties; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $prop): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                <option value="<?php echo e($prop->id); ?>"><?php echo e($prop->code); ?> — <?php echo e($prop->name); ?></option>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
        </select>
    </div>

    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($flashMessage): ?>
        <div class="rounded-2xl border border-emerald-deep/25 bg-emerald-deep/10 px-4 py-3 text-sm font-medium text-emerald-deep"><?php echo e($flashMessage); ?></div>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

    <div class="grid gap-8 lg:grid-cols-12">
        
        <div class="space-y-6 lg:col-span-7">
            <div class="rounded-2xl border border-sandstone bg-alabaster p-5 shadow-sm">
                <h2 class="font-serif text-lg font-semibold text-obsidian">Active Rate Plans (<?php echo e($ratePlans->count()); ?>)</h2>
                <div class="mt-3 space-y-2.5 text-xs" data-js-list data-page-size="5" data-pager-key="rates-plans">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $ratePlans; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $rp): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                        <div class="flex items-center justify-between rounded-xl border border-sandstone/80 bg-linen px-4 py-3">
                            <div>
                                <p class="font-semibold text-obsidian"><?php echo e($rp->name); ?> <span class="ml-1 font-mono text-[11px] text-brass">(<?php echo e($rp->code); ?>)</span></p>
                                <p class="text-obsidian/65">Meal: <?php echo e(strtoupper($rp->meal_plan)); ?> · Deposit: <?php echo e($rp->deposit_percentage); ?>%</p>
                            </div>
                            <span class="font-mono font-semibold text-obsidian">
                                <?php echo e($rp->adjustment_value >= 0 ? '+' : ''); ?><?php echo e($rp->adjustment_value); ?><?php echo e($rp->adjustment_type === 'percentage' ? '%' : '₹'); ?>

                            </span>
                        </div>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                        <p class="text-obsidian/60">No custom rate plans configured for this property.</p>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </div>
            </div>

            <div class="rounded-2xl border border-sandstone bg-alabaster p-5 shadow-sm">
                <h2 class="font-serif text-lg font-semibold text-obsidian">Seasonal Overrides & Blackouts (<?php echo e($seasonalRates->count()); ?>)</h2>
                <div class="mt-3 space-y-2.5 text-xs" data-js-list data-page-size="5" data-pager-key="rates-seasons">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $seasonalRates; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $sr): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                        <div class="flex items-center justify-between rounded-xl border border-sandstone/80 bg-linen px-4 py-3">
                            <div>
                                <p class="font-semibold text-obsidian"><?php echo e($sr->name); ?></p>
                                <p class="font-mono text-[11px] text-obsidian/65">
                                    <?php echo e($sr->start_date->format('d M')); ?> → <?php echo e($sr->end_date->format('d M Y')); ?> · <?php echo e($sr->roomType?->name ?? 'All Categories'); ?>

                                </p>
                            </div>
                            <span class="rounded-lg px-2.5 py-1 font-mono text-[11px] font-semibold <?php echo e($sr->is_closed ? 'bg-amber-burnt/15 text-amber-burnt' : 'bg-stone-warm text-obsidian'); ?>">
                                <?php echo e($sr->is_closed ? 'CLOSED (STOP SELL)' : "{$sr->override_type}: {$sr->override_value}"); ?>

                            </span>
                        </div>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                        <p class="text-obsidian/60">No seasonal overrides active.</p>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </div>
            </div>

            <div class="rounded-2xl border border-sandstone bg-alabaster p-5 shadow-sm">
                <h2 class="font-serif text-lg font-semibold text-obsidian">Promo Coupons & Cancellation Policies</h2>
                <div class="mt-3 space-y-2 text-xs" data-js-list data-page-size="5" data-pager-key="rates-coupons">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $coupons; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cp): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                        <div class="flex items-center justify-between rounded-xl border border-sandstone/80 bg-linen px-4 py-2.5">
                            <div>
                                <span class="font-mono font-bold text-obsidian"><?php echo e($cp->code); ?></span>
                                <span class="ml-2 text-obsidian/70"><?php echo e($cp->title); ?> (<?php echo e($cp->discount_value); ?><?php echo e($cp->discount_type === 'percentage' ? '%' : '₹'); ?> off, min ₹<?php echo e($cp->min_booking_amount); ?>)</span>
                            </div>
                            <button type="button" wire:click="toggleCoupon(<?php echo e($cp->id); ?>)" class="rounded-lg border border-sandstone px-2.5 py-1 font-semibold <?php echo e($cp->is_active ? 'text-emerald-deep' : 'text-amber-burnt'); ?>">
                                <?php echo e($cp->is_active ? 'Active' : 'Paused'); ?>

                            </button>
                        </div>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                </div>
                <div class="mt-4 border-t border-sandstone/60 pt-3">
                    <p class="text-[11px] font-semibold uppercase tracking-wider text-obsidian/55">Cancellation Policies</p>
                    <div class="mt-2 space-y-1.5 text-xs">
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $policies; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $pol): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                            <p class="text-obsidian/80"><strong><?php echo e($pol->name); ?></strong> — Free cancellation up to <?php echo e($pol->free_cancellation_hours); ?>h prior; <?php echo e($pol->penalty_type); ?> (<?php echo e($pol->penalty_value); ?>).</p>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                    </div>
                </div>
            </div>
        </div>

        
        <div class="space-y-6 lg:col-span-5">
            <div class="rounded-2xl border border-sandstone bg-alabaster p-5 shadow-sm">
                <h3 class="font-serif text-lg font-semibold text-obsidian">Configurable India GST Tariff Slabs</h3>
                <p class="mt-1 text-[11px] text-obsidian/65">Updates apply dynamically to quotes, CGST/SGST vs IGST calculation, and tax invoices.</p>
                <form wire:submit="saveTaxProfile" class="mt-3 space-y-3 text-xs">
                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="mb-1 block text-obsidian/70">Exempt Max Tariff (₹)</label>
                            <input type="number" wire:model="tier1Max" class="w-full rounded-xl border border-sandstone bg-linen px-3 py-2 font-mono">
                        </div>
                        <div>
                            <label class="mb-1 block text-obsidian/70">Tier 1 GST %</label>
                            <input type="number" step="0.5" wire:model="tier1Rate" class="w-full rounded-xl border border-sandstone bg-linen px-3 py-2 font-mono">
                        </div>
                        <div>
                            <label class="mb-1 block text-obsidian/70">Mid Slab Max (₹)</label>
                            <input type="number" wire:model="tier2Max" class="w-full rounded-xl border border-sandstone bg-linen px-3 py-2 font-mono">
                        </div>
                        <div>
                            <label class="mb-1 block text-obsidian/70">Mid Slab GST %</label>
                            <input type="number" step="0.5" wire:model="tier2Rate" class="w-full rounded-xl border border-sandstone bg-linen px-3 py-2 font-mono">
                        </div>
                    </div>
                    <div>
                        <label class="mb-1 block text-obsidian/70">Luxury Slab GST % (Above ₹<?php echo e($tier2Max); ?>)</label>
                        <input type="number" step="0.5" wire:model="tier3Rate" class="w-full rounded-xl border border-sandstone bg-linen px-3 py-2 font-mono">
                    </div>
                    <button type="submit" class="w-full rounded-xl bg-obsidian px-4 py-2.5 font-semibold text-alabaster hover:bg-brass hover:text-obsidian">
                        Save GST Slabs
                    </button>
                </form>
            </div>

            <div class="rounded-2xl border border-sandstone bg-alabaster p-5 shadow-sm">
                <h3 class="font-serif text-lg font-semibold text-obsidian">Add Rate Plan</h3>
                <form wire:submit="createRatePlan" class="mt-3 space-y-3 text-xs">
                    <div class="grid grid-cols-2 gap-3">
                        <input type="text" wire:model="rpCode" placeholder="Code (e.g. CP)" class="rounded-xl border border-sandstone bg-linen px-3 py-2 font-mono uppercase">
                        <select wire:model="rpMealPlan" class="rounded-xl border border-sandstone bg-linen px-3 py-2">
                            <option value="room_only">Room Only (EP)</option>
                            <option value="cp">Breakfast Included (CP)</option>
                            <option value="map">Half Board (MAP)</option>
                        </select>
                    </div>
                    <input type="text" wire:model="rpName" placeholder="Plan Name (e.g. Bed & Bengali Breakfast)" class="w-full rounded-xl border border-sandstone bg-linen px-3 py-2">
                    <div class="grid grid-cols-3 gap-2">
                        <select wire:model="rpAdjType" class="rounded-xl border border-sandstone bg-linen px-2 py-2">
                            <option value="percentage">% Adj</option>
                            <option value="fixed">₹ Fixed</option>
                        </select>
                        <input type="number" step="1" wire:model="rpAdjValue" placeholder="Adj Value" class="rounded-xl border border-sandstone bg-linen px-2.5 py-2 font-mono">
                        <input type="number" step="5" wire:model="rpDepositPct" placeholder="Deposit %" class="rounded-xl border border-sandstone bg-linen px-2.5 py-2 font-mono">
                    </div>
                    <button type="submit" class="w-full rounded-xl border border-obsidian px-4 py-2 font-semibold text-obsidian hover:bg-obsidian hover:text-alabaster">
                        Create Rate Plan
                    </button>
                </form>
            </div>

            <div class="rounded-2xl border border-sandstone bg-alabaster p-5 shadow-sm">
                <h3 class="font-serif text-lg font-semibold text-obsidian">Add Seasonal Rule / Stop-Sell</h3>
                <form wire:submit="createSeasonalRate" class="mt-3 space-y-3 text-xs">
                    <input type="text" wire:model="srName" placeholder="Season Name (e.g. Durga Puja Peak)" class="w-full rounded-xl border border-sandstone bg-linen px-3 py-2">
                    <select wire:model="srRoomTypeId" class="w-full rounded-xl border border-sandstone bg-linen px-3 py-2">
                        <option value="">All Categories at <?php echo e($property?->code); ?></option>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $roomTypes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $rt): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                            <option value="<?php echo e($rt->id); ?>"><?php echo e($rt->name); ?></option>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                    </select>
                    <div class="grid grid-cols-2 gap-3">
                        <input type="date" wire:model="srStart" class="rounded-xl border border-sandstone bg-linen px-3 py-2 font-mono">
                        <input type="date" wire:model="srEnd" class="rounded-xl border border-sandstone bg-linen px-3 py-2 font-mono">
                    </div>
                    <div class="grid grid-cols-2 gap-3">
                        <select wire:model="srType" class="rounded-xl border border-sandstone bg-linen px-3 py-2">
                            <option value="percentage">% Markup/Discount</option>
                            <option value="fixed_rate">Fixed Rate ₹</option>
                            <option value="fixed_delta">Fixed +/- ₹</option>
                        </select>
                        <input type="number" step="1" wire:model="srValue" class="rounded-xl border border-sandstone bg-linen px-3 py-2 font-mono">
                    </div>
                    <label class="flex items-center gap-2 text-obsidian/80">
                        <input type="checkbox" wire:model="srClosed">
                        <span>Close Category to Bookings (Stop-Sell)</span>
                    </label>
                    <button type="submit" class="w-full rounded-xl border border-obsidian px-4 py-2 font-semibold text-obsidian hover:bg-obsidian hover:text-alabaster">
                        Save Seasonal Rule
                    </button>
                </form>
            </div>

            <div class="rounded-2xl border border-sandstone bg-alabaster p-5 shadow-sm">
                <h3 class="font-serif text-lg font-semibold text-obsidian">Create Promo Coupon</h3>
                <form wire:submit="createCoupon" class="mt-3 space-y-3 text-xs">
                    <div class="grid grid-cols-2 gap-3">
                        <input type="text" wire:model="cpCode" placeholder="Code (e.g. FEST20)" class="rounded-xl border border-sandstone bg-linen px-3 py-2 font-mono uppercase">
                        <input type="text" wire:model="cpTitle" placeholder="Promo Title" class="rounded-xl border border-sandstone bg-linen px-3 py-2">
                    </div>
                    <div class="grid grid-cols-3 gap-2">
                        <select wire:model="cpType" class="rounded-xl border border-sandstone bg-linen px-2 py-2">
                            <option value="percentage">% Off</option>
                            <option value="fixed">₹ Flat Off</option>
                        </select>
                        <input type="number" step="1" wire:model="cpValue" placeholder="Value" class="rounded-xl border border-sandstone bg-linen px-2.5 py-2 font-mono">
                        <input type="number" step="100" wire:model="cpMinBooking" placeholder="Min ₹" class="rounded-xl border border-sandstone bg-linen px-2.5 py-2 font-mono">
                    </div>
                    <button type="submit" class="w-full rounded-xl bg-obsidian px-4 py-2 font-semibold text-alabaster hover:bg-brass hover:text-obsidian">
                        Launch Coupon
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
<?php /**PATH C:\abhi_workspace\hcn_new1\hcn\resources\views/livewire/admin/rates-and-policies-manager.blade.php ENDPATH**/ ?>