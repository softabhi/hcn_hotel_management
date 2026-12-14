<div class="space-y-6">
    <div class="flex flex-col justify-between gap-4 border-b border-sandstone pb-5 lg:flex-row lg:items-end">
        <div>
            <p class="text-[11px] font-semibold uppercase tracking-[0.22em] text-brass">Modular Security, Valet &amp; Porch Desk</p>
            <h1 class="mt-1 font-serif text-3xl font-semibold text-obsidian">Smart Parking, Valet &amp; Gatepass Register</h1>
            <p class="mt-1 text-sm text-obsidian/70">Manage covered parking bays, EV chargers, valet key tags, Room Folio parking charges, and printable security gatepasses.</p>
        </div>
        <div class="flex flex-wrap items-center gap-3">
            <select wire:model.live="propertyId" class="rounded-xl border border-sandstone bg-alabaster px-3.5 py-2 text-xs font-semibold text-obsidian">
                <option value="0">All Authorized Sanctuaries</option>
                @foreach($properties as $prop)
                    <option value="{{ $prop->id }}">{{ $prop->code }} — {{ $prop->name }}</option>
                @endforeach
            </select>
        </div>
    </div>

    {{-- KPI Strip --}}
    <div class="grid grid-cols-2 gap-4 lg:grid-cols-4">
        <div class="rounded-2xl border border-sandstone bg-alabaster p-4 shadow-sm">
            <p class="text-[10px] font-bold uppercase tracking-widest text-obsidian/60">Available Parking Bays</p>
            <p class="mt-1 font-mono text-2xl font-bold text-emerald-deep">{{ $parkingSlots->where('status', 'available')->count() }} / {{ $parkingSlots->count() }}</p>
        </div>
        <div class="rounded-2xl border border-sandstone bg-alabaster p-4 shadow-sm">
            <p class="text-[10px] font-bold uppercase tracking-widest text-obsidian/60">Vehicles Currently Parked</p>
            <p class="mt-1 font-mono text-2xl font-bold text-obsidian">{{ $entries->where('status', 'parked')->count() }}</p>
        </div>
        <div class="rounded-2xl border border-sandstone bg-alabaster p-4 shadow-sm">
            <p class="text-[10px] font-bold uppercase tracking-widest text-obsidian/60">EV Charging Bays</p>
            <p class="mt-1 font-mono text-2xl font-bold text-indigo-700">{{ $parkingSlots->where('is_ev_charger', true)->count() }}</p>
        </div>
        <div class="rounded-2xl border border-sandstone bg-alabaster p-4 shadow-sm">
            <p class="text-[10px] font-bold uppercase tracking-widest text-obsidian/60">Active Gatepasses</p>
            <p class="mt-1 font-mono text-2xl font-bold text-brass">{{ $gatepasses->where('status', 'active')->count() }}</p>
        </div>
    </div>

    {{-- Tabs --}}
    <div class="flex flex-wrap gap-2 rounded-2xl border border-sandstone bg-alabaster p-2">
        @foreach([
            'parking' => 'Vehicle Check-In / Out & Valet Log',
            'gatepasses' => 'Security Gatepass Register & Printable Slips',
            'slots' => 'Parking Bays & EV Chargers Master',
        ] as $tKey => $tLabel)
            <button type="button" wire:click="$set('activeTab', '{{ $tKey }}')" class="rounded-xl px-4 py-2 text-xs font-bold transition {{ $activeTab === $tKey ? 'bg-obsidian text-alabaster shadow-sm' : 'text-obsidian/70 hover:bg-linen' }}">
                {{ $tLabel }}
            </button>
        @endforeach
    </div>

    @if($flashMessage)
        <div class="rounded-2xl border border-emerald-deep/25 bg-emerald-deep/10 px-4 py-3 text-sm font-medium text-emerald-deep">{{ $flashMessage }}</div>
    @endif
    @if($errorMessage)
        <div class="rounded-2xl border border-amber-burnt/30 bg-amber-burnt/10 px-4 py-3 text-sm font-medium text-amber-burnt">{{ $errorMessage }}</div>
    @endif

    @if($activeTab === 'parking')
        <div class="grid gap-6 lg:grid-cols-12">
            <div class="lg:col-span-8">
                <div class="overflow-hidden rounded-3xl border border-sandstone bg-alabaster shadow-sm">
                    <div class="border-b border-sandstone px-5 py-4">
                        <h2 class="font-serif text-lg font-semibold text-obsidian">Vehicle Parking &amp; Valet Register</h2>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full text-left text-xs">
                            <thead class="border-b border-sandstone bg-linen/80 text-[10px] font-bold uppercase tracking-wider text-obsidian/65">
                                <tr>
                                    <th class="px-4 py-3">S.No.</th>
                                    <th class="px-4 py-3">Token &amp; Vehicle</th>
                                    <th class="px-4 py-3">Slot / Valet</th>
                                    <th class="px-4 py-3">Guest / Driver</th>
                                    <th class="px-4 py-3">Fee / Folio</th>
                                    <th class="px-4 py-3">Status</th>
                                    <th class="px-4 py-3 text-right">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-sandstone/60">
                                @forelse($entries as $idx => $e)
                                    <tr class="hover:bg-linen/40">
                                        <td class="px-4 py-3 font-mono font-bold text-obsidian/65">{{ $idx + 1 }}</td>
                                        <td class="px-4 py-3">
                                            <div class="font-mono font-bold text-obsidian">{{ $e->vehicle_number }}</div>
                                            <div class="font-mono text-[10px] text-obsidian/60">{{ $e->token_number }} · {{ $e->vehicle_make_model ?: str_replace('_', ' ', $e->vehicle_type) }}</div>
                                        </td>
                                        <td class="px-4 py-3">
                                            <span class="rounded bg-linen px-2 py-0.5 font-mono text-[11px] font-semibold">{{ $e->slot?->slot_code ?? 'Porch' }}</span>
                                            @if($e->is_valet)
                                                <span class="ml-1 rounded bg-brass/20 px-1.5 py-0.5 text-[10px] font-bold text-obsidian">VALET {{ $e->key_tag_code }}</span>
                                            @endif
                                        </td>
                                        <td class="px-4 py-3">
                                            <div class="font-semibold text-obsidian">{{ $e->owner_or_driver_name }}</div>
                                            <div class="font-mono text-[10px] text-obsidian/60">{{ $e->driver_phone }} {{ $e->stayBooking ? '· '.$e->stayBooking->booking_number : '' }}</div>
                                        </td>
                                        <td class="px-4 py-3 font-mono">
                                            <div>₹{{ number_format((float) $e->fee_amount, 0) }}</div>
                                            <div class="text-[10px] text-obsidian/55">{{ str_replace('_', ' ', $e->payment_mode) }}</div>
                                        </td>
                                        <td class="px-4 py-3">
                                            <span class="rounded-full px-2.5 py-0.5 text-[10px] font-bold uppercase {{ $e->status === 'parked' ? 'bg-emerald-deep/15 text-emerald-deep' : 'bg-stone-warm text-obsidian/70' }}">
                                                {{ $e->status }}
                                            </span>
                                        </td>
                                        <td class="px-4 py-3 text-right">
                                            <div class="inline-flex flex-wrap justify-end gap-1.5">
                                                @if($e->status === 'parked')
                                                    <button type="button" wire:click="checkOutVehicle({{ $e->id }})" class="rounded-lg bg-emerald-deep px-2.5 py-1 text-[10px] font-bold text-alabaster hover:bg-obsidian">Exit Vehicle</button>
                                                @endif
                                                @if($isAdminOnly)
                                                    <button type="button" wire:click="openRecordModal('parking', {{ $e->id }}, 'view')" class="rounded-lg border border-sandstone bg-white px-2 py-1 text-[10px] font-semibold">View</button>
                                                    <button type="button" wire:click="openRecordModal('parking', {{ $e->id }}, 'edit')" class="rounded-lg border border-indigo-300 bg-indigo-50 px-2 py-1 text-[10px] font-semibold text-indigo-800">Edit</button>
                                                    <button type="button" wire:click="deleteRecord('parking', {{ $e->id }})" wire:confirm="Delete this parking entry?" class="rounded-lg border border-rose-300 bg-rose-50 px-2 py-1 text-[10px] font-semibold text-rose-700">Delete</button>
                                                @endif
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr><td colspan="7" class="p-6 text-center text-obsidian/60">No vehicles logged yet.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <div class="lg:col-span-4">
                <form wire:submit="submitVehicleCheckIn" class="space-y-3 rounded-3xl border border-sandstone bg-alabaster p-5 text-xs shadow-sm">
                    <p class="text-[10px] font-bold uppercase tracking-[0.2em] text-brass">Issue Parking Token</p>
                    <h3 class="font-serif text-xl font-semibold text-obsidian">Check-In Guest / Visitor Vehicle</h3>

                    <div class="grid grid-cols-2 gap-2.5">
                        <div>
                            <label class="mb-1 block font-semibold">Vehicle Number *</label>
                            <input type="text" wire:model="vehicleNumber" placeholder="WB-02-AL-4589" class="w-full rounded-xl border border-sandstone bg-linen px-3 py-2 font-mono uppercase">
                        </div>
                        <div>
                            <label class="mb-1 block font-semibold">Vehicle Type</label>
                            <select wire:model="vehicleType" class="w-full rounded-xl border border-sandstone bg-linen px-3 py-2">
                                @foreach($vehicleTypes as $vk => $vl)
                                    <option value="{{ $vk }}">{{ $vl }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-2.5">
                        <div>
                            <label class="mb-1 block font-semibold">Assign Slot</label>
                            <select wire:model="parkingSlotId" class="w-full rounded-xl border border-sandstone bg-linen px-3 py-2 font-mono">
                                <option value="">Open Porch / Unassigned</option>
                                @foreach($availableSlots as $sl)
                                    <option value="{{ $sl->id }}">{{ $sl->slot_code }} ({{ $sl->zone_name }})</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="mb-1 block font-semibold">Make / Model</label>
                            <input type="text" wire:model="vehicleMakeModel" placeholder="e.g. Innova / Nexon EV" class="w-full rounded-xl border border-sandstone bg-linen px-3 py-2">
                        </div>
                    </div>

                    <div>
                        <label class="mb-1 block font-semibold">Link Checked-In / Confirmed Stay (Optional)</label>
                        <select wire:model="stayBookingId" class="w-full rounded-xl border border-sandstone bg-linen px-3 py-2 font-mono">
                            <option value="">Walk-In / Dining / Visitor Vehicle</option>
                            @foreach($activeStays as $st)
                                <option value="{{ $st->id }}">{{ $st->booking_number }} — {{ $st->guest?->full_name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="grid grid-cols-2 gap-2.5">
                        <input type="text" wire:model="driverName" placeholder="Owner / Driver Name *" class="rounded-xl border border-sandstone bg-linen px-3 py-2">
                        <input type="text" wire:model="driverPhone" placeholder="Driver Mobile" class="rounded-xl border border-sandstone bg-linen px-3 py-2 font-mono">
                    </div>

                    <div class="grid grid-cols-2 gap-2.5">
                        <div>
                            <label class="mb-1 block font-semibold">Parking Charge (₹)</label>
                            <input type="number" step="0.01" wire:model="feeAmount" class="w-full rounded-xl border border-sandstone bg-linen px-3 py-2 font-mono">
                        </div>
                        <div>
                            <label class="mb-1 block font-semibold">Billing Mode</label>
                            <select wire:model="paymentMode" class="w-full rounded-xl border border-sandstone bg-linen px-3 py-2">
                                <option value="complimentary_guest">Complimentary Guest</option>
                                <option value="post_to_folio">Post to Room Folio</option>
                                <option value="upi">UPI Collected</option>
                                <option value="cash">Cash Collected</option>
                            </select>
                        </div>
                    </div>

                    <div class="flex items-center justify-between gap-2 rounded-xl bg-linen p-2.5">
                        <label class="flex items-center gap-2 font-semibold">
                            <input type="checkbox" wire:model.live="isValet" class="rounded border-sandstone text-emerald-deep">
                            <span>Valet Key Handover</span>
                        </label>
                        @if($isValet)
                            <input type="text" wire:model="keyTagCode" placeholder="Key Tag # (VAL-04)" class="w-36 rounded-lg border border-sandstone bg-white px-2.5 py-1 font-mono text-[11px]">
                        @endif
                    </div>

                    <input type="text" wire:model="parkingRemarks" placeholder="Scratch note / EV charging request..." class="w-full rounded-xl border border-sandstone bg-linen px-3 py-2">

                    <button type="submit" class="w-full rounded-xl bg-obsidian py-2.5 font-bold uppercase tracking-wider text-alabaster hover:bg-emerald-deep">
                        Issue Parking Token →
                    </button>
                </form>
            </div>
        </div>
    @elseif($activeTab === 'gatepasses')
        <div class="grid gap-6 lg:grid-cols-12">
            <div class="lg:col-span-8">
                <div class="overflow-hidden rounded-3xl border border-sandstone bg-alabaster shadow-sm">
                    <div class="border-b border-sandstone px-5 py-4">
                        <h2 class="font-serif text-lg font-semibold text-obsidian">Security Gatepass &amp; Material Outward/Inward Log</h2>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full text-left text-xs">
                            <thead class="border-b border-sandstone bg-linen/80 text-[10px] font-bold uppercase tracking-wider text-obsidian/65">
                                <tr>
                                    <th class="px-4 py-3">S.No.</th>
                                    <th class="px-4 py-3">Gatepass # &amp; Type</th>
                                    <th class="px-4 py-3">Bearer / Company</th>
                                    <th class="px-4 py-3">Items / Luggage</th>
                                    <th class="px-4 py-3">Status</th>
                                    <th class="px-4 py-3 text-right">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-sandstone/60">
                                @forelse($gatepasses as $idx => $gp)
                                    <tr class="hover:bg-linen/40">
                                        <td class="px-4 py-3 font-mono font-bold text-obsidian/65">{{ $idx + 1 }}</td>
                                        <td class="px-4 py-3">
                                            <div class="font-mono font-bold text-obsidian">{{ $gp->gatepass_number }}</div>
                                            <div class="text-[10px] uppercase text-brass">{{ str_replace('_', ' ', $gp->pass_type) }}</div>
                                        </td>
                                        <td class="px-4 py-3">
                                            <div class="font-semibold text-obsidian">{{ $gp->person_name }}</div>
                                            <div class="text-[10px] text-obsidian/60">{{ $gp->company_or_vendor ?: $gp->person_phone }} {{ $gp->vehicle_number ? '· '.$gp->vehicle_number : '' }}</div>
                                        </td>
                                        <td class="px-4 py-3">
                                            <div class="max-w-xs truncate font-medium text-obsidian">{{ $gp->items_summary }}</div>
                                            <div class="text-[10px] text-obsidian/60">Qty: {{ $gp->quantity_count }} {{ $gp->is_returnable ? '· RETURNABLE' : '' }}</div>
                                        </td>
                                        <td class="px-4 py-3">
                                            <span class="rounded-full px-2.5 py-0.5 text-[10px] font-bold uppercase {{ $gp->status === 'active' ? 'bg-amber-500/15 text-amber-800' : 'bg-emerald-deep/15 text-emerald-deep' }}">
                                                {{ str_replace('_', ' ', $gp->status) }}
                                            </span>
                                        </td>
                                        <td class="px-4 py-3 text-right">
                                            <div class="inline-flex flex-wrap justify-end gap-1.5">
                                                <a href="{{ route('admin.parking-gatepass.print', $gp->id) }}" target="_blank" class="rounded-lg bg-obsidian px-2.5 py-1 text-[10px] font-bold text-alabaster hover:bg-brass hover:text-obsidian">Print Slip ↗</a>
                                                @if($gp->status === 'active')
                                                    <button type="button" wire:click="updateGatepassStatus({{ $gp->id }}, 'cleared_exit')" class="rounded-lg bg-emerald-deep px-2 py-1 text-[10px] font-bold text-alabaster">Gate Exit ✓</button>
                                                @endif
                                                @if($gp->is_returnable && $gp->status !== 'returned')
                                                    <button type="button" wire:click="updateGatepassStatus({{ $gp->id }}, 'returned')" class="rounded-lg border border-emerald-deep px-2 py-1 text-[10px] font-semibold text-emerald-deep">Mark Returned</button>
                                                @endif
                                                @if($isAdminOnly)
                                                    <button type="button" wire:click="openRecordModal('gatepass', {{ $gp->id }}, 'view')" class="rounded-lg border border-sandstone bg-white px-2 py-1 text-[10px] font-semibold">View</button>
                                                    <button type="button" wire:click="openRecordModal('gatepass', {{ $gp->id }}, 'edit')" class="rounded-lg border border-indigo-300 bg-indigo-50 px-2 py-1 text-[10px] font-semibold text-indigo-800">Edit</button>
                                                    <button type="button" wire:click="deleteRecord('gatepass', {{ $gp->id }})" wire:confirm="Delete this gatepass?" class="rounded-lg border border-rose-300 bg-rose-50 px-2 py-1 text-[10px] font-semibold text-rose-700">Delete</button>
                                                @endif
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr><td colspan="6" class="p-6 text-center text-obsidian/60">No gatepasses issued yet.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <div class="lg:col-span-4">
                <form wire:submit="submitGatepass" class="space-y-3 rounded-3xl border border-sandstone bg-alabaster p-5 text-xs shadow-sm">
                    <p class="text-[10px] font-bold uppercase tracking-[0.2em] text-brass">Security Authorization</p>
                    <h3 class="font-serif text-xl font-semibold text-obsidian">Issue Printable Gatepass</h3>

                    <select wire:model.live="passType" class="w-full rounded-xl border border-sandstone bg-linen px-3 py-2 font-semibold">
                        @foreach($gatepassTypes as $gk => $gl)
                            <option value="{{ $gk }}">{{ $gl }}</option>
                        @endforeach
                    </select>

                    <select wire:model="gpStayBookingId" class="w-full rounded-xl border border-sandstone bg-linen px-3 py-2 font-mono">
                        <option value="">Non-Stay / Vendor / Visitor Pass</option>
                        @foreach($activeStays as $st)
                            <option value="{{ $st->id }}">{{ $st->booking_number }} — {{ $st->guest?->full_name }}</option>
                        @endforeach
                    </select>

                    <div class="grid grid-cols-2 gap-2.5">
                        <input type="text" wire:model="personName" placeholder="Bearer / Guest Name *" class="rounded-xl border border-sandstone bg-linen px-3 py-2">
                        <input type="text" wire:model="personPhone" placeholder="Mobile Number" class="rounded-xl border border-sandstone bg-linen px-3 py-2 font-mono">
                    </div>

                    <div class="grid grid-cols-2 gap-2.5">
                        <input type="text" wire:model="companyOrVendor" placeholder="Vendor / Dept (Optional)" class="rounded-xl border border-sandstone bg-linen px-3 py-2">
                        <input type="text" wire:model="gpVehicleNumber" placeholder="Vehicle # (Optional)" class="rounded-xl border border-sandstone bg-linen px-3 py-2 font-mono uppercase">
                    </div>

                    <textarea rows="2" wire:model="itemsSummary" placeholder="Luggage / Material items description *" class="w-full rounded-xl border border-sandstone bg-linen px-3 py-2"></textarea>

                    <div class="grid grid-cols-2 gap-2.5">
                        <div>
                            <label class="mb-1 block font-semibold">Item Count</label>
                            <input type="number" min="1" wire:model="quantityCount" class="w-full rounded-xl border border-sandstone bg-linen px-3 py-2 font-mono">
                        </div>
                        <div>
                            <label class="mb-1 block font-semibold">Purpose</label>
                            <input type="text" wire:model="gpPurpose" placeholder="Checkout / Servicing..." class="w-full rounded-xl border border-sandstone bg-linen px-3 py-2">
                        </div>
                    </div>

                    <label class="flex items-center gap-2 font-semibold">
                        <input type="checkbox" wire:model.live="isReturnable" class="rounded border-sandstone text-emerald-deep">
                        <span>Returnable Material (Track Return)</span>
                    </label>
                    @if($isReturnable || $passType === 'returnable_material')
                        <input type="datetime-local" wire:model="expectedReturnAt" class="w-full rounded-xl border border-sandstone bg-linen px-3 py-2 font-mono">
                    @endif

                    <button type="submit" class="w-full rounded-xl bg-emerald-deep py-2.5 font-bold uppercase tracking-wider text-alabaster hover:bg-obsidian">
                        Generate Security Gatepass →
                    </button>
                </form>
            </div>
        </div>
    @elseif($activeTab === 'slots')
        <div class="grid gap-6 lg:grid-cols-12">
            <div class="lg:col-span-8">
                <div class="overflow-hidden rounded-3xl border border-sandstone bg-alabaster shadow-sm">
                    <div class="overflow-x-auto">
                        <table class="w-full text-left text-xs">
                            <thead class="border-b border-sandstone bg-linen/80 text-[10px] font-bold uppercase tracking-wider text-obsidian/65">
                                <tr>
                                    <th class="px-4 py-3">S.No.</th>
                                    <th class="px-4 py-3">Slot Code</th>
                                    <th class="px-4 py-3">Zone &amp; Property</th>
                                    <th class="px-4 py-3">Tariff</th>
                                    <th class="px-4 py-3">Status</th>
                                    <th class="px-4 py-3 text-right">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-sandstone/60">
                                @foreach($parkingSlots as $idx => $s)
                                    <tr class="hover:bg-linen/40">
                                        <td class="px-4 py-3 font-mono font-bold text-obsidian/65">{{ $idx + 1 }}</td>
                                        <td class="px-4 py-3 font-mono font-bold text-obsidian">
                                            {{ $s->slot_code }}
                                            @if($s->is_ev_charger)
                                                <span class="ml-1 rounded bg-emerald-deep/15 px-1.5 py-0.5 text-[9px] font-bold text-emerald-deep">⚡ EV</span>
                                            @endif
                                        </td>
                                        <td class="px-4 py-3">{{ $s->zone_name }} <span class="text-obsidian/55">({{ $s->property?->code }})</span></td>
                                        <td class="px-4 py-3 font-mono">₹{{ number_format((float) $s->hourly_rate, 0) }}/hr · ₹{{ number_format((float) $s->daily_rate, 0) }}/day</td>
                                        <td class="px-4 py-3">
                                            <span class="rounded-full px-2.5 py-0.5 text-[10px] font-bold uppercase {{ $s->status === 'available' ? 'bg-emerald-deep/15 text-emerald-deep' : 'bg-amber-500/15 text-amber-800' }}">
                                                {{ $s->status }}
                                            </span>
                                        </td>
                                        <td class="px-4 py-3 text-right">
                                            @if($isAdminOnly)
                                                <div class="inline-flex gap-1.5">
                                                    <button type="button" wire:click="openRecordModal('slot', {{ $s->id }}, 'view')" class="rounded-lg border border-sandstone bg-white px-2 py-1 text-[10px] font-semibold">View</button>
                                                    <button type="button" wire:click="openRecordModal('slot', {{ $s->id }}, 'edit')" class="rounded-lg border border-indigo-300 bg-indigo-50 px-2 py-1 text-[10px] font-semibold text-indigo-800">Edit</button>
                                                    <button type="button" wire:click="deleteRecord('slot', {{ $s->id }})" wire:confirm="Delete parking slot?" class="rounded-lg border border-rose-300 bg-rose-50 px-2 py-1 text-[10px] font-semibold text-rose-700">Delete</button>
                                                </div>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <div class="lg:col-span-4">
                <form wire:submit="submitSlot" class="space-y-3 rounded-3xl border border-sandstone bg-alabaster p-5 text-xs shadow-sm">
                    <h3 class="font-serif text-xl font-semibold text-obsidian">Add Parking Bay / EV Slot</h3>
                    <input type="text" wire:model="slotCode" placeholder="Slot Code (e.g. MUK-P05) *" class="w-full rounded-xl border border-sandstone bg-linen px-3 py-2 font-mono uppercase">
                    <input type="text" wire:model="zoneName" placeholder="Zone Name (e.g. Basement North) *" class="w-full rounded-xl border border-sandstone bg-linen px-3 py-2">
                    <select wire:model="slotVehicleType" class="w-full rounded-xl border border-sandstone bg-linen px-3 py-2">
                        @foreach($vehicleTypes as $vk => $vl)
                            <option value="{{ $vk }}">{{ $vl }}</option>
                        @endforeach
                    </select>
                    <div class="grid grid-cols-2 gap-2.5">
                        <input type="number" step="0.01" wire:model="hourlyRate" placeholder="Hourly ₹" class="rounded-xl border border-sandstone bg-linen px-3 py-2 font-mono">
                        <input type="number" step="0.01" wire:model="dailyRate" placeholder="Daily ₹" class="rounded-xl border border-sandstone bg-linen px-3 py-2 font-mono">
                    </div>
                    <div class="flex gap-4">
                        <label class="flex items-center gap-2"><input type="checkbox" wire:model="isEvCharger"> <span>EV Charger</span></label>
                        <label class="flex items-center gap-2"><input type="checkbox" wire:model="isCovered"> <span>Covered Bay</span></label>
                    </div>
                    <button type="submit" class="w-full rounded-xl bg-obsidian py-2.5 font-bold uppercase tracking-wider text-alabaster">+ Save Parking Slot</button>
                </form>
            </div>
        </div>
    @endif

    {{-- Admin View / Edit Modal --}}
    @if($modalEntity && $isAdminOnly)
        <div wire:key="parking-record-modal" data-modal-root="true" class="fixed inset-0 z-50 flex items-center justify-center bg-black/60 p-4 backdrop-blur-sm">
            <div wire:key="parking-record-modal-card" class="w-full max-w-lg rounded-3xl border border-sandstone bg-alabaster p-6 shadow-2xl">
                <div class="flex items-center justify-between border-b border-sandstone pb-3">
                    <h3 class="font-serif text-xl font-semibold text-obsidian">{{ ucfirst((string) $modalMode) }} {{ ucfirst((string) $modalEntity) }} Record</h3>
                    <button type="button" wire:click="closeRecordModal" class="rounded-lg px-2 py-1 text-sm hover:bg-linen">✕</button>
                </div>

                @if($modalMode === 'view')
                    <dl class="mt-4 space-y-2 text-xs">
                        @foreach($editForm as $k => $v)
                            <div class="flex justify-between border-b border-sandstone/40 py-1.5">
                                <dt class="font-semibold uppercase text-obsidian/60">{{ str_replace('_', ' ', $k) }}</dt>
                                <dd class="font-mono font-semibold text-obsidian">{{ is_bool($v) ? ($v ? 'Yes' : 'No') : $v }}</dd>
                            </div>
                        @endforeach
                    </dl>
                @else
                    <form wire:submit="saveRecordModal" class="mt-4 space-y-3 text-xs">
                        @foreach($editForm as $k => $v)
                            @if(!in_array($k, ['token_number', 'gatepass_number'], true))
                                <div>
                                    <label class="mb-1 block font-semibold uppercase text-obsidian/70">{{ str_replace('_', ' ', $k) }}</label>
                                    @if(is_bool($v))
                                        <input type="checkbox" wire:model="editForm.{{ $k }}">
                                    @else
                                        <input type="text" wire:model="editForm.{{ $k }}" class="w-full rounded-xl border border-sandstone bg-white px-3 py-2">
                                    @endif
                                </div>
                            @endif
                        @endforeach
                        <div class="flex justify-end gap-2 pt-2">
                            <button type="button" wire:click="closeRecordModal" class="rounded-xl border border-sandstone px-4 py-2 font-semibold">Cancel</button>
                            <button type="submit" class="rounded-xl bg-emerald-deep px-4 py-2 font-bold text-alabaster">Save Changes</button>
                        </div>
                    </form>
                @endif
            </div>
        </div>
    @endif
</div>
