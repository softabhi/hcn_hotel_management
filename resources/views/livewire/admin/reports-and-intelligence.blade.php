<div class="space-y-7">
    {{-- Header & Export Actions --}}
    <div class="flex flex-col justify-between gap-4 border-b border-sandstone pb-5 lg:flex-row lg:items-end">
        <div>
            <div class="flex flex-wrap items-center gap-2">
                <p class="text-[11px] font-semibold uppercase tracking-[0.22em] text-brass">Owner &amp; Property Manager Detailed Intelligence</p>
                <span class="rounded-full bg-emerald-deep/10 px-2.5 py-0.5 font-mono text-[10px] font-bold text-emerald-deep">
                    {{ $fromCarbon->format('d M Y') }} → {{ $toCarbon->format('d M Y') }} ({{ $periodDays }} {{ $periodDays === 1 ? 'Day' : 'Days' }})
                </span>
                @if($isPropertyManager && ! $isAdminOnly)
                    <span class="rounded-full bg-indigo-500/15 px-2.5 py-0.5 text-[10px] font-bold uppercase tracking-wider text-indigo-900">Property Manager Scoped</span>
                @endif
            </div>
            <h1 class="mt-1 font-serif text-3xl font-semibold text-obsidian">Occupancy, Unit Yield, Booking &amp; GST Reports</h1>
            <p class="mt-1 text-sm text-obsidian/70">Filter between any two dates, monthly, or yearly — inspect executive trends, unit utilization, bookings, GST ledgers, cashbooks, F&amp;B/KOT, expenses, and export full CSV workbooks.</p>
        </div>

        <div class="flex flex-wrap items-center gap-2 text-xs print:hidden">
            <button type="button" wire:click="exportCsv" class="hcn-btn-lift inline-flex items-center gap-1.5 rounded-xl bg-obsidian px-4 py-2.5 font-semibold text-alabaster shadow-xs transition hover:bg-brass hover:text-obsidian">
                <span>Export Active Report CSV ↓</span>
            </button>
            <button type="button" wire:click="exportMasterWorkbookCsv" class="hcn-btn-lift inline-flex items-center gap-1.5 rounded-xl border border-emerald-deep/40 bg-emerald-deep px-4 py-2.5 font-semibold text-white shadow-xs transition hover:bg-obsidian">
                <span>Export Full Master CSV ↓</span>
            </button>
            <button type="button" onclick="window.hcnPrintPage ? window.hcnPrintPage('Reports-Intelligence') : window.print()" class="hcn-btn-lift inline-flex items-center gap-1.5 rounded-xl border border-sandstone bg-white px-4 py-2.5 font-semibold text-obsidian shadow-xs transition hover:border-obsidian hover:bg-linen">
                <span>🖨 Print / Save PDF</span>
            </button>
        </div>
    </div>

    {{-- Multi-Mode Date, Monthly, Yearly & Property Filter Command Bar --}}
    <div class="space-y-3 rounded-3xl border border-sandstone bg-alabaster p-4 shadow-xs print:hidden">
        <div class="flex flex-wrap items-center justify-between gap-3">
            {{-- Mode Selector: Between Two Dates | Monthly | Yearly --}}
            <div class="inline-flex flex-wrap items-center gap-1 rounded-2xl border border-sandstone bg-linen p-1 text-xs font-semibold">
                <button
                    type="button"
                    wire:click="setPeriodMode('custom')"
                    class="rounded-xl px-3.5 py-1.5 transition {{ $periodMode === 'custom' ? 'bg-obsidian text-alabaster shadow-xs' : 'text-obsidian/70 hover:text-obsidian' }}"
                >
                    📅 Between Two Dates
                </button>
                <button
                    type="button"
                    wire:click="setPeriodMode('monthly')"
                    class="rounded-xl px-3.5 py-1.5 transition {{ $periodMode === 'monthly' ? 'bg-obsidian text-alabaster shadow-xs' : 'text-obsidian/70 hover:text-obsidian' }}"
                >
                    🗓 Monthly Report
                </button>
                <button
                    type="button"
                    wire:click="setPeriodMode('yearly')"
                    class="rounded-xl px-3.5 py-1.5 transition {{ $periodMode === 'yearly' ? 'bg-obsidian text-alabaster shadow-xs' : 'text-obsidian/70 hover:text-obsidian' }}"
                >
                    📊 Yearly (12-Month)
                </button>
            </div>

            {{-- Dynamic Period Inputs --}}
            <div class="flex flex-wrap items-center gap-2 text-xs">
                @if($periodMode === 'monthly')
                    <span class="text-[11px] font-semibold uppercase tracking-wider text-obsidian/60">Month &amp; Year:</span>
                    <select wire:model.live="reportMonth" class="rounded-xl border border-sandstone bg-white px-3 py-2 font-semibold text-obsidian focus:border-brass focus:outline-none">
                        @foreach($months as $mNum => $mName)
                            <option value="{{ $mNum }}">{{ $mName }}</option>
                        @endforeach
                    </select>
                    <select wire:model.live="reportYear" class="rounded-xl border border-sandstone bg-white px-3 py-2 font-mono font-semibold text-obsidian focus:border-brass focus:outline-none">
                        @foreach($years as $yr)
                            <option value="{{ $yr }}">{{ $yr }}</option>
                        @endforeach
                    </select>
                @elseif($periodMode === 'yearly')
                    <span class="text-[11px] font-semibold uppercase tracking-wider text-obsidian/60">Calendar Year:</span>
                    <select wire:model.live="reportYear" class="rounded-xl border border-sandstone bg-white px-3.5 py-2 font-mono font-semibold text-obsidian focus:border-brass focus:outline-none">
                        @foreach($years as $yr)
                            <option value="{{ $yr }}">Full Year {{ $yr }} (Jan–Dec)</option>
                        @endforeach
                    </select>
                @else
                    <span class="text-[11px] font-semibold uppercase tracking-wider text-obsidian/60">Selected Range:</span>
                    <input type="date" wire:model.live="fromDate" class="rounded-xl border border-sandstone bg-white px-3 py-2 font-mono text-obsidian focus:border-brass focus:outline-none">
                    <span class="font-semibold text-obsidian/60">to</span>
                    <input type="date" wire:model.live="toDate" class="rounded-xl border border-sandstone bg-white px-3 py-2 font-mono text-obsidian focus:border-brass focus:outline-none">
                @endif

                <select wire:model.live="filterPropertyId" class="rounded-xl border border-sandstone bg-white px-3 py-2 font-medium text-obsidian focus:border-brass focus:outline-none">
                    <option value="">All Authorized Properties ({{ $properties->count() }})</option>
                    @foreach($properties as $prop)
                        <option value="{{ $prop->id }}">{{ $prop->code }} — {{ $prop->name }}</option>
                    @endforeach
                </select>

                <input
                    type="search"
                    wire:model.live.debounce.300ms="searchQuery"
                    placeholder="Search booking #, guest, GSTIN, receipt..."
                    class="w-56 rounded-xl border border-sandstone bg-white px-3 py-2 text-xs text-obsidian placeholder:text-obsidian/45 focus:border-brass focus:outline-none"
                >
            </div>
        </div>

        {{-- Quick Date Presets --}}
        <div class="flex flex-wrap items-center justify-between gap-2 border-t border-sandstone/60 pt-2.5 text-[11px]">
            <div class="flex flex-wrap items-center gap-1.5">
                <span class="mr-1 font-semibold uppercase tracking-wider text-obsidian/50">Quick Presets:</span>
                @foreach([
                    'today' => 'Today',
                    'yesterday' => 'Yesterday',
                    'last_7_days' => 'Last 7 Days',
                    'last_30_days' => 'Last 30 Days',
                    'this_month' => 'This Month',
                    'last_month' => 'Last Month',
                    'this_quarter' => 'This Quarter',
                    'this_year' => 'Full Year',
                    'fy_india' => 'FY (Apr–Mar)',
                ] as $pKey => $pLabel)
                    <button
                        type="button"
                        wire:click="applyQuickPreset('{{ $pKey }}')"
                        class="rounded-full border px-2.5 py-1 font-semibold transition {{ $quickPreset === $pKey ? 'border-obsidian bg-obsidian text-alabaster' : 'border-sandstone bg-white text-obsidian/75 hover:border-obsidian hover:text-obsidian' }}"
                    >
                        {{ $pLabel }}
                    </button>
                @endforeach
            </div>
            <button type="button" wire:click="resetReportFilters" class="rounded-full border border-sandstone bg-white px-3 py-1 font-semibold text-obsidian/70 hover:border-obsidian hover:text-obsidian">
                ↺ Reset Filters
            </button>
        </div>
    </div>

    @if($flashMessage)
        <div class="print:hidden rounded-2xl border border-emerald-deep/25 bg-emerald-deep/10 px-4 py-3 text-sm font-medium text-emerald-deep">
            {{ $flashMessage }}
        </div>
    @endif
    @if($errorMessage)
        <div class="print:hidden rounded-2xl border border-amber-burnt/30 bg-amber-burnt/10 px-4 py-3 text-sm font-medium text-amber-burnt">
            {{ $errorMessage }}
        </div>
    @endif

    {{-- Detailed Report View Tabs (7 Deep Registers) --}}
    <div class="flex flex-wrap items-center gap-1.5 rounded-2xl border border-sandstone bg-alabaster p-1.5 text-xs font-semibold shadow-sm print:hidden">
        @foreach([
            'executive' => 'Executive & Trend Comparison',
            'units' => 'Unit / Room Utilization Detail',
            'bookings' => 'Detailed Booking & Folio Register',
            'gst_finance' => 'GST Tax & Invoice Register',
            'payments_cashbook' => 'Payment Cashbook & Mode Split',
            'dining_activities' => 'F&B Dining, KOT & Activities',
            'expenses_ops' => 'Expenses, Parking & Net P&L',
        ] as $tabKey => $tabLabel)
            <button
                type="button"
                wire:click="setTab('{{ $tabKey }}')"
                class="rounded-xl px-3.5 py-2 transition {{ $activeTab === $tabKey ? 'bg-obsidian text-alabaster shadow-sm' : 'text-obsidian/70 hover:bg-linen hover:text-obsidian' }}"
            >
                {{ $tabLabel }}
            </button>
        @endforeach
    </div>

    {{-- Executive Summary Strip (Always visible) --}}
    <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-6">
        <div class="rounded-2xl border border-sandstone bg-alabaster p-4">
            <span class="text-[10px] font-semibold uppercase tracking-wider text-obsidian/55">Occupancy</span>
            <p class="mt-1 font-mono text-2xl font-semibold text-obsidian">{{ number_format($kpis['occupancy_percent'], 1) }}%</p>
            <span class="text-[10px] text-obsidian/55">{{ $kpis['occupied_nights'] }} / {{ $kpis['sellable_unit_nights'] }} nights</span>
        </div>
        <div class="rounded-2xl border border-sandstone bg-alabaster p-4">
            <span class="text-[10px] font-semibold uppercase tracking-wider text-obsidian/55">ADR · ALOS</span>
            <p class="mt-1 font-mono text-2xl font-semibold text-obsidian">₹{{ number_format($kpis['adr'], 0) }}</p>
            <span class="text-[10px] text-obsidian/55">Avg Stay: {{ number_format($kpis['alos'], 1) }} nights</span>
        </div>
        <div class="rounded-2xl border border-sandstone bg-alabaster p-4">
            <span class="text-[10px] font-semibold uppercase tracking-wider text-obsidian/55">RevPAR &amp; Booked</span>
            <p class="mt-1 font-mono text-2xl font-semibold text-obsidian">₹{{ number_format($kpis['revpar'], 0) }}</p>
            <span class="text-[10px] text-obsidian/55">Booked ₹{{ number_format($kpis['booked_revenue'], 0) }}</span>
        </div>
        <div class="rounded-2xl border border-sandstone bg-alabaster p-4">
            <span class="text-[10px] font-semibold uppercase tracking-wider text-obsidian/55">Discounts &amp; GST</span>
            <p class="mt-1 font-mono text-2xl font-semibold text-obsidian">₹{{ number_format($kpis['taxes'], 0) }}</p>
            <span class="text-[10px] text-emerald-deep">Discounts ₹{{ number_format($kpis['discounts'], 0) }}</span>
        </div>
        <div class="rounded-2xl border border-sandstone bg-alabaster p-4">
            <span class="text-[10px] font-semibold uppercase tracking-wider text-obsidian/55">Net Collected</span>
            <p class="mt-1 font-mono text-2xl font-semibold text-emerald-deep">₹{{ number_format($kpis['net_collected'], 0) }}</p>
            <span class="text-[10px] text-amber-burnt">Outstanding ₹{{ number_format($kpis['outstanding_balances'], 0) }}</span>
        </div>
        <div class="rounded-2xl border border-sandstone bg-obsidian p-4 text-alabaster">
            <span class="text-[10px] font-semibold uppercase tracking-wider text-brass-light">Expenses &amp; Net Cash</span>
            <p class="mt-1 font-mono text-2xl font-semibold text-alabaster">₹{{ number_format($kpis['approved_expenses'], 0) }}</p>
            <span class="text-[10px] text-emerald-300">Surplus ₹{{ number_format($kpis['net_collected'] - $kpis['approved_expenses'], 0) }}</span>
        </div>
    </div>

    @if($activeTab === 'executive')
        <div class="overflow-hidden rounded-2xl border border-sandstone bg-alabaster shadow-sm">
            <div class="flex items-center justify-between border-b border-sandstone px-6 py-4">
                <h2 class="font-serif text-xl font-semibold text-obsidian">Property-Wise Comparison</h2>
                @if($isAdminOnly)
                    <span class="print:hidden rounded-full bg-brass/20 px-3 py-1 text-[10px] font-bold uppercase tracking-wider text-obsidian">Admin Record Controls Enabled</span>
                @endif
            </div>
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-sandstone text-left text-xs" data-js-table data-page-size="10" data-pager-key="reports-exec">
                    <thead class="bg-linen text-[11px] font-semibold uppercase tracking-wider text-obsidian/65">
                        <tr>
                            <th data-serial-col class="w-14 px-4 py-3 font-mono">S.No.</th>
                            <th class="px-4 py-3">Property</th>
                            <th class="px-4 py-3 text-right">Units</th>
                            <th class="px-4 py-3 text-right">Occupied Nights</th>
                            <th class="px-4 py-3 text-right">Occ %</th>
                            <th class="px-4 py-3 text-right">ADR</th>
                            <th class="px-4 py-3 text-right">RevPAR</th>
                            <th class="px-4 py-3 text-right">Booked Rev</th>
                            <th class="px-4 py-3 text-right">Net Collected</th>
                            <th class="px-4 py-3 text-right">Outstanding</th>
                            @if($isAdminOnly)
                                <th class="print:hidden px-4 py-3 text-right">Admin Actions</th>
                            @endif
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-sandstone/70 font-mono">
                        @foreach($comparison as $row)
                            <tr class="hover:bg-stone-warm/35" wire:key="exec-prop-{{ $row['property']->id }}">
                                <td data-serial-cell class="px-4 py-3 font-bold text-obsidian/65">{{ $loop->iteration }}</td>
                                <td class="px-4 py-3 font-sans font-semibold text-obsidian">
                                    {{ $row['property']->name }} ({{ $row['property']->code }})
                                    @if(! $row['property']->is_active)
                                        <span class="ml-1 rounded bg-amber-burnt/15 px-1.5 py-0.5 text-[9px] font-bold uppercase text-amber-burnt">Inactive</span>
                                    @endif
                                </td>
                                <td class="px-4 py-3 text-right">{{ $row['total_units'] }}</td>
                                <td class="px-4 py-3 text-right">{{ $row['occupied_nights'] }}</td>
                                <td class="px-4 py-3 text-right">{{ number_format($row['occupancy_percent'], 1) }}%</td>
                                <td class="px-4 py-3 text-right">₹{{ number_format($row['adr'], 0) }}</td>
                                <td class="px-4 py-3 text-right">₹{{ number_format($row['revpar'], 0) }}</td>
                                <td class="px-4 py-3 text-right">₹{{ number_format($row['booked_revenue'], 0) }}</td>
                                <td class="px-4 py-3 text-right font-semibold text-emerald-deep">₹{{ number_format($row['net_collected'], 0) }}</td>
                                <td class="px-4 py-3 text-right text-amber-burnt">₹{{ number_format($row['outstanding_balances'], 0) }}</td>
                                @if($isAdminOnly)
                                    <td class="print:hidden px-4 py-3 text-right font-sans">
                                        <div class="inline-flex items-center gap-1.5">
                                            <button type="button" wire:click="openRecordModal('property', {{ $row['property']->id }}, 'view')" class="rounded-lg border border-sandstone bg-white px-2.5 py-1 text-[10px] font-semibold text-obsidian hover:bg-linen">View</button>
                                            <button type="button" wire:click="openRecordModal('property', {{ $row['property']->id }}, 'edit')" class="rounded-lg bg-indigo-500/10 px-2.5 py-1 text-[10px] font-semibold text-indigo-800 hover:bg-indigo-500/20">Edit</button>
                                            <button type="button" wire:click="deleteReportRecord('property', {{ $row['property']->id }})" wire:confirm="Delete or archive this property record?" class="rounded-lg bg-rose-500/10 px-2.5 py-1 text-[10px] font-semibold text-rose-700 hover:bg-rose-500/20">Delete</button>
                                        </div>
                                    </td>
                                @endif
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Daily / Monthly Period Trend Breakdown Table --}}
        <div class="overflow-hidden rounded-2xl border border-sandstone bg-alabaster shadow-sm">
            <div class="flex flex-wrap items-center justify-between gap-2 border-b border-sandstone px-6 py-4">
                <div>
                    <h2 class="font-serif text-xl font-semibold text-obsidian">
                        {{ ($periodTrend['granularity'] ?? 'daily') === 'monthly' ? 'Month-by-Month Performance Breakdown' : 'Day-by-Day Performance Breakdown' }}
                    </h2>
                    <p class="mt-0.5 text-xs text-obsidian/65">Automatically switches between Daily (≤ 45 days) and Monthly (> 45 days / Yearly) buckets.</p>
                </div>
                <span class="rounded-full bg-linen px-3 py-1 font-mono text-[11px] font-semibold uppercase text-obsidian">
                    Granularity: {{ strtoupper($periodTrend['granularity'] ?? 'daily') }} ({{ count($periodTrend['rows'] ?? []) }} rows)
                </span>
            </div>
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-sandstone text-left text-xs" data-js-table data-page-size="12" data-pager-key="reports-trend">
                    <thead class="bg-linen text-[11px] font-semibold uppercase tracking-wider text-obsidian/65">
                        <tr>
                            <th data-serial-col class="w-14 px-4 py-3 font-mono">S.No.</th>
                            <th class="px-4 py-3">Period</th>
                            <th class="px-4 py-3 text-right">Occupied Nights</th>
                            <th class="px-4 py-3 text-right">Check-Ins</th>
                            <th class="px-4 py-3 text-right">Room Booked Rev</th>
                            <th class="px-4 py-3 text-right">F&amp;B Revenue</th>
                            <th class="px-4 py-3 text-right">GST Tax</th>
                            <th class="px-4 py-3 text-right">Cash Collected</th>
                            <th class="px-4 py-3 text-right">Expenses</th>
                            <th class="px-4 py-3 text-right">Net Surplus</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-sandstone/70 font-mono">
                        @forelse(($periodTrend['rows'] ?? []) as $tr)
                            <tr class="hover:bg-stone-warm/35" wire:key="trend-{{ $tr['period_key'] }}">
                                <td data-serial-cell class="px-4 py-2.5 font-bold text-obsidian/65">{{ $loop->iteration }}</td>
                                <td class="px-4 py-2.5 font-sans font-semibold text-obsidian">{{ $tr['period_label'] }}</td>
                                <td class="px-4 py-2.5 text-right">{{ $tr['occupied_nights'] }}</td>
                                <td class="px-4 py-2.5 text-right">{{ $tr['checkins_count'] }}</td>
                                <td class="px-4 py-2.5 text-right">₹{{ number_format($tr['booked_revenue'], 0) }}</td>
                                <td class="px-4 py-2.5 text-right">₹{{ number_format($tr['fnb_revenue'], 0) }}</td>
                                <td class="px-4 py-2.5 text-right">₹{{ number_format($tr['tax_amount'], 0) }}</td>
                                <td class="px-4 py-2.5 text-right font-semibold text-emerald-deep">₹{{ number_format($tr['collected_cash'], 0) }}</td>
                                <td class="px-4 py-2.5 text-right text-amber-burnt">₹{{ number_format($tr['expenses'], 0) }}</td>
                                <td class="px-4 py-2.5 text-right font-semibold {{ $tr['net_surplus'] >= 0 ? 'text-emerald-deep' : 'text-rose-700' }}">
                                    ₹{{ number_format($tr['net_surplus'], 0) }}
                                </td>
                            </tr>
                        @empty
                            <tr data-empty-placeholder><td colspan="10" class="px-6 py-8 text-center font-sans text-obsidian/60">No period activity for selected dates.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        @if(! empty($kpis['channel_mix']))
            <div class="rounded-2xl border border-sandstone bg-alabaster p-5 shadow-sm">
                <h2 class="font-serif text-lg font-semibold text-obsidian">Channel Mix Breakdown</h2>
                <div class="mt-3 grid gap-3 sm:grid-cols-4">
                    @foreach($kpis['channel_mix'] as $channel => $stats)
                        <div class="rounded-xl bg-linen p-3.5 text-xs">
                            <p class="font-semibold text-obsidian">{{ $channel }}</p>
                            <p class="mt-1 font-mono text-obsidian/70">{{ $stats['count'] }} booking(s) · ₹{{ number_format($stats['revenue'], 0) }}</p>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif
    @elseif($activeTab === 'units')
        <div class="overflow-hidden rounded-2xl border border-sandstone bg-alabaster shadow-sm">
            <div class="border-b border-sandstone px-6 py-4">
                <h2 class="font-serif text-xl font-semibold text-obsidian">Room &amp; Dormitory Bed Utilization Register</h2>
                <p class="mt-0.5 text-xs text-obsidian/65">Nights sold, occupancy percentage, and attributed room revenue per physical room or pod.</p>
            </div>
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-sandstone text-left text-xs" data-js-table data-page-size="10" data-pager-key="reports-units">
                    <thead class="bg-linen text-[11px] font-semibold uppercase tracking-wider text-obsidian/65">
                        <tr>
                            <th data-serial-col class="w-14 px-4 py-3 font-mono">S.No.</th>
                            <th class="px-4 py-3">Property</th>
                            <th class="px-4 py-3">Unit</th>
                            <th class="px-4 py-3">Category</th>
                            <th class="px-4 py-3">HK · Ops</th>
                            <th class="px-4 py-3 text-right">Nights Sold</th>
                            <th class="px-4 py-3 text-right">Avail Nights</th>
                            <th class="px-4 py-3 text-right">Occ %</th>
                            <th class="px-4 py-3 text-right">Attributed Rev</th>
                            @if($isAdminOnly)
                                <th class="print:hidden px-4 py-3 text-right">Admin Actions</th>
                            @endif
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-sandstone/70 font-mono">
                        @forelse($unitRows as $ur)
                            <tr class="hover:bg-stone-warm/35" wire:key="unit-row-{{ $ur['unit_model'] }}-{{ $ur['unit_id'] }}">
                                <td data-serial-cell class="px-4 py-3 font-bold text-obsidian/65">{{ $loop->iteration }}</td>
                                <td class="px-4 py-3 font-sans font-semibold text-obsidian">{{ $ur['property_code'] }}</td>
                                <td class="px-4 py-3 font-semibold text-obsidian">{{ $ur['unit_label'] }}</td>
                                <td class="px-4 py-3 font-sans text-obsidian/75">{{ $ur['room_type'] }} <span class="text-[10px] text-obsidian/50">({{ $ur['unit_type'] }})</span></td>
                                <td class="px-4 py-3 text-[11px]">{{ $ur['hk_status'] }} · {{ $ur['op_status'] }}</td>
                                <td class="px-4 py-3 text-right font-semibold">{{ $ur['nights_sold'] }}</td>
                                <td class="px-4 py-3 text-right">{{ $ur['available_nights'] }}</td>
                                <td class="px-4 py-3 text-right">{{ number_format($ur['occupancy_percent'], 1) }}%</td>
                                <td class="px-4 py-3 text-right font-semibold text-emerald-deep">₹{{ number_format($ur['revenue'], 0) }}</td>
                                @if($isAdminOnly)
                                    <td class="print:hidden px-4 py-3 text-right font-sans">
                                        <div class="inline-flex items-center gap-1.5">
                                            <button type="button" wire:click="openRecordModal('{{ $ur['unit_model'] }}', {{ $ur['unit_id'] }}, 'view')" class="rounded-lg border border-sandstone bg-white px-2.5 py-1 text-[10px] font-semibold text-obsidian hover:bg-linen">View</button>
                                            <button type="button" wire:click="openRecordModal('{{ $ur['unit_model'] }}', {{ $ur['unit_id'] }}, 'edit')" class="rounded-lg bg-indigo-500/10 px-2.5 py-1 text-[10px] font-semibold text-indigo-800 hover:bg-indigo-500/20">Edit</button>
                                            <button type="button" wire:click="deleteReportRecord('{{ $ur['unit_model'] }}', {{ $ur['unit_id'] }})" wire:confirm="Delete physical unit {{ $ur['unit_label'] }}?" class="rounded-lg bg-rose-500/10 px-2.5 py-1 text-[10px] font-semibold text-rose-700 hover:bg-rose-500/20">Delete</button>
                                        </div>
                                    </td>
                                @endif
                            </tr>
                        @empty
                            <tr data-empty-placeholder><td colspan="{{ $isAdminOnly ? 10 : 9 }}" class="px-6 py-8 text-center font-sans text-obsidian/60">No physical units found for selected scope.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    @elseif($activeTab === 'bookings')
        <div class="space-y-4">
            <div class="flex flex-wrap items-center gap-3 print:hidden">
                <select wire:model.live="filterStatus" class="rounded-xl border border-sandstone bg-alabaster px-3.5 py-2 text-xs font-medium text-obsidian focus:border-brass focus:outline-none">
                    <option value="">All Booking Statuses</option>
                    @foreach($statuses as $st)
                        <option value="{{ $st->value }}">{{ $st->label() }}</option>
                    @endforeach
                </select>
                <select wire:model.live="filterChannel" class="rounded-xl border border-sandstone bg-alabaster px-3.5 py-2 text-xs font-medium text-obsidian focus:border-brass focus:outline-none">
                    <option value="">All Booking Channels</option>
                    @foreach($channels as $ch)
                        <option value="{{ $ch->value }}">{{ $ch->label() }}</option>
                    @endforeach
                </select>
            </div>

            <div class="overflow-hidden rounded-2xl border border-sandstone bg-alabaster shadow-sm">
                <div class="border-b border-sandstone px-6 py-4">
                    <h2 class="font-serif text-xl font-semibold text-obsidian">Detailed Booking &amp; Folio Register</h2>
                </div>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-sandstone text-left text-xs" data-js-table data-page-size="10" data-pager-key="reports-bookings">
                        <thead class="bg-linen text-[11px] font-semibold uppercase tracking-wider text-obsidian/65">
                            <tr>
                                <th data-serial-col class="w-14 px-4 py-3 font-mono">S.No.</th>
                                <th class="px-4 py-3">Booking #</th>
                                <th class="px-4 py-3">Guest &amp; Unit</th>
                                <th class="px-4 py-3">Stay Dates</th>
                                <th class="px-4 py-3">Channel · Status</th>
                                <th class="px-4 py-3 text-right">Room + Extras</th>
                                <th class="px-4 py-3 text-right">GST</th>
                                <th class="px-4 py-3 text-right">Total</th>
                                <th class="px-4 py-3 text-right">Paid / Due</th>
                                @if($isAdminOnly)
                                    <th class="print:hidden px-4 py-3 text-right">Admin Actions</th>
                                @endif
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-sandstone/70 font-mono">
                            @forelse($bookingRows as $br)
                                <tr class="hover:bg-stone-warm/35" wire:key="rep-bkg-{{ $br['id'] }}">
                                    <td data-serial-cell class="px-4 py-3 font-bold text-obsidian/65">{{ $loop->iteration }}</td>
                                    <td class="px-4 py-3 font-semibold text-obsidian">{{ $br['booking_number'] }}<span class="block text-[10px] text-obsidian/55">{{ $br['property_code'] }}</span></td>
                                    <td class="px-4 py-3 font-sans">
                                        <p class="font-semibold text-obsidian">{{ $br['guest_name'] }}</p>
                                        <p class="font-mono text-[10px] text-obsidian/60">{{ $br['units'] }} · {{ $br['guest_phone'] }}</p>
                                    </td>
                                    <td class="px-4 py-3 text-[11px]">{{ $br['check_in'] }} → {{ $br['check_out'] }} ({{ $br['nights'] }}N)</td>
                                    <td class="px-4 py-3 font-sans text-[11px]">
                                        <span class="block font-medium">{{ $br['channel'] }}</span>
                                        <span class="rounded bg-linen px-1.5 py-0.5 text-[10px] font-semibold uppercase">{{ $br['status'] }}</span>
                                    </td>
                                    <td class="px-4 py-3 text-right">₹{{ number_format($br['subtotal'] + $br['extra_charges'], 0) }}</td>
                                    <td class="px-4 py-3 text-right">₹{{ number_format($br['tax_amount'], 0) }}</td>
                                    <td class="px-4 py-3 text-right font-semibold text-obsidian">
                                        ₹{{ number_format($br['total_amount'], 0) }}
                                        @if(($br['discount'] ?? 0) > 0)
                                            <span class="block font-sans text-[10px] font-semibold text-emerald-deep" title="{{ $br['discount_summary'] ?? '' }}">
                                                -₹{{ number_format($br['discount'], 0) }} {{ !empty($br['discount_summary']) ? '· '.\Illuminate\Support\Str::limit($br['discount_summary'], 20) : '' }}
                                            </span>
                                        @endif
                                    </td>
                                    <td class="px-4 py-3 text-right">
                                        <span class="block text-emerald-deep">₹{{ number_format($br['paid_amount'], 0) }}</span>
                                        @if(($br['advance_paid'] ?? 0) > 0)
                                            <span class="block text-[9px] text-emerald-deep">Adv ₹{{ number_format($br['advance_paid'], 0) }}</span>
                                        @endif
                                        <span class="text-[10px] {{ $br['balance_due'] > 0 ? 'text-amber-burnt' : 'text-obsidian/45' }}">Due ₹{{ number_format($br['balance_due'], 0) }}</span>
                                    </td>
                                    @if($isAdminOnly)
                                        <td class="print:hidden px-4 py-3 text-right font-sans">
                                            <div class="inline-flex items-center gap-1.5">
                                                <button type="button" wire:click="openRecordModal('booking', {{ $br['id'] }}, 'view')" class="rounded-lg border border-sandstone bg-white px-2.5 py-1 text-[10px] font-semibold text-obsidian hover:bg-linen">View</button>
                                                <button type="button" wire:click="openRecordModal('booking', {{ $br['id'] }}, 'edit')" class="rounded-lg bg-indigo-500/10 px-2.5 py-1 text-[10px] font-semibold text-indigo-800 hover:bg-indigo-500/20">Edit</button>
                                                <button type="button" wire:click="deleteReportRecord('booking', {{ $br['id'] }})" wire:confirm="Permanently delete booking {{ $br['booking_number'] }}?" class="rounded-lg bg-rose-500/10 px-2.5 py-1 text-[10px] font-semibold text-rose-700 hover:bg-rose-500/20">Delete</button>
                                            </div>
                                        </td>
                                    @endif
                                </tr>
                            @empty
                                <tr data-empty-placeholder><td colspan="{{ $isAdminOnly ? 10 : 9 }}" class="px-6 py-8 text-center font-sans text-obsidian/60">No reservations match the selected period/filters.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    @elseif($activeTab === 'gst_finance')
        @php $gstSum = $gstReport['summary'] ?? []; @endphp
        <div class="grid gap-4 sm:grid-cols-5">
            <div class="rounded-2xl border border-sandstone bg-alabaster p-4">
                <span class="text-[10px] font-semibold uppercase tracking-wider text-obsidian/55">Taxable Value</span>
                <p class="mt-1 font-mono text-xl font-semibold text-obsidian">₹{{ number_format($gstSum['taxable'] ?? 0, 2) }}</p>
            </div>
            <div class="rounded-2xl border border-sandstone bg-alabaster p-4">
                <span class="text-[10px] font-semibold uppercase tracking-wider text-obsidian/55">CGST + SGST</span>
                <p class="mt-1 font-mono text-xl font-semibold text-obsidian">₹{{ number_format(($gstSum['cgst'] ?? 0) + ($gstSum['sgst'] ?? 0), 2) }}</p>
            </div>
            <div class="rounded-2xl border border-sandstone bg-alabaster p-4">
                <span class="text-[10px] font-semibold uppercase tracking-wider text-obsidian/55">IGST</span>
                <p class="mt-1 font-mono text-xl font-semibold text-obsidian">₹{{ number_format($gstSum['igst'] ?? 0, 2) }}</p>
            </div>
            <div class="rounded-2xl border border-sandstone bg-alabaster p-4">
                <span class="text-[10px] font-semibold uppercase tracking-wider text-obsidian/55">B2B vs B2C Split</span>
                <p class="mt-1 font-mono text-xl font-semibold text-obsidian">{{ $gstSum['b2b_count'] ?? 0 }} B2B · {{ $gstSum['b2c_count'] ?? 0 }} B2C</p>
            </div>
            <div class="rounded-2xl border border-sandstone bg-obsidian p-4 text-alabaster">
                <span class="text-[10px] font-semibold uppercase tracking-wider text-brass-light">Invoiced Grand Total ({{ $gstSum['invoices_count'] ?? 0 }})</span>
                <p class="mt-1 font-mono text-xl font-semibold text-alabaster">₹{{ number_format($gstSum['grand_total'] ?? 0, 2) }}</p>
            </div>
        </div>

        <div class="overflow-hidden rounded-2xl border border-sandstone bg-alabaster shadow-sm">
            <div class="border-b border-sandstone px-6 py-4">
                <h2 class="font-serif text-xl font-semibold text-obsidian">GST Tax & Invoice Compliance Register</h2>
            </div>
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-sandstone text-left text-xs" data-js-table data-page-size="10" data-pager-key="reports-gst">
                    <thead class="bg-linen text-[11px] font-semibold uppercase tracking-wider text-obsidian/65">
                        <tr>
                            <th data-serial-col class="w-14 px-4 py-3 font-mono">S.No.</th>
                            <th class="px-4 py-3">Invoice #</th>
                            <th class="px-4 py-3">Date · Prop</th>
                            <th class="px-4 py-3">Billed Party &amp; GSTIN</th>
                            <th class="px-4 py-3">Supply State</th>
                            <th class="px-4 py-3 text-right">Taxable</th>
                            <th class="px-4 py-3 text-right">CGST</th>
                            <th class="px-4 py-3 text-right">SGST</th>
                            <th class="px-4 py-3 text-right">IGST</th>
                            <th class="px-4 py-3 text-right">Total</th>
                            @if($isAdminOnly)
                                <th class="print:hidden px-4 py-3 text-right">Admin Actions</th>
                            @endif
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-sandstone/70 font-mono">
                        @forelse(($gstReport['rows'] ?? []) as $gr)
                            <tr class="hover:bg-stone-warm/35" wire:key="rep-inv-{{ $gr['id'] }}">
                                <td data-serial-cell class="px-4 py-3 font-bold text-obsidian/65">{{ $loop->iteration }}</td>
                                <td class="px-4 py-3 font-semibold text-obsidian">{{ $gr['invoice_number'] }}<span class="block text-[10px] text-obsidian/55">{{ $gr['booking_number'] }}</span></td>
                                <td class="px-4 py-3 text-[11px]">{{ $gr['issue_date'] }} · {{ $gr['property_code'] }}</td>
                                <td class="px-4 py-3 font-sans">
                                    <p class="font-semibold text-obsidian">{{ $gr['guest_name'] }}</p>
                                    <p class="font-mono text-[10px] text-obsidian/60">{{ $gr['gstin'] }}</p>
                                </td>
                                <td class="px-4 py-3 font-sans">{{ $gr['place_of_supply'] }}</td>
                                <td class="px-4 py-3 text-right">₹{{ number_format($gr['taxable_amount'], 2) }}</td>
                                <td class="px-4 py-3 text-right">₹{{ number_format($gr['cgst_amount'], 2) }}</td>
                                <td class="px-4 py-3 text-right">₹{{ number_format($gr['sgst_amount'], 2) }}</td>
                                <td class="px-4 py-3 text-right">₹{{ number_format($gr['igst_amount'], 2) }}</td>
                                <td class="px-4 py-3 text-right font-semibold text-emerald-deep">
                                    ₹{{ number_format($gr['total_amount'], 2) }}
                                    @if(($gr['discount_amount'] ?? 0) > 0)
                                        <span class="block font-sans text-[10px] text-emerald-deep" title="{{ $gr['discount_summary'] ?? '' }}">
                                            -₹{{ number_format($gr['discount_amount'], 0) }} {{ !empty($gr['discount_summary']) ? '· '.\Illuminate\Support\Str::limit($gr['discount_summary'], 18) : '' }}
                                        </span>
                                    @endif
                                </td>
                                @if($isAdminOnly)
                                    <td class="print:hidden px-4 py-3 text-right font-sans">
                                        <div class="inline-flex items-center gap-1.5">
                                            <button type="button" wire:click="openRecordModal('invoice', {{ $gr['id'] }}, 'view')" class="rounded-lg border border-sandstone bg-white px-2.5 py-1 text-[10px] font-semibold text-obsidian hover:bg-linen">View</button>
                                            <button type="button" wire:click="openRecordModal('invoice', {{ $gr['id'] }}, 'edit')" class="rounded-lg bg-indigo-500/10 px-2.5 py-1 text-[10px] font-semibold text-indigo-800 hover:bg-indigo-500/20">Edit</button>
                                            <button type="button" wire:click="deleteReportRecord('invoice', {{ $gr['id'] }})" wire:confirm="Delete GST invoice {{ $gr['invoice_number'] }}?" class="rounded-lg bg-rose-500/10 px-2.5 py-1 text-[10px] font-semibold text-rose-700 hover:bg-rose-500/20">Delete</button>
                                        </div>
                                    </td>
                                @endif
                            </tr>
                        @empty
                            <tr data-empty-placeholder><td colspan="{{ $isAdminOnly ? 11 : 10 }}" class="px-6 py-8 text-center font-sans text-obsidian/60">No GST invoices issued in this period.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    @elseif($activeTab === 'payments_cashbook')
        @php $paySum = $paymentsReport['summary'] ?? []; @endphp
        <div class="space-y-4">
            <div class="grid gap-4 sm:grid-cols-4">
                <div class="rounded-2xl border border-sandstone bg-alabaster p-4">
                    <span class="text-[10px] font-semibold uppercase tracking-wider text-obsidian/55">Total Captured Receipts</span>
                    <p class="mt-1 font-mono text-xl font-semibold text-emerald-deep">₹{{ number_format($paySum['total_captured'] ?? 0, 2) }}</p>
                    <span class="text-[10px] text-obsidian/55">{{ $paySum['count'] ?? 0 }} receipt(s)</span>
                </div>
                <div class="rounded-2xl border border-sandstone bg-alabaster p-4">
                    <span class="text-[10px] font-semibold uppercase tracking-wider text-obsidian/55">Booking Advance Collected</span>
                    <p class="mt-1 font-mono text-xl font-semibold text-obsidian">₹{{ number_format($paySum['advance_captured'] ?? 0, 2) }}</p>
                    <span class="text-[10px] text-obsidian/55">Settlement ₹{{ number_format($paySum['settlement_captured'] ?? 0, 2) }}</span>
                </div>
                <div class="rounded-2xl border border-sandstone bg-alabaster p-4">
                    <span class="text-[10px] font-semibold uppercase tracking-wider text-obsidian/55">Processed Refunds</span>
                    <p class="mt-1 font-mono text-xl font-semibold text-amber-burnt">₹{{ number_format($paySum['refunds'] ?? 0, 2) }}</p>
                </div>
                <div class="rounded-2xl border border-sandstone bg-obsidian p-4 text-alabaster">
                    <span class="text-[10px] font-semibold uppercase tracking-wider text-brass-light">Net Cash Realized</span>
                    <p class="mt-1 font-mono text-xl font-semibold text-alabaster">₹{{ number_format($paySum['net_cash'] ?? 0, 2) }}</p>
                </div>
            </div>

            @if(! empty($paySum['by_method']))
                <div class="flex flex-wrap items-center gap-2.5 rounded-2xl border border-sandstone bg-alabaster p-3.5 text-xs">
                    <span class="font-semibold uppercase tracking-wider text-obsidian/55">Mode Split:</span>
                    @foreach($paySum['by_method'] as $mLabel => $mInfo)
                        <span class="rounded-xl bg-linen px-3 py-1.5 font-mono text-obsidian">
                            <strong>{{ $mLabel }}</strong>: {{ $mInfo['count'] }} · ₹{{ number_format($mInfo['amount'], 0) }}
                        </span>
                    @endforeach
                </div>
            @endif

            <div class="flex flex-wrap items-center gap-3 print:hidden">
                <select wire:model.live="filterPaymentMethod" class="rounded-xl border border-sandstone bg-alabaster px-3.5 py-2 text-xs font-medium text-obsidian focus:border-brass focus:outline-none">
                    <option value="">All Payment Modes (Cash / UPI / Card / Bank / Online)</option>
                    @foreach($paymentMethods as $pm)
                        <option value="{{ $pm->value }}">{{ $pm->label() }}</option>
                    @endforeach
                </select>
            </div>

            <div class="overflow-hidden rounded-2xl border border-sandstone bg-alabaster shadow-sm">
                <div class="border-b border-sandstone px-6 py-4">
                    <h2 class="font-serif text-xl font-semibold text-obsidian">Payment Receipts &amp; Mode Cashbook Register</h2>
                </div>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-sandstone text-left text-xs" data-js-table data-page-size="12" data-pager-key="reports-cashbook">
                        <thead class="bg-linen text-[11px] font-semibold uppercase tracking-wider text-obsidian/65">
                            <tr>
                                <th data-serial-col class="w-14 px-4 py-3 font-mono">S.No.</th>
                                <th class="px-4 py-3">Receipt / Ref #</th>
                                <th class="px-4 py-3">Date &amp; Property</th>
                                <th class="px-4 py-3">Booking &amp; Guest</th>
                                <th class="px-4 py-3">Mode</th>
                                <th class="px-4 py-3">UTR / Gateway Ref</th>
                                <th class="px-4 py-3 text-right">Amount</th>
                                <th class="px-4 py-3 text-right">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-sandstone/70 font-mono">
                            @forelse(($paymentsReport['rows'] ?? []) as $pr)
                                <tr class="hover:bg-stone-warm/35" wire:key="rep-pay-{{ $pr['id'] }}">
                                    <td data-serial-cell class="px-4 py-3 font-bold text-obsidian/65">{{ $loop->iteration }}</td>
                                    <td class="px-4 py-3 font-semibold text-obsidian">
                                        {{ $pr['receipt_number'] }}
                                        @if($pr['is_advance'])
                                            <span class="ml-1 rounded bg-emerald-deep/15 px-1.5 py-0.5 font-sans text-[9px] font-bold uppercase text-emerald-deep">Advance</span>
                                        @endif
                                    </td>
                                    <td class="px-4 py-3 text-[11px]">{{ $pr['paid_at'] }} · {{ $pr['property_code'] }}</td>
                                    <td class="px-4 py-3 font-sans">
                                        <p class="font-semibold text-obsidian">{{ $pr['guest_name'] }}</p>
                                        <p class="font-mono text-[10px] text-obsidian/60">{{ $pr['booking_number'] }} {{ $pr['guest_phone'] ? '· '.$pr['guest_phone'] : '' }}</p>
                                    </td>
                                    <td class="px-4 py-3 font-sans font-semibold text-obsidian">{{ $pr['method_label'] }}</td>
                                    <td class="px-4 py-3 text-[11px] text-obsidian/70">{{ $pr['external_reference'] }}</td>
                                    <td class="px-4 py-3 text-right font-semibold text-emerald-deep">₹{{ number_format($pr['amount'], 2) }}</td>
                                    <td class="px-4 py-3 text-right text-[10px] font-bold uppercase">{{ $pr['status'] }}</td>
                                </tr>
                            @empty
                                <tr data-empty-placeholder><td colspan="8" class="px-6 py-8 text-center font-sans text-obsidian/60">No payment receipts recorded for selected period/mode.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    @elseif($activeTab === 'dining_activities')
        @php $dinSum = $diningReport['summary'] ?? []; @endphp
        <div class="space-y-5">
            <div class="grid gap-4 sm:grid-cols-4">
                <div class="rounded-2xl border border-sandstone bg-alabaster p-4">
                    <span class="text-[10px] font-semibold uppercase tracking-wider text-obsidian/55">F&amp;B / KOT Orders</span>
                    <p class="mt-1 font-mono text-xl font-semibold text-obsidian">{{ $dinSum['orders_count'] ?? 0 }} orders</p>
                    <span class="text-[10px] text-obsidian/55">Table Bookings: {{ $dinSum['table_reservations'] ?? 0 }}</span>
                </div>
                <div class="rounded-2xl border border-sandstone bg-alabaster p-4">
                    <span class="text-[10px] font-semibold uppercase tracking-wider text-obsidian/55">F&amp;B Revenue (Incl. GST)</span>
                    <p class="mt-1 font-mono text-xl font-semibold text-emerald-deep">₹{{ number_format($dinSum['fnb_total'] ?? 0, 2) }}</p>
                    <span class="text-[10px] text-obsidian/55">GST ₹{{ number_format($dinSum['fnb_tax'] ?? 0, 2) }} · Disc ₹{{ number_format($dinSum['fnb_discount'] ?? 0, 2) }}</span>
                </div>
                <div class="rounded-2xl border border-sandstone bg-alabaster p-4">
                    <span class="text-[10px] font-semibold uppercase tracking-wider text-obsidian/55">Posted to Room Folios</span>
                    <p class="mt-1 font-mono text-xl font-semibold text-obsidian">₹{{ number_format($dinSum['folio_posted'] ?? 0, 2) }}</p>
                </div>
                <div class="rounded-2xl border border-sandstone bg-obsidian p-4 text-alabaster">
                    <span class="text-[10px] font-semibold uppercase tracking-wider text-brass-light">Activities &amp; Pool Passes ({{ $dinSum['activity_passes'] ?? 0 }})</span>
                    <p class="mt-1 font-mono text-xl font-semibold text-alabaster">₹{{ number_format($dinSum['activity_revenue'] ?? 0, 2) }}</p>
                </div>
            </div>

            <div class="overflow-hidden rounded-2xl border border-sandstone bg-alabaster shadow-sm">
                <div class="border-b border-sandstone px-6 py-4">
                    <h2 class="font-serif text-xl font-semibold text-obsidian">Restaurant, Room &amp; Poolside Food Order Register</h2>
                </div>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-sandstone text-left text-xs" data-js-table data-page-size="10" data-pager-key="reports-dining">
                        <thead class="bg-linen text-[11px] font-semibold uppercase tracking-wider text-obsidian/65">
                            <tr>
                                <th data-serial-col class="w-14 px-4 py-3 font-mono">S.No.</th>
                                <th class="px-4 py-3">Order # / Bill</th>
                                <th class="px-4 py-3">Date · Property</th>
                                <th class="px-4 py-3">Guest &amp; Spot</th>
                                <th class="px-4 py-3">Zone · Settlement</th>
                                <th class="px-4 py-3 text-right">Subtotal</th>
                                <th class="px-4 py-3 text-right">GST</th>
                                <th class="px-4 py-3 text-right">Total</th>
                                <th class="px-4 py-3 text-right">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-sandstone/70 font-mono">
                            @forelse(($diningReport['orders'] ?? []) as $fo)
                                <tr class="hover:bg-stone-warm/35">
                                    <td data-serial-cell class="px-4 py-3 font-bold text-obsidian/65">{{ $loop->iteration }}</td>
                                    <td class="px-4 py-3 font-semibold text-obsidian">
                                        {{ $fo['order_number'] }}
                                        @if($fo['bill_number'])
                                            <span class="block text-[10px] text-emerald-deep">{{ $fo['bill_number'] }}</span>
                                        @endif
                                    </td>
                                    <td class="px-4 py-3 text-[11px]">{{ $fo['created_at'] }} · {{ $fo['property_code'] }}</td>
                                    <td class="px-4 py-3 font-sans">
                                        <p class="font-semibold text-obsidian">{{ $fo['guest_name'] }}</p>
                                        <p class="text-[11px] text-obsidian/65">{{ $fo['location'] }}</p>
                                    </td>
                                    <td class="px-4 py-3 font-sans text-[11px]">
                                        <span class="block font-semibold">{{ $fo['zone'] }}</span>
                                        <span class="text-[10px] text-obsidian/55">{{ $fo['payment_mode'] }}</span>
                                    </td>
                                    <td class="px-4 py-3 text-right">₹{{ number_format($fo['subtotal'], 2) }}</td>
                                    <td class="px-4 py-3 text-right">₹{{ number_format($fo['tax'], 2) }}</td>
                                    <td class="px-4 py-3 text-right font-semibold text-emerald-deep">₹{{ number_format($fo['total'], 2) }}</td>
                                    <td class="px-4 py-3 text-right text-[10px] font-bold">{{ $fo['status'] }}</td>
                                </tr>
                            @empty
                                <tr data-empty-placeholder><td colspan="9" class="px-6 py-8 text-center font-sans text-obsidian/60">No F&amp;B or KOT orders found for selected period.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="overflow-hidden rounded-2xl border border-sandstone bg-alabaster shadow-sm">
                <div class="border-b border-sandstone px-6 py-4">
                    <h2 class="font-serif text-xl font-semibold text-obsidian">Activity &amp; Swimming Pool Pass Register</h2>
                </div>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-sandstone text-left text-xs" data-js-table data-page-size="10" data-pager-key="reports-act">
                        <thead class="bg-linen text-[11px] font-semibold uppercase tracking-wider text-obsidian/65">
                            <tr>
                                <th data-serial-col class="w-14 px-4 py-3 font-mono">S.No.</th>
                                <th class="px-4 py-3">Pass #</th>
                                <th class="px-4 py-3">Property · Activity</th>
                                <th class="px-4 py-3">Guest</th>
                                <th class="px-4 py-3">Date &amp; Slot</th>
                                <th class="px-4 py-3 text-right">Pax</th>
                                <th class="px-4 py-3 text-right">Total</th>
                                <th class="px-4 py-3 text-right">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-sandstone/70 font-mono">
                            @forelse(($diningReport['activities'] ?? []) as $ac)
                                <tr class="hover:bg-stone-warm/35">
                                    <td data-serial-cell class="px-4 py-3 font-bold text-obsidian/65">{{ $loop->iteration }}</td>
                                    <td class="px-4 py-3 font-semibold text-obsidian">{{ $ac['pass_number'] }}</td>
                                    <td class="px-4 py-3 font-sans font-semibold text-obsidian">{{ $ac['property_code'] }} · {{ $ac['activity_name'] }}</td>
                                    <td class="px-4 py-3 font-sans">{{ $ac['guest_name'] }}</td>
                                    <td class="px-4 py-3 text-[11px]">{{ $ac['activity_date'] }} · {{ $ac['time_slot'] }}</td>
                                    <td class="px-4 py-3 text-right">{{ $ac['participants'] }}</td>
                                    <td class="px-4 py-3 text-right font-semibold text-emerald-deep">₹{{ number_format($ac['total_amount'], 2) }}</td>
                                    <td class="px-4 py-3 text-right text-[10px] font-bold">{{ $ac['status'] }}</td>
                                </tr>
                            @empty
                                <tr data-empty-placeholder><td colspan="8" class="px-6 py-8 text-center font-sans text-obsidian/60">No activity passes booked in selected period.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    @elseif($activeTab === 'expenses_ops')
        @php $expSum = $expensesReport['summary'] ?? []; @endphp
        <div class="space-y-5">
            <div class="grid gap-4 sm:grid-cols-4">
                <div class="rounded-2xl border border-sandstone bg-alabaster p-4">
                    <span class="text-[10px] font-semibold uppercase tracking-wider text-obsidian/55">Approved Expenses</span>
                    <p class="mt-1 font-mono text-xl font-semibold text-amber-burnt">₹{{ number_format($expSum['approved_expenses'] ?? 0, 2) }}</p>
                    <span class="text-[10px] text-obsidian/55">Pending ₹{{ number_format($expSum['pending_expenses'] ?? 0, 2) }}</span>
                </div>
                <div class="rounded-2xl border border-sandstone bg-alabaster p-4">
                    <span class="text-[10px] font-semibold uppercase tracking-wider text-obsidian/55">Parking &amp; Gate Passes</span>
                    <p class="mt-1 font-mono text-xl font-semibold text-obsidian">{{ $expSum['parking_vehicles'] ?? 0 }} vehicles</p>
                    <span class="text-[10px] text-emerald-deep">Parking Fees ₹{{ number_format($expSum['parking_revenue'] ?? 0, 2) }}</span>
                </div>
                <div class="rounded-2xl border border-sandstone bg-alabaster p-4">
                    <span class="text-[10px] font-semibold uppercase tracking-wider text-obsidian/55">Total Cash Collected</span>
                    <p class="mt-1 font-mono text-xl font-semibold text-emerald-deep">₹{{ number_format($kpis['net_collected'] ?? 0, 2) }}</p>
                </div>
                <div class="rounded-2xl border border-sandstone bg-obsidian p-4 text-alabaster">
                    <span class="text-[10px] font-semibold uppercase tracking-wider text-brass-light">Net Operating Surplus</span>
                    <p class="mt-1 font-mono text-xl font-semibold text-alabaster">
                        ₹{{ number_format(($kpis['net_collected'] ?? 0) + ($expSum['parking_revenue'] ?? 0) - ($expSum['approved_expenses'] ?? 0), 2) }}
                    </p>
                </div>
            </div>

            @if(! empty($expSum['by_category']))
                <div class="flex flex-wrap items-center gap-2.5 rounded-2xl border border-sandstone bg-alabaster p-3.5 text-xs">
                    <span class="font-semibold uppercase tracking-wider text-obsidian/55">Expense Categories:</span>
                    @foreach($expSum['by_category'] as $catLabel => $catInfo)
                        <span class="rounded-xl bg-linen px-3 py-1.5 font-mono text-obsidian">
                            <strong>{{ $catLabel }}</strong>: {{ $catInfo['count'] }} · ₹{{ number_format($catInfo['amount'], 0) }}
                        </span>
                    @endforeach
                </div>
            @endif

            <div class="overflow-hidden rounded-2xl border border-sandstone bg-alabaster shadow-sm">
                <div class="border-b border-sandstone px-6 py-4">
                    <h2 class="font-serif text-xl font-semibold text-obsidian">Property Operational Expenses &amp; Vendor Ledger</h2>
                </div>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-sandstone text-left text-xs" data-js-table data-page-size="12" data-pager-key="reports-expenses">
                        <thead class="bg-linen text-[11px] font-semibold uppercase tracking-wider text-obsidian/65">
                            <tr>
                                <th data-serial-col class="w-14 px-4 py-3 font-mono">S.No.</th>
                                <th class="px-4 py-3">Date · Property</th>
                                <th class="px-4 py-3">Category</th>
                                <th class="px-4 py-3">Expense Title</th>
                                <th class="px-4 py-3">Vendor · Mode</th>
                                <th class="px-4 py-3 text-right">Amount</th>
                                <th class="px-4 py-3 text-right">Approval</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-sandstone/70 font-mono">
                            @forelse(($expensesReport['expenses'] ?? []) as $ex)
                                <tr class="hover:bg-stone-warm/35" wire:key="rep-exp-{{ $ex['id'] }}">
                                    <td data-serial-cell class="px-4 py-3 font-bold text-obsidian/65">{{ $loop->iteration }}</td>
                                    <td class="px-4 py-3 text-[11px]">{{ $ex['expense_date'] }} · {{ $ex['property_code'] }}</td>
                                    <td class="px-4 py-3 font-sans font-semibold text-obsidian">{{ $ex['category'] }}</td>
                                    <td class="px-4 py-3 font-sans text-obsidian">{{ $ex['title'] }}</td>
                                    <td class="px-4 py-3 font-sans text-[11px] text-obsidian/70">{{ $ex['vendor_name'] }} · {{ $ex['payment_method'] }}</td>
                                    <td class="px-4 py-3 text-right font-semibold text-amber-burnt">₹{{ number_format($ex['amount'], 2) }}</td>
                                    <td class="px-4 py-3 text-right text-[10px] font-bold">{{ $ex['approval_status'] }}</td>
                                </tr>
                            @empty
                                <tr data-empty-placeholder><td colspan="7" class="px-6 py-8 text-center font-sans text-obsidian/60">No operational expenses recorded in this period.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    @endif

    {{-- Admin-Only View / Edit Record Modal --}}
    @if($showRecordModal && $isAdminOnly)
        <div wire:key="reports-record-modal" data-modal-root="true" class="fixed inset-0 z-[80] flex items-center justify-center bg-midnight/65 p-4 backdrop-blur-sm">
            <div wire:key="reports-record-modal-card" class="max-h-[90vh] w-full max-w-xl overflow-y-auto rounded-3xl border border-sandstone bg-alabaster p-6 shadow-2xl">
                <div class="flex items-start justify-between gap-4 border-b border-sandstone pb-4">
                    <div>
                        <span class="rounded-full bg-brass/20 px-3 py-1 text-[10px] font-bold uppercase tracking-widest text-obsidian">
                            Admin {{ $modalMode === 'edit' ? 'Edit' : 'Inspect' }} · {{ strtoupper($modalEntity) }}
                        </span>
                        <h3 class="mt-2 font-serif text-2xl font-semibold text-obsidian">{{ $editTitle }}</h3>
                    </div>
                    <button type="button" wire:click="closeRecordModal" class="rounded-xl border border-sandstone px-3 py-1.5 text-xs font-semibold hover:bg-linen">✕</button>
                </div>

                <div class="mt-4 space-y-2 rounded-2xl border border-sandstone/70 bg-linen p-4 text-xs">
                    @foreach($modalSnapshot as $label => $value)
                        @if(! in_array($label, ['Folio Link', 'Print Link'], true))
                            <div class="flex items-start justify-between gap-4 border-b border-sandstone/40 pb-1.5 last:border-b-0 last:pb-0">
                                <span class="font-semibold text-obsidian/65">{{ $label }}</span>
                                <span class="text-right font-mono font-semibold text-obsidian">{{ $value }}</span>
                            </div>
                        @endif
                    @endforeach
                </div>

                @if(! empty($modalSnapshot['Folio Link']))
                    <div class="mt-3">
                        <a href="{{ $modalSnapshot['Folio Link'] }}" wire:navigate class="inline-flex items-center gap-1.5 rounded-xl bg-obsidian px-4 py-2 text-xs font-semibold text-alabaster hover:bg-brass hover:text-obsidian">
                            Open Full Booking Workspace &amp; Folio →
                        </a>
                    </div>
                @endif
                @if(! empty($modalSnapshot['Print Link']))
                    <div class="mt-3">
                        <a href="{{ $modalSnapshot['Print Link'] }}" target="_blank" class="inline-flex items-center gap-1.5 rounded-xl bg-obsidian px-4 py-2 text-xs font-semibold text-alabaster hover:bg-brass hover:text-obsidian">
                            Open Printable GST Tax Invoice ↗
                        </a>
                    </div>
                @endif

                @if($modalMode === 'edit')
                    <form wire:submit="saveRecordChanges" class="mt-5 space-y-3 border-t border-sandstone pt-4 text-xs">
                        @if($modalEntity === 'property')
                            <div>
                                <label class="mb-1 block font-semibold text-obsidian/75">Property Name *</label>
                                <input type="text" wire:model="editTitle" class="w-full rounded-xl border border-sandstone bg-white px-3 py-2">
                            </div>
                            <div class="grid grid-cols-2 gap-3">
                                <div>
                                    <label class="mb-1 block font-semibold text-obsidian/75">Area / Locality</label>
                                    <input type="text" wire:model="editArea" class="w-full rounded-xl border border-sandstone bg-white px-3 py-2">
                                </div>
                                <div>
                                    <label class="mb-1 block font-semibold text-obsidian/75">Contact Phone</label>
                                    <input type="text" wire:model="editPhone" class="w-full rounded-xl border border-sandstone bg-white px-3 py-2 font-mono">
                                </div>
                            </div>
                            <div>
                                <label class="mb-1 block font-semibold text-obsidian/75">Contact Email</label>
                                <input type="email" wire:model="editEmail" class="w-full rounded-xl border border-sandstone bg-white px-3 py-2">
                            </div>
                            <label class="flex items-center gap-2 font-semibold text-obsidian">
                                <input type="checkbox" wire:model="editIsActive"> Property Active &amp; Sellable
                            </label>
                        @elseif(in_array($modalEntity, ['room', 'bed'], true))
                            <div>
                                <label class="mb-1 block font-semibold text-obsidian/75">{{ $modalEntity === 'bed' ? 'Dorm Bed / Pod Code *' : 'Room Number *' }}</label>
                                <input type="text" wire:model="editTitle" class="w-full rounded-xl border border-sandstone bg-white px-3 py-2 font-mono">
                            </div>
                            <div class="grid grid-cols-2 gap-3">
                                <div>
                                    <label class="mb-1 block font-semibold text-obsidian/75">Operational Status</label>
                                    <select wire:model="editStatus" class="w-full rounded-xl border border-sandstone bg-white px-3 py-2">
                                        @foreach($unitStatuses as $us)
                                            <option value="{{ $us->value }}">{{ strtoupper($us->value) }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div>
                                    <label class="mb-1 block font-semibold text-obsidian/75">Housekeeping Status</label>
                                    <select wire:model="editSecondaryStatus" class="w-full rounded-xl border border-sandstone bg-white px-3 py-2">
                                        @foreach($hkStatuses as $hs)
                                            <option value="{{ $hs->value }}">{{ strtoupper($hs->value) }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                        @elseif($modalEntity === 'booking')
                            <div>
                                <label class="mb-1 block font-semibold text-obsidian/75">Booking Status</label>
                                <select wire:model="editStatus" class="w-full rounded-xl border border-sandstone bg-white px-3 py-2">
                                    @foreach($statuses as $st)
                                        <option value="{{ $st->value }}">{{ $st->label() }}</option>
                                    @endforeach
                                </select>
                            </div>
                        @elseif($modalEntity === 'invoice')
                            <div class="grid grid-cols-3 gap-3">
                                <div>
                                    <label class="mb-1 block font-semibold text-obsidian/75">Status</label>
                                    <select wire:model="editStatus" class="w-full rounded-xl border border-sandstone bg-white px-3 py-2">
                                        <option value="issued">ISSUED</option>
                                        <option value="paid">PAID</option>
                                        <option value="partially_paid">PARTIALLY PAID</option>
                                        <option value="void">VOID</option>
                                    </select>
                                </div>
                                <div>
                                    <label class="mb-1 block font-semibold text-obsidian/75">Supply State</label>
                                    <input type="text" wire:model="editArea" class="w-full rounded-xl border border-sandstone bg-white px-3 py-2">
                                </div>
                                <div>
                                    <label class="mb-1 block font-semibold text-obsidian/75">Issue Date</label>
                                    <input type="date" wire:model="editDateOne" class="w-full rounded-xl border border-sandstone bg-white px-3 py-2 font-mono">
                                </div>
                            </div>
                        @endif

                        <div>
                            <label class="mb-1 block font-semibold text-obsidian/75">Notes / Remarks</label>
                            <textarea rows="2" wire:model="editNotes" class="w-full rounded-xl border border-sandstone bg-white px-3 py-2"></textarea>
                        </div>

                        <div class="flex items-center justify-between gap-3 pt-2">
                            <button type="button" wire:click="deleteReportRecord('{{ $modalEntity }}', {{ $modalRecordId }})" wire:confirm="Permanently delete this record?" class="rounded-xl bg-rose-500/15 px-4 py-2 font-semibold text-rose-700 hover:bg-rose-500/25">
                                Delete Record
                            </button>
                            <div class="flex gap-2">
                                <button type="button" wire:click="closeRecordModal" class="rounded-xl border border-sandstone px-4 py-2 font-semibold text-obsidian">Cancel</button>
                                <button type="submit" class="rounded-xl bg-obsidian px-5 py-2 font-semibold text-alabaster hover:bg-brass hover:text-obsidian">Save Changes</button>
                            </div>
                        </div>
                    </form>
                @else
                    <div class="mt-5 flex items-center justify-between border-t border-sandstone pt-4 text-xs">
                        <button type="button" wire:click="openRecordModal('{{ $modalEntity }}', {{ $modalRecordId }}, 'edit')" class="rounded-xl bg-indigo-600 px-4 py-2 font-semibold text-white hover:bg-indigo-700">
                            Switch to Edit Mode
                        </button>
                        <button type="button" wire:click="closeRecordModal" class="rounded-xl border border-sandstone px-4 py-2 font-semibold text-obsidian">Close</button>
                    </div>
                @endif
            </div>
        </div>
    @endif
</div>
