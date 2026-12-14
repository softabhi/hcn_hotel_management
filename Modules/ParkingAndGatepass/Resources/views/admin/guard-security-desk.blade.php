<div class="space-y-6" wire:poll.20s>
    <div class="flex flex-col justify-between gap-4 border-b border-sandstone pb-5 sm:flex-row sm:items-end">
        <div>
            <p class="text-[11px] font-semibold uppercase tracking-[0.22em] text-emerald-deep">Main Gate Security &amp; Valet Control</p>
            <h1 class="mt-1 font-serif text-3xl font-semibold text-obsidian">Guard Security, Vehicle Log &amp; Gatepass Desk</h1>
            <p class="mt-1 text-sm text-obsidian/70">Dedicated gate console for logging vehicle entry/exit, verifying expected resident arrivals, and issuing printable visitor/luggage/material gatepasses.</p>
        </div>

        <select wire:model.live="propertyId" class="rounded-xl border border-sandstone bg-alabaster px-3.5 py-2 text-xs font-semibold text-obsidian focus:border-brass focus:outline-none">
            @foreach($properties as $prop)
                <option value="{{ $prop->id }}">{{ $prop->code }} — {{ $prop->name }}</option>
            @endforeach
        </select>
    </div>

    @if($flashMessage)
        <div class="flex flex-wrap items-center justify-between gap-3 rounded-2xl border border-emerald-deep/30 bg-emerald-deep/10 px-4 py-3 text-xs font-semibold text-emerald-deep">
            <span>{{ $flashMessage }}</span>
            @if($lastPrintedGatepassId)
                <a href="{{ route('admin.parking-gatepass.print', $lastPrintedGatepassId) }}" target="_blank" class="rounded-lg bg-obsidian px-3 py-1.5 font-mono text-[11px] text-alabaster hover:bg-brass hover:text-obsidian">
                    🖨 Print Gatepass Slip ↗
                </a>
            @endif
        </div>
    @endif

    @if($errorMessage)
        <div class="rounded-2xl border border-rose-500/35 bg-rose-500/10 px-4 py-3 text-xs font-semibold text-rose-700">
            {{ $errorMessage }}
        </div>
    @endif

    {{-- Security Gate KPI Strip --}}
    <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
        <div class="rounded-2xl border border-sandstone bg-alabaster p-4">
            <p class="text-[10px] font-bold uppercase tracking-widest text-emerald-deep">Vehicles Inside Compound</p>
            <p class="mt-1 font-serif text-3xl font-bold text-obsidian">{{ $parkedVehicles->count() }}</p>
            <p class="text-[11px] text-obsidian/60">Currently parked</p>
        </div>
        <div class="rounded-2xl border border-sandstone bg-alabaster p-4">
            <p class="text-[10px] font-bold uppercase tracking-widest text-aurora-indigo">Open Parking Bays</p>
            <p class="mt-1 font-serif text-3xl font-bold text-obsidian">{{ $availableSlots->count() }}</p>
            <p class="text-[11px] text-obsidian/60">Available for assignment</p>
        </div>
        <div class="rounded-2xl border border-sandstone bg-alabaster p-4">
            <p class="text-[10px] font-bold uppercase tracking-widest text-amber-burnt">Active Gatepasses</p>
            <p class="mt-1 font-serif text-3xl font-bold text-obsidian">{{ $activeGatepasses->count() }}</p>
            <p class="text-[11px] text-obsidian/60">Visitors / returnable items</p>
        </div>
        <div class="rounded-2xl border border-sandstone bg-alabaster p-4">
            <p class="text-[10px] font-bold uppercase tracking-widest text-obsidian/70">Today's Resident Arrivals</p>
            <p class="mt-1 font-serif text-3xl font-bold text-emerald-deep">{{ $expectedArrivals->count() }}</p>
            <p class="text-[11px] text-obsidian/60">Expected at gate today</p>
        </div>
    </div>

    <div class="grid gap-6 lg:grid-cols-12">
        {{-- Left: Quick Vehicle Entry + Quick Gatepass Forms --}}
        <div class="space-y-5 lg:col-span-5">
            <div class="rounded-3xl border border-sandstone bg-alabaster p-5 shadow-sm">
                <h2 class="font-serif text-xl font-semibold text-obsidian">1. Vehicle Gate Entry Check-In</h2>
                <form wire:submit="logVehicleEntry" class="mt-3 space-y-3 text-xs">
                    <div class="grid gap-2.5 sm:grid-cols-2">
                        <input type="text" wire:model="vehicleNumber" required placeholder="Vehicle Reg # (e.g. WB02AL8821) *" class="rounded-xl border border-sandstone bg-white px-3 py-2.5 font-mono uppercase text-obsidian">
                        <select wire:model="vehicleType" class="rounded-xl border border-sandstone bg-white px-3 py-2.5 text-obsidian">
                            @foreach($vehicleTypes as $vtKey => $vtLabel)
                                <option value="{{ $vtKey }}">{{ $vtLabel }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="grid gap-2.5 sm:grid-cols-2">
                        <select wire:model="parkingSlotId" class="rounded-xl border border-sandstone bg-white px-3 py-2.5 text-obsidian">
                            <option value="">Assign Open Bay (Optional)</option>
                            @foreach($availableSlots as $sl)
                                <option value="{{ $sl->id }}">{{ $sl->slot_code }} · {{ $sl->zone_name }}</option>
                            @endforeach
                        </select>
                        <select wire:model="stayBookingId" class="rounded-xl border border-sandstone bg-white px-3 py-2.5 text-obsidian">
                            <option value="">Link Resident Arrival (Optional)</option>
                            @foreach($expectedArrivals as $arr)
                                <option value="{{ $arr->id }}">{{ $arr->guest?->full_name }} (#{{ $arr->booking_number }})</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="grid gap-2.5 sm:grid-cols-2">
                        <input type="text" wire:model="driverName" placeholder="Driver / Guest Name" class="rounded-xl border border-sandstone bg-white px-3 py-2 text-obsidian">
                        <input type="text" wire:model="driverPhone" placeholder="Mobile Number" class="rounded-xl border border-sandstone bg-white px-3 py-2 font-mono text-obsidian">
                    </div>
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <label class="inline-flex items-center gap-2 text-xs font-medium text-obsidian">
                            <input type="checkbox" wire:model.live="isValet" class="rounded text-emerald-deep">
                            <span>Valet Key Handover</span>
                        </label>
                        @if($isValet)
                            <input type="text" wire:model="keyTagCode" placeholder="Valet Key Tag #" class="w-40 rounded-xl border border-sandstone bg-white px-3 py-1.5 font-mono text-xs">
                        @endif
                    </div>
                    <button type="submit" class="w-full rounded-xl bg-obsidian px-4 py-2.5 font-bold uppercase tracking-wider text-alabaster hover:bg-emerald-deep">
                        Log Vehicle Gate Entry →
                    </button>
                </form>
            </div>

            <div class="rounded-3xl border border-sandstone bg-alabaster p-5 shadow-sm">
                <h2 class="font-serif text-xl font-semibold text-obsidian">2. Issue Security / Visitor / Material Gatepass</h2>
                <form wire:submit="issueQuickGatepass" class="mt-3 space-y-3 text-xs">
                    <select wire:model="passType" class="w-full rounded-xl border border-sandstone bg-white px-3 py-2.5 font-semibold text-obsidian">
                        @foreach($gatepassTypes as $gpKey => $gpLabel)
                            <option value="{{ $gpKey }}">{{ $gpLabel }}</option>
                        @endforeach
                    </select>
                    <div class="grid gap-2.5 sm:grid-cols-2">
                        <input type="text" wire:model="personName" required placeholder="Person / Visitor Name *" class="rounded-xl border border-sandstone bg-white px-3 py-2 text-obsidian">
                        <input type="text" wire:model="personPhone" placeholder="Phone Number" class="rounded-xl border border-sandstone bg-white px-3 py-2 font-mono text-obsidian">
                    </div>
                    <div class="grid gap-2.5 sm:grid-cols-2">
                        <input type="text" wire:model="companyOrVendor" placeholder="Company / Purpose / Room #" class="rounded-xl border border-sandstone bg-white px-3 py-2 text-obsidian">
                        <input type="text" wire:model="gpVehicleNumber" placeholder="Vehicle # (if any)" class="rounded-xl border border-sandstone bg-white px-3 py-2 font-mono uppercase text-obsidian">
                    </div>
                    <div class="grid gap-2.5 sm:grid-cols-12">
                        <input type="text" wire:model="itemsSummary" required placeholder="Items / Luggage / Visitor Details *" class="rounded-xl border border-sandstone bg-white px-3 py-2 text-obsidian sm:col-span-9">
                        <input type="number" min="1" wire:model="quantityCount" placeholder="Qty" class="rounded-xl border border-sandstone bg-white px-3 py-2 font-mono text-obsidian sm:col-span-3">
                    </div>
                    <label class="inline-flex items-center gap-2 text-xs font-medium text-obsidian">
                        <input type="checkbox" wire:model="isReturnable" class="rounded text-emerald-deep">
                        <span>Returnable Material (Track Return at Gate)</span>
                    </label>
                    <button type="submit" class="btn-aurora w-full rounded-xl px-4 py-2.5 font-bold uppercase tracking-wider text-white">
                        Issue &amp; Print Gatepass →
                    </button>
                </form>
            </div>
        </div>

        {{-- Right: Live Parked Vehicles + Active Gatepasses + Today's Expected Guest List --}}
        <div class="space-y-5 lg:col-span-7">
            <div class="rounded-3xl border border-sandstone bg-alabaster p-5 shadow-sm">
                <h2 class="font-serif text-xl font-semibold text-obsidian">Parked Vehicles Inside ({{ $parkedVehicles->count() }})</h2>
                <div class="mt-3 space-y-2.5 text-xs">
                    @forelse($parkedVehicles as $pv)
                        <div class="flex flex-wrap items-center justify-between gap-3 rounded-2xl border border-sandstone/80 bg-white px-4 py-3">
                            <div>
                                <div class="flex items-center gap-2">
                                    <span class="rounded bg-obsidian px-2 py-0.5 font-mono font-bold text-white">{{ $pv->vehicle_number }}</span>
                                    <span class="font-mono text-[11px] text-obsidian/65">{{ $pv->token_number }}</span>
                                    @if($pv->slot)
                                        <span class="rounded bg-emerald-500/15 px-2 py-0.5 font-mono text-[10px] font-bold text-emerald-800">Bay {{ $pv->slot->slot_code }}</span>
                                    @endif
                                    @if($pv->is_valet)
                                        <span class="rounded bg-brass/25 px-2 py-0.5 text-[10px] font-bold text-obsidian">Valet {{ $pv->key_tag_code }}</span>
                                    @endif
                                </div>
                                <p class="mt-1 text-obsidian/75">{{ $pv->owner_or_driver_name }} · In {{ $pv->checked_in_at?->format('H:i') }}</p>
                            </div>
                            <button type="button" wire:click="checkoutVehicle({{ $pv->id }})" class="rounded-xl bg-emerald-deep px-3.5 py-2 font-bold text-white hover:bg-obsidian">
                                Mark Gate Exit ✓
                            </button>
                        </div>
                    @empty
                        <p class="text-obsidian/55">No vehicles currently inside compound.</p>
                    @endforelse
                </div>
            </div>

            <div class="rounded-3xl border border-sandstone bg-alabaster p-5 shadow-sm">
                <h2 class="font-serif text-xl font-semibold text-obsidian">Active Gatepasses ({{ $activeGatepasses->count() }})</h2>
                <div class="mt-3 space-y-2.5 text-xs">
                    @forelse($activeGatepasses as $gp)
                        <div class="flex flex-wrap items-center justify-between gap-3 rounded-2xl border border-sandstone/80 bg-white px-4 py-3">
                            <div>
                                <div class="flex flex-wrap items-center gap-2">
                                    <span class="font-mono font-bold text-obsidian">{{ $gp->gatepass_number }}</span>
                                    <span class="rounded-full bg-indigo-500/10 px-2 py-0.5 text-[10px] font-bold uppercase text-indigo-800">{{ str_replace('_', ' ', $gp->pass_type) }}</span>
                                    @if($gp->is_returnable)
                                        <span class="rounded-full bg-amber-500/20 px-2 py-0.5 text-[10px] font-bold text-amber-900">Returnable</span>
                                    @endif
                                </div>
                                <p class="mt-1 font-semibold text-obsidian">{{ $gp->person_name }} — {{ $gp->items_summary }} (Qty {{ $gp->quantity_count }})</p>
                            </div>
                            <div class="flex flex-wrap items-center gap-1.5">
                                <a href="{{ route('admin.parking-gatepass.print', $gp->id) }}" target="_blank" class="rounded-lg border border-sandstone bg-linen px-2.5 py-1.5 font-mono text-[11px] font-semibold text-obsidian">
                                    🖨 Slip
                                </a>
                                @if($gp->status === 'active')
                                    <button type="button" wire:click="updateGatepassStatus({{ $gp->id }}, 'cleared_exit')" class="rounded-lg bg-obsidian px-2.5 py-1.5 font-semibold text-alabaster">
                                        Clear Gate
                                    </button>
                                @endif
                                @if($gp->is_returnable)
                                    <button type="button" wire:click="updateGatepassStatus({{ $gp->id }}, 'returned')" class="rounded-lg bg-emerald-deep px-2.5 py-1.5 font-semibold text-white">
                                        Returned ✓
                                    </button>
                                @else
                                    <button type="button" wire:click="updateGatepassStatus({{ $gp->id }}, 'closed')" class="rounded-lg border border-sandstone px-2.5 py-1.5 font-semibold text-obsidian">
                                        Close
                                    </button>
                                @endif
                            </div>
                        </div>
                    @empty
                        <p class="text-obsidian/55">No open gatepasses waiting clearance.</p>
                    @endforelse
                </div>
            </div>

            <div class="rounded-3xl border border-sandstone bg-alabaster p-5 shadow-sm">
                <h2 class="font-serif text-xl font-semibold text-obsidian">Today's Expected Guest Arrivals (Security Protocol List)</h2>
                <div class="mt-3 divide-y divide-sandstone/60 text-xs">
                    @forelse($expectedArrivals as $arr)
                        <div class="flex items-center justify-between py-2.5">
                            <div>
                                <p class="font-bold text-obsidian">{{ $arr->guest?->full_name }}</p>
                                <p class="font-mono text-[11px] text-obsidian/60">Booking #{{ $arr->booking_number }} · {{ $arr->adults }} Adult(s)</p>
                            </div>
                            <span class="rounded-full bg-emerald-500/15 px-2.5 py-1 text-[10px] font-bold uppercase text-emerald-800">{{ $arr->status->value }}</span>
                        </div>
                    @empty
                        <p class="py-2 text-obsidian/55">No scheduled arrivals remaining today.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>
