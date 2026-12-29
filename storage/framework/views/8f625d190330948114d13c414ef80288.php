<div class="space-y-7">
    
    <div class="flex flex-col justify-between gap-4 border-b border-sandstone/80 pb-5 lg:flex-row lg:items-end">
        <div>
            <div class="flex flex-wrap items-center gap-2">
                <span class="inline-flex items-center gap-1.5 rounded-full border border-brass/30 bg-brass/10 px-3 py-1 text-[10px] font-bold uppercase tracking-[0.2em] text-obsidian">
                    <span class="h-1.5 w-1.5 rounded-full bg-aurora-emerald"></span>
                    <?php echo e($isGlobalMode ? 'Consolidated Group Intelligence' : ($activeProperty?->code . ' · Property Operations')); ?>

                </span>
                <span class="rounded-full border border-sandstone bg-white/80 px-2.5 py-0.5 font-mono text-[10px] font-semibold text-obsidian/70">
                    <?php echo e(now()->format('F Y')); ?>

                </span>
            </div>
            <h1 class="mt-2 font-serif text-3xl font-semibold text-obsidian sm:text-4xl">
                <?php echo e($isGlobalMode ? 'Portfolio Command Dashboard' : ($activeProperty?->name ?? 'Property Overview')); ?>

            </h1>
            <p class="mt-1 text-sm text-obsidian/70">
                Real-time arrivals, occupancy telemetry, housekeeping queue, and monthly financial metrics.
            </p>
        </div>

        <div class="flex flex-wrap items-center gap-2.5 print:hidden">
            <button type="button" onclick="window.hcnPrintPage ? window.hcnPrintPage('Dashboard-Summary') : window.print()"
                class="hcn-btn-lift inline-flex items-center gap-1.5 rounded-xl border border-sandstone bg-white px-3.5 py-2.5 text-xs font-semibold text-obsidian shadow-xs transition hover:border-obsidian hover:bg-linen">
                <span>🖨 Print Summary</span>
            </button>
            <a href="<?php echo e(route('admin.calendar')); ?>" wire:navigate
                class="hcn-btn-lift inline-flex items-center gap-1.5 rounded-xl border border-obsidian/20 bg-alabaster px-4 py-2.5 text-xs font-semibold text-obsidian shadow-xs transition hover:border-obsidian hover:bg-white">
                <span>📅 Tape Chart</span>
            </a>
            <a href="<?php echo e(route('admin.bookings')); ?>" wire:navigate
                class="btn-aurora inline-flex items-center gap-1.5 px-5 py-2.5 text-xs font-bold tracking-wide shadow-md">
                <span>+ New Reservation / Desk</span>
            </a>
        </div>
    </div>

    
    <div class="grid grid-cols-2 gap-3 sm:grid-cols-3 lg:grid-cols-6 print:hidden">
        <a href="<?php echo e(route('admin.bookings')); ?>" wire:navigate
            class="hcn-quick-tile group flex items-center gap-3 rounded-2xl border border-sandstone/85 bg-white/90 p-3.5 shadow-xs backdrop-blur-md">
            <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-gradient-to-br from-[#0052CC] to-[#0E7AFE] text-white shadow-sm transition-transform duration-300 group-hover:scale-110">
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
            </span>
            <div class="min-w-0">
                <span class="block truncate text-xs font-bold text-obsidian">Front Desk</span>
                <span class="block truncate text-[10px] text-obsidian/60">Walk-in &amp; Check-in</span>
            </div>
        </a>

        <a href="<?php echo e(route('admin.calendar')); ?>" wire:navigate
            class="hcn-quick-tile group flex items-center gap-3 rounded-2xl border border-sandstone/85 bg-white/90 p-3.5 shadow-xs backdrop-blur-md">
            <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-gradient-to-br from-[#F97316] to-[#FF8A00] text-white shadow-sm transition-transform duration-300 group-hover:scale-110">
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
            </span>
            <div class="min-w-0">
                <span class="block truncate text-xs font-bold text-obsidian">Room Matrix</span>
                <span class="block truncate text-[10px] text-obsidian/60">Live Tape Chart</span>
            </div>
        </a>

        <a href="<?php echo e(route('admin.guests')); ?>" wire:navigate
            class="hcn-quick-tile group flex items-center gap-3 rounded-2xl border border-sandstone/85 bg-white/90 p-3.5 shadow-xs backdrop-blur-md">
            <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-gradient-to-br from-aurora-indigo to-aurora-violet text-white shadow-sm transition-transform duration-300 group-hover:scale-110">
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
            </span>
            <div class="min-w-0">
                <span class="block truncate text-xs font-bold text-obsidian">Guest CRM</span>
                <span class="block truncate text-[10px] text-obsidian/60">Profiles &amp; KYC</span>
            </div>
        </a>

        <a href="<?php echo e(route('admin.operations')); ?>" wire:navigate
            class="hcn-quick-tile group flex items-center gap-3 rounded-2xl border border-sandstone/85 bg-white/90 p-3.5 shadow-xs backdrop-blur-md">
            <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-gradient-to-br from-aurora-emerald to-aurora-teal text-white shadow-sm transition-transform duration-300 group-hover:scale-110">
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            </span>
            <div class="min-w-0">
                <span class="block truncate text-xs font-bold text-obsidian">Housekeeping</span>
                <span class="block truncate text-[10px] text-obsidian/60"><?php echo e($openHousekeeping); ?> open tasks</span>
            </div>
        </a>

        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($canViewFinance): ?>
            <a href="<?php echo e(route('admin.finance')); ?>" wire:navigate
                class="hcn-quick-tile group flex items-center gap-3 rounded-2xl border border-sandstone/85 bg-white/90 p-3.5 shadow-xs backdrop-blur-md">
                <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-gradient-to-br from-emerald-deep to-obsidian text-brass-light shadow-sm transition-transform duration-300 group-hover:scale-110">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 14l6-6m-5.5.5h.01m4.99 5h.01M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16l3.5-2 3.5 2 3.5-2 3.5 2z"/></svg>
                </span>
                <div class="min-w-0">
                    <span class="block truncate text-xs font-bold text-obsidian">GST &amp; Cash</span>
                    <span class="block truncate text-[10px] text-obsidian/60">Folios &amp; Invoices</span>
                </div>
            </a>

            <a href="<?php echo e(route('admin.reports')); ?>" wire:navigate
                class="hcn-quick-tile group flex items-center gap-3 rounded-2xl border border-sandstone/85 bg-white/90 p-3.5 shadow-xs backdrop-blur-md">
                <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-gradient-to-br from-brass-dark to-brass text-white shadow-sm transition-transform duration-300 group-hover:scale-110">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
                </span>
                <div class="min-w-0">
                    <span class="block truncate text-xs font-bold text-obsidian">Reports &amp; PDF</span>
                    <span class="block truncate text-[10px] text-obsidian/60">Audit &amp; CSV</span>
                </div>
            </a>
        <?php else: ?>
            <a href="<?php echo e(route('admin.inventory')); ?>" wire:navigate
                class="hcn-quick-tile group flex items-center gap-3 rounded-2xl border border-sandstone/85 bg-white/90 p-3.5 shadow-xs backdrop-blur-md">
                <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-gradient-to-br from-emerald-deep to-obsidian text-brass-light shadow-sm transition-transform duration-300 group-hover:scale-110">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                </span>
                <div class="min-w-0">
                    <span class="block truncate text-xs font-bold text-obsidian">Room Units</span>
                    <span class="block truncate text-[10px] text-obsidian/60"><?php echo e($kpis['total_units']); ?> active units</span>
                </div>
            </a>

            <a href="<?php echo e(route('admin.profile')); ?>" wire:navigate
                class="hcn-quick-tile group flex items-center gap-3 rounded-2xl border border-sandstone/85 bg-white/90 p-3.5 shadow-xs backdrop-blur-md">
                <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-gradient-to-br from-brass-dark to-brass text-white shadow-sm transition-transform duration-300 group-hover:scale-110">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                </span>
                <div class="min-w-0">
                    <span class="block truncate text-xs font-bold text-obsidian">My Profile</span>
                    <span class="block truncate text-[10px] text-obsidian/60">Shift &amp; Security</span>
                </div>
            </a>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
    </div>

    
    <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
        <div class="glass-card relative overflow-hidden rounded-2xl border border-emerald-500/20 p-5">
            <div class="absolute inset-x-0 top-0 h-1 bg-gradient-to-r from-[#0052CC] via-aurora-emerald to-aurora-teal"></div>
            <div class="flex items-center justify-between">
                <span class="text-[11px] font-semibold uppercase tracking-[0.18em] text-emerald-deep">Occupancy MTD</span>
                <span class="rounded-full bg-emerald-500/10 px-2 py-0.5 font-mono text-[10px] font-bold text-emerald-deep"><?php echo e($propertiesCount); ?> Prop</span>
            </div>
            <p class="mt-2 font-mono text-3xl font-semibold text-obsidian"><?php echo e(number_format($kpis['occupancy_percent'], 1)); ?>%</p>
            <div class="mt-2.5 h-1.5 w-full overflow-hidden rounded-full bg-obsidian/10">
                <div class="h-full rounded-full bg-gradient-to-r from-[#0052CC] via-aurora-emerald to-[#FF8A00] transition-all duration-700"
                    style="width: <?php echo e(min(100, max(2, (float) $kpis['occupancy_percent']))); ?>%"></div>
            </div>
            <p class="mt-2 text-xs text-obsidian/65"><?php echo e($kpis['occupied_nights']); ?> / <?php echo e($kpis['sellable_unit_nights']); ?> sellable unit-nights</p>
        </div>

        <div class="glass-card relative overflow-hidden rounded-2xl border border-indigo-500/20 p-5">
            <div class="absolute inset-x-0 top-0 h-1 bg-gradient-to-r from-aurora-indigo to-aurora-violet"></div>
            <span class="text-[11px] font-semibold uppercase tracking-[0.18em] text-indigo-700">In-House & Arrivals</span>
            <p class="mt-2 font-mono text-3xl font-semibold text-obsidian"><?php echo e($inHouseCount); ?> <span class="text-base font-normal text-obsidian/60">in-house</span></p>
            <p class="mt-1 text-xs text-obsidian/65"><?php echo e($arrivalsToday->count()); ?> arrivals today · <?php echo e($departuresToday->count()); ?> departures · <?php echo e($pendingEnquiriesCount); ?> enquiries</p>
        </div>

        <div class="glass-card relative overflow-hidden rounded-2xl border border-amber-500/25 p-5">
            <div class="absolute inset-x-0 top-0 h-1 bg-gradient-to-r from-brass to-aurora-rose"></div>
            <span class="text-[11px] font-semibold uppercase tracking-[0.18em] text-brass">Operations & Messaging</span>
            <p class="mt-2 font-mono text-3xl font-semibold text-obsidian"><?php echo e($openHousekeeping + $openMaintenance); ?></p>
            <p class="mt-1 text-xs text-obsidian/65">
                <?php echo e($openHousekeeping); ?> housekeeping · <?php echo e($openMaintenance); ?> maintenance ·
                <span class="<?php echo e($failedNotifications > 0 ? 'font-semibold text-amber-burnt' : ''); ?>"><?php echo e($failedNotifications); ?> failed msgs</span>
            </p>
        </div>

        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($canViewFinance): ?>
            <div class="aurora-hero-mesh relative overflow-hidden rounded-2xl border border-white/15 p-5 text-alabaster shadow-lg">
                <div class="absolute inset-x-0 top-0 h-1 bg-gradient-to-r from-brass-light via-aurora-emerald to-aurora-indigo"></div>
                <span class="text-[11px] font-semibold uppercase tracking-[0.18em] text-brass-light">MTD Net Collected / ADR</span>
                <p class="mt-2 font-mono text-3xl font-semibold text-alabaster">₹<?php echo e(number_format($kpis['net_collected'], 0)); ?></p>
                <p class="mt-1 font-mono text-xs text-alabaster/75">ADR ₹<?php echo e(number_format($kpis['adr'], 0)); ?> · Outstanding ₹<?php echo e(number_format($kpis['outstanding_balances'], 0)); ?></p>
            </div>
        <?php else: ?>
            <div class="aurora-hero-mesh relative overflow-hidden rounded-2xl border border-white/15 p-5 text-alabaster shadow-lg">
                <div class="absolute inset-x-0 top-0 h-1 bg-gradient-to-r from-brass-light via-aurora-emerald to-aurora-indigo"></div>
                <span class="text-[11px] font-semibold uppercase tracking-[0.18em] text-brass-light">ALOS & Unit Capacity</span>
                <p class="mt-2 font-mono text-3xl font-semibold text-alabaster"><?php echo e($kpis['alos']); ?> nights</p>
                <p class="mt-1 text-xs text-alabaster/75"><?php echo e($kpis['total_units']); ?> active rooms & dormitory beds</p>
            </div>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
    </div>

    
    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($isGlobalMode && $canViewFinance && ! empty($propertyComparison)): ?>
        <div class="overflow-hidden rounded-2xl border border-sandstone bg-alabaster shadow-sm">
            <div class="flex items-center justify-between border-b border-sandstone px-6 py-4">
                <div>
                    <h2 class="font-serif text-xl font-semibold text-obsidian">Multi-Property Performance Matrix</h2>
                    <p class="text-xs text-obsidian/65">Month-to-date consolidated comparison across every HCN property</p>
                </div>
                <a href="<?php echo e(route('admin.reports')); ?>" wire:navigate class="text-xs font-semibold text-brass underline">Full Reports & CSV ↗</a>
            </div>
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-sandstone text-left text-xs">
                    <thead class="bg-linen text-[11px] font-semibold uppercase tracking-wider text-obsidian/65">
                        <tr>
                            <th class="px-5 py-3">Property</th>
                            <th class="px-5 py-3">Mode</th>
                            <th class="px-5 py-3 text-right">Occupancy</th>
                            <th class="px-5 py-3 text-right">ADR</th>
                            <th class="px-5 py-3 text-right">RevPAR</th>
                            <th class="px-5 py-3 text-right">Booked Revenue</th>
                            <th class="px-5 py-3 text-right">Net Collected</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-sandstone/70 font-mono">
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $propertyComparison; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $row): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                            <tr class="hover:bg-stone-warm/40">
                                <td class="px-5 py-3 font-sans">
                                    <span class="font-semibold text-obsidian"><?php echo e($row['property']->name); ?></span>
                                    <span class="ml-1.5 rounded bg-stone-warm px-1.5 py-0.5 font-mono text-[10px]"><?php echo e($row['property']->code); ?></span>
                                </td>
                                <td class="px-5 py-3 font-sans uppercase text-obsidian/70"><?php echo e($row['property']->inventory_mode->value); ?></td>
                                <td class="px-5 py-3 text-right"><?php echo e(number_format($row['occupancy_percent'], 1)); ?>%</td>
                                <td class="px-5 py-3 text-right">₹<?php echo e(number_format($row['adr'], 0)); ?></td>
                                <td class="px-5 py-3 text-right">₹<?php echo e(number_format($row['revpar'], 0)); ?></td>
                                <td class="px-5 py-3 text-right">₹<?php echo e(number_format($row['booked_revenue'], 0)); ?></td>
                                <td class="px-5 py-3 text-right font-semibold text-emerald-deep">₹<?php echo e(number_format($row['net_collected'], 0)); ?></td>
                            </tr>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

    
    <div class="grid gap-6 lg:grid-cols-12">
        <div class="space-y-6 lg:col-span-6">
            <div class="rounded-2xl border border-sandstone bg-alabaster p-5 shadow-sm">
                <div class="flex items-center justify-between">
                    <h2 class="font-serif text-lg font-semibold text-obsidian">Today's Arrivals (<?php echo e($arrivalsToday->count()); ?>)</h2>
                    <a href="<?php echo e(route('admin.bookings')); ?>" wire:navigate class="text-xs font-semibold text-brass underline">Desk Queue →</a>
                </div>
                <div class="mt-4 space-y-2.5" data-js-list data-page-size="5" data-pager-key="dash-arrivals">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $arrivalsToday; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $booking): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                        <a href="<?php echo e(route('admin.bookings.show', $booking)); ?>" wire:navigate class="flex items-center justify-between rounded-xl border border-sandstone/80 bg-linen px-4 py-3 text-xs transition hover:border-obsidian">
                            <div>
                                <p class="font-semibold text-obsidian"><?php echo e($booking->guest?->full_name); ?></p>
                                <p class="font-mono text-[11px] text-obsidian/65"><?php echo e($booking->booking_number); ?> · <?php echo e($booking->property?->code); ?> · <?php echo e($booking->nights); ?>N</p>
                            </div>
                            <span class="rounded-full bg-obsidian px-2.5 py-1 text-[10px] font-semibold uppercase text-brass-light"><?php echo e($booking->status->label()); ?></span>
                        </a>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                        <p data-empty-placeholder="true" class="rounded-xl bg-linen px-4 py-4 text-xs text-obsidian/60">No arrivals scheduled for <?php echo e(now()->format('d M Y')); ?> in current property scope.</p>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </div>
            </div>

            <div class="rounded-2xl border border-sandstone bg-alabaster p-5 shadow-sm">
                <h2 class="font-serif text-lg font-semibold text-obsidian">Today's Scheduled Departures (<?php echo e($departuresToday->count()); ?>)</h2>
                <div class="mt-4 space-y-2.5" data-js-list data-page-size="5" data-pager-key="dash-departures">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $departuresToday; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $booking): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                        <a href="<?php echo e(route('admin.bookings.show', $booking)); ?>" wire:navigate class="flex items-center justify-between rounded-xl border border-sandstone/80 bg-linen px-4 py-3 text-xs transition hover:border-obsidian">
                            <div>
                                <p class="font-semibold text-obsidian"><?php echo e($booking->guest?->full_name); ?></p>
                                <p class="font-mono text-[11px] text-obsidian/65"><?php echo e($booking->booking_number); ?> · <?php echo e($booking->property?->code); ?></p>
                            </div>
                            <span class="font-mono font-semibold <?php echo e($booking->balance_due > 0 ? 'text-amber-burnt' : 'text-emerald-deep'); ?>">
                                Due ₹<?php echo e(number_format($booking->balance_due, 0)); ?>

                            </span>
                        </a>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                        <p data-empty-placeholder="true" class="rounded-xl bg-linen px-4 py-4 text-xs text-obsidian/60">No in-house departures scheduled for today.</p>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </div>
            </div>
        </div>

        <div class="rounded-2xl border border-sandstone bg-alabaster p-5 shadow-sm lg:col-span-6">
            <div class="flex items-center justify-between">
                <h2 class="font-serif text-lg font-semibold text-obsidian">Recent Reservations & Enquiries</h2>
                <a href="<?php echo e(route('admin.bookings')); ?>" wire:navigate class="text-xs font-semibold text-brass underline">All Bookings →</a>
            </div>
            <div class="mt-4 divide-y divide-sandstone/70" data-js-list data-page-size="5" data-pager-key="dash-recent">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $recentBookings; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $booking): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                    <a href="<?php echo e(route('admin.bookings.show', $booking)); ?>" wire:navigate class="flex items-center justify-between py-3 text-xs hover:bg-stone-warm/40">
                        <div>
                            <div class="flex items-center gap-2">
                                <span class="font-mono font-semibold text-obsidian"><?php echo e($booking->booking_number); ?></span>
                                <span class="rounded bg-stone-warm px-1.5 py-0.5 font-mono text-[10px]"><?php echo e($booking->property?->code); ?></span>
                            </div>
                            <p class="mt-0.5 text-obsidian/75"><?php echo e($booking->guest?->full_name); ?> · <?php echo e($booking->check_in_date->format('d M')); ?> → <?php echo e($booking->check_out_date->format('d M')); ?></p>
                        </div>
                        <div class="text-right">
                            <span class="block font-mono font-semibold text-obsidian">₹<?php echo e(number_format($booking->total_amount, 0)); ?></span>
                            <span class="text-[11px] text-obsidian/65"><?php echo e($booking->status->label()); ?></span>
                        </div>
                    </a>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                    <p data-empty-placeholder="true" class="py-6 text-center text-xs text-obsidian/60">No reservations found in active scope.</p>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </div>
        </div>
    </div>
</div>
<?php /**PATH C:\abhi_workspace\hcn_new1\hcn\resources\views/livewire/admin/dashboard.blade.php ENDPATH**/ ?>