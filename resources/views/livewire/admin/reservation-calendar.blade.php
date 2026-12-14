<div class="space-y-6">
    @php
        $rangeFirst = $dates[0] ?? now();
        $rangeLast = !empty($dates) ? $dates[count($dates) - 1] : now()->addDays(6);
    @endphp
    <div class="flex flex-col justify-between gap-4 border-b border-sandstone pb-5 xl:flex-row xl:items-end">
        <div>
            <p class="text-[11px] font-semibold uppercase tracking-[0.22em] text-brass">Inventory Tape Chart · {{ $rangeFirst->format('d M Y') }} – {{ $rangeLast->format('d M Y') }}</p>
            <h1 class="mt-1 font-serif text-3xl font-semibold text-obsidian">Room &amp; Hostel Bed Calendar</h1>
            <p class="mt-1 text-sm text-obsidian/70">Custom {{ $daysWindow }}-day live allocation matrix preventing double-booking across hotel rooms and individual dormitory beds.</p>
        </div>

        <div class="flex flex-wrap items-center gap-2">
            <select wire:model.live="propertyId" class="rounded-xl border border-sandstone bg-alabaster px-3.5 py-2 text-xs font-semibold text-obsidian focus:border-brass focus:outline-none">
                @foreach($properties as $prop)
                    <option value="{{ $prop->id }}">{{ $prop->code }} — {{ $prop->name }}</option>
                @endforeach
            </select>

            {{-- Custom 7-Day Calendar Date Picker --}}
            <div class="inline-flex items-center gap-2 rounded-xl border border-sandstone bg-white px-3 py-1.5 shadow-2xs">
                <span class="text-[10px] font-bold uppercase tracking-wider text-obsidian/65">Start Date:</span>
                <input
                    type="date"
                    wire:model.live="startDate"
                    aria-label="Choose custom 7-day start date"
                    class="bg-transparent font-mono text-xs font-semibold text-obsidian focus:outline-none"
                >
            </div>

            {{-- 7-Day / 14-Day Window Selector --}}
            <div class="inline-flex rounded-xl border border-sandstone bg-linen p-0.5 text-xs font-semibold">
                <button type="button" wire:click="setDaysWindow(7)" class="rounded-lg px-2.5 py-1.5 transition {{ $daysWindow === 7 ? 'bg-obsidian text-alabaster shadow-xs' : 'text-obsidian/70 hover:text-obsidian' }}">
                    7 Days
                </button>
                <button type="button" wire:click="setDaysWindow(14)" class="rounded-lg px-2.5 py-1.5 transition {{ $daysWindow === 14 ? 'bg-obsidian text-alabaster shadow-xs' : 'text-obsidian/70 hover:text-obsidian' }}">
                    14 Days
                </button>
            </div>

            <button type="button" wire:click="shiftWindow(-7)" class="rounded-xl border border-sandstone bg-alabaster px-3 py-2 text-xs font-semibold text-obsidian hover:bg-stone-warm">← 7 Days</button>
            <button type="button" wire:click="jumpToday" class="rounded-xl border border-sandstone bg-alabaster px-3 py-2 text-xs font-semibold text-obsidian hover:bg-stone-warm">Today</button>
            <button type="button" wire:click="shiftWindow(7)" class="rounded-xl border border-sandstone bg-alabaster px-3 py-2 text-xs font-semibold text-obsidian hover:bg-stone-warm">7 Days →</button>
        </div>
    </div>

    <div class="flex flex-wrap items-center gap-4 text-xs text-obsidian/75">
        <span class="inline-flex items-center gap-1.5"><span class="h-3 w-3 rounded bg-emerald-deep"></span> Confirmed / Checked In</span>
        <span class="inline-flex items-center gap-1.5"><span class="h-3 w-3 rounded bg-brass"></span> Pending / Hold</span>
        <span class="inline-flex items-center gap-1.5"><span class="h-3 w-3 rounded bg-amber-burnt"></span> Maintenance / Owner Block</span>
        <span class="inline-flex items-center gap-1.5"><span class="h-3 w-3 rounded border border-sandstone bg-linen"></span> Available (Click <strong>+ Open</strong> to book that exact unit)</span>
    </div>

    @if($flashMessage)
        <div class="rounded-2xl border border-emerald-deep/25 bg-emerald-deep/10 px-4 py-3 text-sm font-medium text-emerald-deep">
            {{ $flashMessage }}
        </div>
    @endif
    @if($errorMessage && ! $showQuickBookModal)
        <div class="rounded-2xl border border-amber-burnt/30 bg-amber-burnt/10 px-4 py-3 text-sm font-medium text-amber-burnt">
            {{ $errorMessage }}
        </div>
    @endif

    <div class="overflow-x-auto rounded-2xl border border-sandstone bg-alabaster shadow-sm">
        <table class="min-w-full border-collapse text-left text-xs" data-no-serial="true">
            <thead>
                <tr class="border-b border-sandstone bg-linen">
                    <th class="sticky left-0 z-10 min-w-[200px] border-r border-sandstone bg-linen px-4 py-3 font-semibold uppercase tracking-wider text-obsidian/70">
                        Unit ({{ $property?->inventory_mode->value }})
                    </th>
                    @foreach($dates as $day)
                        <th class="min-w-[76px] border-r border-sandstone/60 px-2 py-2.5 text-center {{ $day->isToday() ? 'bg-brass/15 text-obsidian' : 'text-obsidian/70' }}">
                            <span class="block text-[10px] uppercase">{{ $day->format('D') }}</span>
                            <span class="font-mono text-xs font-semibold">{{ $day->format('d M') }}</span>
                        </th>
                    @endforeach
                </tr>
            </thead>
            <tbody class="divide-y divide-sandstone/70">
                @forelse($units as $unit)
                    <tr>
                        <td class="sticky left-0 z-10 border-r border-sandstone bg-alabaster px-4 py-2.5">
                            <p class="font-mono text-xs font-bold text-obsidian">{{ $unit['label'] }}</p>
                            <p class="text-[11px] text-obsidian/60">{{ $unit['category'] }} · HK: {{ strtoupper($unit['hk']) }}</p>
                        </td>
                        @foreach($dates as $day)
                            @php
                                $dStr = $day->toDateString();
                                $alloc = $allocationMap[$unit['key']][$dStr] ?? null;
                                $blockReason = $blockMap[$unit['key']][$dStr] ?? ($blockMap['__ALL__'][$dStr] ?? null);
                            @endphp
                            <td class="border-r border-sandstone/60 p-1 text-center align-middle">
                                @if($alloc && $alloc->booking)
                                    @php
                                        $tone = in_array($alloc->booking->status->value, ['confirmed', 'checked_in'], true)
                                            ? 'bg-emerald-deep text-alabaster'
                                            : 'bg-brass text-obsidian';
                                    @endphp
                                    <a
                                        href="{{ route('admin.bookings.show', $alloc->booking) }}"
                                        wire:navigate
                                        title="{{ $alloc->booking->booking_number }} — {{ $alloc->booking->guest?->full_name }}"
                                        class="block truncate rounded-lg px-1.5 py-1.5 text-[10px] font-semibold {{ $tone }} hover:opacity-90"
                                    >
                                        {{ \Illuminate\Support\Str::limit($alloc->booking->guest?->full_name ?? $alloc->booking->booking_number, 10) }}
                                    </a>
                                @elseif($blockReason)
                                    <span title="{{ $blockReason }}" class="block truncate rounded-lg bg-amber-burnt/15 px-1.5 py-1.5 text-[10px] font-semibold text-amber-burnt">
                                        BLOCKED
                                    </span>
                                @else
                                    @if($canCreate)
                                        <button
                                            type="button"
                                            wire:click="openQuickBook('{{ $unit['type'] }}', {{ $unit['id'] }}, {{ $unit['room_type_id'] }}, '{{ $dStr }}', '{{ addslashes($unit['label']) }}', '{{ addslashes($unit['category']) }}')"
                                            title="Book {{ $unit['label'] }} from {{ $day->format('d M Y') }}"
                                            class="block w-full rounded-lg px-1 py-1.5 font-mono text-[10px] font-medium text-obsidian/45 transition hover:bg-emerald-deep/10 hover:text-emerald-deep"
                                        >
                                            + Open
                                        </button>
                                    @else
                                        <span class="block py-1.5 font-mono text-[10px] text-obsidian/30">Open</span>
                                    @endif
                                @endif
                            </td>
                        @endforeach
                    </tr>
                @empty
                    <tr>
                        <td colspan="{{ count($dates) + 1 }}" class="px-6 py-8 text-center text-obsidian/60">
                            No rooms or beds configured for {{ $property?->name ?? 'selected property' }}.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- Instant Room/Bed Locked Booking Modal --}}
    @if($showQuickBookModal)
        <div wire:key="calendar-quick-book-modal" data-modal-root="true" class="fixed inset-0 z-[80] flex items-center justify-center bg-midnight/65 p-4 backdrop-blur-sm">
            <div wire:key="calendar-quick-book-card" class="max-h-[92vh] w-full max-w-2xl overflow-y-auto rounded-3xl border border-sandstone bg-alabaster p-6 shadow-2xl">
                <div class="flex items-start justify-between gap-4 border-b border-sandstone pb-4">
                    <div>
                        <span class="inline-flex items-center gap-2 rounded-full bg-emerald-deep/10 px-3 py-1 text-[10px] font-bold uppercase tracking-[0.2em] text-emerald-deep">
                            Locked Unit Allocation · {{ strtoupper($quickUnitType) }}
                        </span>
                        <h2 class="mt-2 font-serif text-2xl font-semibold text-obsidian">
                            Book {{ $quickUnitLabel }}
                        </h2>
                        <p class="mt-0.5 text-xs text-obsidian/65">
                            {{ $property?->name }} · {{ $quickUnitCategory }} · Check-in {{ \Carbon\Carbon::parse($quickCheckIn)->format('d M Y') }}
                        </p>
                    </div>
                    <div class="flex items-center gap-2">
                        <a
                            href="{{ route('admin.bookings', ['create' => 1, 'property_id' => $propertyId, 'room_type_id' => $quickRoomTypeId, 'unit_type' => $quickUnitType, 'unit_id' => $quickUnitId, 'unit_label' => $quickUnitLabel, 'check_in' => $quickCheckIn]) }}"
                            wire:navigate
                            class="rounded-xl border border-sandstone bg-linen px-3 py-1.5 text-[11px] font-semibold text-obsidian hover:border-obsidian"
                        >
                            Full Desk Form ↗
                        </a>
                        <button type="button" wire:click="closeQuickBook" class="rounded-xl border border-sandstone px-3 py-1.5 text-xs font-semibold text-obsidian/70 hover:bg-stone-warm">
                            ✕
                        </button>
                    </div>
                </div>

                @if($errorMessage)
                    <div class="mt-4 rounded-xl border border-amber-burnt/30 bg-amber-burnt/10 px-4 py-2.5 text-xs font-medium text-amber-burnt">
                        {{ $errorMessage }}
                    </div>
                @endif

                <form wire:submit="submitQuickBook" class="mt-5 space-y-4">
                    <div class="grid gap-4 sm:grid-cols-3">
                        <div>
                            <label class="mb-1 block text-xs font-semibold text-obsidian/75">Check-In Date *</label>
                            <input type="date" wire:model.live="quickCheckIn" class="w-full rounded-xl border border-sandstone bg-linen px-3 py-2 font-mono text-xs focus:border-brass focus:outline-none">
                            @error('quickCheckIn') <span class="text-[11px] text-amber-burnt">{{ $message }}</span> @enderror
                        </div>
                        <div>
                            <label class="mb-1 block text-xs font-semibold text-obsidian/75">Check-Out Date *</label>
                            <input type="date" wire:model.live="quickCheckOut" class="w-full rounded-xl border border-sandstone bg-linen px-3 py-2 font-mono text-xs focus:border-brass focus:outline-none">
                            @error('quickCheckOut') <span class="text-[11px] text-amber-burnt">{{ $message }}</span> @enderror
                        </div>
                        <div>
                            <label class="mb-1 block text-xs font-semibold text-obsidian/75">Guests (Adults)</label>
                            <input type="number" min="1" max="12" wire:model.live.debounce.400ms="quickAdults" class="w-full rounded-xl border border-sandstone bg-linen px-3 py-2 font-mono text-xs focus:border-brass focus:outline-none">
                        </div>
                    </div>

                    <div class="grid gap-4 sm:grid-cols-3">
                        <div>
                            <label class="mb-1 block text-xs font-semibold text-obsidian/75">Guest Full Name *</label>
                            <input type="text" wire:model="quickGuestName" placeholder="e.g. Anirban Sengupta" class="w-full rounded-xl border border-sandstone bg-linen px-3 py-2 text-xs focus:border-brass focus:outline-none">
                            @error('quickGuestName') <span class="text-[11px] text-amber-burnt">{{ $message }}</span> @enderror
                        </div>
                        <div>
                            <label class="mb-1 block text-xs font-semibold text-obsidian/75">Mobile / WhatsApp *</label>
                            <input type="text" wire:model="quickGuestPhone" placeholder="+91 98300 00000" class="w-full rounded-xl border border-sandstone bg-linen px-3 py-2 font-mono text-xs focus:border-brass focus:outline-none">
                            @error('quickGuestPhone') <span class="text-[11px] text-amber-burnt">{{ $message }}</span> @enderror
                        </div>
                        <div>
                            <label class="mb-1 block text-xs font-semibold text-obsidian/75">Email (Optional)</label>
                            <input type="email" wire:model="quickGuestEmail" placeholder="guest@example.com" class="w-full rounded-xl border border-sandstone bg-linen px-3 py-2 text-xs focus:border-brass focus:outline-none">
                        </div>
                    </div>

                    <div class="grid gap-4 sm:grid-cols-4">
                        <div>
                            <label class="mb-1 block text-xs font-semibold text-obsidian/75">Booking Status</label>
                            <select wire:model="quickStatus" class="w-full rounded-xl border border-sandstone bg-linen px-3 py-2 text-xs focus:border-brass focus:outline-none">
                                <option value="confirmed">Confirmed (Lock {{ $quickUnitLabel }})</option>
                                <option value="hold">Temporary Hold (30m)</option>
                                <option value="enquiry">Enquiry Only</option>
                            </select>
                        </div>
                        <div>
                            <label class="mb-1 block text-xs font-semibold text-obsidian/75">Supply State</label>
                            <input type="text" wire:model.live.debounce.400ms="quickGuestState" class="w-full rounded-xl border border-sandstone bg-linen px-3 py-2 text-xs focus:border-brass focus:outline-none">
                        </div>
                        <div>
                            <label class="mb-1 block text-xs font-semibold text-obsidian/75">Advance Paid (₹)</label>
                            <input type="number" step="0.01" min="0" wire:model="quickAdvanceAmount" class="w-full rounded-xl border border-sandstone bg-linen px-3 py-2 font-mono text-xs focus:border-brass focus:outline-none">
                        </div>
                        <div>
                            <label class="mb-1 block text-xs font-semibold text-obsidian/75">Payment Method</label>
                            <select wire:model="quickAdvanceMethod" class="w-full rounded-xl border border-sandstone bg-linen px-3 py-2 text-xs focus:border-brass focus:outline-none">
                                <option value="upi">UPI</option>
                                <option value="cash">Cash</option>
                                <option value="card_terminal">Card POS</option>
                                <option value="bank_transfer">Bank Transfer</option>
                            </select>
                        </div>
                    </div>

                    {{-- Staff Custom Tariff / Full Amount GST Extraction / Without GST --}}
                    <div class="rounded-2xl border border-brass/35 bg-linen/80 p-3.5">
                        <div class="grid gap-3 sm:grid-cols-3">
                            <div class="{{ $quickPricingMode === 'standard' ? 'sm:col-span-3' : 'sm:col-span-1' }}">
                                <label class="mb-1 block text-xs font-semibold text-obsidian/75">Staff Tariff &amp; GST Option</label>
                                <select wire:model.live="quickPricingMode" class="w-full rounded-xl border border-sandstone bg-alabaster px-3 py-2 text-xs font-semibold text-obsidian focus:border-brass focus:outline-none">
                                    <option value="standard">Standard Rate (+ Auto GST)</option>
                                    <option value="custom_tariff">Change Tariff Price (+ GST)</option>
                                    <option value="inclusive_gst">Full Amount with GST (Extract GST)</option>
                                    <option value="without_gst">Without GST (0% No GST)</option>
                                </select>
                            </div>

                            @if($quickPricingMode !== 'standard')
                                <div wire:key="quick-amount-basis-wrap">
                                    <label class="mb-1 block text-xs font-semibold text-obsidian/75">Amount Scope</label>
                                    <select wire:model.live="quickAmountBasis" class="w-full rounded-xl border border-sandstone bg-alabaster px-3 py-2 text-xs focus:border-brass focus:outline-none">
                                        <option value="full_stay">Full Booking Amount (₹)</option>
                                        <option value="per_night">Per Night Tariff (₹)</option>
                                    </select>
                                </div>

                                <div wire:key="quick-custom-amount-wrap">
                                    <label class="mb-1 block text-xs font-semibold text-obsidian/75">
                                        @if($quickPricingMode === 'inclusive_gst')
                                            Full Amount Incl. GST (₹) *
                                        @elseif($quickPricingMode === 'without_gst')
                                            Amount Without GST (₹)
                                        @else
                                            Custom Tariff (₹) *
                                        @endif
                                    </label>
                                    <input wire:key="quick-custom-amount-input" type="number" step="0.01" min="0" wire:model.live.debounce.400ms="quickCustomAmount" placeholder="{{ $quickPricingMode === 'without_gst' ? 'Blank = rack base' : 'e.g. 3500' }}" class="w-full rounded-xl border border-sandstone bg-alabaster px-3 py-2 font-mono text-xs font-bold focus:border-brass focus:outline-none">
                                    @error('quickCustomAmount') <span class="text-[11px] text-amber-burnt">{{ $message }}</span> @enderror
                                </div>
                            @endif
                        </div>

                        @if(in_array($quickPricingMode, ['custom_tariff', 'inclusive_gst'], true))
                            <div wire:key="quick-gst-slab-wrap" class="mt-2.5 grid gap-3 sm:grid-cols-2">
                                <div>
                                    <label class="mb-1 block text-[11px] font-semibold text-obsidian/75">GST Slab %</label>
                                    <select wire:model.live="quickGstRate" class="w-full rounded-xl border border-sandstone bg-alabaster px-3 py-1.5 font-mono text-xs focus:border-brass focus:outline-none">
                                        <option value="auto">Auto Property Slab (12% / 18%)</option>
                                        <option value="5">5% GST</option>
                                        <option value="12">12% GST</option>
                                        <option value="18">18% GST</option>
                                        <option value="28">28% GST</option>
                                    </select>
                                </div>
                                <div class="flex items-end text-[11px] text-obsidian/65">
                                    {{ $quickPricingMode === 'inclusive_gst' ? 'Extracts Base Tariff + GST from entered full amount.' : 'Applies GST on top of custom base tariff.' }}
                                </div>
                            </div>
                        @endif
                    </div>

                    <input type="text" wire:model="quickNotes" placeholder="Arrival time, medical wing / late check-in instructions..." class="w-full rounded-xl border border-sandstone bg-linen px-3 py-2 text-xs focus:border-brass focus:outline-none">

                    @if($quickQuote)
                        <div wire:key="quick-quote-summary-box" class="flex flex-wrap items-center justify-between gap-3 rounded-2xl bg-obsidian px-5 py-4 text-xs text-alabaster">
                            <div class="space-y-0.5 font-mono">
                                <p class="text-[10px] uppercase tracking-[0.2em] text-brass-light">
                                    Live Tariff Quote · {{ $quickQuote['nights'] }} Night(s)
                                    @if(($quickQuote['pricing_mode'] ?? 'standard') === 'inclusive_gst')
                                        · GST Extracted
                                    @elseif(($quickQuote['pricing_mode'] ?? 'standard') === 'without_gst')
                                        · Without GST (0%)
                                    @elseif(($quickQuote['pricing_mode'] ?? 'standard') === 'custom_tariff')
                                        · Custom Tariff
                                    @endif
                                </p>
                                <p>
                                    Base Tariff: ₹{{ number_format($quickQuote['subtotal'], 2) }}
                                    @if(($quickQuote['tax_amount'] ?? 0) > 0)
                                        + GST ({{ number_format($quickQuote['tax_rate_percent'] ?? 0, 1) }}%) ₹{{ number_format($quickQuote['tax_amount'], 2) }}
                                    @else
                                        · No GST (₹0.00)
                                    @endif
                                </p>
                            </div>
                            <div class="text-right font-mono">
                                <span class="block text-[10px] uppercase text-alabaster/65">Grand Total</span>
                                <span class="text-xl font-bold text-brass-light">₹{{ number_format($quickQuote['total'], 2) }}</span>
                            </div>
                        </div>
                    @endif

                    <div class="flex flex-wrap items-center justify-end gap-3 pt-2">
                        <button type="button" wire:click="closeQuickBook" class="rounded-xl border border-sandstone px-4 py-2.5 text-xs font-semibold text-obsidian hover:bg-stone-warm">
                            Cancel
                        </button>
                        <button type="submit" class="rounded-xl bg-emerald-deep px-5 py-2.5 text-xs font-bold uppercase tracking-wider text-alabaster shadow-md transition hover:bg-obsidian">
                            Confirm &amp; Lock {{ $quickUnitLabel }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    @endif
</div>
