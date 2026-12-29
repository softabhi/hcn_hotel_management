<div class="space-y-8">
    <div class="flex flex-col justify-between gap-4 border-b border-sandstone pb-5 lg:flex-row lg:items-end">
        <div>
            <p class="text-[11px] font-semibold uppercase tracking-[0.22em] text-brass">Customer Intelligence & De-Duplication</p>
            <h1 class="mt-1 font-serif text-3xl font-semibold text-obsidian">Guest CRM & Stay History</h1>
            <p class="mt-1 text-sm text-obsidian/70">Create, view, edit, and manage guest profiles with profile photos, corporate GSTINs, VIP flags, incident logs, and duplicate merges.</p>
        </div>

        <div class="flex flex-wrap items-center gap-2.5">
            <select wire:model.live="vipFilter" class="rounded-xl border border-sandstone bg-alabaster px-3 py-2 text-xs font-medium text-obsidian focus:border-brass focus:outline-none">
                <option value="all">All Statuses</option>
                <option value="vip">VIP Guests Only</option>
                <option value="standard">Standard Guests</option>
                <option value="blacklisted">Restricted / Flagged</option>
            </select>
            <input type="search" wire:model.live.debounce.250ms="search" placeholder="Search name, phone, email, GSTIN..." class="w-full rounded-xl border border-sandstone bg-alabaster px-4 py-2 text-xs focus:border-brass focus:outline-none sm:w-64">
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($canManageCrm): ?>
                <button type="button" wire:click="openCreateGuestModal" class="inline-flex items-center gap-1.5 rounded-xl bg-obsidian px-4 py-2 text-xs font-semibold text-alabaster shadow-sm transition hover:bg-emerald-deep">
                    <span>+ Add New Guest</span>
                </button>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </div>
    </div>

    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($flashMessage): ?>
        <div class="rounded-2xl border border-emerald-deep/25 bg-emerald-deep/10 px-4 py-3 text-sm font-medium text-emerald-deep"><?php echo e($flashMessage); ?></div>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($errorMessage): ?>
        <div class="rounded-2xl border border-amber-burnt/30 bg-amber-burnt/10 px-4 py-3 text-sm font-medium text-amber-burnt"><?php echo e($errorMessage); ?></div>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($duplicates->isNotEmpty()): ?>
        <div class="rounded-2xl border border-brass/50 bg-brass/10 p-5">
            <h2 class="font-serif text-lg font-semibold text-obsidian">Potential Duplicate Guest Profiles (<?php echo e($duplicates->count()); ?>)</h2>
            <p class="mt-1 text-xs text-obsidian/75">Matching normalized phone numbers or emails detected across stays. Merging preserves all bookings, documents, and consents cleanly.</p>
            <div class="mt-3 space-y-2.5" data-js-list data-page-size="5" data-pager-key="crm-dups">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $duplicates; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $group): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                    <?php
                        $primary = $group['guests']->first();
                        $secondaries = $group['guests']->slice(1);
                    ?>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $secondaries; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $dup): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                        <div class="flex flex-wrap items-center justify-between gap-3 rounded-xl border border-sandstone bg-alabaster px-4 py-3 text-xs">
                            <div>
                                <span class="font-semibold text-obsidian"><?php echo e($primary->full_name); ?> (#<?php echo e($primary->id); ?>)</span>
                                <span class="mx-2 text-brass">← merge duplicate ←</span>
                                <span class="font-semibold text-obsidian"><?php echo e($dup->full_name); ?> (#<?php echo e($dup->id); ?>)</span>
                                <span class="ml-2 font-mono text-[11px] text-obsidian/60">(<?php echo e($group['key']); ?>)</span>
                            </div>
                            <button type="button" wire:click="mergePair(<?php echo e($primary->id); ?>, <?php echo e($dup->id); ?>)" class="rounded-lg bg-obsidian px-3.5 py-1.5 font-semibold text-alabaster hover:bg-brass hover:text-obsidian">
                                Merge Profiles
                            </button>
                        </div>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
            </div>
        </div>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

    <div class="grid gap-8 lg:grid-cols-12">
        <div class="overflow-hidden rounded-2xl border border-sandstone bg-alabaster shadow-sm lg:col-span-8">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-sandstone text-left text-xs" data-page-size="10" data-pager-key="crm-guests-table">
                    <thead class="bg-linen text-[11px] font-semibold uppercase tracking-wider text-obsidian/65">
                        <tr>
                            <th class="px-3 py-3" data-serial-col>S.No.</th>
                            <th class="px-4 py-3">Guest</th>
                            <th class="px-4 py-3">Contact</th>
                            <th class="px-3 py-3">Home Property</th>
                            <th class="px-3 py-3 text-right">Stays</th>
                            <th class="px-3 py-3 text-right">Flags</th>
                            <th class="px-4 py-3 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-sandstone/70">
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $guests; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $idx => $g): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                            <?php
                                $photoUrl = $g->resolvedProfilePhotoUrl();
                            ?>
                            <tr class="hover:bg-stone-warm/40">
                                <td class="px-3 py-3 font-mono text-[11px] text-obsidian/65" data-serial-cell><?php echo e($idx + 1); ?></td>
                                <td class="px-4 py-3">
                                    <div class="flex items-center gap-3">
                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($photoUrl): ?>
                                            <img src="<?php echo e($photoUrl); ?>" alt="<?php echo e($g->full_name); ?>" class="h-10 w-10 shrink-0 rounded-xl object-cover shadow-xs ring-1 ring-sandstone">
                                        <?php else: ?>
                                            <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-gradient-to-br from-emerald-deep via-aurora-indigo to-brass font-serif text-xs font-bold tracking-wider text-white shadow-xs">
                                                <?php echo e($g->initials()); ?>

                                            </span>
                                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                        <div class="min-w-0">
                                            <p class="font-semibold text-obsidian">
                                                <?php echo e($g->full_name); ?>

                                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($g->vip_status === 'vip'): ?>
                                                    <span class="ml-1 rounded bg-brass/25 px-1.5 py-0.5 text-[10px] font-bold text-obsidian">VIP</span>
                                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($g->vip_status === 'blacklisted'): ?>
                                                    <span class="ml-1 rounded bg-amber-burnt/20 px-1.5 py-0.5 text-[10px] font-bold text-amber-burnt">RESTRICTED</span>
                                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                            </p>
                                            <p class="truncate text-[11px] text-obsidian/60">
                                                <?php echo e(collect([$g->city, $g->state])->filter()->implode(', ') ?: $g->nationality); ?>

                                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($g->company_gstin): ?>
                                                    · <span class="font-mono text-[10px] text-aurora-indigo"><?php echo e($g->company_gstin); ?></span>
                                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                            </p>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-4 py-3 font-mono text-[11px]">
                                    <span class="block text-obsidian"><?php echo e($g->phone); ?></span>
                                    <span class="text-obsidian/60"><?php echo e($g->email ?: '—'); ?></span>
                                </td>
                                <td class="px-3 py-3 font-mono text-obsidian/75"><?php echo e($g->primaryProperty?->code ?? 'GROUP'); ?></td>
                                <td class="px-3 py-3 text-right font-mono font-semibold"><?php echo e($g->bookings_count); ?></td>
                                <td class="px-3 py-3 text-right">
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($canManageCrm): ?>
                                        <div class="inline-flex gap-1">
                                            <button type="button" wire:click="toggleVip(<?php echo e($g->id); ?>)" class="rounded-lg border border-sandstone px-2 py-1 text-[11px] font-semibold hover:bg-stone-warm">
                                                <?php echo e($g->vip_status === 'vip' ? 'Un-VIP' : 'VIP'); ?>

                                            </button>
                                            <button type="button" wire:click="toggleBlacklist(<?php echo e($g->id); ?>)" class="rounded-lg border border-sandstone px-2 py-1 text-[11px] font-semibold hover:bg-stone-warm">
                                                <?php echo e($g->vip_status === 'blacklisted' ? 'Allow' : 'Restrict'); ?>

                                            </button>
                                        </div>
                                    <?php else: ?>
                                        <span class="font-mono text-[11px] uppercase text-obsidian/60"><?php echo e($g->vip_status); ?></span>
                                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                </td>
                                <td class="px-4 py-3 text-right">
                                    <div class="inline-flex flex-wrap justify-end gap-1.5">
                                        <button type="button" wire:click="viewGuest(<?php echo e($g->id); ?>)" class="rounded-lg border border-sandstone bg-white px-2.5 py-1 text-[11px] font-semibold text-obsidian hover:border-aurora-indigo hover:text-aurora-indigo">
                                            View
                                        </button>
                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($canManageCrm): ?>
                                            <button type="button" wire:click="editGuest(<?php echo e($g->id); ?>)" class="rounded-lg border border-emerald-deep/30 bg-emerald-deep/10 px-2.5 py-1 text-[11px] font-semibold text-emerald-deep hover:bg-emerald-deep hover:text-white">
                                                Edit
                                            </button>
                                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($isAdminOnly): ?>
                                            <button type="button" wire:click="deleteGuest(<?php echo e($g->id); ?>)" wire:confirm="Permanently delete guest profile <?php echo e($g->full_name); ?>?" class="rounded-lg border border-rose-300 bg-rose-50 px-2.5 py-1 text-[11px] font-semibold text-rose-700 hover:bg-rose-600 hover:text-white">
                                                Delete
                                            </button>
                                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                    </div>
                                </td>
                            </tr>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                            <tr data-empty-placeholder>
                                <td colspan="7" class="px-4 py-8 text-center text-obsidian/60">No guest profiles found in active property scope.</td>
                            </tr>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <div class="space-y-6 lg:col-span-4">
            <div class="rounded-2xl border border-sandstone bg-alabaster p-5 shadow-sm">
                <h2 class="font-serif text-lg font-semibold text-obsidian">Log Guest Note / Incident</h2>
                <form wire:submit="addIncident" class="mt-3 space-y-3">
                    <select wire:model="incidentGuestId" class="w-full rounded-xl border border-sandstone bg-linen px-3 py-2 text-xs">
                        <option value="">Select guest...</option>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $guests; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $g): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                            <option value="<?php echo e($g->id); ?>"><?php echo e($g->full_name); ?> (<?php echo e($g->phone); ?>)</option>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                    </select>
                    <select wire:model="incidentType" class="w-full rounded-xl border border-sandstone bg-linen px-3 py-2 text-xs">
                        <option value="note">Preference / Hospitality Note</option>
                        <option value="noise">Noise / Curfew Warning</option>
                        <option value="damage">Room Damage Report</option>
                        <option value="payment_issue">Payment Dispute</option>
                    </select>
                    <textarea wire:model="incidentSummary" rows="3" placeholder="Incident details..." class="w-full rounded-xl border border-sandstone bg-linen px-3 py-2 text-xs"></textarea>
                    <button type="submit" class="w-full rounded-xl bg-obsidian px-4 py-2.5 text-xs font-semibold text-alabaster hover:bg-brass hover:text-obsidian">
                        Save CRM Log
                    </button>
                </form>
            </div>

            <div class="rounded-2xl border border-sandstone bg-alabaster p-5 shadow-sm">
                <h2 class="font-serif text-lg font-semibold text-obsidian">Recent Incident Logs</h2>
                <div class="mt-3 space-y-2.5 text-xs" data-js-list data-page-size="5" data-pager-key="crm-incidents">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $incidents; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $inc): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                        <div class="rounded-xl bg-linen p-3">
                            <p class="font-semibold text-obsidian"><?php echo e($inc->guest?->full_name); ?> <span class="ml-1 font-mono text-[10px] text-obsidian/55">(<?php echo e(strtoupper($inc->category)); ?>)</span></p>
                            <p class="mt-1 text-obsidian/75"><?php echo e($inc->description); ?></p>
                        </div>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                        <p class="text-obsidian/60" data-empty-placeholder>No guest incident logs.</p>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    
    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($showGuestModal): ?>
        <div <?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::$currentLoop['key'] = 'guest-crm-modal'; ?>wire:key="guest-crm-modal" data-modal-root="true" class="fixed inset-0 z-50 flex items-center justify-center overflow-y-auto bg-midnight/75 p-4 backdrop-blur-sm">
            <div <?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::$currentLoop['key'] = 'guest-crm-modal-card'; ?>wire:key="guest-crm-modal-card" class="my-8 w-full max-w-3xl overflow-hidden rounded-3xl border border-sandstone bg-white shadow-2xl">
                <div class="flex items-center justify-between border-b border-sandstone bg-linen px-6 py-4">
                    <div>
                        <p class="text-[10px] font-bold uppercase tracking-[0.22em] text-brass">
                            <?php echo e($guestModalMode === 'create' ? 'New Guest Registration' : ($guestModalMode === 'view' ? 'Guest 360° Dossier' : 'Edit Guest Record')); ?>

                        </p>
                        <h3 class="font-serif text-2xl font-semibold text-obsidian">
                            <?php echo e($guestModalMode === 'create' ? 'Create Guest CRM Profile' : $guestFullName); ?>

                        </h3>
                    </div>
                    <button type="button" wire:click="closeGuestModal" class="rounded-xl border border-sandstone bg-white px-3 py-1.5 text-xs font-semibold text-obsidian hover:bg-stone-warm">
                        Close ✕
                    </button>
                </div>

                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($guestModalMode === 'view' && $viewingGuest): ?>
                    <div class="max-h-[78vh] space-y-6 overflow-y-auto p-6 text-xs">
                        <div class="flex flex-col gap-5 rounded-2xl border border-sandstone bg-linen/60 p-5 sm:flex-row sm:items-center sm:justify-between">
                            <div class="flex items-center gap-4">
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($viewingGuest->resolvedProfilePhotoUrl()): ?>
                                    <img src="<?php echo e($viewingGuest->resolvedProfilePhotoUrl()); ?>" alt="<?php echo e($viewingGuest->full_name); ?>" class="h-20 w-20 rounded-2xl object-cover shadow-md ring-2 ring-brass/40">
                                <?php else: ?>
                                    <span class="flex h-20 w-20 items-center justify-center rounded-2xl bg-gradient-to-br from-emerald-deep via-aurora-indigo to-brass font-serif text-2xl font-bold text-white shadow-md">
                                        <?php echo e($viewingGuest->initials()); ?>

                                    </span>
                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                <div>
                                    <div class="flex flex-wrap items-center gap-2">
                                        <h4 class="font-serif text-2xl font-semibold text-obsidian"><?php echo e($viewingGuest->full_name); ?></h4>
                                        <span class="rounded-full bg-obsidian px-2.5 py-0.5 text-[10px] font-bold uppercase text-brass-light"><?php echo e($viewingGuest->vip_status); ?></span>
                                    </div>
                                    <p class="mt-1 font-mono text-obsidian/75"><?php echo e($viewingGuest->phone); ?> · <?php echo e($viewingGuest->email ?: 'No email on file'); ?></p>
                                    <p class="mt-1 text-obsidian/65">
                                        Home Property: <strong><?php echo e($viewingGuest->primaryProperty?->name ?? 'All Properties'); ?></strong> ·
                                        Nationality: <?php echo e($viewingGuest->nationality); ?>

                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($viewingGuest->gender): ?> · Gender: <?php echo e(ucfirst($viewingGuest->gender)); ?> <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                    </p>
                                </div>
                            </div>
                            <div class="flex flex-wrap gap-2">
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($canManageCrm): ?>
                                    <button type="button" wire:click="editGuest(<?php echo e($viewingGuest->id); ?>)" class="rounded-xl bg-obsidian px-4 py-2 font-semibold text-alabaster hover:bg-emerald-deep">
                                        Edit Profile
                                    </button>
                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($isAdminOnly): ?>
                                    <button type="button" wire:click="deleteGuest(<?php echo e($viewingGuest->id); ?>)" wire:confirm="Permanently delete <?php echo e($viewingGuest->full_name); ?>?" class="rounded-xl border border-rose-300 bg-rose-50 px-4 py-2 font-semibold text-rose-700 hover:bg-rose-600 hover:text-white">
                                        Delete
                                    </button>
                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            </div>
                        </div>

                        <div class="grid gap-4 sm:grid-cols-2">
                            <div class="rounded-2xl border border-sandstone p-4">
                                <p class="text-[10px] font-bold uppercase tracking-wider text-obsidian/55">Address & Location</p>
                                <p class="mt-1.5 font-medium text-obsidian"><?php echo e($viewingGuest->address_line ?: '—'); ?></p>
                                <p class="text-obsidian/70"><?php echo e(collect([$viewingGuest->city, $viewingGuest->state, $viewingGuest->country])->filter()->implode(', ')); ?></p>
                            </div>
                            <div class="rounded-2xl border border-sandstone p-4">
                                <p class="text-[10px] font-bold uppercase tracking-wider text-obsidian/55">Corporate Billing & Notes</p>
                                <p class="mt-1.5 font-medium text-obsidian"><?php echo e($viewingGuest->company_name ?: 'Personal Stay Profile'); ?></p>
                                <p class="font-mono text-aurora-indigo"><?php echo e($viewingGuest->company_gstin ? 'GSTIN: '.$viewingGuest->company_gstin : 'No GSTIN saved'); ?></p>
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($viewingGuest->notes): ?>
                                    <p class="mt-2 rounded-lg bg-linen p-2 text-obsidian/75"><?php echo e($viewingGuest->notes); ?></p>
                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            </div>
                        </div>

                        <div>
                            <h5 class="font-serif text-lg font-semibold text-obsidian">Recent Stays (<?php echo e($viewingGuest->bookings->count()); ?>)</h5>
                            <div class="mt-2 space-y-2">
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $viewingGuest->bookings; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $bk): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                                    <div class="flex flex-wrap items-center justify-between gap-2 rounded-xl border border-sandstone bg-linen/50 px-4 py-2.5">
                                        <div>
                                            <span class="font-mono font-bold text-aurora-indigo"><?php echo e($bk->booking_number); ?></span>
                                            <span class="ml-2 font-medium text-obsidian"><?php echo e($bk->property?->name); ?></span>
                                            <span class="ml-2 text-obsidian/60"><?php echo e($bk->check_in_date?->format('d M Y')); ?> → <?php echo e($bk->check_out_date?->format('d M Y')); ?></span>
                                        </div>
                                        <div class="font-mono font-semibold text-obsidian">
                                            ₹<?php echo e(number_format((float) $bk->total_amount, 2)); ?> · <?php echo e(strtoupper($bk->status->value)); ?>

                                        </div>
                                    </div>
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                                    <p class="text-obsidian/60">No reservations linked to this guest yet.</p>
                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            </div>
                        </div>
                    </div>
                <?php else: ?>
                    <form wire:submit="saveGuest" class="max-h-[78vh] space-y-5 overflow-y-auto p-6 text-xs">
                        
                        <div class="flex flex-col gap-4 rounded-2xl border border-sandstone bg-linen/60 p-4 sm:flex-row sm:items-center">
                            <div class="shrink-0">
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($guestPhotoUpload): ?>
                                    <img src="<?php echo e($guestPhotoUpload->temporaryUrl()); ?>" alt="Preview" class="h-16 w-16 rounded-2xl object-cover shadow-sm ring-2 ring-emerald-deep/40">
                                <?php elseif($guestPhotoUrl !== ''): ?>
                                    <img src="<?php echo e($guestPhotoUrl); ?>" alt="Guest avatar" class="h-16 w-16 rounded-2xl object-cover shadow-sm ring-1 ring-sandstone">
                                <?php else: ?>
                                    <span class="flex h-16 w-16 items-center justify-center rounded-2xl bg-gradient-to-br from-emerald-deep via-aurora-indigo to-brass font-serif text-lg font-bold text-white">
                                        <?php echo e(mb_strtoupper(mb_substr($guestFullName ?: 'G', 0, 1))); ?>

                                    </span>
                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            </div>
                            <div class="min-w-0 flex-1 space-y-2">
                                <label class="block font-semibold text-obsidian">Guest Profile Photo (Optional Upload or Image URL)</label>
                                <div class="grid gap-2 sm:grid-cols-2">
                                    <input <?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::$currentLoop['key'] = 'guest-photo-upload-input'; ?>wire:key="guest-photo-upload-input" type="file" wire:model="guestPhotoUpload" accept="image/*" class="w-full rounded-xl border border-sandstone bg-white px-3 py-1.5 text-[11px]">
                                    <input <?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::$currentLoop['key'] = 'guest-photo-url-input'; ?>wire:key="guest-photo-url-input" type="text" wire:model="guestPhotoUrl" placeholder="Or paste image URL (/storage/... or https://...)" class="w-full rounded-xl border border-sandstone bg-white px-3 py-1.5 text-[11px]">
                                </div>
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['guestPhotoUpload'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <span class="block text-amber-burnt"><?php echo e($message); ?></span> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($guestPhotoUrl !== '' || $guestPhotoUpload): ?>
                                    <button type="button" wire:click="removeGuestPhoto" class="text-[11px] font-semibold text-rose-600 hover:underline">Remove Profile Photo</button>
                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            </div>
                        </div>

                        <div class="grid gap-4 sm:grid-cols-3">
                            <div class="sm:col-span-2">
                                <label class="mb-1 block font-semibold text-obsidian/75">Full Name *</label>
                                <input type="text" wire:model="guestFullName" required placeholder="e.g. Dr. Indranil Mukherjee" class="w-full rounded-xl border border-sandstone bg-linen px-3 py-2 text-sm">
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['guestFullName'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <span class="text-amber-burnt"><?php echo e($message); ?></span> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            </div>
                            <div>
                                <label class="mb-1 block font-semibold text-obsidian/75">Profile Status *</label>
                                <select wire:model="guestVipStatus" class="w-full rounded-xl border border-sandstone bg-linen px-3 py-2 text-sm">
                                    <option value="standard">Standard Guest</option>
                                    <option value="vip">VIP Guest</option>
                                    <option value="blacklisted">Restricted / Blacklisted</option>
                                </select>
                            </div>
                        </div>

                        <div class="grid gap-4 sm:grid-cols-3">
                            <div>
                                <label class="mb-1 block font-semibold text-obsidian/75">Mobile Phone *</label>
                                <input type="text" wire:model="guestPhone" required placeholder="+919830012345" class="w-full rounded-xl border border-sandstone bg-linen px-3 py-2 font-mono text-sm">
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['guestPhone'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <span class="text-amber-burnt"><?php echo e($message); ?></span> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            </div>
                            <div>
                                <label class="mb-1 block font-semibold text-obsidian/75">Email Address</label>
                                <input type="email" wire:model="guestEmail" placeholder="guest@example.com" class="w-full rounded-xl border border-sandstone bg-linen px-3 py-2 text-sm">
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['guestEmail'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <span class="text-amber-burnt"><?php echo e($message); ?></span> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            </div>
                            <div>
                                <label class="mb-1 block font-semibold text-obsidian/75">Home Property</label>
                                <select wire:model="guestPrimaryPropertyId" class="w-full rounded-xl border border-sandstone bg-linen px-3 py-2 text-sm">
                                    <option value="">Group / All Properties</option>
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $properties; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $prop): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                                        <option value="<?php echo e($prop->id); ?>"><?php echo e($prop->code); ?> — <?php echo e($prop->name); ?></option>
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                                </select>
                            </div>
                        </div>

                        <div class="grid gap-4 sm:grid-cols-4">
                            <div>
                                <label class="mb-1 block font-semibold text-obsidian/75">Gender</label>
                                <select wire:model="guestGender" class="w-full rounded-xl border border-sandstone bg-linen px-3 py-2">
                                    <option value="">Prefer not to say</option>
                                    <option value="male">Male</option>
                                    <option value="female">Female</option>
                                    <option value="other">Other</option>
                                </select>
                            </div>
                            <div>
                                <label class="mb-1 block font-semibold text-obsidian/75">Date of Birth</label>
                                <input type="date" wire:model="guestDob" class="w-full rounded-xl border border-sandstone bg-linen px-3 py-2 font-mono">
                            </div>
                            <div>
                                <label class="mb-1 block font-semibold text-obsidian/75">Nationality</label>
                                <input type="text" wire:model="guestNationality" class="w-full rounded-xl border border-sandstone bg-linen px-3 py-2">
                            </div>
                            <div>
                                <label class="mb-1 block font-semibold text-obsidian/75">Country</label>
                                <input type="text" wire:model="guestCountry" class="w-full rounded-xl border border-sandstone bg-linen px-3 py-2">
                            </div>
                        </div>

                        <div class="grid gap-4 sm:grid-cols-3">
                            <div>
                                <label class="mb-1 block font-semibold text-obsidian/75">City</label>
                                <input type="text" wire:model="guestCity" class="w-full rounded-xl border border-sandstone bg-linen px-3 py-2">
                            </div>
                            <div>
                                <label class="mb-1 block font-semibold text-obsidian/75">State</label>
                                <input type="text" wire:model="guestState" class="w-full rounded-xl border border-sandstone bg-linen px-3 py-2">
                            </div>
                            <div>
                                <label class="mb-1 block font-semibold text-obsidian/75">Street Address</label>
                                <input type="text" wire:model="guestAddress" placeholder="House / Street / Landmark" class="w-full rounded-xl border border-sandstone bg-linen px-3 py-2">
                            </div>
                        </div>

                        <div class="grid gap-4 sm:grid-cols-2">
                            <div>
                                <label class="mb-1 block font-semibold text-obsidian/75">Corporate / Company Name</label>
                                <input type="text" wire:model="guestCompanyName" placeholder="Optional B2B billing entity" class="w-full rounded-xl border border-sandstone bg-linen px-3 py-2">
                            </div>
                            <div>
                                <label class="mb-1 block font-semibold text-obsidian/75">Corporate GSTIN</label>
                                <input type="text" wire:model="guestCompanyGstin" placeholder="19AABCH1234F1Z5" class="w-full rounded-xl border border-sandstone bg-linen px-3 py-2 font-mono uppercase">
                            </div>
                        </div>

                        <div>
                            <label class="mb-1 block font-semibold text-obsidian/75">Hospitality Preferences & Internal Notes</label>
                            <textarea wire:model="guestNotes" rows="2" placeholder="Dietary preferences, quiet floor, medical attendant notes..." class="w-full rounded-xl border border-sandstone bg-linen px-3 py-2"></textarea>
                        </div>

                        <div class="flex flex-wrap items-center justify-end gap-3 border-t border-sandstone pt-4">
                            <button type="button" wire:click="closeGuestModal" class="rounded-xl border border-sandstone px-5 py-2.5 font-semibold text-obsidian hover:bg-stone-warm">
                                Cancel
                            </button>
                            <button type="submit" class="rounded-xl bg-obsidian px-6 py-2.5 font-semibold text-alabaster shadow-sm transition hover:bg-emerald-deep">
                                <?php echo e($editingGuestId ? 'Save Guest Changes' : 'Create Guest Profile'); ?>

                            </button>
                        </div>
                    </form>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </div>
        </div>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
</div>
<?php /**PATH C:\abhi_workspace\hcn_new1\hcn\resources\views/livewire/admin/guest-crm-manager.blade.php ENDPATH**/ ?>