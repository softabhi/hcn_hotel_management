<div class="min-h-screen pt-28 pb-24">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        {{-- Luxury Aurora Hero Header --}}
        <div class="aurora-hero-mesh relative overflow-hidden rounded-3xl border border-white/15 p-8 text-alabaster shadow-2xl sm:p-11">
            <div class="aurora-orb absolute -right-14 -top-14 h-56 w-56 rounded-full bg-aurora-emerald/30"></div>
            <div class="relative z-10 flex flex-col justify-between gap-6 lg:flex-row lg:items-end">
                <div class="max-w-2xl">
                    <span class="rounded-full border border-white/20 bg-white/10 px-3.5 py-1 text-[10px] font-bold uppercase tracking-[0.24em] text-brass-light">
                        {{ ($anyPropertyHasPool ?? true) ? 'Calcutta Kitchen · Tables · Poolside & Activities' : 'Calcutta Kitchen · Tables · Wellness & Activities' }}
                    </span>
                    <h1 class="mt-3 font-serif text-3xl font-semibold sm:text-5xl">
                        {{ ($anyPropertyHasPool ?? true) ? 'Sanctuary Dining, Room & Poolside Service' : 'Sanctuary Dining, Room Service & Experiences' }}
                    </h1>
                    <p class="mt-2.5 text-sm leading-relaxed text-alabaster/80">
                        {{ ($anyPropertyHasPool ?? true)
                            ? 'Order restaurant food with custom bread variants & stuffings directly to your Checked-In Room, Hostel Pod, Swimming Pool side, or Spa Lounge (post straight to Room Folio), reserve a standalone dining table, or book Swimming Pool & heritage experience slots.'
                            : 'Order restaurant food with custom bread variants & stuffings directly to your Checked-In Room, Hostel Pod, or Spa Lounge (post straight to Room Folio), reserve a standalone dining table, or book wellness & heritage experience slots.' }}
                    </p>
                </div>

                <div class="flex flex-wrap gap-2">
                    @foreach([
                        'food' => ($selectedPropertyHasPool ?? true) ? 'Order Food & Room/Pool Service' : 'Order Food & Room Service',
                        'tables' => 'Book Restaurant Table',
                        'activities' => ($anyPropertyHasPool ?? true) ? 'Swimming Pool & Activities' : 'Wellness & Activities',
                    ] as $tKey => $tLabel)
                        <button
                            type="button"
                            wire:click="$set('activeTab', '{{ $tKey }}')"
                            class="rounded-full px-5 py-2.5 text-xs font-bold uppercase tracking-wider transition {{ $activeTab === $tKey ? 'btn-aurora-gold' : 'border border-white/25 bg-white/10 text-alabaster hover:bg-white/20' }}"
                        >
                            {{ $tLabel }}
                        </button>
                    @endforeach
                </div>
            </div>
        </div>

        @if($flashMessage)
            <div class="mt-6 rounded-2xl border border-emerald-deep/25 bg-emerald-50 px-5 py-4 text-sm font-medium text-emerald-deep shadow-sm">
                {{ $flashMessage }}
            </div>
        @endif
        @if($errorMessage)
            <div class="mt-6 rounded-2xl border border-rose-500/25 bg-rose-50 px-5 py-4 text-sm font-medium text-rose-700 shadow-sm">
                {{ $errorMessage }}
            </div>
        @endif

        @if($activeTab === 'food')
            <div class="mt-8 grid gap-8 lg:grid-cols-12">
                {{-- Menu Catalog --}}
                <div class="space-y-6 lg:col-span-8">
                    {{-- Property & Category Chips + Dietary Filters --}}
                    <div class="glass-card space-y-3 rounded-2xl p-4">
                        <div class="flex flex-wrap items-center justify-between gap-3">
                            <div class="flex flex-wrap items-center gap-2">
                                <select wire:model.live="propertyId" class="rounded-xl border border-sandstone bg-white/80 px-3 py-2 text-xs font-semibold text-obsidian">
                                    @foreach($properties as $prop)
                                        <option value="{{ $prop->id }}">{{ $prop->name }} ({{ $prop->area }})</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="flex flex-wrap gap-1.5 text-[11px] font-semibold">
                                @php
                                    $dietChips = ['all' => 'All', 'veg' => 'Pure Veg', 'non_veg' => 'Non-Veg', 'hostel' => 'Hostel Café'];
                                    if ($selectedPropertyHasPool ?? true) {
                                        $dietChips['poolside'] = 'Poolside Ready';
                                    }
                                @endphp
                                @foreach($dietChips as $dk => $dl)
                                    <button type="button" wire:click="$set('dietFilter', '{{ $dk }}')" class="rounded-full px-3 py-1 transition {{ $dietFilter === $dk ? 'bg-obsidian text-alabaster' : 'bg-linen text-obsidian/70 hover:bg-stone-warm' }}">
                                        {{ $dl }}
                                    </button>
                                @endforeach
                            </div>
                        </div>

                        {{-- Food Category Pills --}}
                        <div class="flex flex-wrap gap-2 border-t border-sandstone/60 pt-3 text-xs">
                            <button
                                type="button"
                                wire:click="$set('categorySlug', '')"
                                class="rounded-full px-3.5 py-1.5 font-semibold transition {{ $categorySlug === '' ? 'bg-emerald-deep text-alabaster shadow-sm' : 'bg-linen text-obsidian/75 hover:bg-stone-warm' }}"
                            >
                                All Food Categories
                            </button>
                            @foreach($categories as $cat)
                                <button
                                    type="button"
                                    wire:click="$set('categorySlug', '{{ $cat->slug }}')"
                                    class="rounded-full px-3.5 py-1.5 font-semibold transition {{ $categorySlug === $cat->slug ? 'bg-emerald-deep text-alabaster shadow-sm' : 'bg-linen text-obsidian/75 hover:bg-stone-warm' }}"
                                >
                                    {{ $cat->name }}
                                </button>
                            @endforeach
                        </div>
                    </div>

                    {{-- Dish Cards Grid --}}
                    <div class="grid gap-5 sm:grid-cols-2">
                        @foreach($menuItems as $dish)
                            @php
                                $qty = $dishCartQuantities[$dish->id] ?? 0;
                                $variants = is_array($dish->variants_json) ? $dish->variants_json : [];
                                $addons = is_array($dish->addons_json) ? $dish->addons_json : [];
                                $activeVariant = $selectedVariants[$dish->id] ?? ($variants[0]['name'] ?? null);
                                $activeAddons = $selectedAddons[$dish->id] ?? [];
                                $displayPrice = (float) $dish->price;
                                foreach ($variants as $vRow) {
                                    if (($vRow['name'] ?? '') === $activeVariant) {
                                        $displayPrice = (float) ($vRow['price'] ?? $displayPrice);
                                    }
                                }
                                foreach ($addons as $aRow) {
                                    if (in_array((string) ($aRow['name'] ?? ''), $activeAddons, true)) {
                                        $displayPrice += (float) ($aRow['price'] ?? 0);
                                    }
                                }
                            @endphp
                            <div class="glass-card flex flex-col justify-between overflow-hidden rounded-3xl transition duration-300 hover:-translate-y-0.5 hover:shadow-xl">
                                <div>
                                    {{-- Dish Hero Photo --}}
                                    <div class="relative h-44 w-full overflow-hidden bg-linen">
                                        <img
                                            src="{{ $dish->displayImageUrl() }}"
                                            alt="{{ $dish->name }}"
                                            loading="lazy"
                                            class="h-full w-full object-cover transition duration-500 hover:scale-105"
                                        >
                                        <div class="absolute inset-x-3 top-3 flex flex-wrap items-center justify-between gap-2">
                                            <span class="rounded-full px-2.5 py-1 text-[10px] font-bold uppercase shadow-sm backdrop-blur-md {{ in_array($dish->dietary_type, ['veg', 'vegan'], true) ? 'bg-emerald-950/85 text-emerald-200' : 'bg-rose-950/85 text-rose-200' }}">
                                                ● {{ strtoupper($dish->dietary_type) }}
                                            </span>
                                            @if($dish->badge_text)
                                                <span class="rounded-full bg-obsidian/85 px-2.5 py-1 text-[10px] font-bold text-brass-light backdrop-blur-md">{{ $dish->badge_text }}</span>
                                            @endif
                                        </div>
                                        @if($dish->category)
                                            <span class="absolute bottom-2.5 left-3 rounded-lg bg-black/65 px-2.5 py-0.5 text-[10px] font-medium text-alabaster backdrop-blur-sm">
                                                {{ $dish->category->name }}
                                            </span>
                                        @endif
                                    </div>

                                    <div class="p-5 pb-3">
                                        <div class="flex items-start justify-between gap-2">
                                            <h3 class="font-serif text-xl font-bold text-obsidian">{{ $dish->name }}</h3>
                                            @if($dish->spice_level)
                                                <span class="shrink-0 rounded bg-amber-500/15 px-2 py-0.5 text-[10px] font-semibold uppercase text-amber-800">{{ $dish->spice_level }}</span>
                                            @endif
                                        </div>
                                        <p class="mt-1 text-xs leading-relaxed text-obsidian/70">{{ $dish->description }}</p>

                                        {{-- Dish Variants Selector (e.g. Tawa Roti / Butter Roti / Desi Ghee Roti) --}}
                                        @if(!empty($variants))
                                            <div class="mt-3 rounded-2xl border border-sandstone/80 bg-linen/70 p-2.5">
                                                <p class="text-[10px] font-bold uppercase tracking-wider text-obsidian/70">Select Variant</p>
                                                <div class="mt-1.5 flex flex-wrap gap-1.5">
                                                    @foreach($variants as $vOpt)
                                                        @php $vSelected = $activeVariant === ($vOpt['name'] ?? ''); @endphp
                                                        <button
                                                            type="button"
                                                            wire:click="chooseVariant({{ $dish->id }}, '{{ addslashes((string) ($vOpt['name'] ?? '')) }}')"
                                                            class="rounded-xl border px-2.5 py-1 text-[11px] font-semibold transition {{ $vSelected ? 'border-obsidian bg-obsidian text-alabaster shadow-sm' : 'border-sandstone bg-white text-obsidian/80 hover:border-obsidian' }}"
                                                        >
                                                            {{ $vOpt['name'] ?? 'Option' }} · ₹{{ number_format((float) ($vOpt['price'] ?? $dish->price), 0) }}
                                                        </button>
                                                    @endforeach
                                                </div>
                                            </div>
                                        @endif

                                        {{-- Dish Stuffings & Extra Add-Ons (e.g. + Extra Cheese ₹20) --}}
                                        @if(!empty($addons))
                                            <div class="mt-2.5 rounded-2xl border border-brass/30 bg-brass/5 p-2.5">
                                                <p class="text-[10px] font-bold uppercase tracking-wider text-brass">Add Stuffing / Extras (Optional)</p>
                                                <div class="mt-1.5 flex flex-wrap gap-1.5">
                                                    @foreach($addons as $adOpt)
                                                        @php
                                                            $adName = (string) ($adOpt['name'] ?? '');
                                                            $adChecked = in_array($adName, $activeAddons, true);
                                                        @endphp
                                                        <button
                                                            type="button"
                                                            wire:click="toggleAddon({{ $dish->id }}, '{{ addslashes($adName) }}')"
                                                            class="rounded-xl border px-2.5 py-1 text-[11px] font-semibold transition {{ $adChecked ? 'border-emerald-deep bg-emerald-deep text-alabaster' : 'border-sandstone bg-white text-obsidian/80 hover:border-emerald-deep' }}"
                                                        >
                                                            {{ $adChecked ? '✓ ' : '+ ' }}{{ $adName }} (₹{{ number_format((float) ($adOpt['price'] ?? 0), 0) }})
                                                        </button>
                                                    @endforeach
                                                </div>
                                            </div>
                                        @endif

                                        <div class="mt-3 flex flex-wrap gap-1.5 text-[10px] text-obsidian/60">
                                            <span>⏱ {{ $dish->prep_minutes }}m</span>
                                            @if($dish->portion_size)<span>· {{ $dish->portion_size }}</span>@endif
                                            @if($dish->calories)<span>· {{ $dish->calories }} kcal</span>@endif
                                            @if($dish->is_room_delivery_available)<span>· Room/Pod</span>@endif
                                            @if($dish->is_poolside_available && ($selectedPropertyHasPool ?? true))<span>· Poolside</span>@endif
                                        </div>
                                    </div>
                                </div>

                                <div class="mx-5 mb-5 flex items-center justify-between border-t border-sandstone/60 pt-3">
                                    <div>
                                        <span class="font-mono text-lg font-bold text-obsidian">₹{{ number_format($displayPrice, 0) }}</span>
                                        <span class="block text-[10px] text-obsidian/55">+ {{ number_format((float) $dish->tax_rate, 0) }}% GST</span>
                                    </div>

                                    <div class="flex items-center gap-2">
                                        @if($qty > 0)
                                            <span class="rounded-full bg-emerald-deep/15 px-2.5 py-1 font-mono text-[11px] font-bold text-emerald-deep">{{ $qty }} in tray</span>
                                        @endif
                                        <button type="button" wire:click="addToCart({{ $dish->id }})" class="btn-aurora rounded-full px-4 py-2 text-xs font-bold uppercase tracking-wider">
                                            + Add Dish
                                        </button>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                {{-- Interactive Multi-Zone Delivery & Checkout Tray --}}
                <div class="space-y-5 lg:col-span-4">
                    <div class="glass-card rounded-3xl p-6 shadow-xl">
                        <p class="text-[10px] font-bold uppercase tracking-[0.22em] text-brass">Multi-Zone Delivery &amp; Folio Checkout</p>
                        <h2 class="mt-1 font-serif text-2xl font-bold text-obsidian">Your Dining Order</h2>

                        {{-- Stay Verification for Checked-In Room / Poolside Ordering --}}
                        @if($eligibleStays->isNotEmpty())
                            <div class="mt-4 rounded-2xl border border-emerald-deep/25 bg-emerald-50/70 p-3.5 text-xs">
                                <label class="block text-[10px] font-bold uppercase tracking-wider text-emerald-deep">Checked-In / Confirmed Stay Detected</label>
                                <select wire:model.live="stayBookingId" class="mt-1.5 w-full rounded-xl border border-emerald-deep/25 bg-white px-3 py-2 font-mono text-xs">
                                    <option value="">Order as Dining Visitor / Non-Resident</option>
                                    @foreach($eligibleStays as $es)
                                        <option value="{{ $es['id'] }}">{{ $es['booking_number'] }} · {{ $es['unit_label'] }} ({{ $es['property_code'] }})</option>
                                    @endforeach
                                </select>
                            </div>
                        @else
                            <div class="mt-4 rounded-2xl border border-sandstone bg-linen/70 p-3.5 text-xs">
                                <p class="font-semibold text-obsidian">Staying with us? Link your Room / Hostel Pod</p>
                                <div class="mt-2 flex gap-2">
                                    <input type="text" wire:model="lookupBookingNumber" placeholder="Booking # (HCN-...)" class="w-1/2 rounded-xl border border-sandstone bg-white px-2.5 py-1.5 font-mono text-[11px]">
                                    <input type="text" wire:model="lookupPhone" placeholder="Phone" class="w-1/2 rounded-xl border border-sandstone bg-white px-2.5 py-1.5 font-mono text-[11px]">
                                </div>
                                <button type="button" wire:click="verifyStayReference" class="mt-2 text-[11px] font-bold text-aurora-indigo underline">
                                    Verify Stay for Room/Poolside Delivery &amp; Folio →
                                </button>
                            </div>
                        @endif

                        {{-- Delivery Zone Selection --}}
                        <form wire:submit="submitFoodOrder" class="mt-4 space-y-3 text-xs">
                            <div>
                                <label class="mb-1 block font-semibold text-obsidian/75">Where should we serve you? *</label>
                                <select wire:model.live="deliveryZoneCode" class="w-full rounded-xl border border-sandstone bg-white px-3 py-2">
                                    @foreach($deliveryZones as $zk => $zl)
                                        <option value="{{ $zk }}">{{ $zl }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div>
                                <label class="mb-1 block font-semibold text-obsidian/75">
                                    {{ ($selectedPropertyHasPool ?? true) ? 'Exact Room / Pod / Swimming Pool Lounger / Activity Spot' : 'Exact Room / Pod / Table / Activity Spot' }}
                                </label>
                                <input type="text" wire:model="deliveryLocationLabel" placeholder="{{ ($selectedPropertyHasPool ?? true) ? 'e.g. Swimming Pool Lounger #4 / Room 101' : 'e.g. Room 101 / Courtyard Table #2' }}" class="w-full rounded-xl border border-sandstone bg-white px-3 py-2">
                            </div>

                            @if($stayBookingId === '')
                                <div class="grid grid-cols-2 gap-2">
                                    <input type="text" wire:model="foodGuestName" placeholder="Full Name *" class="rounded-xl border border-sandstone bg-white px-3 py-2">
                                    <input type="text" wire:model="foodGuestPhone" placeholder="Mobile *" class="rounded-xl border border-sandstone bg-white px-3 py-2 font-mono">
                                </div>
                                <input type="email" wire:model="foodGuestEmail" placeholder="Email for receipt" class="w-full rounded-xl border border-sandstone bg-white px-3 py-2">
                            @endif

                            <div>
                                <label class="mb-1 block font-semibold text-obsidian/75">Payment Option</label>
                                <select wire:model="foodPaymentMode" class="w-full rounded-xl border border-sandstone bg-white px-3 py-2">
                                    @if($stayBookingId !== '')
                                        <option value="post_to_folio">Post to Room / Hostel Folio (Pay at Checkout)</option>
                                    @endif
                                    <option value="upi">Instant UPI</option>
                                    <option value="pay_on_delivery">Pay on Delivery</option>
                                </select>
                            </div>

                            <input type="text" wire:model="foodNotes" placeholder="Spice level, allergies, poolside delivery notes..." class="w-full rounded-xl border border-sandstone bg-white px-3 py-2">

                            {{-- Cart Summary --}}
                            <div class="rounded-2xl bg-obsidian p-4 text-alabaster">
                                @forelse($cartItems as $ci)
                                    <div class="border-b border-white/10 py-2 last:border-b-0">
                                        <div class="flex items-start justify-between gap-2 text-xs">
                                            <div class="min-w-0">
                                                <span class="font-semibold">{{ $ci['item']->name }}</span>
                                                @if(!empty($ci['variant_name']))
                                                    <span class="block text-[10px] text-brass-light">Variant: {{ $ci['variant_name'] }}</span>
                                                @endif
                                                @if(!empty($ci['addons_label']))
                                                    <span class="block text-[10px] text-emerald-300">+ {{ $ci['addons_label'] }}</span>
                                                @endif
                                            </div>
                                            <div class="flex shrink-0 items-center gap-1.5">
                                                <button type="button" wire:click="decrementCartLine('{{ addslashes($ci['key']) }}')" class="flex h-5 w-5 items-center justify-center rounded-full bg-white/15 text-xs hover:bg-white/30">−</button>
                                                <span class="w-4 text-center font-mono text-[11px]">{{ $ci['qty'] }}</span>
                                                <button type="button" wire:click="incrementCartLine('{{ addslashes($ci['key']) }}')" class="flex h-5 w-5 items-center justify-center rounded-full bg-white/15 text-xs hover:bg-white/30">+</button>
                                                <span class="ml-1 font-mono text-xs">₹{{ number_format($ci['line_total'], 0) }}</span>
                                            </div>
                                        </div>
                                    </div>
                                @empty
                                    <p class="py-2 text-center text-xs text-alabaster/60">Add dishes from the menu to start your order.</p>
                                @endforelse
                                <div class="mt-2 border-t border-white/15 pt-2 font-mono text-xs">
                                    <div class="flex justify-between text-alabaster/75"><span>Subtotal</span><span>₹{{ number_format($cartSubtotal, 2) }}</span></div>
                                    <div class="flex justify-between text-alabaster/75"><span>GST (5%)</span><span>₹{{ number_format($cartTax, 2) }}</span></div>
                                    <div class="mt-1 flex justify-between text-base font-bold text-brass-light"><span>Grand Total</span><span>₹{{ number_format($cartGrandTotal, 2) }}</span></div>
                                </div>
                            </div>

                            <button type="submit" class="btn-aurora-gold w-full rounded-full py-3 text-xs font-bold uppercase tracking-widest">
                                Confirm Kitchen Order →
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        @elseif($activeTab === 'tables')
            {{-- Standalone Restaurant Table Reservation --}}
            <div class="mt-8 grid gap-8 lg:grid-cols-12">
                <div class="glass-card rounded-3xl p-8 lg:col-span-7">
                    <p class="text-[11px] font-bold uppercase tracking-[0.22em] text-brass">Walk-In &amp; Non-Resident Dining Welcome</p>
                    <h2 class="mt-1 font-serif text-3xl font-bold text-obsidian">Reserve a Restaurant Table</h2>
                    <p class="mt-1 text-xs text-obsidian/70">Book our Heritage Courtyard Veranda, Rooftop Terrace, Poolside Cabana, or Salt Lake Café — no hotel room stay required.</p>

                    <form wire:submit="submitTableBooking" class="mt-6 space-y-4 text-xs">
                        <div class="grid gap-4 sm:grid-cols-2">
                            <div>
                                <label class="mb-1 block font-semibold">Select Sanctuary Restaurant *</label>
                                <select wire:model.live="tablePropertyId" class="w-full rounded-xl border border-sandstone bg-white px-3.5 py-2.5">
                                    @foreach($properties as $prop)
                                        <option value="{{ $prop->id }}">{{ $prop->name }} ({{ $prop->area }})</option>
                                    @endforeach
                                </select>
                            </div>
                            <div>
                                <label class="mb-1 block font-semibold">Seating Atmosphere *</label>
                                <select wire:model="tableSeatingZone" class="w-full rounded-xl border border-sandstone bg-white px-3.5 py-2.5">
                                    @foreach($seatingZones as $zk => $zl)
                                        <option value="{{ $zk }}">{{ $zl }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div class="grid gap-4 sm:grid-cols-3">
                            <div>
                                <label class="mb-1 block font-semibold">Date *</label>
                                <input type="date" wire:model="tableDate" class="w-full rounded-xl border border-sandstone bg-white px-3.5 py-2.5 font-mono">
                            </div>
                            <div>
                                <label class="mb-1 block font-semibold">Dining Slot *</label>
                                <select wire:model="tableSlot" class="w-full rounded-xl border border-sandstone bg-white px-3.5 py-2.5 font-mono">
                                    @foreach(['12:30', '13:30', '18:30', '19:30', '20:30', '21:30'] as $ts)
                                        <option value="{{ $ts }}">{{ $ts }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div>
                                <label class="mb-1 block font-semibold">Guests *</label>
                                <input type="number" min="1" max="20" wire:model="tablePartySize" class="w-full rounded-xl border border-sandstone bg-white px-3.5 py-2.5 font-mono">
                            </div>
                        </div>

                        <div class="grid gap-4 sm:grid-cols-3">
                            <div>
                                <label class="mb-1 block font-semibold">Guest Name *</label>
                                <input type="text" wire:model="tableGuestName" class="w-full rounded-xl border border-sandstone bg-white px-3.5 py-2.5">
                                @error('tableGuestName') <span class="text-rose-600">{{ $message }}</span> @enderror
                            </div>
                            <div>
                                <label class="mb-1 block font-semibold">Mobile *</label>
                                <input type="text" wire:model="tableGuestPhone" class="w-full rounded-xl border border-sandstone bg-white px-3.5 py-2.5 font-mono">
                                @error('tableGuestPhone') <span class="text-rose-600">{{ $message }}</span> @enderror
                            </div>
                            <div>
                                <label class="mb-1 block font-semibold">Occasion</label>
                                <input type="text" wire:model="tableOccasion" placeholder="Birthday, Business..." class="w-full rounded-xl border border-sandstone bg-white px-3.5 py-2.5">
                            </div>
                        </div>

                        <input type="text" wire:model="tableRequests" placeholder="Candlelight setup, wheelchair table, highchair..." class="w-full rounded-xl border border-sandstone bg-white px-3.5 py-2.5">

                        <button type="submit" class="btn-aurora rounded-full px-7 py-3.5 text-xs font-bold uppercase tracking-widest">
                            Confirm Restaurant Table →
                        </button>
                    </form>
                </div>

                <div class="aurora-hero-mesh rounded-3xl p-8 text-alabaster lg:col-span-5">
                    <span class="rounded-full bg-white/15 px-3 py-1 text-[10px] font-bold uppercase tracking-[0.2em] text-brass-light">Instant Table Confirmation</span>
                    <h3 class="mt-4 font-serif text-2xl font-bold">Five Signature Atmospheres Across Kolkata</h3>
                    <ul class="mt-4 space-y-3 text-xs text-alabaster/80">
                        <li>• <strong>Courtyard Teak Veranda (Ballygunge)</strong> — Open-air heritage dining shaded by century-old trees.</li>
                        <li>• <strong>Swimming Poolside Cabanas</strong> — Order Gondhoraj fizz pitchers &amp; grill platters waterside.</li>
                        <li>• <strong>Sector V Hostel Café Commons</strong> — Productive all-day dining &amp; craft espresso booths.</li>
                    </ul>
                </div>
            </div>
        @elseif($activeTab === 'activities')
            {{-- Swimming Pool & Property Activities Booking --}}
            <div class="mt-8 grid gap-8 lg:grid-cols-12">
                <div class="grid gap-5 sm:grid-cols-2 lg:col-span-7">
                    @foreach($activities as $act)
                        <div class="glass-card flex flex-col justify-between rounded-3xl p-6 transition hover:-translate-y-0.5 hover:shadow-xl {{ $selectedActivityId === $act->id ? 'ring-2 ring-emerald-deep' : '' }}">
                            <div>
                                <div class="flex items-center justify-between gap-2">
                                    <span class="rounded-full bg-indigo-500/10 px-3 py-0.5 text-[10px] font-bold uppercase text-indigo-800">{{ str_replace('_', ' ', $act->activity_type) }}</span>
                                    <span class="font-mono text-[11px] text-obsidian/60">{{ $act->property?->code }} · {{ $act->duration_minutes }}m</span>
                                </div>
                                <h3 class="mt-3 font-serif text-xl font-bold text-obsidian">{{ $act->name }}</h3>
                                <p class="mt-1.5 text-xs leading-relaxed text-obsidian/70">{{ $act->description }}</p>
                                <p class="mt-2 text-[11px] font-semibold text-brass">Delivery Zone Linked: {{ $act->zone_label }}</p>
                            </div>

                            <div class="mt-4 flex items-center justify-between border-t border-sandstone/70 pt-3">
                                <div class="text-xs font-mono">
                                    <span class="font-bold text-obsidian">₹{{ number_format($act->price_per_person, 0) }}/visitor</span>
                                    <span class="block text-[10px] text-emerald-deep">In-House Guest: {{ $act->checked_in_guest_price <= 0 ? 'COMPLIMENTARY' : '₹'.number_format($act->checked_in_guest_price, 0) }}</span>
                                </div>
                                <button type="button" wire:click="selectActivity({{ $act->id }})" class="btn-aurora rounded-full px-4 py-2 text-xs font-bold uppercase tracking-wider">
                                    {{ $selectedActivityId === $act->id ? 'Selected ✓' : 'Select Slot' }}
                                </button>
                            </div>
                        </div>
                    @endforeach
                </div>

                @if($selectedActivity)
                    <div class="glass-card rounded-3xl p-6 shadow-xl lg:col-span-5 h-fit">
                        <p class="text-[10px] font-bold uppercase tracking-[0.22em] text-emerald-deep">Reserve Pool / Activity Slot</p>
                        <h2 class="mt-1 font-serif text-2xl font-bold text-obsidian">{{ $selectedActivity->name }}</h2>
                        <p class="text-xs text-obsidian/65">{{ $selectedActivity->property?->name }} · {{ $selectedActivity->operating_hours }}</p>

                        <form wire:submit="submitActivityBooking" class="mt-5 space-y-3.5 text-xs">
                            @if($eligibleStays->isNotEmpty())
                                <div>
                                    <label class="mb-1 block font-semibold text-emerald-deep">Link Active Stay (Unlocks Resident Tariff &amp; Folio Posting)</label>
                                    <select wire:model.live="activityStayBookingId" class="w-full rounded-xl border border-emerald-deep/25 bg-white px-3 py-2 font-mono">
                                        <option value="">Day Visitor Rate (₹{{ number_format($selectedActivity->price_per_person, 0) }})</option>
                                        @foreach($eligibleStays as $es)
                                            <option value="{{ $es['id'] }}">{{ $es['booking_number'] }} · {{ $es['unit_label'] }} ({{ $selectedActivity->checked_in_guest_price <= 0 ? 'Complimentary' : '₹'.number_format($selectedActivity->checked_in_guest_price, 0) }})</option>
                                        @endforeach
                                    </select>
                                </div>
                            @endif

                            <div class="grid grid-cols-2 gap-3">
                                <div>
                                    <label class="mb-1 block font-semibold">Date *</label>
                                    <input type="date" wire:model="activityDate" class="w-full rounded-xl border border-sandstone bg-white px-3 py-2 font-mono">
                                </div>
                                <div>
                                    <label class="mb-1 block font-semibold">Slot *</label>
                                    <select wire:model="activitySlot" class="w-full rounded-xl border border-sandstone bg-white px-3 py-2 font-mono">
                                        @foreach(($selectedActivity->slot_times_json ?? ['04:30 PM']) as $slot)
                                            <option value="{{ $slot }}">{{ $slot }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            <div class="grid grid-cols-2 gap-3">
                                <div>
                                    <label class="mb-1 block font-semibold">Participants</label>
                                    <input type="number" min="1" max="{{ $selectedActivity->capacity_per_slot }}" wire:model="activityParticipants" class="w-full rounded-xl border border-sandstone bg-white px-3 py-2 font-mono">
                                </div>
                                <div>
                                    <label class="mb-1 block font-semibold">Payment</label>
                                    <select wire:model="activityPaymentMode" class="w-full rounded-xl border border-sandstone bg-white px-3 py-2">
                                        @if($activityStayBookingId !== '')
                                            <option value="post_to_folio">Post to Room Folio</option>
                                        @endif
                                        <option value="upi">UPI Instant</option>
                                        <option value="pay_at_desk">Pay at Pool/Activity Desk</option>
                                    </select>
                                </div>
                            </div>

                            @if($activityStayBookingId === '')
                                <div class="grid grid-cols-2 gap-3">
                                    <input type="text" wire:model="activityGuestName" placeholder="Guest Name *" class="rounded-xl border border-sandstone bg-white px-3 py-2">
                                    <input type="text" wire:model="activityGuestPhone" placeholder="Mobile *" class="rounded-xl border border-sandstone bg-white px-3 py-2 font-mono">
                                </div>
                            @endif

                            <input type="text" wire:model="activityNotes" placeholder="Cabana preference, life-jacket size, poolside dining request..." class="w-full rounded-xl border border-sandstone bg-white px-3 py-2">

                            <button type="submit" class="btn-aurora-gold w-full rounded-full py-3 text-xs font-bold uppercase tracking-widest">
                                Issue Swimming Pool / Activity Pass →
                            </button>
                        </form>
                    </div>
                @endif
            </div>
        @endif
    </div>
</div>
