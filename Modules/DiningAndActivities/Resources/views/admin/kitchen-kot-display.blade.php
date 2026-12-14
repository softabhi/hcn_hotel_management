<div class="space-y-6" wire:poll.10s>
    <div class="flex flex-col justify-between gap-4 border-b border-sandstone pb-5 sm:flex-row sm:items-end">
        <div>
            <p class="text-[11px] font-semibold uppercase tracking-[0.22em] text-amber-burnt">Live Culinary Kitchen Display System · Auto-Refresh 10s</p>
            <h1 class="mt-1 font-serif text-3xl font-semibold text-obsidian">Kitchen Order Tickets (KOT) Board</h1>
            <p class="mt-1 text-sm text-obsidian/70">Live room, restaurant table, pod &amp; poolside KOT tickets with add-on batch alerts and 80mm thermal ticket printing.</p>
        </div>

        <div class="flex flex-wrap items-center gap-2.5 text-xs">
            <select wire:model.live="filterPropertyId" class="rounded-xl border border-sandstone bg-alabaster px-3 py-2 font-semibold text-obsidian focus:border-brass focus:outline-none">
                <option value="">All Assigned Kitchens</option>
                @foreach($properties as $prop)
                    <option value="{{ $prop->id }}">{{ $prop->code }} — {{ $prop->name }}</option>
                @endforeach
            </select>

            <select wire:model.live="zoneFilter" class="rounded-xl border border-sandstone bg-alabaster px-3 py-2 font-medium text-obsidian focus:border-brass focus:outline-none">
                <option value="">All Zones (Table + Room + Pool)</option>
                @foreach($deliveryZones as $zKey => $zMeta)
                    <option value="{{ $zKey }}">{{ is_array($zMeta) ? ($zMeta['label'] ?? $zKey) : $zMeta }}</option>
                @endforeach
            </select>

            <button type="button" wire:click="$toggle('showStockDrawer')" class="rounded-xl border border-obsidian bg-obsidian px-3.5 py-2 font-semibold text-alabaster transition hover:bg-brass hover:text-obsidian">
                {{ $showStockDrawer ? 'Hide Dish Stock Toggle' : 'Dish Stock (Sold Out / In) ⚡' }}
            </button>
        </div>
    </div>

    @if($flashMessage)
        <div class="rounded-2xl border border-emerald-deep/30 bg-emerald-deep/10 px-4 py-3 text-xs font-semibold text-emerald-deep">
            {{ $flashMessage }}
        </div>
    @endif

    {{-- Kitchen KPI Strip --}}
    <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
        <div class="rounded-2xl border border-rose-500/25 bg-rose-500/[0.06] p-4">
            <p class="text-[10px] font-bold uppercase tracking-widest text-rose-700">New / Queued KOTs</p>
            <p class="mt-1 font-serif text-3xl font-bold text-obsidian">{{ $kpis['queued'] }}</p>
            <p class="text-[11px] text-obsidian/60">Waiting to fire on stove</p>
        </div>
        <div class="rounded-2xl border border-amber-500/30 bg-amber-500/[0.08] p-4">
            <p class="text-[10px] font-bold uppercase tracking-widest text-amber-800">Preparing Now</p>
            <p class="mt-1 font-serif text-3xl font-bold text-obsidian">{{ $kpis['preparing'] }}</p>
            <p class="text-[11px] text-obsidian/60">Currently cooking in kitchen</p>
        </div>
        <div class="rounded-2xl border border-emerald-500/30 bg-emerald-500/[0.08] p-4">
            <p class="text-[10px] font-bold uppercase tracking-widest text-emerald-800">Ready For Pass / Pickup</p>
            <p class="mt-1 font-serif text-3xl font-bold text-obsidian">{{ $kpis['ready'] }}</p>
            <p class="text-[11px] text-obsidian/60">Awaiting steward pickup</p>
        </div>
        <div class="rounded-2xl border border-sandstone bg-alabaster p-4">
            <p class="text-[10px] font-bold uppercase tracking-widest text-obsidian/60">Served Today</p>
            <p class="mt-1 font-serif text-3xl font-bold text-emerald-deep">{{ $kpis['served_today'] }}</p>
            <p class="text-[11px] text-obsidian/60">Completed KOT batches today</p>
        </div>
    </div>

    {{-- Optional Quick Kitchen Dish Availability Toggle --}}
    @if($showStockDrawer)
        <div class="rounded-3xl border border-sandstone bg-alabaster p-5 shadow-sm">
            <div class="flex flex-wrap items-center justify-between gap-3">
                <div>
                    <h2 class="font-serif text-xl font-semibold text-obsidian">Kitchen Live Dish Availability (86 / Sold-Out Control)</h2>
                    <p class="text-xs text-obsidian/65">Toggle any dish off immediately when ingredients run out; Steward POS, Website &amp; Flutter App sync automatically.</p>
                </div>
                <input type="search" wire:model.live.debounce.250ms="stockSearch" placeholder="Search dish name..." class="rounded-xl border border-sandstone bg-white px-3.5 py-2 text-xs focus:border-brass focus:outline-none">
            </div>
            <div class="mt-4 grid gap-2.5 sm:grid-cols-2 lg:grid-cols-3">
                @foreach($menuStock as $dish)
                    <div class="flex items-center justify-between gap-2 rounded-xl border border-sandstone/80 bg-white px-3.5 py-2.5 text-xs">
                        <div class="min-w-0">
                            <p class="truncate font-semibold text-obsidian">{{ $dish->name }}</p>
                            <p class="text-[10px] text-obsidian/55">{{ $dish->category?->name }} · ~{{ $dish->prep_minutes }}m</p>
                        </div>
                        <button type="button" wire:click="toggleDishStock({{ $dish->id }})" class="shrink-0 rounded-lg px-2.5 py-1 text-[10px] font-bold uppercase tracking-wider {{ $dish->is_available ? 'bg-emerald-500/15 text-emerald-800 hover:bg-rose-500/15 hover:text-rose-700' : 'bg-rose-500/20 text-rose-700 hover:bg-emerald-500/15 hover:text-emerald-800' }}">
                            {{ $dish->is_available ? 'Available' : 'Sold Out' }}
                        </button>
                    </div>
                @endforeach
            </div>
        </div>
    @endif

    {{-- Status Filter Tabs --}}
    <div class="flex flex-wrap gap-2">
        @foreach([
            'active' => 'Active Kitchen Queue (Queued + Preparing + Ready)',
            'queued' => 'Queued Only',
            'preparing' => 'Preparing',
            'ready' => 'Ready for Pickup',
            'served' => 'Recently Served',
        ] as $fKey => $fLabel)
            <button type="button" wire:click="setStatusFilter('{{ $fKey }}')" class="rounded-full px-4 py-2 text-xs font-semibold transition {{ $statusFilter === $fKey ? 'bg-obsidian text-alabaster shadow-sm' : 'border border-sandstone bg-alabaster text-obsidian hover:border-brass' }}">
                {{ $fLabel }}
            </button>
        @endforeach
    </div>

    {{-- Live KOT Cards Grid --}}
    <div class="grid gap-5 md:grid-cols-2 xl:grid-cols-3">
        @forelse($kots as $kot)
            @php
                $cardTone = match($kot->status) {
                    'queued' => 'border-rose-500/40 bg-white ring-1 ring-rose-500/15',
                    'preparing' => 'border-amber-500/45 bg-amber-50/40 ring-1 ring-amber-500/20',
                    'ready' => 'border-emerald-500/45 bg-emerald-50/40 ring-1 ring-emerald-500/20',
                    default => 'border-sandstone bg-alabaster/80',
                };
                $badgeTone = match($kot->status) {
                    'queued' => 'bg-rose-600 text-white',
                    'preparing' => 'bg-amber-500 text-obsidian',
                    'ready' => 'bg-emerald-600 text-white',
                    default => 'bg-obsidian/15 text-obsidian',
                };
            @endphp
            <article class="flex flex-col justify-between rounded-3xl border p-5 shadow-sm transition {{ $cardTone }}">
                <div>
                    <div class="flex items-start justify-between gap-2">
                        <div>
                            <div class="flex flex-wrap items-center gap-1.5">
                                <span class="font-mono text-xs font-bold text-obsidian">{{ $kot->kot_number }}</span>
                                @if($kot->batch_no > 1)
                                    <span class="rounded-full bg-aurora-indigo px-2.5 py-0.5 text-[10px] font-bold uppercase tracking-wider text-white">
                                        ⚡ Add-On Batch #{{ $kot->batch_no }}
                                    </span>
                                @else
                                    <span class="rounded-full bg-obsidian/10 px-2 py-0.5 font-mono text-[10px] font-semibold text-obsidian">
                                        Batch #1
                                    </span>
                                @endif
                                <span class="rounded-full bg-stone-warm px-2 py-0.5 font-mono text-[10px] font-semibold text-obsidian/75">
                                    {{ $kot->property?->code }}
                                </span>
                            </div>
                            <p class="mt-1 font-mono text-[11px] text-obsidian/60">
                                Order {{ $kot->order?->order_number }} · {{ $kot->created_at?->diffForHumans() }}
                            </p>
                        </div>
                        <span class="rounded-full px-2.5 py-1 text-[10px] font-bold uppercase tracking-wider {{ $badgeTone }}">
                            {{ $kot->status }}
                        </span>
                    </div>

                    {{-- Spot / Table / Room Highlight --}}
                    <div class="mt-3 rounded-2xl border border-obsidian/15 bg-obsidian px-4 py-2.5 text-alabaster">
                        <div class="flex items-center justify-between gap-2 text-[10px] uppercase tracking-widest text-brass-light">
                            <span>{{ strtoupper(str_replace('_', ' ', $kot->source_type)) }}</span>
                            @if($kot->order?->stayBooking)
                                <span>Stay #{{ $kot->order->stayBooking->booking_number }}</span>
                            @endif
                        </div>
                        <p class="mt-0.5 font-serif text-xl font-bold text-white">{{ $kot->delivery_location_label ?: 'Counter / Walk-In' }}</p>
                        @if($kot->order?->guest_name)
                            <p class="text-[11px] text-alabaster/75">Guest: {{ $kot->order->guest_name }}</p>
                        @endif
                    </div>

                    {{-- KOT Line Items --}}
                    <div class="mt-4 divide-y divide-sandstone/70 rounded-2xl border border-sandstone/80 bg-white/90 px-3.5 py-2">
                        @foreach($kot->items as $line)
                            <div class="py-2 text-xs">
                                <div class="flex items-start justify-between gap-2">
                                    <span class="font-bold text-obsidian">
                                        <span class="mr-1 inline-flex h-5 w-5 items-center justify-center rounded bg-obsidian font-mono text-[11px] text-white">{{ $line->quantity }}</span>
                                        {{ $line->item_name }}
                                    </span>
                                </div>
                                @if($line->variant_name)
                                    <p class="mt-0.5 pl-6 text-[11px] font-semibold text-aurora-indigo">Variant: {{ $line->variant_name }}</p>
                                @endif
                                @if(!empty($line->addons_json))
                                    <p class="mt-0.5 pl-6 text-[11px] font-medium text-emerald-deep">
                                        + {{ collect($line->addons_json)->map(fn ($a) => is_array($a) ? ($a['name'] ?? '') : (string) $a)->filter()->implode(', ') }}
                                    </p>
                                @endif
                                @if($line->notes)
                                    <p class="mt-1 rounded bg-amber-500/15 px-2 py-1 text-[11px] font-semibold text-amber-900">Chef Note: {{ $line->notes }}</p>
                                @endif
                            </div>
                        @endforeach
                    </div>

                    @if($kot->kitchen_notes)
                        <div class="mt-3 rounded-xl border border-amber-burnt/30 bg-amber-burnt/10 px-3 py-2 text-xs font-semibold text-amber-burnt">
                            Order Instruction: {{ $kot->kitchen_notes }}
                        </div>
                    @endif
                </div>

                {{-- Kitchen Status Transition & Thermal Print Buttons --}}
                <div class="mt-4 flex flex-wrap items-center justify-between gap-2 border-t border-sandstone/70 pt-3.5 text-xs">
                    <div class="flex flex-wrap gap-1.5">
                        @if($kot->status === 'queued')
                            <button type="button" wire:click="advanceKotStatus({{ $kot->id }}, 'preparing')" class="rounded-xl bg-amber-500 px-3.5 py-2 font-bold text-obsidian shadow-xs transition hover:bg-amber-400">
                                🔥 Start Preparing
                            </button>
                        @endif

                        @if(in_array($kot->status, ['queued', 'preparing'], true))
                            <button type="button" wire:click="advanceKotStatus({{ $kot->id }}, 'ready')" class="rounded-xl bg-emerald-600 px-3.5 py-2 font-bold text-white shadow-xs transition hover:bg-emerald-700">
                                🔔 Mark Ready
                            </button>
                        @endif

                        @if(in_array($kot->status, ['preparing', 'ready'], true))
                            <button type="button" wire:click="advanceKotStatus({{ $kot->id }}, 'served')" class="rounded-xl bg-obsidian px-3.5 py-2 font-bold text-alabaster transition hover:bg-brass hover:text-obsidian">
                                ✓ Served
                            </button>
                        @endif
                    </div>

                    <a href="{{ route('admin.dining-activities.kot.print', $kot->id) }}" target="_blank" class="inline-flex items-center gap-1 rounded-xl border border-sandstone bg-white px-3 py-2 font-mono text-[11px] font-semibold text-obsidian transition hover:border-obsidian">
                        🖨 Print KOT
                    </a>
                </div>
            </article>
        @empty
            <div class="col-span-full rounded-3xl border border-sandstone bg-alabaster p-10 text-center">
                <p class="font-serif text-2xl font-semibold text-obsidian">Kitchen Pass is Clear</p>
                <p class="mt-1 text-xs text-obsidian/65">New room, table, pod, and poolside KOTs will appear here automatically every 10 seconds.</p>
            </div>
        @endforelse
    </div>
</div>
