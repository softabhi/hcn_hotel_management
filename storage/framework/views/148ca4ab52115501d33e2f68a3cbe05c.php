<div class="space-y-8">
    <div class="flex flex-col justify-between gap-4 border-b border-sandstone pb-5 sm:flex-row sm:items-end">
        <div>
            <p class="text-[11px] font-semibold uppercase tracking-[0.22em] text-brass">Front Desk & Central Desk</p>
            <h1 class="mt-1 font-serif text-3xl font-semibold text-obsidian">Reservations, Enquiries & Walk-Ins</h1>
            <p class="mt-1 text-sm text-obsidian/70">Create walk-in or corporate bookings with custom tariff, full GST-inclusive extraction, or without GST — and adjust pricing on any booking.</p>
        </div>

        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($canCreate): ?>
            <button type="button" wire:click="$toggle('showCreateForm')" class="rounded-xl bg-obsidian px-5 py-2.5 text-xs font-semibold text-alabaster transition hover:bg-brass hover:text-obsidian">
                <?php echo e($showCreateForm ? 'Close Booking Form' : '+ New Booking'); ?>

            </button>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
    </div>

    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($flashMessage): ?>
        <div class="rounded-2xl border border-emerald-deep/25 bg-emerald-deep/10 px-4 py-3 text-sm font-medium text-emerald-deep"><?php echo e($flashMessage); ?></div>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($errorMessage && ! $showEditPriceModal): ?>
        <div class="rounded-2xl border border-amber-burnt/30 bg-amber-burnt/10 px-4 py-3 text-sm font-medium text-amber-burnt"><?php echo e($errorMessage); ?></div>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($showCreateForm && $canCreate): ?>
        <div class="rounded-2xl border border-sandstone bg-alabaster p-6 shadow-sm">
            <div class="flex flex-wrap items-center justify-between gap-3">
                <h2 class="font-serif text-xl font-semibold text-obsidian">Create Booking</h2>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($selectedUnitId): ?>
                    <span class="inline-flex items-center gap-2 rounded-full border border-emerald-deep/25 bg-emerald-deep/10 px-3 py-1 font-mono text-[11px] font-semibold text-emerald-deep">
                        Locked to <?php echo e($selectedUnitLabel ?: ('Unit #'.$selectedUnitId)); ?>

                        <button type="button" wire:click="clearSelectedUnit" class="ml-1 rounded-full bg-emerald-deep/15 px-1.5 text-[10px] hover:bg-emerald-deep/25">✕</button>
                    </span>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </div>
            <form wire:submit="createReservation" class="mt-5 grid gap-6 lg:grid-cols-12">
                <div class="space-y-4 lg:col-span-8">
                    <div class="grid gap-4 sm:grid-cols-3">
                        <div>
                            <label class="mb-1 block text-xs font-semibold text-obsidian/75">Property *</label>
                            <select wire:model.live="newPropertyId" class="w-full rounded-xl border border-sandstone bg-linen px-3 py-2 text-xs focus:border-brass focus:outline-none">
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $accessibleProps; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $prop): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                                    <option value="<?php echo e($prop->id); ?>"><?php echo e($prop->code); ?> — <?php echo e($prop->name); ?></option>
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                            </select>
                        </div>
                        <div>
                            <label class="mb-1 block text-xs font-semibold text-obsidian/75">Room / Dorm Category *</label>
                            <select wire:model.live="newRoomTypeId" class="w-full rounded-xl border border-sandstone bg-linen px-3 py-2 text-xs focus:border-brass focus:outline-none">
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $roomTypes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $rt): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                                    <option value="<?php echo e($rt->id); ?>"><?php echo e($rt->name); ?> (₹<?php echo e(number_format($rt->base_rate, 0)); ?>)</option>
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                            </select>
                        </div>
                        <div>
                            <label class="mb-1 block text-xs font-semibold text-obsidian/75">Rate Plan</label>
                            <select wire:model.live="newRatePlanId" class="w-full rounded-xl border border-sandstone bg-linen px-3 py-2 text-xs focus:border-brass focus:outline-none">
                                <option value="">Standard Rack Rate</option>
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $ratePlans; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $rp): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                                    <option value="<?php echo e($rp->id); ?>"><?php echo e($rp->name); ?></option>
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                            </select>
                        </div>
                    </div>

                    <div class="grid gap-4 sm:grid-cols-4">
                        <div>
                            <label class="mb-1 block text-xs font-semibold text-obsidian/75">Check-In *</label>
                            <input type="date" wire:model.live="newCheckIn" class="w-full rounded-xl border border-sandstone bg-linen px-3 py-2 font-mono text-xs focus:border-brass focus:outline-none">
                        </div>
                        <div>
                            <label class="mb-1 block text-xs font-semibold text-obsidian/75">Check-Out *</label>
                            <input type="date" wire:model.live="newCheckOut" class="w-full rounded-xl border border-sandstone bg-linen px-3 py-2 font-mono text-xs focus:border-brass focus:outline-none">
                        </div>
                        <div>
                            <label class="mb-1 block text-xs font-semibold text-obsidian/75">Units (Rooms/Beds)</label>
                            <input type="number" min="1" max="10" wire:model.live.debounce.400ms="newQuantity" class="w-full rounded-xl border border-sandstone bg-linen px-3 py-2 font-mono text-xs focus:border-brass focus:outline-none">
                        </div>
                        <div>
                            <label class="mb-1 block text-xs font-semibold text-obsidian/75">Adults</label>
                            <input type="number" min="1" max="20" wire:model.live.debounce.400ms="newAdults" class="w-full rounded-xl border border-sandstone bg-linen px-3 py-2 font-mono text-xs focus:border-brass focus:outline-none">
                        </div>
                    </div>

                    
                    <div class="rounded-2xl border border-brass/35 bg-linen/80 p-4">
                        <div class="flex flex-wrap items-center justify-between gap-2">
                            <div>
                                <p class="text-[11px] font-bold uppercase tracking-[0.18em] text-brass">Tariff &amp; GST Mode</p>
                                <p class="text-[11px] text-obsidian/65">Keep standard rack pricing, override tariff (+ GST), enter full amount with GST (auto-extracts GST), or bill without GST (0%).</p>
                            </div>
                        </div>

                        <div class="mt-3 grid gap-3 sm:grid-cols-4">
                            <div class="sm:col-span-2">
                                <label class="mb-1 block text-xs font-semibold text-obsidian/75">Pricing &amp; GST Option</label>
                                <select wire:model.live="pricingMode" class="w-full rounded-xl border border-sandstone bg-alabaster px-3 py-2 text-xs font-semibold text-obsidian focus:border-brass focus:outline-none">
                                    <option value="standard">Standard Rack / Rate Plan (+ Auto GST)</option>
                                    <option value="custom_tariff">Change Tariff Price (+ Add GST)</option>
                                    <option value="inclusive_gst">Full Amount with GST (Extract GST)</option>
                                    <option value="without_gst">Without GST (0% No GST)</option>
                                </select>
                            </div>

                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($pricingMode !== 'standard'): ?>
                                <div>
                                    <label class="mb-1 block text-xs font-semibold text-obsidian/75">Amount Scope</label>
                                    <select wire:model.live="customAmountBasis" class="w-full rounded-xl border border-sandstone bg-alabaster px-3 py-2 text-xs focus:border-brass focus:outline-none">
                                        <option value="full_stay">Full Booking Amount (₹)</option>
                                        <option value="per_night">Per Unit / Night (₹)</option>
                                    </select>
                                </div>

                                <div>
                                    <label class="mb-1 block text-xs font-semibold text-obsidian/75">
                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($pricingMode === 'inclusive_gst'): ?>
                                            <?php echo e($customAmountBasis === 'per_night' ? 'Full Rate / Night (Incl. GST) *' : 'Full Amount with GST (₹) *'); ?>

                                        <?php elseif($pricingMode === 'without_gst'): ?>
                                            <?php echo e($customAmountBasis === 'per_night' ? 'Tariff / Night (No GST)' : 'Full Amount (No GST)'); ?>

                                        <?php else: ?>
                                            <?php echo e($customAmountBasis === 'per_night' ? 'Custom Tariff / Night (₹) *' : 'Base Stay Tariff (₹) *'); ?>

                                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                    </label>
                                    <input
                                        <?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::$currentLoop['key'] = 'create-booking-custom-price-input'; ?>wire:key="create-booking-custom-price-input"
                                        type="number"
                                        step="0.01"
                                        min="0"
                                        wire:model.live.debounce.400ms="customPriceAmount"
                                        placeholder="<?php echo e($pricingMode === 'without_gst' ? 'Leave blank for rack base' : 'e.g. 3500'); ?>"
                                        class="w-full rounded-xl border border-sandstone bg-alabaster px-3 py-2 font-mono text-xs font-semibold focus:border-brass focus:outline-none"
                                    >
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['customPriceAmount'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <span class="text-[11px] text-amber-burnt"><?php echo e($message); ?></span> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                </div>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </div>

                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(in_array($pricingMode, ['custom_tariff', 'inclusive_gst'], true)): ?>
                            <div class="mt-3 grid gap-3 sm:grid-cols-2">
                                <div>
                                    <label class="mb-1 block text-xs font-semibold text-obsidian/75">
                                        <?php echo e($pricingMode === 'inclusive_gst' ? 'GST Slab to Extract from Full Amount' : 'GST Slab to Apply on Tariff'); ?>

                                    </label>
                                    <select wire:model.live="customGstRate" class="w-full rounded-xl border border-sandstone bg-alabaster px-3 py-2 font-mono text-xs focus:border-brass focus:outline-none">
                                        <option value="auto">Auto Property GST Slab (12% / 18%)</option>
                                        <option value="5">5% GST (2.5% CGST + 2.5% SGST / 5% IGST)</option>
                                        <option value="12">12% GST (6% CGST + 6% SGST / 12% IGST)</option>
                                        <option value="18">18% GST (9% CGST + 9% SGST / 18% IGST)</option>
                                        <option value="28">28% GST</option>
                                    </select>
                                </div>
                                <div class="flex items-end text-[11px] text-obsidian/65">
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($pricingMode === 'inclusive_gst'): ?>
                                        <span>System automatically reverse-extracts taxable base tariff + GST so the final payable total equals your exact entered full amount.</span>
                                    <?php else: ?>
                                        <span>Custom base tariff replaces standard room rate; GST is calculated on top based on Place of Supply state.</span>
                                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                </div>
                            </div>
                        <?php elseif($pricingMode === 'without_gst'): ?>
                            <p class="mt-2.5 text-[11px] font-medium text-emerald-deep">
                                Without GST active: ₹0.00 GST will be charged on this booking. Enter a custom amount above or leave blank to use standard base tariff with 0% GST.
                            </p>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </div>

                    <div class="grid gap-4 sm:grid-cols-4">
                        <div>
                            <label class="mb-1 block text-xs font-semibold text-obsidian/75">Channel</label>
                            <select wire:model="newChannel" class="w-full rounded-xl border border-sandstone bg-linen px-3 py-2 text-xs focus:border-brass focus:outline-none">
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $channels; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $ch): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                                    <option value="<?php echo e($ch->value); ?>"><?php echo e($ch->label()); ?></option>
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                            </select>
                        </div>
                        <div>
                            <label class="mb-1 block text-xs font-semibold text-obsidian/75">Initial Status</label>
                            <select wire:model="newStatus" class="w-full rounded-xl border border-sandstone bg-linen px-3 py-2 text-xs focus:border-brass focus:outline-none">
                                <option value="confirmed">Confirmed (Locks Inventory)</option>
                                <option value="hold">Temporary Hold (30m)</option>
                                <option value="enquiry">Enquiry Only</option>
                            </select>
                        </div>
                        <div>
                            <label class="mb-1 block text-xs font-semibold text-obsidian/75">Guest Gender (Dorm)</label>
                            <select wire:model.live="guestGender" class="w-full rounded-xl border border-sandstone bg-linen px-3 py-2 text-xs focus:border-brass focus:outline-none">
                                <option value="">Not specified</option>
                                <option value="male">Male</option>
                                <option value="female">Female</option>
                                <option value="other">Other</option>
                            </select>
                        </div>
                        <div>
                            <label class="mb-1 block text-xs font-semibold text-obsidian/75">Place of Supply State</label>
                            <input type="text" wire:model.live.debounce.400ms="guestState" class="w-full rounded-xl border border-sandstone bg-linen px-3 py-2 text-xs focus:border-brass focus:outline-none">
                        </div>
                    </div>

                    <div class="grid gap-4 sm:grid-cols-3">
                        <div>
                            <label class="mb-1 block text-xs font-semibold text-obsidian/75">Guest Full Name *</label>
                            <input type="text" wire:model="guestName" class="w-full rounded-xl border border-sandstone bg-linen px-3 py-2 text-xs focus:border-brass focus:outline-none">
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['guestName'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <span class="text-[11px] text-amber-burnt"><?php echo e($message); ?></span> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </div>
                        <div>
                            <label class="mb-1 block text-xs font-semibold text-obsidian/75">Guest Phone *</label>
                            <input type="text" wire:model="guestPhone" placeholder="+91 98300 00000" class="w-full rounded-xl border border-sandstone bg-linen px-3 py-2 font-mono text-xs focus:border-brass focus:outline-none">
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['guestPhone'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <span class="text-[11px] text-amber-burnt"><?php echo e($message); ?></span> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </div>
                        <div>
                            <label class="mb-1 block text-xs font-semibold text-obsidian/75">Guest Email</label>
                            <input type="email" wire:model="guestEmail" class="w-full rounded-xl border border-sandstone bg-linen px-3 py-2 text-xs focus:border-brass focus:outline-none">
                        </div>
                    </div>

                    
                    <div class="grid gap-3 rounded-2xl border border-sandstone/70 bg-linen/70 p-3.5 text-xs sm:grid-cols-4">
                        <div>
                            <label class="mb-1 block text-[10px] font-bold uppercase text-obsidian/65">Meal Plan</label>
                            <select wire:model="newMealPlan" class="w-full rounded-xl border border-sandstone bg-alabaster px-2.5 py-1.5">
                                <option value="room_only">EP · Room Only</option>
                                <option value="breakfast">CP · With Breakfast</option>
                                <option value="half_board">MAP · Breakfast + Dinner</option>
                                <option value="full_board">AP · All Meals</option>
                            </select>
                        </div>
                        <div>
                            <label class="mb-1 block text-[10px] font-bold uppercase text-obsidian/65">Extra Beds</label>
                            <input type="number" min="0" max="6" wire:model.live.debounce.400ms="newExtraBeds" class="w-full rounded-xl border border-sandstone bg-alabaster px-2.5 py-1.5 font-mono">
                        </div>
                        <div>
                            <label class="mb-1 block text-[10px] font-bold uppercase text-obsidian/65">Purpose of Stay</label>
                            <select wire:model="newPurposeOfStay" class="w-full rounded-xl border border-sandstone bg-alabaster px-2.5 py-1.5">
                                <option value="leisure">Leisure / Vacation</option>
                                <option value="medical_companion">Medical / Hospital Visit</option>
                                <option value="corporate">Corporate / Business</option>
                                <option value="transit">Airport / Rail Transit</option>
                                <option value="student_exam">Student / Exam Stay</option>
                                <option value="family_event">Wedding / Family Event</option>
                            </select>
                        </div>
                        <div>
                            <label class="mb-1 block text-[10px] font-bold uppercase text-obsidian/65">ID Proof Type</label>
                            <select wire:model="newIdProofType" class="w-full rounded-xl border border-sandstone bg-alabaster px-2.5 py-1.5">
                                <option value="">Verify at Check-In</option>
                                <option value="aadhaar">Aadhaar Card</option>
                                <option value="passport">Passport</option>
                                <option value="driving_license">Driving Licence</option>
                                <option value="voter_id">Voter ID</option>
                            </select>
                        </div>
                        <input type="text" wire:model="newIdProofNumber" placeholder="ID Number (Last 4 / Passport #)" class="rounded-xl border border-sandstone bg-alabaster px-2.5 py-1.5 font-mono">
                        <input type="text" wire:model="guestCompany" placeholder="Company Name (B2B Optional)" class="rounded-xl border border-sandstone bg-alabaster px-2.5 py-1.5">
                        <input type="text" wire:model="guestGstin" placeholder="Company GSTIN (Optional)" class="rounded-xl border border-sandstone bg-alabaster px-2.5 py-1.5 font-mono uppercase">
                        <input type="text" wire:model="newPickupDetails" placeholder="Airport/Station Pickup (Flight/Train #)" class="rounded-xl border border-sandstone bg-alabaster px-2.5 py-1.5">
                        <label class="flex items-center gap-1.5 sm:col-span-2"><input type="checkbox" wire:model="newEarlyCheckin"> Early Check-In Requested</label>
                        <label class="flex items-center gap-1.5 sm:col-span-2"><input type="checkbox" wire:model="newLateCheckout"> Late Check-Out Requested</label>
                    </div>

                    
                    <div class="rounded-2xl border border-emerald-deep/30 bg-emerald-deep/5 p-4 text-xs">
                        <div class="flex items-center justify-between gap-2">
                            <p class="text-[11px] font-bold uppercase tracking-[0.18em] text-emerald-deep">Advance Payment (Optional)</p>
                            <span class="text-[10px] text-obsidian/60">Automatically posts payment receipt &amp; updates folio balance</span>
                        </div>
                        <div class="mt-2.5 grid gap-3 sm:grid-cols-3">
                            <div>
                                <label class="mb-1 block text-[11px] font-semibold text-obsidian/75">Advance Received (₹)</label>
                                <input type="number" step="0.01" min="0" wire:model.live.debounce.400ms="advanceAmount" placeholder="e.g. 1000" class="w-full rounded-xl border border-sandstone bg-alabaster px-3 py-2 font-mono font-semibold text-obsidian focus:border-emerald-deep focus:outline-none">
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['advanceAmount'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <span class="text-[11px] text-amber-burnt"><?php echo e($message); ?></span> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            </div>
                            <div>
                                <label class="mb-1 block text-[11px] font-semibold text-obsidian/75">Payment Mode</label>
                                <select wire:model="advancePaymentMethod" class="w-full rounded-xl border border-sandstone bg-alabaster px-3 py-2 text-xs font-medium text-obsidian focus:border-emerald-deep focus:outline-none">
                                    <option value="cash">Cash</option>
                                    <option value="upi">UPI / QR</option>
                                    <option value="card">Debit / Credit Card</option>
                                    <option value="bank_transfer">Bank Transfer / NEFT</option>
                                    <option value="cheque">Cheque</option>
                                </select>
                            </div>
                            <div>
                                <label class="mb-1 block text-[11px] font-semibold text-obsidian/75">UTR / Reference #</label>
                                <input type="text" wire:model="advanceReference" placeholder="Optional UTR / Txn #" class="w-full rounded-xl border border-sandstone bg-alabaster px-3 py-2 font-mono text-xs text-obsidian focus:border-emerald-deep focus:outline-none">
                            </div>
                        </div>
                    </div>

                    <input type="text" wire:model="specialRequests" placeholder="Special requests / ETA / dietary or floor note..." class="w-full rounded-xl border border-sandstone bg-linen px-3 py-2 text-xs focus:border-brass focus:outline-none">
                </div>

                <div class="flex flex-col justify-between rounded-2xl border border-sandstone bg-obsidian p-5 text-alabaster lg:col-span-4">
                    <div>
                        <div class="flex items-center justify-between gap-2">
                            <p class="text-[11px] font-semibold uppercase tracking-[0.2em] text-brass-light">Live Rate Quote</p>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($liveQuote): ?>
                                <span class="rounded-full border border-brass/40 bg-brass/15 px-2.5 py-0.5 font-mono text-[10px] font-semibold text-brass-light">
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(($liveQuote['pricing_mode'] ?? 'standard') === 'inclusive_gst'): ?>
                                        GST Extracted
                                    <?php elseif(($liveQuote['pricing_mode'] ?? 'standard') === 'without_gst'): ?>
                                        Without GST (0%)
                                    <?php elseif(($liveQuote['pricing_mode'] ?? 'standard') === 'custom_tariff'): ?>
                                        Custom Tariff
                                    <?php else: ?>
                                        Standard Rate
                                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                </span>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </div>

                        <p class="mt-2 font-mono text-xs <?php echo e($availableUnitsCount >= $newQuantity ? 'text-emerald-300' : 'text-amber-300'); ?>">
                            <?php echo e($availableUnitsCount); ?> unit(s) available for dates
                        </p>

                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($liveQuote): ?>
                            <div class="mt-4 space-y-2 border-t border-alabaster/15 pt-4 font-mono text-xs">
                                <div class="flex justify-between">
                                    <span>Taxable Tariff (<?php echo e($liveQuote['nights']); ?>N × <?php echo e($newQuantity); ?>U)</span>
                                    <span>₹<?php echo e(number_format($liveQuote['subtotal'], 2)); ?></span>
                                </div>
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(($liveQuote['tax_rate_percent'] ?? 0) > 0): ?>
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(($liveQuote['igst'] ?? 0) > 0): ?>
                                        <div class="flex justify-between text-alabaster/75">
                                            <span>IGST (<?php echo e(number_format($liveQuote['tax_rate_percent'], 1)); ?>%)</span>
                                            <span>₹<?php echo e(number_format($liveQuote['igst'], 2)); ?></span>
                                        </div>
                                    <?php else: ?>
                                        <div class="flex justify-between text-alabaster/75">
                                            <span>CGST (<?php echo e(number_format($liveQuote['tax_rate_percent'] / 2, 2)); ?>%)</span>
                                            <span>₹<?php echo e(number_format($liveQuote['cgst'], 2)); ?></span>
                                        </div>
                                        <div class="flex justify-between text-alabaster/75">
                                            <span>SGST (<?php echo e(number_format($liveQuote['tax_rate_percent'] / 2, 2)); ?>%)</span>
                                            <span>₹<?php echo e(number_format($liveQuote['sgst'], 2)); ?></span>
                                        </div>
                                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                <?php else: ?>
                                    <div class="flex justify-between text-emerald-300">
                                        <span>GST (0% · Exempt / No GST)</span>
                                        <span>₹0.00</span>
                                    </div>
                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                <div class="flex justify-between border-t border-alabaster/20 pt-2 text-base font-bold text-brass-light">
                                    <span>Grand Total</span>
                                    <span>₹<?php echo e(number_format($liveQuote['total'], 2)); ?></span>
                                </div>
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if((float) ($advanceAmount ?: 0) > 0): ?>
                                    <?php
                                        $advPreview = round(max(0, (float) $advanceAmount), 2);
                                        $balPreview = round(max(0, (float) $liveQuote['total'] - $advPreview), 2);
                                    ?>
                                    <div class="flex justify-between text-emerald-300">
                                        <span>Advance Paid</span>
                                        <span>-₹<?php echo e(number_format($advPreview, 2)); ?></span>
                                    </div>
                                    <div class="flex justify-between border-t border-alabaster/15 pt-1.5 text-sm font-bold text-white">
                                        <span>Balance Due</span>
                                        <span>₹<?php echo e(number_format($balPreview, 2)); ?></span>
                                    </div>
                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            </div>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </div>

                    <button type="submit" class="mt-6 w-full rounded-xl bg-brass px-4 py-3 text-xs font-bold uppercase tracking-wider text-obsidian hover:bg-brass-light">
                        Confirm Booking
                    </button>
                </div>
            </form>
        </div>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

    
    <div class="flex flex-wrap items-center gap-3">
        <input type="search" wire:model.live.debounce.250ms="search" placeholder="Filter by booking # or guest name/phone..." class="w-full max-w-sm rounded-xl border border-sandstone bg-alabaster px-4 py-2 text-xs focus:border-brass focus:outline-none">
        <select wire:model.live="statusFilter" class="rounded-xl border border-sandstone bg-alabaster px-3.5 py-2 text-xs font-medium focus:border-brass focus:outline-none">
            <option value="">All Booking Statuses</option>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $statuses; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $st): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                <option value="<?php echo e($st->value); ?>"><?php echo e($st->label()); ?></option>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
        </select>
    </div>

    
    <div class="overflow-hidden rounded-2xl border border-sandstone bg-alabaster shadow-sm">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-sandstone text-left text-xs">
                <thead class="bg-linen text-[11px] font-semibold uppercase tracking-wider text-obsidian/65">
                    <tr>
                        <th data-serial-col class="w-14 px-4 py-3 font-mono">S.No.</th>
                        <th class="px-4 py-3">Booking #</th>
                        <th class="px-4 py-3">Property</th>
                        <th class="px-4 py-3">Guest</th>
                        <th class="px-4 py-3">Dates</th>
                        <th class="px-4 py-3">Assigned Unit</th>
                        <th class="px-4 py-3">Status</th>
                        <th class="px-4 py-3 text-right">Tariff / GST / Total</th>
                        <th class="px-4 py-3 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-sandstone/70">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $bookings; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $booking): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                        <tr class="hover:bg-stone-warm/40" <?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::$currentLoop['key'] = 'desk-booking-'.e($booking->id).''; ?>wire:key="desk-booking-<?php echo e($booking->id); ?>">
                            <td data-serial-cell class="px-4 py-3 font-mono font-bold text-obsidian/65"><?php echo e($loop->iteration); ?></td>
                            <td class="px-4 py-3 font-mono font-semibold text-obsidian">
                                <?php echo e($booking->booking_number); ?>

                                <span class="block text-[10px] font-normal text-obsidian/55"><?php echo e($booking->channel->label()); ?> · <?php echo e(strtoupper(str_replace('_', ' ', $booking->meal_plan ?? 'room_only'))); ?></span>
                            </td>
                            <td class="px-4 py-3 font-mono text-obsidian/80"><?php echo e($booking->property?->code); ?></td>
                            <td class="px-4 py-3">
                                <p class="font-semibold text-obsidian"><?php echo e($booking->guest?->full_name); ?></p>
                                <p class="font-mono text-[11px] text-obsidian/60"><?php echo e($booking->guest?->phone); ?></p>
                            </td>
                            <td class="px-4 py-3 font-mono text-obsidian/80">
                                <?php echo e($booking->check_in_date->format('d M')); ?> → <?php echo e($booking->check_out_date->format('d M y')); ?>

                                <span class="block text-[10px] text-obsidian/55"><?php echo e($booking->nights); ?> night(s)</span>
                            </td>
                            <td class="px-4 py-3">
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $booking->items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                                    <span class="mr-1 inline-block rounded-md bg-stone-warm px-2 py-0.5 font-mono text-[10px]">
                                        <?php echo e($item->bed ? "Bed {$item->bed->bed_code}" : ($item->room ? "Rm {$item->room->room_number}" : $item->roomType?->code)); ?>

                                    </span>
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                            </td>
                            <td class="px-4 py-3">
                                <span class="rounded-full bg-linen px-2.5 py-1 text-[10px] font-semibold uppercase text-obsidian"><?php echo e($booking->status->label()); ?></span>
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(($booking->pricing_mode ?? 'standard') !== 'standard'): ?>
                                    <span class="mt-1 block text-[10px] font-semibold text-brass"><?php echo e($booking->pricingModeLabel()); ?></span>
                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            </td>
                            <td class="px-4 py-3 text-right font-mono">
                                <span class="block font-semibold text-obsidian">₹<?php echo e(number_format($booking->total_amount, 2)); ?></span>
                                <span class="block text-[10px] text-obsidian/55">
                                    Base ₹<?php echo e(number_format($booking->subtotal_amount, 0)); ?> · <?php echo e($booking->tax_amount > 0 ? 'GST ₹'.number_format($booking->tax_amount, 0) : 'No GST'); ?>

                                </span>
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($booking->discount_amount > 0): ?>
                                    <span class="block text-[10px] font-semibold text-emerald-deep" title="<?php echo e($booking->discountSummaryLabel()); ?>">
                                        Disc -₹<?php echo e(number_format($booking->discount_amount, 0)); ?><?php echo e($booking->discount_comment ? ' · '.\Illuminate\Support\Str::limit($booking->discount_comment, 18) : ''); ?>

                                    </span>
                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($booking->advance_paid_amount > 0): ?>
                                    <span class="block text-[10px] text-emerald-deep">Adv ₹<?php echo e(number_format($booking->advance_paid_amount, 0)); ?></span>
                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                <span class="text-[11px] <?php echo e($booking->balance_due > 0 ? 'text-amber-burnt' : 'text-emerald-deep'); ?>">Bal ₹<?php echo e(number_format($booking->balance_due, 2)); ?></span>
                            </td>
                            <td class="px-4 py-3 text-right">
                                <div class="inline-flex flex-wrap items-center justify-end gap-1.5">
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(! in_array($booking->status->value, ['cancelled', 'expired'], true) && (auth()->user()->hasPermission('bookings.modify', $booking->property_id) || auth()->user()->hasPermission('finance.collect', $booking->property_id))): ?>
                                        <button
                                            type="button"
                                            wire:click="openEditPriceModal(<?php echo e($booking->id); ?>)"
                                            class="rounded-lg border border-brass/50 bg-linen px-2.5 py-1.5 text-[11px] font-semibold text-obsidian transition hover:bg-brass hover:text-obsidian"
                                            title="Change tariff price, enter full amount with GST to extract GST, or switch to Without GST"
                                        >
                                            ₹ Change Price
                                        </button>
                                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                    <a href="<?php echo e(route('admin.bookings.show', $booking)); ?>" wire:navigate class="rounded-lg bg-obsidian px-3 py-1.5 text-[11px] font-semibold text-alabaster hover:bg-brass hover:text-obsidian">
                                        View / Manage
                                    </a>
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(auth()->user()?->isAdminOnly()): ?>
                                        <button
                                            type="button"
                                            wire:click="deleteBooking(<?php echo e($booking->id); ?>)"
                                            wire:confirm="Permanently delete booking <?php echo e($booking->booking_number); ?>?"
                                            class="rounded-lg bg-rose-500/10 px-2.5 py-1.5 text-[11px] font-semibold text-rose-700 hover:bg-rose-500/20"
                                        >
                                            Delete
                                        </button>
                                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                </div>
                            </td>
                        </tr>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                        <tr>
                            <td colspan="9" class="px-4 py-8 text-center text-obsidian/60">No reservations match your filter criteria.</td>
                        </tr>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    
    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($showEditPriceModal && $editingBooking): ?>
        <div <?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::$currentLoop['key'] = 'booking-desk-edit-price-modal'; ?>wire:key="booking-desk-edit-price-modal" data-modal-root="true" class="fixed inset-0 z-[85] flex items-center justify-center bg-midnight/65 p-4 backdrop-blur-sm">
            <div <?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::$currentLoop['key'] = 'booking-desk-edit-price-card'; ?>wire:key="booking-desk-edit-price-card" class="max-h-[92vh] w-full max-w-2xl overflow-y-auto rounded-3xl border border-sandstone bg-alabaster p-6 shadow-2xl">
                <div class="flex items-start justify-between gap-4 border-b border-sandstone pb-4">
                    <div>
                        <span class="inline-flex items-center gap-2 rounded-full bg-brass/15 px-3 py-1 font-mono text-[10px] font-bold uppercase tracking-[0.2em] text-brass">
                            Booking Price &amp; GST Arrangement · <?php echo e($editingBooking->property?->code); ?>

                        </span>
                        <h2 class="mt-2 font-serif text-2xl font-semibold text-obsidian">
                            Change Price — <?php echo e($editingBooking->booking_number); ?>

                        </h2>
                        <p class="mt-0.5 text-xs text-obsidian/65">
                            <?php echo e($editingBooking->guest?->full_name); ?> · <?php echo e($editingBooking->check_in_date->format('d M Y')); ?> → <?php echo e($editingBooking->check_out_date->format('d M Y')); ?> (<?php echo e($editingBooking->nights); ?>N · <?php echo e(max(1, $editingBooking->items->count())); ?> Unit)
                        </p>
                    </div>
                    <button type="button" wire:click="closeEditPriceModal" class="rounded-xl border border-sandstone px-3 py-1.5 text-xs font-semibold text-obsidian/70 hover:bg-stone-warm">
                        ✕
                    </button>
                </div>

                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($errorMessage): ?>
                    <div class="mt-4 rounded-xl border border-amber-burnt/30 bg-amber-burnt/10 px-4 py-2.5 text-xs font-medium text-amber-burnt">
                        <?php echo e($errorMessage); ?>

                    </div>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                <form wire:submit="saveBookingPrice" class="mt-5 space-y-4">
                    
                    <div>
                        <label class="mb-2 block text-xs font-semibold text-obsidian/75">Select Pricing &amp; GST Option</label>
                        <div class="grid gap-2 sm:grid-cols-2">
                            <button
                                type="button"
                                wire:click="setEditPriceMode('inclusive_gst')"
                                class="rounded-xl border px-3.5 py-2.5 text-left text-xs transition <?php echo e($editPriceMode === 'inclusive_gst' ? 'border-obsidian bg-obsidian text-alabaster shadow-sm' : 'border-sandstone bg-linen text-obsidian hover:border-brass'); ?>"
                            >
                                <span class="block font-bold">Full Amount with GST (Extract GST)</span>
                                <span class="text-[10px] <?php echo e($editPriceMode === 'inclusive_gst' ? 'text-brass-light' : 'text-obsidian/60'); ?>">Enter full negotiated amount — GST extracted automatically</span>
                            </button>

                            <button
                                type="button"
                                wire:click="setEditPriceMode('custom_tariff')"
                                class="rounded-xl border px-3.5 py-2.5 text-left text-xs transition <?php echo e($editPriceMode === 'custom_tariff' ? 'border-obsidian bg-obsidian text-alabaster shadow-sm' : 'border-sandstone bg-linen text-obsidian hover:border-brass'); ?>"
                            >
                                <span class="block font-bold">Change Tariff Price (+ Add GST)</span>
                                <span class="text-[10px] <?php echo e($editPriceMode === 'custom_tariff' ? 'text-brass-light' : 'text-obsidian/60'); ?>">Set custom nightly or stay base tariff + GST on top</span>
                            </button>

                            <button
                                type="button"
                                wire:click="setEditPriceMode('without_gst')"
                                class="rounded-xl border px-3.5 py-2.5 text-left text-xs transition <?php echo e($editPriceMode === 'without_gst' ? 'border-obsidian bg-obsidian text-alabaster shadow-sm' : 'border-sandstone bg-linen text-obsidian hover:border-brass'); ?>"
                            >
                                <span class="block font-bold">Without GST (0% No GST)</span>
                                <span class="text-[10px] <?php echo e($editPriceMode === 'without_gst' ? 'text-brass-light' : 'text-obsidian/60'); ?>">Charge exact tariff / full amount with ₹0.00 GST</span>
                            </button>

                            <button
                                type="button"
                                wire:click="setEditPriceMode('standard')"
                                class="rounded-xl border px-3.5 py-2.5 text-left text-xs transition <?php echo e($editPriceMode === 'standard' ? 'border-obsidian bg-obsidian text-alabaster shadow-sm' : 'border-sandstone bg-linen text-obsidian hover:border-brass'); ?>"
                            >
                                <span class="block font-bold">Reset to Standard Rack Rate</span>
                                <span class="text-[10px] <?php echo e($editPriceMode === 'standard' ? 'text-brass-light' : 'text-obsidian/60'); ?>">Recompute from room category &amp; property GST slab</span>
                            </button>
                        </div>
                    </div>

                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($editPriceMode !== 'standard'): ?>
                        <div <?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::$currentLoop['key'] = 'edit-price-inputs-grid'; ?>wire:key="edit-price-inputs-grid" class="grid gap-4 sm:grid-cols-3">
                            <div>
                                <label class="mb-1 block text-xs font-semibold text-obsidian/75">Amount Scope</label>
                                <select wire:model.live="editPriceBasis" class="w-full rounded-xl border border-sandstone bg-linen px-3 py-2 text-xs focus:border-brass focus:outline-none">
                                    <option value="full_stay">Full Booking Stay Amount (₹)</option>
                                    <option value="per_night">Per Unit / Night Tariff (₹)</option>
                                </select>
                            </div>

                            <div>
                                <label class="mb-1 block text-xs font-semibold text-obsidian/75">
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($editPriceMode === 'inclusive_gst'): ?>
                                        <?php echo e($editPriceBasis === 'per_night' ? 'Full Rate / Night (Incl. GST) *' : 'Full Amount with GST (₹) *'); ?>

                                    <?php elseif($editPriceMode === 'without_gst'): ?>
                                        <?php echo e($editPriceBasis === 'per_night' ? 'Tariff / Night (Without GST)' : 'Full Amount (Without GST)'); ?>

                                    <?php else: ?>
                                        <?php echo e($editPriceBasis === 'per_night' ? 'New Tariff / Night (₹) *' : 'New Base Stay Tariff (₹) *'); ?>

                                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                </label>
                                <input
                                    <?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::$currentLoop['key'] = 'edit-price-amount-input'; ?>wire:key="edit-price-amount-input"
                                    type="number"
                                    step="0.01"
                                    min="0"
                                    wire:model.live.debounce.400ms="editPriceAmount"
                                    placeholder="Enter amount in ₹"
                                    class="w-full rounded-xl border border-sandstone bg-linen px-3 py-2 font-mono text-xs font-bold focus:border-brass focus:outline-none"
                                >
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['editPriceAmount'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <span class="text-[11px] text-amber-burnt"><?php echo e($message); ?></span> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            </div>

                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(in_array($editPriceMode, ['custom_tariff', 'inclusive_gst'], true)): ?>
                                <div>
                                    <label class="mb-1 block text-xs font-semibold text-obsidian/75">GST Slab %</label>
                                    <select wire:model.live="editPriceGstRate" class="w-full rounded-xl border border-sandstone bg-linen px-3 py-2 font-mono text-xs focus:border-brass focus:outline-none">
                                        <option value="auto">Auto Slab (12% / 18%)</option>
                                        <option value="5">5% GST</option>
                                        <option value="12">12% GST</option>
                                        <option value="18">18% GST</option>
                                        <option value="28">28% GST</option>
                                    </select>
                                </div>
                            <?php else: ?>
                                <div class="flex items-end pb-2 font-mono text-xs font-semibold text-emerald-deep">
                                    GST: ₹0.00 (0% Exempt)
                                </div>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </div>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                    <div>
                        <label class="mb-1 block text-xs font-semibold text-obsidian/75">Adjustment Note (Audit Trail)</label>
                        <input type="text" wire:model="editPriceReason" placeholder="e.g. Negotiated corporate / walk-in package inclusive of GST" class="w-full rounded-xl border border-sandstone bg-linen px-3 py-2 text-xs focus:border-brass focus:outline-none">
                    </div>

                    
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($editPricePreview): ?>
                        <?php
                            $extraFolio = round((float) $editingBooking->extra_charges_amount, 2);
                            $projectedGrandTotal = round((float) $editPricePreview['total'] + $extraFolio, 2);
                            $projectedBalance = round(max(0.0, $projectedGrandTotal - (float) $editingBooking->paid_amount), 2);
                        ?>
                        <div class="rounded-2xl bg-obsidian p-5 font-mono text-xs text-alabaster">
                            <div class="flex items-center justify-between text-[10px] uppercase tracking-[0.2em] text-brass-light">
                                <span>Arranged Folio &amp; GST Breakdown</span>
                                <span>Place of Supply: <?php echo e($editingBooking->guest?->state ?: $editingBooking->property?->state); ?></span>
                            </div>

                            <div class="mt-3 space-y-1.5 border-t border-alabaster/15 pt-3">
                                <div class="flex justify-between">
                                    <span>Room / Stay Base Tariff (Excl. GST)</span>
                                    <span>₹<?php echo e(number_format($editPricePreview['subtotal'], 2)); ?></span>
                                </div>

                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(($editPricePreview['tax_rate_percent'] ?? 0) > 0): ?>
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(($editPricePreview['igst'] ?? 0) > 0): ?>
                                        <div class="flex justify-between text-alabaster/75">
                                            <span>Extracted / Applied IGST (<?php echo e(number_format($editPricePreview['tax_rate_percent'], 1)); ?>%)</span>
                                            <span>₹<?php echo e(number_format($editPricePreview['igst'], 2)); ?></span>
                                        </div>
                                    <?php else: ?>
                                        <div class="flex justify-between text-alabaster/75">
                                            <span>CGST (<?php echo e(number_format($editPricePreview['tax_rate_percent'] / 2, 2)); ?>%) + SGST (<?php echo e(number_format($editPricePreview['tax_rate_percent'] / 2, 2)); ?>%)</span>
                                            <span>₹<?php echo e(number_format($editPricePreview['cgst'], 2)); ?> + ₹<?php echo e(number_format($editPricePreview['sgst'], 2)); ?> = ₹<?php echo e(number_format($editPricePreview['tax_amount'], 2)); ?></span>
                                        </div>
                                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                <?php else: ?>
                                    <div class="flex justify-between text-emerald-300">
                                        <span>GST (Without GST · 0%)</span>
                                        <span>₹0.00</span>
                                    </div>
                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                                <div class="flex justify-between font-semibold text-alabaster">
                                    <span>Accommodation Total</span>
                                    <span>₹<?php echo e(number_format($editPricePreview['total'], 2)); ?></span>
                                </div>

                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($extraFolio > 0): ?>
                                    <div class="flex justify-between text-alabaster/75">
                                        <span>+ Existing Extra Folio Charges (F&amp;B / Add-ons)</span>
                                        <span>₹<?php echo e(number_format($extraFolio, 2)); ?></span>
                                    </div>
                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                                <div class="flex justify-between border-t border-alabaster/20 pt-2 text-base font-bold text-brass-light">
                                    <span>New Booking Total</span>
                                    <span>₹<?php echo e(number_format($projectedGrandTotal, 2)); ?></span>
                                </div>

                                <div class="flex justify-between text-[11px] text-alabaster/70">
                                    <span>Already Paid: ₹<?php echo e(number_format($editingBooking->paid_amount, 2)); ?></span>
                                    <span class="font-semibold text-emerald-300">New Balance Due: ₹<?php echo e(number_format($projectedBalance, 2)); ?></span>
                                </div>
                            </div>
                        </div>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                    <div class="flex flex-wrap items-center justify-end gap-3 pt-2">
                        <button type="button" wire:click="closeEditPriceModal" class="rounded-xl border border-sandstone px-4 py-2.5 text-xs font-semibold text-obsidian hover:bg-stone-warm">
                            Cancel
                        </button>
                        <button type="submit" class="rounded-xl bg-emerald-deep px-5 py-2.5 text-xs font-bold uppercase tracking-wider text-alabaster shadow-md transition hover:bg-obsidian">
                            Save Booking Price &amp; Sync Folio
                        </button>
                    </div>
                </form>
            </div>
        </div>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
</div>
<?php /**PATH C:\abhi_workspace\hcn_new1\hcn\resources\views/livewire/admin/booking-desk.blade.php ENDPATH**/ ?>