<div class="space-y-8">
    <div class="flex flex-col justify-between gap-4 border-b border-sandstone pb-5 lg:flex-row lg:items-end">
        <div>
            <div class="flex items-center gap-2.5">
                <a href="<?php echo e(route('admin.bookings')); ?>" wire:navigate class="text-xs font-semibold text-brass underline">← Booking Desk</a>
                <span class="font-mono text-xs text-obsidian/50">/</span>
                <span class="rounded bg-obsidian px-2 py-0.5 font-mono text-xs font-semibold text-brass-light"><?php echo e($b->property?->code); ?></span>
                <span class="rounded-full bg-stone-warm px-3 py-0.5 text-[11px] font-semibold uppercase text-obsidian"><?php echo e($b->status->label()); ?></span>
            </div>
            <h1 class="mt-2 font-serif text-3xl font-semibold text-obsidian">
                Reservation <?php echo e($b->booking_number); ?> — <?php echo e($b->guest?->full_name); ?>

            </h1>
            <p class="mt-1 font-mono text-xs text-obsidian/70">
                <?php echo e($b->check_in_date->format('d M Y')); ?> → <?php echo e($b->check_out_date->format('d M Y')); ?> (<?php echo e($b->nights); ?> nights) · <?php echo e($b->guest?->phone); ?> · <?php echo e($b->channel->label()); ?>

            </p>
        </div>

        <div class="flex flex-wrap gap-2">
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(in_array($b->status->value, ['enquiry', 'quote', 'hold', 'pending_confirmation'], true)): ?>
                <button type="button" wire:click="confirmReservation" class="rounded-xl bg-emerald-deep px-4 py-2 text-xs font-semibold text-alabaster hover:opacity-90">
                    Confirm Booking
                </button>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($b->status->value === 'confirmed'): ?>
                <button type="button" wire:click="checkInGuest" class="rounded-xl bg-obsidian px-4 py-2 text-xs font-semibold text-alabaster hover:bg-brass hover:text-obsidian">
                    Check In Guest
                </button>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($b->status->value === 'checked_in'): ?>
                <button type="button" wire:click="checkOutGuest" class="rounded-xl bg-obsidian px-4 py-2 text-xs font-semibold text-alabaster hover:bg-brass hover:text-obsidian">
                    Check Out Guest
                </button>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            <a href="<?php echo e(route('admin.bookings.print-thermal', $b)); ?>" target="_blank" class="rounded-xl border border-obsidian bg-linen px-4 py-2 text-xs font-semibold text-obsidian hover:bg-obsidian hover:text-alabaster">
                🖨 Thermal Bill (80mm) ↗
            </a>
            <a href="<?php echo e(route('booking.confirmation', $b->public_token)); ?>" target="_blank" class="rounded-xl border border-sandstone bg-alabaster px-4 py-2 text-xs font-semibold text-obsidian hover:bg-stone-warm">
                Guest Voucher ↗
            </a>
        </div>
    </div>

    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($flashMessage): ?>
        <div class="rounded-2xl border border-emerald-deep/25 bg-emerald-deep/10 px-4 py-3 text-sm font-medium text-emerald-deep"><?php echo e($flashMessage); ?></div>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($errorMessage): ?>
        <div class="rounded-2xl border border-amber-burnt/30 bg-amber-burnt/10 px-4 py-3 text-sm font-medium text-amber-burnt"><?php echo e($errorMessage); ?></div>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($b->status->value === 'confirmed' && auth()->user()->hasPermission('inventory.override_dirty', $b->property_id)): ?>
        <label class="inline-flex items-center gap-2 rounded-xl border border-sandstone bg-alabaster px-4 py-2 text-xs text-obsidian/80">
            <input type="checkbox" wire:model="overrideDirtyCheck" class="rounded border-sandstone">
            <span>Supervisor Override: Allow check-in even if room/bed housekeeping status is dirty (will be audit-logged)</span>
        </label>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

    <div class="grid gap-8 lg:grid-cols-12">
        
        <div class="space-y-6 lg:col-span-7">
            
            <div class="grid gap-4 sm:grid-cols-3">
                <div class="rounded-2xl border border-sandstone bg-alabaster p-4">
                    <div class="flex items-center justify-between gap-2">
                        <span class="text-[10px] font-semibold uppercase tracking-wider text-obsidian/55">Total Charges</span>
                        <span class="rounded-full bg-stone-warm px-2 py-0.5 font-mono text-[9px] font-semibold text-obsidian/75"><?php echo e($b->pricingModeLabel()); ?></span>
                    </div>
                    <p class="mt-1 font-mono text-2xl font-semibold text-obsidian">₹<?php echo e(number_format($b->total_amount, 2)); ?></p>
                    <p class="mt-0.5 font-mono text-[10px] text-obsidian/60">
                        Base ₹<?php echo e(number_format($b->subtotal_amount, 2)); ?> · <?php echo e($b->tax_amount > 0 ? 'GST ₹'.number_format($b->tax_amount, 2) : 'Without GST (₹0.00)'); ?>

                    </p>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($b->discount_amount > 0): ?>
                        <p class="mt-0.5 font-mono text-[10px] font-semibold text-emerald-deep">
                            <?php echo e($b->discountSummaryLabel() ?? ('Discount -₹'.number_format($b->discount_amount, 2))); ?>

                        </p>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </div>
                <div class="rounded-2xl border border-sandstone bg-alabaster p-4">
                    <span class="text-[10px] font-semibold uppercase tracking-wider text-obsidian/55">Paid Amount</span>
                    <p class="mt-1 font-mono text-2xl font-semibold text-emerald-deep">₹<?php echo e(number_format($b->paid_amount, 2)); ?></p>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($b->advance_paid_amount > 0): ?>
                        <p class="mt-0.5 font-mono text-[10px] text-emerald-deep">Includes Advance ₹<?php echo e(number_format($b->advance_paid_amount, 2)); ?></p>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </div>
                <div class="rounded-2xl border border-sandstone bg-obsidian p-4 text-alabaster">
                    <span class="text-[10px] font-semibold uppercase tracking-wider text-brass-light">Balance Due</span>
                    <p class="mt-1 font-mono text-2xl font-semibold">₹<?php echo e(number_format($b->balance_due, 2)); ?></p>
                </div>
            </div>

            
            <div class="rounded-2xl border border-sandstone bg-alabaster p-5 shadow-sm">
                <h2 class="font-serif text-lg font-semibold text-obsidian">Allocated Rooms / Hostel Beds</h2>
                <div class="mt-3 space-y-2" data-js-list data-page-size="5" data-pager-key="show-units">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $b->items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                        <div class="flex items-center justify-between rounded-xl border border-sandstone/80 bg-linen px-4 py-2.5 text-xs">
                            <div>
                                <p class="font-semibold text-obsidian"><?php echo e($item->roomType?->name); ?></p>
                                <p class="font-mono text-obsidian/65">
                                    Unit: <?php echo e($item->bed ? "Bed {$item->bed->bed_code} (Room {$item->room?->room_number})" : ($item->room ? "Room {$item->room->room_number}" : 'Unassigned')); ?>

                                </p>
                            </div>
                            <span class="font-mono font-semibold text-obsidian">₹<?php echo e(number_format($item->total_amount, 2)); ?></span>
                        </div>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                </div>
            </div>

            
            <div class="rounded-2xl border border-sandstone bg-alabaster p-5 shadow-sm">
                <div class="flex flex-wrap items-center justify-between gap-2">
                    <h2 class="font-serif text-lg font-semibold text-obsidian">Guest Folio Ledger (<?php echo e($b->folio?->folio_number); ?>)</h2>
                    <div class="flex flex-wrap gap-2">
                        <a href="<?php echo e(route('admin.bookings.print-thermal', $b)); ?>" target="_blank" class="rounded-xl border border-sandstone bg-linen px-3 py-1.5 text-xs font-semibold text-obsidian hover:bg-stone-warm">
                            🖨 Thermal Bill
                        </a>
                        <button type="button" wire:click="generateInvoice" class="rounded-xl bg-obsidian px-3.5 py-1.5 text-xs font-semibold text-alabaster hover:bg-brass hover:text-obsidian">
                            Generate Final Bill / GST Invoice
                        </button>
                    </div>
                </div>

                
                <div class="mt-4 rounded-2xl border border-emerald-deep/25 bg-emerald-deep/5 p-3.5 text-xs">
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <span class="text-[10px] font-bold uppercase tracking-wider text-emerald-deep">Final Bill Discount (% or Amount + Comment)</span>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($b->discountSummaryLabel()): ?>
                            <span class="rounded-full bg-emerald-deep/15 px-2.5 py-0.5 font-mono text-[10px] font-semibold text-emerald-deep">
                                Active: <?php echo e($b->discountSummaryLabel()); ?> (-₹<?php echo e(number_format($b->discount_amount, 2)); ?>)
                            </span>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </div>
                    <div class="mt-2.5 grid gap-2 sm:grid-cols-12">
                        <div class="sm:col-span-3">
                            <select wire:model.live="billDiscountType" class="w-full rounded-xl border border-sandstone bg-alabaster px-2.5 py-2 text-xs font-semibold text-obsidian">
                                <option value="none">No Discount</option>
                                <option value="percentage">Percentage (%)</option>
                                <option value="fixed">Fixed Amount (₹)</option>
                            </select>
                        </div>
                        <div class="sm:col-span-3">
                            <input
                                type="number"
                                step="0.01"
                                min="0"
                                wire:model="billDiscountValue"
                                <?php if($billDiscountType === 'none'): echo 'disabled'; endif; ?>
                                placeholder="<?php echo e($billDiscountType === 'percentage' ? 'e.g. 10 (%)' : 'e.g. 500 (₹)'); ?>"
                                class="w-full rounded-xl border border-sandstone bg-alabaster px-2.5 py-2 font-mono text-xs font-semibold text-obsidian disabled:opacity-50"
                            >
                        </div>
                        <div class="sm:col-span-4">
                            <input
                                type="text"
                                wire:model="billDiscountComment"
                                <?php if($billDiscountType === 'none'): echo 'disabled'; endif; ?>
                                placeholder="Discount comment / reason (prints on bill)"
                                class="w-full rounded-xl border border-sandstone bg-alabaster px-2.5 py-2 text-xs text-obsidian disabled:opacity-50"
                            >
                        </div>
                        <div class="sm:col-span-2">
                            <button type="button" wire:click="applyBillDiscount" class="w-full rounded-xl bg-emerald-deep px-3 py-2 text-xs font-semibold text-alabaster hover:opacity-90">
                                Apply
                            </button>
                        </div>
                    </div>
                </div>
                <div class="mt-4 overflow-x-auto">
                    <table class="min-w-full divide-y divide-sandstone text-left text-xs">
                        <thead class="bg-linen text-[10px] font-semibold uppercase text-obsidian/60">
                            <tr>
                                <th class="px-3 py-2">Category</th>
                                <th class="px-3 py-2">Description</th>
                                <th class="px-3 py-2 text-right">Amount</th>
                                <th class="px-3 py-2 text-right">Tax</th>
                                <th class="px-3 py-2 text-right">Total</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-sandstone/70 font-mono">
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $b->folio?->items ?? []; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $fi): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                                <tr>
                                    <td class="px-3 py-2 font-sans uppercase text-obsidian/65"><?php echo e(str_replace('_', ' ', $fi->category)); ?></td>
                                    <td class="px-3 py-2 font-sans text-obsidian"><?php echo e($fi->description); ?></td>
                                    <td class="px-3 py-2 text-right">₹<?php echo e(number_format($fi->subtotal, 2)); ?></td>
                                    <td class="px-3 py-2 text-right">₹<?php echo e(number_format($fi->tax_amount, 2)); ?></td>
                                    <td class="px-3 py-2 text-right font-semibold">₹<?php echo e(number_format($fi->total_amount, 2)); ?></td>
                                </tr>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                        </tbody>
                    </table>
                </div>

                
                <form wire:submit="addCharge" class="mt-4 grid gap-2 border-t border-sandstone/70 pt-4 sm:grid-cols-6">
                    <select wire:model="chargeCategory" class="rounded-xl border border-sandstone bg-linen px-2.5 py-2 text-xs sm:col-span-1">
                        <option value="food_beverage">F&amp;B</option>
                        <option value="laundry">Laundry</option>
                        <option value="early_checkin">Early Check-In</option>
                        <option value="late_checkout">Late Checkout</option>
                        <option value="extra_bed">Extra Bed</option>
                        <option value="damage">Damage</option>
                        <option value="misc">Misc</option>
                    </select>
                    <input type="text" wire:model="chargeDescription" placeholder="Charge description" class="rounded-xl border border-sandstone bg-linen px-3 py-2 text-xs sm:col-span-2">
                    <input type="number" step="10" wire:model="chargeUnitPrice" placeholder="Price" class="rounded-xl border border-sandstone bg-linen px-2.5 py-2 font-mono text-xs sm:col-span-1">
                    <input type="number" step="0.5" wire:model="chargeTaxRate" placeholder="GST %" class="rounded-xl border border-sandstone bg-linen px-2.5 py-2 font-mono text-xs sm:col-span-1">
                    <button type="submit" class="rounded-xl border border-obsidian px-3 py-2 text-xs font-semibold text-obsidian hover:bg-obsidian hover:text-alabaster sm:col-span-1">
                        + Charge
                    </button>
                </form>
            </div>

            
            <div class="rounded-2xl border border-sandstone bg-alabaster p-5 shadow-sm">
                <h2 class="font-serif text-lg font-semibold text-obsidian">Tax Invoices, Payments & Refunds</h2>

                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($b->invoices->isNotEmpty()): ?>
                    <div class="mt-3 space-y-2" data-js-list data-page-size="5" data-pager-key="show-invoices">
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $b->invoices; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $inv): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                            <div class="flex flex-wrap items-center justify-between gap-2 rounded-xl border border-sandstone bg-linen px-3.5 py-2.5 text-xs" <?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::$currentLoop['key'] = 'booking-inv-'.e($inv->id).''; ?>wire:key="booking-inv-<?php echo e($inv->id); ?>">
                                <div>
                                    <span class="font-mono font-bold text-obsidian"><?php echo e($inv->invoice_number); ?></span>
                                    <span class="ml-2 text-obsidian/65">(<?php echo e(strtoupper($inv->status)); ?> · Total ₹<?php echo e(number_format($inv->total_amount, 2)); ?> · GST ₹<?php echo e(number_format($inv->tax_total, 2)); ?>)</span>
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($inv->discount_amount > 0): ?>
                                        <span class="mt-0.5 block font-mono text-[11px] font-semibold text-emerald-deep">
                                            <?php echo e($inv->discountSummaryLabel()); ?> (-₹<?php echo e(number_format($inv->discount_amount, 2)); ?>)
                                        </span>
                                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                </div>
                                <div class="inline-flex items-center gap-2.5">
                                    <a href="<?php echo e(route('documents.invoice', $inv->public_token)); ?>" target="_blank" class="font-semibold text-brass underline">Print GST Invoice ↗</a>
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(auth()->user()?->isAdminOnly()): ?>
                                        <button
                                            type="button"
                                            wire:click="deleteInvoice(<?php echo e($inv->id); ?>)"
                                            wire:confirm="Permanently delete invoice <?php echo e($inv->invoice_number); ?>?"
                                            class="rounded-lg bg-rose-500/15 px-2.5 py-1 text-[11px] font-semibold text-rose-700 transition hover:bg-rose-600 hover:text-white"
                                        >
                                            Delete
                                        </button>
                                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                </div>
                            </div>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                    </div>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                <form wire:submit="capturePayment" class="mt-4 grid gap-3 border-t border-sandstone/70 pt-4 sm:grid-cols-4">
                    <input type="number" step="1" wire:model="paymentAmount" placeholder="Amount ₹" class="rounded-xl border border-sandstone bg-linen px-3 py-2 font-mono text-xs">
                    <select wire:model="paymentMethod" class="rounded-xl border border-sandstone bg-linen px-3 py-2 text-xs">
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $paymentMethods; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $pm): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                            <option value="<?php echo e($pm->value); ?>"><?php echo e($pm->label()); ?></option>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                    </select>
                    <input type="text" wire:model="paymentReference" placeholder="UTR / Ref #" class="rounded-xl border border-sandstone bg-linen px-3 py-2 font-mono text-xs">
                    <button type="submit" class="rounded-xl bg-emerald-deep px-4 py-2 text-xs font-semibold text-alabaster hover:opacity-90">
                        Record Payment
                    </button>
                </form>

                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($b->payments->isNotEmpty()): ?>
                    <div class="mt-4 space-y-2" data-js-list data-page-size="5" data-pager-key="show-payments">
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $b->payments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $pay): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                            <div class="flex items-center justify-between rounded-xl bg-linen px-3.5 py-2 font-mono text-xs">
                                <span>
                                    <?php echo e($pay->receipt?->receipt_number ?? $pay->payment_number); ?> · <?php echo e(strtoupper($pay->method->value)); ?>

                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($pay->is_advance): ?>
                                        <span class="ml-1.5 rounded bg-emerald-deep/15 px-1.5 py-0.5 font-sans text-[10px] font-bold uppercase text-emerald-deep">Advance</span>
                                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                </span>
                                <span class="font-semibold text-emerald-deep">₹<?php echo e(number_format($pay->amount, 2)); ?> (<?php echo e($pay->status->value); ?>)</span>
                            </div>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                    </div>

                    <form wire:submit="issueRefund" class="mt-4 grid gap-2 border-t border-sandstone/70 pt-4 sm:grid-cols-4">
                        <select wire:model="refundPaymentId" class="rounded-xl border border-sandstone bg-linen px-2.5 py-2 text-xs">
                            <option value="">Select payment to refund</option>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $b->payments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $pay): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                                <option value="<?php echo e($pay->id); ?>"><?php echo e($pay->payment_number); ?> (₹<?php echo e($pay->amount); ?>)</option>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                        </select>
                        <input type="number" step="1" wire:model="refundAmount" placeholder="Refund ₹" class="rounded-xl border border-sandstone bg-linen px-2.5 py-2 font-mono text-xs">
                        <input type="text" wire:model="refundReason" placeholder="Refund reason" class="rounded-xl border border-sandstone bg-linen px-2.5 py-2 text-xs">
                        <button type="submit" class="rounded-xl border border-amber-burnt px-3 py-2 text-xs font-semibold text-amber-burnt hover:bg-amber-burnt hover:text-alabaster">
                            Issue Refund
                        </button>
                    </form>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </div>
        </div>

        
        <div class="space-y-6 lg:col-span-5">
            
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($canModifyPrice): ?>
                <div class="rounded-2xl border border-brass/40 bg-alabaster p-5 shadow-sm">
                    <div class="flex items-center justify-between gap-2">
                        <h3 class="font-serif text-lg font-semibold text-obsidian">Change Booking Price &amp; GST</h3>
                        <span class="rounded-full bg-brass/15 px-2.5 py-0.5 font-mono text-[10px] font-bold uppercase tracking-wider text-brass">
                            Custom Tariff
                        </span>
                    </div>
                    <p class="mt-1 text-xs text-obsidian/65">
                        Override room tariff (+ GST), enter full amount with GST to extract GST automatically, or set Without GST (0%).
                    </p>

                    <form wire:submit="updateBookingPrice" class="mt-3.5 space-y-3">
                        <div>
                            <label class="mb-1 block text-xs font-semibold text-obsidian/75">Pricing &amp; GST Mode</label>
                            <select wire:model.live="priceOverrideMode" class="w-full rounded-xl border border-sandstone bg-linen px-3 py-2 text-xs font-semibold text-obsidian focus:border-brass focus:outline-none">
                                <option value="inclusive_gst">Full Amount with GST (Extract GST)</option>
                                <option value="custom_tariff">Change Tariff Price (+ Add GST)</option>
                                <option value="without_gst">Without GST (0% No GST)</option>
                                <option value="standard">Reset to Standard Rack Rate</option>
                            </select>
                        </div>

                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($priceOverrideMode !== 'standard'): ?>
                            <div class="grid gap-2.5 sm:grid-cols-2">
                                <div>
                                    <label class="mb-1 block text-xs font-semibold text-obsidian/75">Amount Scope</label>
                                    <select wire:model.live="priceOverrideBasis" class="w-full rounded-xl border border-sandstone bg-linen px-3 py-2 text-xs focus:border-brass focus:outline-none">
                                        <option value="full_stay">Full Booking Amount (₹)</option>
                                        <option value="per_night">Per Unit / Night (₹)</option>
                                    </select>
                                </div>
                                <div>
                                    <label class="mb-1 block text-xs font-semibold text-obsidian/75">
                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($priceOverrideMode === 'inclusive_gst'): ?>
                                            <?php echo e($priceOverrideBasis === 'per_night' ? 'Rate / Night (Incl. GST)' : 'Full Amount Incl. GST (₹)'); ?>

                                        <?php elseif($priceOverrideMode === 'without_gst'): ?>
                                            <?php echo e($priceOverrideBasis === 'per_night' ? 'Rate / Night (No GST)' : 'Full Amount No GST (₹)'); ?>

                                        <?php else: ?>
                                            <?php echo e($priceOverrideBasis === 'per_night' ? 'Custom Tariff / Night (₹)' : 'Base Stay Tariff (₹)'); ?>

                                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                    </label>
                                    <input
                                        <?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::$currentLoop['key'] = 'booking-show-price-override-input'; ?>wire:key="booking-show-price-override-input"
                                        type="number"
                                        step="0.01"
                                        min="0"
                                        wire:model.live.debounce.400ms="priceOverrideAmount"
                                        placeholder="Enter ₹ amount"
                                        class="w-full rounded-xl border border-sandstone bg-linen px-3 py-2 font-mono text-xs font-bold focus:border-brass focus:outline-none"
                                    >
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['priceOverrideAmount'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <span class="text-[11px] text-amber-burnt"><?php echo e($message); ?></span> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                </div>
                            </div>

                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(in_array($priceOverrideMode, ['custom_tariff', 'inclusive_gst'], true)): ?>
                                <div>
                                    <label class="mb-1 block text-xs font-semibold text-obsidian/75">GST Slab %</label>
                                    <select wire:model.live="priceOverrideGstRate" class="w-full rounded-xl border border-sandstone bg-linen px-3 py-2 font-mono text-xs focus:border-brass focus:outline-none">
                                        <option value="auto">Auto Property GST Slab (12% / 18%)</option>
                                        <option value="5">5% GST</option>
                                        <option value="12">12% GST</option>
                                        <option value="18">18% GST</option>
                                        <option value="28">28% GST</option>
                                    </select>
                                </div>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($pricePreview): ?>
                            <?php
                                $extraCharges = round((float) $b->extra_charges_amount, 2);
                                $newGrandTotal = round((float) $pricePreview['total'] + $extraCharges, 2);
                            ?>
                            <div class="rounded-xl bg-obsidian px-3.5 py-3 font-mono text-[11px] text-alabaster">
                                <div class="flex justify-between">
                                    <span>Base Tariff (Excl. GST)</span>
                                    <span>₹<?php echo e(number_format($pricePreview['subtotal'], 2)); ?></span>
                                </div>
                                <div class="mt-1 flex justify-between text-alabaster/75">
                                    <span>
                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(($pricePreview['tax_rate_percent'] ?? 0) > 0): ?>
                                            GST (<?php echo e(number_format($pricePreview['tax_rate_percent'], 1)); ?>%<?php echo e(($pricePreview['igst'] ?? 0) > 0 ? ' IGST' : ' CGST+SGST'); ?>)
                                        <?php else: ?>
                                            GST (Without GST · 0%)
                                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                    </span>
                                    <span>₹<?php echo e(number_format($pricePreview['tax_amount'], 2)); ?></span>
                                </div>
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($extraCharges > 0): ?>
                                    <div class="mt-1 flex justify-between text-alabaster/70">
                                        <span>+ Extra Folio Charges</span>
                                        <span>₹<?php echo e(number_format($extraCharges, 2)); ?></span>
                                    </div>
                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                <div class="mt-1.5 flex justify-between border-t border-alabaster/20 pt-1.5 text-xs font-bold text-brass-light">
                                    <span>Arranged Booking Total</span>
                                    <span>₹<?php echo e(number_format($newGrandTotal, 2)); ?></span>
                                </div>
                            </div>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                        <input type="text" wire:model="priceOverrideReason" placeholder="Reason / note for audit trail" class="w-full rounded-xl border border-sandstone bg-linen px-3 py-2 text-xs">

                        <button type="submit" class="w-full rounded-xl bg-obsidian px-4 py-2.5 text-xs font-semibold text-alabaster transition hover:bg-brass hover:text-obsidian">
                            Apply Price &amp; Sync Folio
                        </button>
                    </form>
                </div>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

            
            <div class="rounded-2xl border border-sandstone bg-alabaster p-5 shadow-sm">
                <h3 class="font-serif text-lg font-semibold text-obsidian">Modify Stay Dates</h3>
                <form wire:submit="modifyDates" class="mt-3 space-y-3">
                    <div class="grid gap-3 sm:grid-cols-2">
                        <input type="date" wire:model="newCheckIn" class="rounded-xl border border-sandstone bg-linen px-3 py-2 font-mono text-xs">
                        <input type="date" wire:model="newCheckOut" class="rounded-xl border border-sandstone bg-linen px-3 py-2 font-mono text-xs">
                    </div>
                    <input type="text" wire:model="modifyReason" placeholder="Modification reason" class="w-full rounded-xl border border-sandstone bg-linen px-3 py-2 text-xs">
                    <button type="submit" class="w-full rounded-xl border border-obsidian px-4 py-2 text-xs font-semibold text-obsidian hover:bg-obsidian hover:text-alabaster">
                        Update Dates & Reprice Folio
                    </button>
                </form>
            </div>

            
            <div class="rounded-2xl border border-sandstone bg-alabaster p-5 shadow-sm">
                <h3 class="font-serif text-lg font-semibold text-obsidian">Move Room or Hostel Bed</h3>
                <form wire:submit="moveUnit" class="mt-3 space-y-3">
                    <select wire:model="moveTarget" class="w-full rounded-xl border border-sandstone bg-linen px-3 py-2 text-xs">
                        <option value="">Select target unit inside <?php echo e($b->property?->code); ?>...</option>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $availableMoves; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $opt): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                            <option value="<?php echo e($opt['value']); ?>"><?php echo e($opt['label']); ?></option>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                    </select>
                    <input type="text" wire:model="moveReason" class="w-full rounded-xl border border-sandstone bg-linen px-3 py-2 text-xs">
                    <button type="submit" class="w-full rounded-xl border border-obsidian px-4 py-2 text-xs font-semibold text-obsidian hover:bg-obsidian hover:text-alabaster">
                        Move Unit Safely
                    </button>
                </form>
            </div>

            
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($transferProps->isNotEmpty()): ?>
                <div class="rounded-2xl border border-sandstone bg-alabaster p-5 shadow-sm">
                    <h3 class="font-serif text-lg font-semibold text-obsidian">Cross-Property Transfer</h3>
                    <form wire:submit="transferAcrossProperty" class="mt-3 space-y-3">
                        <select wire:model.live="transferPropertyId" class="w-full rounded-xl border border-sandstone bg-linen px-3 py-2 text-xs">
                            <option value="">Select destination property...</option>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $transferProps; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $tp): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                                <option value="<?php echo e($tp->id); ?>"><?php echo e($tp->code); ?> — <?php echo e($tp->name); ?></option>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                        </select>
                        <select wire:model="transferRoomTypeId" class="w-full rounded-xl border border-sandstone bg-linen px-3 py-2 text-xs">
                            <option value="">Select destination category...</option>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $transferRoomTypes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $trt): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                                <option value="<?php echo e($trt->id); ?>"><?php echo e($trt->name); ?></option>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                        </select>
                        <input type="text" wire:model="transferReason" class="w-full rounded-xl border border-sandstone bg-linen px-3 py-2 text-xs">
                        <button type="submit" class="w-full rounded-xl border border-obsidian px-4 py-2 text-xs font-semibold text-obsidian hover:bg-obsidian hover:text-alabaster">
                            Transfer Property
                        </button>
                    </form>
                </div>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

            
            <div class="rounded-2xl border border-sandstone bg-alabaster p-5 shadow-sm">
                <h3 class="font-serif text-lg font-semibold text-obsidian">Encrypted Guest KYC Vault</h3>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($docs->isNotEmpty()): ?>
                    <div class="mt-3 space-y-2" data-js-list data-page-size="5" data-pager-key="show-kyc-docs">
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $docs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $doc): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                            <div class="flex items-center justify-between rounded-xl bg-linen px-3 py-2 text-xs">
                                <span class="font-mono uppercase"><?php echo e($doc->document_type); ?> · <?php echo e($doc->masked_number); ?></span>
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($doc->encrypted_file_path): ?>
                                    <a href="<?php echo e(route('admin.guest-documents.download', $doc)); ?>" target="_blank" class="font-semibold text-brass underline">Decrypt & Download</a>
                                <?php else: ?>
                                    <span class="text-obsidian/55">Number verified</span>
                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            </div>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                    </div>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                <form wire:submit="uploadEncryptedDocument" class="mt-3 space-y-2.5">
                    <div class="grid gap-2 sm:grid-cols-2">
                        <select wire:model="docType" class="rounded-xl border border-sandstone bg-linen px-2.5 py-2 text-xs">
                            <option value="aadhaar">Aadhaar</option>
                            <option value="passport">Passport</option>
                            <option value="driving_license">Driving License</option>
                            <option value="voter_id">Voter ID</option>
                        </select>
                        <input type="text" wire:model="docNumber" placeholder="ID Number" class="rounded-xl border border-sandstone bg-linen px-2.5 py-2 font-mono text-xs">
                    </div>
                    <input type="file" wire:model="docFile" class="w-full text-xs text-obsidian">
                    <button type="submit" class="w-full rounded-xl bg-obsidian px-4 py-2 text-xs font-semibold text-alabaster hover:bg-brass hover:text-obsidian">
                        Encrypt & Store KYC ID
                    </button>
                </form>
            </div>

            
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(! in_array($b->status->value, ['cancelled', 'checked_out', 'expired'], true)): ?>
                <div class="rounded-2xl border border-amber-burnt/30 bg-amber-burnt/5 p-5">
                    <h3 class="font-serif text-lg font-semibold text-amber-burnt">Cancel Reservation</h3>
                    <form wire:submit="cancelReservation" class="mt-3 space-y-3">
                        <input type="text" wire:model="cancelReason" placeholder="Cancellation reason" class="w-full rounded-xl border border-sandstone bg-alabaster px-3 py-2 text-xs">
                        <label class="flex items-center gap-2 text-xs text-obsidian/80">
                            <input type="checkbox" wire:model="waiveCancelFee">
                            <span>Waive policy cancellation fee</span>
                        </label>
                        <button type="submit" class="w-full rounded-xl bg-amber-burnt px-4 py-2 text-xs font-semibold text-alabaster hover:opacity-90">
                            Cancel Reservation & Release Units
                        </button>
                    </form>
                </div>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

            
            <div class="rounded-2xl border border-sandstone bg-alabaster p-5 shadow-sm">
                <h3 class="font-serif text-lg font-semibold text-obsidian">Status History</h3>
                <div class="mt-3 space-y-2.5 text-xs" data-js-list data-page-size="5" data-pager-key="show-history">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $b->statusHistories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $hist): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                        <div class="border-l-2 border-brass pl-3">
                            <p class="font-semibold text-obsidian"><?php echo e($hist->to_status); ?> <span class="font-normal text-obsidian/55">by <?php echo e($hist->changedBy?->name ?? 'System'); ?></span></p>
                            <p class="text-[11px] text-obsidian/65"><?php echo e($hist->reason ?? $hist->notes); ?></p>
                        </div>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>
<?php /**PATH C:\abhi_workspace\hcn_new1\hcn\resources\views/livewire/admin/booking-show.blade.php ENDPATH**/ ?>