<div class="space-y-8">
    <div class="flex flex-col justify-between gap-4 border-b border-sandstone pb-5 sm:flex-row sm:items-end">
        <div>
            <p class="text-[11px] font-semibold uppercase tracking-[0.22em] text-brass">GST Invoices, Credit Notes, Expenses & Shifts</p>
            <h1 class="mt-1 font-serif text-3xl font-semibold text-obsidian">Finance & Cash Ledger Centre</h1>
            <p class="mt-1 text-sm text-obsidian/70">Property-scoped GST invoices, receipts, credit notes, vendor expenses, and cash drawer reconciliations.</p>
        </div>
        <select wire:model.live="propertyId" class="rounded-xl border border-sandstone bg-alabaster px-3.5 py-2 text-xs font-semibold text-obsidian">
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $properties; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $prop): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                <option value="<?php echo e($prop->id); ?>"><?php echo e($prop->code); ?> — <?php echo e($prop->name); ?></option>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
        </select>
    </div>

    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($flashMessage): ?>
        <div class="rounded-2xl border border-emerald-deep/25 bg-emerald-deep/10 px-4 py-3 text-sm font-medium text-emerald-deep"><?php echo e($flashMessage); ?></div>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($errorMessage): ?>
        <div class="rounded-2xl border border-amber-burnt/30 bg-amber-burnt/10 px-4 py-3 text-sm font-medium text-amber-burnt"><?php echo e($errorMessage); ?></div>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

    <div class="grid gap-8 lg:grid-cols-12">
        
        <div class="space-y-6 lg:col-span-8">
            <div class="overflow-hidden rounded-2xl border border-sandstone bg-alabaster shadow-sm">
                <div class="border-b border-sandstone px-5 py-4">
                    <h2 class="font-serif text-lg font-semibold text-obsidian">Tax Invoices (<?php echo e($invoices->count()); ?>)</h2>
                </div>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-sandstone text-left text-xs">
                        <thead class="bg-linen text-[11px] font-semibold uppercase tracking-wider text-obsidian/60">
                            <tr>
                                <th data-serial-col class="w-12 px-4 py-3 font-mono">S.No.</th>
                                <th class="px-4 py-3">Invoice #</th>
                                <th class="px-4 py-3">Property / Booking</th>
                                <th class="px-4 py-3">Guest</th>
                                <th class="px-4 py-3 text-right">Tax</th>
                                <th class="px-4 py-3 text-right">Grand Total</th>
                                <th class="px-4 py-3 text-right">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-sandstone/70 font-mono">
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $invoices; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $inv): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                                <tr <?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::$currentLoop['key'] = 'fin-inv-'.e($inv->id).''; ?>wire:key="fin-inv-<?php echo e($inv->id); ?>">
                                    <td data-serial-cell class="px-4 py-3 font-bold text-obsidian/65"><?php echo e($loop->iteration); ?></td>
                                    <td class="px-4 py-3 font-semibold text-obsidian">
                                        <?php echo e($inv->invoice_number); ?>

                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($inv->discount_amount > 0): ?>
                                            <span class="block font-sans text-[10px] font-semibold text-emerald-deep">
                                                <?php echo e($inv->discountSummaryLabel()); ?> (-₹<?php echo e(number_format($inv->discount_amount, 2)); ?>)
                                            </span>
                                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                    </td>
                                    <td class="px-4 py-3"><?php echo e($inv->property?->code); ?> · <?php echo e($inv->booking?->booking_number); ?></td>
                                    <td class="px-4 py-3 font-sans"><?php echo e($inv->guest?->full_name); ?></td>
                                    <td class="px-4 py-3 text-right">₹<?php echo e(number_format($inv->tax_total, 2)); ?></td>
                                    <td class="px-4 py-3 text-right font-semibold text-obsidian">₹<?php echo e(number_format($inv->grand_total, 2)); ?></td>
                                    <td class="px-4 py-3 text-right font-sans">
                                        <div class="inline-flex items-center gap-2">
                                            <a href="<?php echo e(route('documents.invoice', $inv->public_token)); ?>" target="_blank" class="font-semibold text-brass underline">View ↗</a>
                                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(auth()->user()?->isAdminOnly()): ?>
                                                <button
                                                    type="button"
                                                    wire:click="deleteInvoice(<?php echo e($inv->id); ?>)"
                                                    wire:confirm="Permanently delete invoice <?php echo e($inv->invoice_number); ?>?"
                                                    class="rounded-lg bg-rose-500/15 px-2 py-0.5 text-[11px] font-semibold text-rose-700 hover:bg-rose-600 hover:text-white"
                                                >
                                                    Delete
                                                </button>
                                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                        </div>
                                    </td>
                                </tr>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                                <tr><td colspan="7" class="px-4 py-6 text-center font-sans text-obsidian/60">No invoices generated yet.</td></tr>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="overflow-hidden rounded-2xl border border-sandstone bg-alabaster shadow-sm">
                <div class="border-b border-sandstone px-5 py-4">
                    <h2 class="font-serif text-lg font-semibold text-obsidian">Property Expenses & Vendor Bills</h2>
                </div>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-sandstone text-left text-xs">
                        <thead class="bg-linen text-[11px] font-semibold uppercase tracking-wider text-obsidian/60">
                            <tr>
                                <th class="px-4 py-3">Date</th>
                                <th class="px-4 py-3">Property</th>
                                <th class="px-4 py-3">Title / Vendor</th>
                                <th class="px-4 py-3">Status</th>
                                <th class="px-4 py-3 text-right">Amount</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-sandstone/70">
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $expenses; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $exp): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                                <tr>
                                    <td class="px-4 py-3 font-mono"><?php echo e($exp->expense_date->format('d M y')); ?></td>
                                    <td class="px-4 py-3 font-mono"><?php echo e($exp->property?->code); ?></td>
                                    <td class="px-4 py-3">
                                        <span class="font-semibold text-obsidian"><?php echo e($exp->title); ?></span>
                                        <span class="block text-[11px] text-obsidian/60"><?php echo e(ucfirst($exp->category)); ?> · <?php echo e($exp->vendor?->name ?? 'Direct'); ?></span>
                                    </td>
                                    <td class="px-4 py-3 uppercase"><?php echo e($exp->approval_status); ?></td>
                                    <td class="px-4 py-3 text-right font-mono font-semibold">₹<?php echo e(number_format($exp->amount, 2)); ?></td>
                                </tr>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                                <tr><td colspan="5" class="px-4 py-6 text-center text-obsidian/60">No property expenses logged.</td></tr>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        
        <div class="space-y-6 lg:col-span-4">
            <div class="rounded-2xl border border-sandstone bg-alabaster p-5 shadow-sm">
                <h3 class="font-serif text-lg font-semibold text-obsidian">Cash Drawer Shifts</h3>
                <form wire:submit="openShift" class="mt-3 flex gap-2 text-xs">
                    <input type="number" step="100" wire:model="openingCash" placeholder="Opening Float ₹" class="w-full rounded-xl border border-sandstone bg-linen px-3 py-2 font-mono">
                    <button type="submit" class="shrink-0 rounded-xl bg-obsidian px-4 py-2 font-semibold text-alabaster hover:bg-brass hover:text-obsidian">Open Shift</button>
                </form>

                <div class="mt-4 space-y-2.5 text-xs" data-js-list data-page-size="5" data-pager-key="fin-shifts">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $shifts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $shift): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                        <div class="rounded-xl border border-sandstone/80 bg-linen p-3">
                            <div class="flex items-center justify-between">
                                <span class="font-mono font-semibold text-obsidian"><?php echo e($shift->property?->code); ?> · <?php echo e($shift->user?->name); ?></span>
                                <span class="rounded px-2 py-0.5 text-[10px] font-semibold uppercase <?php echo e($shift->status === 'open' ? 'bg-emerald-deep/15 text-emerald-deep' : 'bg-stone-warm text-obsidian/70'); ?>"><?php echo e($shift->status); ?></span>
                            </div>
                            <p class="mt-1 font-mono text-[11px] text-obsidian/65">Opening: ₹<?php echo e(number_format($shift->opening_cash, 2)); ?> <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($shift->status === 'closed'): ?> · Variance: ₹<?php echo e(number_format($shift->variance_amount, 2)); ?> <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?></p>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($shift->status === 'open'): ?>
                                <div class="mt-2 flex gap-2">
                                    <input type="number" step="50" wire:model="countedCash" placeholder="Counted Cash ₹" class="w-full rounded-lg border border-sandstone bg-alabaster px-2.5 py-1 font-mono text-xs">
                                    <button type="button" wire:click="closeActiveShift(<?php echo e($shift->id); ?>)" class="rounded-lg border border-obsidian px-2.5 py-1 font-semibold hover:bg-obsidian hover:text-alabaster">Close</button>
                                </div>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </div>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                </div>
            </div>

            <div class="rounded-2xl border border-sandstone bg-alabaster p-5 shadow-sm">
                <h3 class="font-serif text-lg font-semibold text-obsidian">Record Property Expense</h3>
                <form wire:submit="recordExpense" class="mt-3 space-y-3 text-xs">
                    <select wire:model="vendorId" class="w-full rounded-xl border border-sandstone bg-linen px-3 py-2">
                        <option value="">Select Vendor (optional)...</option>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $vendors; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $v): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                            <option value="<?php echo e($v->id); ?>"><?php echo e($v->name); ?> (<?php echo e($v->category); ?>)</option>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                    </select>
                    <div class="grid grid-cols-2 gap-2">
                        <select wire:model="expCategory" class="rounded-xl border border-sandstone bg-linen px-2.5 py-2">
                            <option value="utilities">Utilities / CESC</option>
                            <option value="laundry">Laundry Vendor</option>
                            <option value="housekeeping">Housekeeping Supplies</option>
                            <option value="maintenance">Repairs & Maintenance</option>
                            <option value="staff_welfare">Staff Welfare</option>
                        </select>
                        <input type="date" wire:model="expDate" class="rounded-xl border border-sandstone bg-linen px-2.5 py-2 font-mono">
                    </div>
                    <input type="text" wire:model="expTitle" placeholder="Expense Title" class="w-full rounded-xl border border-sandstone bg-linen px-3 py-2">
                    <input type="number" step="10" wire:model="expAmount" placeholder="Amount ₹" class="w-full rounded-xl border border-sandstone bg-linen px-3 py-2 font-mono">
                    <button type="submit" class="w-full rounded-xl bg-obsidian px-4 py-2.5 font-semibold text-alabaster hover:bg-brass hover:text-obsidian">Post Expense</button>
                </form>
            </div>

            <div class="rounded-2xl border border-sandstone bg-alabaster p-5 shadow-sm">
                <h3 class="font-serif text-lg font-semibold text-obsidian">Issue Credit Note</h3>
                <form wire:submit="createCreditNote" class="mt-3 space-y-3 text-xs">
                    <select wire:model="creditInvoiceId" class="w-full rounded-xl border border-sandstone bg-linen px-3 py-2">
                        <option value="">Select Invoice...</option>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $invoices; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $inv): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                            <option value="<?php echo e($inv->id); ?>"><?php echo e($inv->invoice_number); ?> (₹<?php echo e(number_format($inv->grand_total, 0)); ?>)</option>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                    </select>
                    <input type="number" step="10" wire:model="creditAmount" placeholder="Credit Amount ₹" class="w-full rounded-xl border border-sandstone bg-linen px-3 py-2 font-mono">
                    <input type="text" wire:model="creditReason" class="w-full rounded-xl border border-sandstone bg-linen px-3 py-2">
                    <button type="submit" class="w-full rounded-xl border border-obsidian px-4 py-2 font-semibold text-obsidian hover:bg-obsidian hover:text-alabaster">Issue Credit Note</button>
                </form>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($creditNotes->isNotEmpty()): ?>
                    <div class="mt-3 space-y-1.5 border-t border-sandstone/70 pt-3 font-mono text-[11px]" data-js-list data-page-size="5" data-pager-key="fin-cn">
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $creditNotes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cn): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                            <p class="flex justify-between"><span><?php echo e($cn->credit_note_number); ?> (<?php echo e($cn->invoice?->invoice_number); ?>)</span><span>₹<?php echo e(number_format($cn->amount, 2)); ?></span></p>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                    </div>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </div>
        </div>
    </div>
</div>
<?php /**PATH C:\abhi_workspace\hcn_new1\hcn\resources\views/livewire/admin/finance-centre.blade.php ENDPATH**/ ?>