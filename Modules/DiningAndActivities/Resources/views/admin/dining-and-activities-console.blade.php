<div class="space-y-8">
    <div class="flex flex-col justify-between gap-4 border-b border-sandstone pb-5 sm:flex-row sm:items-end">
        <div>
            <p class="text-[11px] font-semibold uppercase tracking-[0.22em] text-brass">Modular F&amp;B &amp; Recreation Suite</p>
            <h1 class="mt-1 font-serif text-3xl font-semibold text-obsidian">Restaurant, Room/Poolside Delivery &amp; Activities</h1>
            <p class="mt-1 text-sm text-obsidian/70">Manage live kitchen &amp; poolside/room deliveries, food categories, dish variants (e.g. Tawa / Ghee Roti), stuffings &amp; add-ons (+ Extra Cheese), dish photos, table bookings, and swimming pool passes.</p>
        </div>

        <div class="flex flex-wrap items-center gap-2.5 text-xs">
            <select wire:model.live="filterPropertyId" class="rounded-xl border border-sandstone bg-alabaster px-3 py-2 font-medium text-obsidian focus:border-brass focus:outline-none">
                <option value="">All Authorized Sanctuaries</option>
                @foreach($properties as $prop)
                    <option value="{{ $prop->id }}">{{ $prop->code }} — {{ $prop->name }}</option>
                @endforeach
            </select>
            <a href="{{ route('admin.steward-pos') }}" wire:navigate class="rounded-xl bg-emerald-deep px-3.5 py-2 font-semibold text-alabaster hover:bg-obsidian">
                Table &amp; Room POS →
            </a>
            <a href="{{ route('admin.kitchen-kot') }}" wire:navigate class="rounded-xl border border-amber-500/40 bg-amber-500/15 px-3.5 py-2 font-semibold text-obsidian hover:bg-amber-500/25">
                Live Kitchen KDS →
            </a>
            @if($isAdminOnly)
                <a href="{{ route('admin.modules') }}" wire:navigate class="rounded-xl border border-sandstone bg-alabaster px-3.5 py-2 font-semibold text-obsidian hover:bg-stone-warm">
                    Module Settings ⚙
                </a>
            @endif
        </div>
    </div>

    @if(! $moduleActive)
        <div class="rounded-3xl border border-amber-burnt/35 bg-amber-burnt/10 p-6">
            <h2 class="font-serif text-2xl font-semibold text-obsidian">This module is currently Disabled or Uninstalled</h2>
            <p class="mt-1 text-sm text-obsidian/75">Restaurant ordering, table reservations, and swimming pool / activity booking are completely hidden on the public website, guest portal, and Flutter app right now.</p>
            <button type="button" wire:click="enableModuleNow" class="mt-4 rounded-xl bg-emerald-deep px-5 py-2.5 text-xs font-bold uppercase tracking-wider text-alabaster hover:bg-obsidian">
                Install &amp; Enable Dining &amp; Activities Module
            </button>
        </div>
    @else
        @if($flashMessage)
            <div class="rounded-2xl border border-emerald-deep/25 bg-emerald-deep/10 px-4 py-3 text-sm font-medium text-emerald-deep">{{ $flashMessage }}</div>
        @endif
        @if($errorMessage)
            <div class="rounded-2xl border border-amber-burnt/30 bg-amber-burnt/10 px-4 py-3 text-sm font-medium text-amber-burnt">{{ $errorMessage }}</div>
        @endif

        {{-- Navigation Tabs --}}
        <div class="flex flex-wrap items-center gap-2 rounded-2xl border border-sandstone bg-alabaster p-1.5 text-xs font-semibold shadow-sm">
            @foreach([
                'orders' => 'Live Kitchen & Room/Poolside Orders',
                'menu' => 'Menu Dishes, Variants & Stuffings',
                'categories' => 'Food Categories (' . $categories->count() . ')',
                'tables' => 'Restaurant Table Reservations',
                'activities' => 'Swimming Pool & Activities Passes',
                'reports' => 'Detailed Module Reports',
            ] as $key => $label)
                <button
                    type="button"
                    wire:click="setTab('{{ $key }}')"
                    class="rounded-xl px-4 py-2 transition {{ $activeTab === $key ? 'bg-obsidian text-alabaster shadow-sm' : 'text-obsidian/70 hover:bg-linen hover:text-obsidian' }}"
                >
                    {{ $label }}
                </button>
            @endforeach
        </div>

        @if($activeTab === 'orders')
            <div class="grid gap-6 lg:grid-cols-12">
                {{-- Kitchen & Delivery Orders Board (Image 3) --}}
                <div class="space-y-4 lg:col-span-8">
                    <div class="flex flex-wrap items-center justify-between gap-3">
                        <h2 class="font-serif text-xl font-semibold text-obsidian">Active Dining &amp; Delivery Queue ({{ $orders->count() }})</h2>
                        <select wire:model.live="filterZone" class="rounded-xl border border-sandstone bg-alabaster px-3 py-1.5 text-xs font-medium focus:border-brass focus:outline-none">
                            <option value="">All Delivery Zones</option>
                            @foreach($deliveryZones as $zk => $zl)
                                <option value="{{ $zk }}">{{ $zl }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="space-y-3" data-js-list data-page-size="8" data-pager-key="dining-live-orders">
                        @forelse($orders as $order)
                            <div class="rounded-2xl border border-sandstone bg-alabaster p-4 shadow-sm" wire:key="ord-card-{{ $order->id }}">
                                <div class="flex flex-wrap items-start justify-between gap-3">
                                    <div>
                                        <div class="flex flex-wrap items-center gap-2">
                                            <span data-serial-badge class="rounded bg-obsidian/10 px-1.5 py-0.5 font-mono text-[10px] font-bold text-obsidian">#{{ $loop->iteration }}</span>
                                            <span class="font-mono text-xs font-bold text-obsidian">{{ $order->order_number }}</span>
                                            <span class="rounded-lg bg-indigo-500/10 px-2.5 py-0.5 text-[10px] font-bold uppercase text-indigo-800">{{ str_replace('_', ' ', $order->delivery_zone_code) }}</span>
                                            <span class="rounded-lg bg-stone-warm px-2.5 py-0.5 text-[10px] font-semibold uppercase text-obsidian/80">{{ $order->property?->code }}</span>
                                            @if($order->payment_mode === 'post_to_folio')
                                                <span class="rounded-lg bg-emerald-deep/15 px-2.5 py-0.5 text-[10px] font-bold text-emerald-deep">FOLIO POSTED ({{ $order->stayBooking?->booking_number }})</span>
                                            @endif
                                        </div>
                                        <p class="mt-1.5 text-sm font-semibold text-obsidian">
                                            {{ $order->guest_name }} · <span class="text-brass">{{ $order->delivery_location_label }}</span>
                                            @if($order->steward_name)
                                                <span class="text-xs font-normal text-obsidian/60">· Steward: {{ $order->steward_name }}</span>
                                            @endif
                                        </p>
                                        <p class="text-[11px] text-obsidian/70">
                                            {{ $order->items->map(fn ($i) => "{$i->quantity}× {$i->item_name}")->implode(' · ') }}
                                        </p>
                                        @if($order->special_instructions)
                                            <p class="mt-0.5 text-[11px] italic text-amber-burnt">Chef Note: {{ $order->special_instructions }}</p>
                                        @endif
                                    </div>
                                    <div class="text-right">
                                        <p class="font-mono text-base font-bold text-obsidian">₹{{ number_format($order->total_amount, 2) }}</p>
                                        <span class="inline-block rounded-full bg-obsidian px-2.5 py-0.5 text-[10px] font-bold uppercase text-brass-light">
                                            {{ str_replace('_', ' ', $order->status) }}
                                        </span>
                                    </div>
                                </div>

                                <div class="mt-3 flex flex-wrap items-center justify-between gap-2 border-t border-sandstone/60 pt-2.5 text-[11px]">
                                    <div class="flex flex-wrap gap-1.5">
                                        @if($order->status !== 'served' && $order->status !== 'cancelled')
                                            <button type="button" wire:click="advanceOrderStatus({{ $order->id }}, 'preparing')" class="rounded-lg border border-sandstone px-2.5 py-1 font-semibold hover:bg-linen">Mark Preparing</button>
                                            <button type="button" wire:click="advanceOrderStatus({{ $order->id }}, 'out_for_delivery')" class="rounded-lg border border-indigo-200 bg-indigo-50 px-2.5 py-1 font-semibold text-indigo-800">Out to Room / Pool</button>
                                            <button type="button" wire:click="advanceOrderStatus({{ $order->id }}, 'served')" class="rounded-lg bg-emerald-deep px-3 py-1 font-semibold text-alabaster">Mark Served ✓</button>
                                            <button type="button" wire:click="advanceOrderStatus({{ $order->id }}, 'cancelled')" class="rounded-lg px-2.5 py-1 text-amber-burnt hover:bg-amber-burnt/10">Cancel</button>
                                        @else
                                            <span class="text-obsidian/50">Order {{ strtoupper($order->status) }} · {{ $order->created_at?->format('d M H:i') }}</span>
                                        @endif
                                    </div>

                                    <div class="inline-flex flex-wrap items-center gap-1">
                                        @if($order->kots->isNotEmpty())
                                            <a href="{{ route('admin.dining-activities.kot.print', $order->kots->last()->id) }}" target="_blank" class="rounded-lg border border-sandstone bg-white px-2.5 py-1 font-mono text-[10px] font-semibold text-obsidian hover:border-obsidian">🖨 KOT</a>
                                        @endif
                                        <a href="{{ route('admin.dining-activities.order.print-bill', $order->id) }}" target="_blank" class="rounded-lg border border-sandstone bg-white px-2.5 py-1 font-mono text-[10px] font-semibold text-emerald-deep hover:border-emerald-deep">🖨 80mm Bill</a>
                                        @if($isAdminOnly)
                                            <button type="button" wire:click="openAdminModal('order', {{ $order->id }}, 'view')" class="rounded-lg border border-sandstone bg-white px-2.5 py-1 text-[10px] font-semibold text-obsidian hover:bg-linen">View</button>
                                            <button type="button" wire:click="openAdminModal('order', {{ $order->id }}, 'edit')" class="rounded-lg bg-indigo-500/10 px-2.5 py-1 text-[10px] font-semibold text-indigo-800 hover:bg-indigo-500/20">Edit</button>
                                            <button type="button" wire:click="deleteAdminEntity('order', {{ $order->id }})" wire:confirm="Delete order {{ $order->order_number }}?" class="rounded-lg bg-rose-500/10 px-2.5 py-1 text-[10px] font-semibold text-rose-700 hover:bg-rose-500/20">Delete</button>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        @empty
                            <div data-empty-placeholder class="rounded-2xl border border-sandstone bg-alabaster p-8 text-center text-xs text-obsidian/60">No dining orders recorded yet for this filter.</div>
                        @endforelse
                    </div>
                </div>

                {{-- Staff POS / Room & Poolside Delivery Desk with Variants & Stuffings --}}
                <div class="h-fit rounded-2xl border border-sandstone bg-alabaster p-5 shadow-sm lg:col-span-4">
                    <h2 class="font-serif text-xl font-semibold text-obsidian">Staff Quick Food Order (POS)</h2>
                    <p class="mt-1 text-xs text-obsidian/65">Dispatch dishes with Variants (e.g. Ghee Roti) &amp; Extra Stuffings/Add-ons to any Room, Pod, Poolside, or Table.</p>

                    <form wire:submit="placeStaffOrder" class="mt-4 space-y-3 text-xs">
                        <div>
                            <label class="mb-1 block font-semibold text-obsidian/75">Sanctuary</label>
                            <select wire:model.live="posPropertyId" class="w-full rounded-xl border border-sandstone bg-linen px-3 py-2">
                                @foreach($properties as $prop)
                                    <option value="{{ $prop->id }}">{{ $prop->code }} — {{ $prop->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="mb-1 block font-semibold text-obsidian/75">Link Checked-In / Confirmed Stay (Optional)</label>
                            <select wire:model.live="posStayBookingId" class="w-full rounded-xl border border-sandstone bg-linen px-3 py-2">
                                <option value="">Walk-In / Non-Resident Order</option>
                                @foreach($activeStays as $st)
                                    <option value="{{ $st->id }}">{{ $st->booking_number }} · {{ $st->guest?->full_name }} ({{ strtoupper($st->status->value) }})</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="grid grid-cols-2 gap-2.5">
                            <div>
                                <label class="mb-1 block font-semibold text-obsidian/75">Delivery Zone</label>
                                <select wire:model="posZoneCode" class="w-full rounded-xl border border-sandstone bg-linen px-3 py-2">
                                    @foreach($deliveryZones as $zk => $zl)
                                        <option value="{{ $zk }}">{{ $zl }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div>
                                <label class="mb-1 block font-semibold text-obsidian/75">Payment Mode</label>
                                <select wire:model="posPaymentMode" class="w-full rounded-xl border border-sandstone bg-linen px-3 py-2">
                                    <option value="post_to_folio">Post to Room Folio</option>
                                    <option value="upi">UPI Instant</option>
                                    <option value="card">Card POS</option>
                                    <option value="pay_on_delivery">Pay on Delivery</option>
                                </select>
                            </div>
                        </div>
                        <div class="grid grid-cols-2 gap-2.5">
                            <div>
                                <label class="mb-1 block font-semibold text-obsidian/75">Room / Table / Lounger *</label>
                                <input type="text" wire:model="posLocationLabel" placeholder="Room 102 / Table T4" class="w-full rounded-xl border border-sandstone bg-linen px-3 py-2">
                            </div>
                            <div>
                                <label class="mb-1 block font-semibold text-obsidian/75">Steward / Server</label>
                                <input type="text" wire:model="posStewardName" placeholder="Optional" class="w-full rounded-xl border border-sandstone bg-linen px-3 py-2">
                            </div>
                        </div>

                        <div class="grid grid-cols-3 gap-2.5">
                            <div class="col-span-2">
                                <label class="mb-1 block font-semibold text-obsidian/75">Dish / Beverage *</label>
                                <select wire:model.live="posMenuItemId" class="w-full rounded-xl border border-sandstone bg-linen px-3 py-2">
                                    @foreach($menuItems as $mi)
                                        <option value="{{ $mi->id }}">{{ $mi->name }} (₹{{ number_format($mi->price, 0) }})</option>
                                    @endforeach
                                </select>
                            </div>
                            <div>
                                <label class="mb-1 block font-semibold text-obsidian/75">Qty</label>
                                <input type="number" min="1" max="30" wire:model="posQuantity" class="w-full rounded-xl border border-sandstone bg-linen px-3 py-2 font-mono">
                            </div>
                        </div>

                        {{-- Dynamic Dish Variants & Extra Stuffings / Add-Ons --}}
                        @if($selectedPosDish && ! empty($selectedPosDish->variants_json))
                            <div class="rounded-xl border border-sandstone/70 bg-linen p-3">
                                <label class="mb-1.5 block text-[10px] font-bold uppercase tracking-wider text-obsidian/70">Select Variant</label>
                                <select wire:model="posVariantName" class="w-full rounded-lg border border-sandstone bg-white px-2.5 py-1.5 text-xs">
                                    @foreach($selectedPosDish->variants_json as $v)
                                        <option value="{{ $v['name'] }}">{{ $v['name'] }} — ₹{{ number_format((float) ($v['price'] ?? 0), 0) }}</option>
                                    @endforeach
                                </select>
                            </div>
                        @endif

                        @if($selectedPosDish && ! empty($selectedPosDish->addons_json))
                            <div class="rounded-xl border border-brass/35 bg-linen p-3">
                                <label class="mb-1.5 block text-[10px] font-bold uppercase tracking-wider text-obsidian/70">Add Stuffing / Extra Toppings</label>
                                <div class="space-y-1.5">
                                    @foreach($selectedPosDish->addons_json as $addon)
                                        <label class="flex items-center justify-between rounded-lg bg-white px-2.5 py-1.5 text-[11px]">
                                            <span class="flex items-center gap-2 font-medium">
                                                <input type="checkbox" value="{{ $addon['name'] }}" wire:model="posSelectedAddons">
                                                + {{ $addon['name'] }}
                                            </span>
                                            <span class="font-mono font-semibold text-emerald-deep">+₹{{ number_format((float) ($addon['price'] ?? 0), 0) }}</span>
                                        </label>
                                    @endforeach
                                </div>
                            </div>
                        @endif

                        <div class="grid grid-cols-2 gap-2.5">
                            <div>
                                <label class="mb-1 block font-semibold text-obsidian/75">Discount ₹ (Opt)</label>
                                <input type="number" min="0" step="10" wire:model="posDiscount" class="w-full rounded-xl border border-sandstone bg-linen px-3 py-2 font-mono">
                            </div>
                            <div>
                                <label class="mb-1 block font-semibold text-obsidian/75">KOT / Spice Note</label>
                                <input type="text" wire:model="posSpecialNotes" placeholder="Less spicy, extra hot..." class="w-full rounded-xl border border-sandstone bg-linen px-3 py-2">
                            </div>
                        </div>

                        @if($posStayBookingId === '')
                            <div class="grid grid-cols-2 gap-2.5">
                                <input type="text" wire:model="posGuestName" placeholder="Guest Name" class="rounded-xl border border-sandstone bg-linen px-3 py-2">
                                <input type="text" wire:model="posGuestPhone" placeholder="Phone" class="rounded-xl border border-sandstone bg-linen px-3 py-2 font-mono">
                            </div>
                        @endif

                        <button type="submit" class="w-full rounded-xl bg-obsidian px-4 py-2.5 font-bold uppercase tracking-wider text-alabaster hover:bg-brass hover:text-obsidian">
                            Dispatch Kitchen Order →
                        </button>
                    </form>
                </div>
            </div>

        @elseif($activeTab === 'menu')
            {{-- Menu & Hostel Meal Catalog with Dish Photos, Variants, Stuffings & Admin CRUD (Image 4) --}}
            <div class="grid gap-6 lg:grid-cols-12">
                <div class="overflow-hidden rounded-2xl border border-sandstone bg-alabaster shadow-sm lg:col-span-8">
                    <div class="flex flex-wrap items-center justify-between gap-3 border-b border-sandstone px-6 py-4">
                        <div>
                            <h2 class="font-serif text-xl font-semibold text-obsidian">Culinary &amp; Hostel Meal Catalog ({{ $menuItems->count() }} dishes)</h2>
                            <p class="text-[11px] text-obsidian/60">Synced live with Dish Photos, Variants &amp; Extra Add-Ons to Website &amp; Flutter App.</p>
                        </div>
                        <div class="flex items-center gap-2 text-xs">
                            <select wire:model.live="filterCategoryId" class="rounded-xl border border-sandstone bg-linen px-3 py-1.5 font-medium">
                                <option value="">All Food Categories</option>
                                @foreach($categories as $cat)
                                    <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                                @endforeach
                            </select>
                            <button type="button" wire:click="setTab('categories')" class="rounded-xl border border-brass/40 bg-brass/15 px-3 py-1.5 font-semibold text-obsidian">
                                + Manage Categories
                            </button>
                        </div>
                    </div>

                    <div class="divide-y divide-sandstone/70" data-js-list data-page-size="8" data-pager-key="dining-menu-items">
                        @forelse($menuItems as $mi)
                            <div class="flex flex-wrap items-center justify-between gap-3 px-5 py-3.5 text-xs" wire:key="dish-row-{{ $mi->id }}">
                                <div class="flex items-start gap-3.5">
                                    <img src="{{ $mi->displayImageUrl() }}" alt="{{ $mi->name }}" class="h-14 w-18 shrink-0 rounded-xl border border-sandstone object-cover">
                                    <div>
                                        <div class="flex flex-wrap items-center gap-1.5">
                                            <span data-serial-badge class="rounded bg-obsidian/10 px-1.5 py-0.5 font-mono text-[10px] font-bold text-obsidian">#{{ $loop->iteration }}</span>
                                            <span class="font-semibold text-obsidian">{{ $mi->name }}</span>
                                            <span class="rounded bg-linen px-2 py-0.5 text-[10px] font-semibold uppercase">{{ $mi->dietary_type }}</span>
                                            @if($mi->is_hostel_special)
                                                <span class="rounded bg-indigo-500/10 px-2 py-0.5 text-[10px] font-semibold text-indigo-800">Hostel Café</span>
                                            @endif
                                        </div>
                                        <p class="mt-0.5 text-[11px] text-obsidian/65">{{ $mi->category?->name }} · Prep {{ $mi->prep_minutes }}m · GST {{ number_format($mi->tax_rate, 0) }}%</p>

                                        @if(! empty($mi->variants_json))
                                            <div class="mt-1 flex flex-wrap gap-1">
                                                @foreach($mi->variants_json as $v)
                                                    <span class="rounded-md border border-sandstone bg-linen px-2 py-0.5 font-mono text-[10px] text-obsidian">
                                                        {{ $v['name'] }} ₹{{ number_format((float) ($v['price'] ?? 0), 0) }}
                                                    </span>
                                                @endforeach
                                            </div>
                                        @endif

                                        @if(! empty($mi->addons_json))
                                            <div class="mt-1 flex flex-wrap gap-1">
                                                @foreach($mi->addons_json as $ad)
                                                    <span class="rounded-md bg-emerald-deep/10 px-2 py-0.5 font-mono text-[10px] font-semibold text-emerald-deep">
                                                        + {{ $ad['name'] }} ₹{{ number_format((float) ($ad['price'] ?? 0), 0) }}
                                                    </span>
                                                @endforeach
                                            </div>
                                        @endif
                                    </div>
                                </div>

                                <div class="flex flex-wrap items-center gap-2">
                                    <span class="font-mono text-sm font-bold text-obsidian">₹{{ number_format($mi->price, 0) }}</span>
                                    <button type="button" wire:click="toggleMenuAvailability({{ $mi->id }})" class="rounded-lg px-2.5 py-1 text-[10px] font-bold uppercase {{ $mi->is_available ? 'bg-emerald-deep/15 text-emerald-deep' : 'bg-stone-warm text-obsidian/60' }}">
                                        {{ $mi->is_available ? 'Available' : 'Sold Out' }}
                                    </button>
                                    @if($isAdminOnly)
                                        <button type="button" wire:click="openAdminModal('dish', {{ $mi->id }}, 'view')" class="rounded-lg border border-sandstone bg-white px-2 py-1 text-[10px] font-semibold">View</button>
                                        <button type="button" wire:click="openAdminModal('dish', {{ $mi->id }}, 'edit')" class="rounded-lg bg-indigo-500/10 px-2 py-1 text-[10px] font-semibold text-indigo-800">Edit</button>
                                        <button type="button" wire:click="deleteAdminEntity('dish', {{ $mi->id }})" wire:confirm="Delete dish '{{ $mi->name }}'?" class="rounded-lg bg-rose-500/10 px-2 py-1 text-[10px] font-semibold text-rose-700">Delete</button>
                                    @endif
                                </div>
                            </div>
                        @empty
                            <p data-empty-placeholder class="p-6 text-center text-xs text-obsidian/60">No dishes found in this category.</p>
                        @endforelse
                    </div>
                </div>

                <div class="h-fit space-y-5 lg:col-span-4">
                    <div class="rounded-2xl border border-sandstone bg-alabaster p-5 shadow-sm">
                        <h2 class="font-serif text-xl font-semibold text-obsidian">Add New Dish (With Variants, Stuffings &amp; Image)</h2>
                        <form wire:submit="createMenuItem" class="mt-4 space-y-3 text-xs">
                            <input type="text" wire:model="newItemName" placeholder="Dish Title (e.g. Artisanal Roti or Masala Paratha) *" class="w-full rounded-xl border border-sandstone bg-linen px-3 py-2">

                            <div>
                                <div class="mb-1 flex items-center justify-between">
                                    <label class="text-[10px] font-bold uppercase text-obsidian/65">Food Category *</label>
                                    <button type="button" wire:click="setTab('categories')" class="text-[10px] font-bold text-brass underline">+ New Category</button>
                                </div>
                                <select wire:model="newItemCategoryId" class="w-full rounded-xl border border-sandstone bg-linen px-3 py-2">
                                    @foreach($categories as $cat)
                                        <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="grid grid-cols-3 gap-2">
                                <select wire:model="newItemDietary" class="rounded-xl border border-sandstone bg-linen px-2.5 py-2">
                                    <option value="veg">Pure Veg</option>
                                    <option value="non_veg">Non-Veg</option>
                                    <option value="egg">Eggetarian</option>
                                    <option value="vegan">Vegan</option>
                                    <option value="jain">Jain</option>
                                </select>
                                <input type="number" step="1" wire:model="newItemPrice" placeholder="Base ₹" class="rounded-xl border border-sandstone bg-linen px-2.5 py-2 font-mono">
                                <select wire:model="newItemTaxRate" class="rounded-xl border border-sandstone bg-linen px-2.5 py-2 font-mono">
                                    <option value="5">5% GST</option>
                                    <option value="12">12% GST</option>
                                    <option value="18">18% GST</option>
                                    <option value="0">0% GST</option>
                                </select>
                            </div>

                            <div class="grid grid-cols-3 gap-2">
                                <select wire:model="newItemSpice" class="rounded-xl border border-sandstone bg-linen px-2.5 py-2">
                                    <option value="mild">Mild</option>
                                    <option value="medium">Medium</option>
                                    <option value="spicy">Spicy</option>
                                </select>
                                <input type="number" min="3" wire:model="newItemPrepMinutes" placeholder="Prep min" class="rounded-xl border border-sandstone bg-linen px-2.5 py-2 font-mono">
                                <input type="text" wire:model="newItemBadge" placeholder="Badge (Chef Pick)" class="rounded-xl border border-sandstone bg-linen px-2.5 py-2">
                            </div>

                            <textarea rows="2" wire:model="newItemDescription" placeholder="Dish description & ingredients..." class="w-full rounded-xl border border-sandstone bg-linen px-3 py-2"></textarea>

                            <div class="rounded-xl border border-sandstone/80 bg-linen p-3">
                                <label class="block text-[10px] font-bold uppercase tracking-wider text-obsidian/75">Dish Variants (Optional · Name:Price)</label>
                                <input type="text" wire:model="newItemVariantsSpec" placeholder="Tawa Roti:30, Butter Roti:40, Ghee Roti:50" class="mt-1 w-full rounded-lg border border-sandstone bg-white px-2.5 py-1.5 font-mono text-[11px]">
                            </div>

                            <div class="rounded-xl border border-brass/40 bg-linen p-3">
                                <label class="block text-[10px] font-bold uppercase tracking-wider text-obsidian/75">Stuffings / Extra Add-Ons (Optional · Name:Extra₹)</label>
                                <input type="text" wire:model="newItemAddonsSpec" placeholder="Extra Cheese:20, Paneer Stuffing:35, Extra Ghee:15" class="mt-1 w-full rounded-lg border border-sandstone bg-white px-2.5 py-1.5 font-mono text-[11px]">
                            </div>

                            <div class="rounded-xl border border-dashed border-brass/50 bg-linen/70 p-3">
                                <label class="block text-[10px] font-bold uppercase tracking-wider text-obsidian/75">Dish Photo (Optional · Website &amp; App)</label>
                                <input type="file" wire:model="newItemPhoto" accept="image/*" class="mt-1 w-full text-[11px] text-obsidian">
                            </div>

                            <div class="space-y-1.5">
                                <label class="flex items-center gap-2"><input type="checkbox" wire:model="newItemRoomOk"> Allow Room / Dorm Delivery</label>
                                <label class="flex items-center gap-2"><input type="checkbox" wire:model="newItemPoolsideOk"> Allow Swimming Poolside Delivery</label>
                                <label class="flex items-center gap-2"><input type="checkbox" wire:model="newItemHostelSpecial"> Mark as Hostel Café Special</label>
                            </div>

                            <button type="submit" class="w-full rounded-xl bg-obsidian px-4 py-2.5 font-bold uppercase tracking-wider text-alabaster hover:bg-brass hover:text-obsidian">+ Add Menu Dish</button>
                        </form>
                    </div>
                </div>
            </div>

        @elseif($activeTab === 'categories')
            {{-- Food Categories CRUD Manager --}}
            <div class="grid gap-6 lg:grid-cols-12">
                <div class="overflow-hidden rounded-2xl border border-sandstone bg-alabaster shadow-sm lg:col-span-8">
                    <div class="border-b border-sandstone px-6 py-4">
                        <h2 class="font-serif text-xl font-semibold text-obsidian">Food &amp; Beverage Categories ({{ $categories->count() }})</h2>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-sandstone text-left text-xs">
                            <thead class="bg-linen text-[10px] font-semibold uppercase tracking-wider text-obsidian/65">
                                <tr>
                                    <th data-serial-col class="w-14 px-4 py-3 font-mono">S.No.</th>
                                    <th class="px-4 py-3">Category</th>
                                    <th class="px-4 py-3">Meal Period &amp; Timings</th>
                                    <th class="px-4 py-3 text-right">Dishes</th>
                                    <th class="px-4 py-3 text-right">Sort</th>
                                    @if($isAdminOnly)
                                        <th class="px-4 py-3 text-right">Admin Actions</th>
                                    @endif
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-sandstone/70">
                                @forelse($categories as $cat)
                                    <tr wire:key="cat-tr-{{ $cat->id }}">
                                        <td data-serial-cell class="px-4 py-3 font-mono font-bold text-obsidian/65">{{ $loop->iteration }}</td>
                                        <td class="px-4 py-3">
                                            <div class="flex items-center gap-2.5">
                                                @if($cat->image_url)
                                                    <img src="{{ $cat->image_url }}" alt="{{ $cat->name }}" class="h-9 w-12 rounded-lg border border-sandstone object-cover">
                                                @endif
                                                <div>
                                                    <p class="font-semibold text-obsidian">{{ $cat->name }}</p>
                                                    @if($cat->description)
                                                        <p class="text-[10px] text-obsidian/60">{{ $cat->description }}</p>
                                                    @endif
                                                </div>
                                            </div>
                                        </td>
                                        <td class="px-4 py-3 font-mono text-[11px]">
                                            {{ strtoupper(str_replace('_', ' ', $cat->meal_period)) }}
                                            <span class="block font-sans text-[10px] text-obsidian/60">{{ $cat->timing_label ?: 'All Day' }}</span>
                                        </td>
                                        <td class="px-4 py-3 text-right font-mono font-bold">{{ $cat->items_count }}</td>
                                        <td class="px-4 py-3 text-right font-mono">{{ $cat->sort_order }}</td>
                                        @if($isAdminOnly)
                                            <td class="px-4 py-3 text-right">
                                                <div class="inline-flex items-center gap-1">
                                                    <button type="button" wire:click="openAdminModal('category', {{ $cat->id }}, 'view')" class="rounded-lg border border-sandstone bg-white px-2.5 py-1 text-[10px] font-semibold">View</button>
                                                    <button type="button" wire:click="openAdminModal('category', {{ $cat->id }}, 'edit')" class="rounded-lg bg-indigo-500/10 px-2.5 py-1 text-[10px] font-semibold text-indigo-800">Edit</button>
                                                    <button type="button" wire:click="deleteAdminEntity('category', {{ $cat->id }})" wire:confirm="Delete food category '{{ $cat->name }}'?" class="rounded-lg bg-rose-500/10 px-2.5 py-1 text-[10px] font-semibold text-rose-700">Delete</button>
                                                </div>
                                            </td>
                                        @endif
                                    </tr>
                                @empty
                                    <tr><td colspan="6" class="px-6 py-8 text-center text-obsidian/60">No food categories found.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="h-fit rounded-2xl border border-sandstone bg-alabaster p-5 shadow-sm lg:col-span-4">
                    <h2 class="font-serif text-xl font-semibold text-obsidian">Create Food Category</h2>
                    <form wire:submit="createFoodCategory" class="mt-4 space-y-3 text-xs">
                        <input type="text" wire:model="newCatName" placeholder="Category Name (e.g. Indian Breads & Roti) *" class="w-full rounded-xl border border-sandstone bg-linen px-3 py-2">
                        <div class="grid grid-cols-2 gap-2.5">
                            <select wire:model="newCatMealPeriod" class="rounded-xl border border-sandstone bg-linen px-3 py-2">
                                <option value="all_day">All Day</option>
                                <option value="breakfast">Breakfast</option>
                                <option value="lunch_dinner">Lunch &amp; Dinner</option>
                                <option value="poolside_bar">Poolside &amp; Coolers</option>
                                <option value="hostel_cafe">Hostel Café</option>
                                <option value="desserts">Desserts &amp; Tea</option>
                            </select>
                            <input type="number" min="0" wire:model="newCatSortOrder" placeholder="Sort Order" class="rounded-xl border border-sandstone bg-linen px-3 py-2 font-mono">
                        </div>
                        <input type="text" wire:model="newCatTiming" placeholder="Timings (e.g. 07:00 AM – 11:00 PM)" class="w-full rounded-xl border border-sandstone bg-linen px-3 py-2">
                        <textarea rows="2" wire:model="newCatDescription" placeholder="Short category note (optional)" class="w-full rounded-xl border border-sandstone bg-linen px-3 py-2"></textarea>
                        <div class="rounded-xl border border-dashed border-brass/50 bg-linen/70 p-3">
                            <label class="block text-[10px] font-bold uppercase tracking-wider text-obsidian/75">Category Cover Photo (Optional)</label>
                            <input type="file" wire:model="newCatPhoto" accept="image/*" class="mt-1 w-full text-[11px] text-obsidian">
                        </div>
                        <button type="submit" class="w-full rounded-xl bg-obsidian px-4 py-2.5 font-bold uppercase tracking-wider text-alabaster hover:bg-brass hover:text-obsidian">+ Create Food Category</button>
                    </form>
                </div>
            </div>

        @elseif($activeTab === 'tables')
            {{-- Physical Restaurant Tables Master (Create, Edit, Delete & Serial-Numbered Directory) --}}
            <div class="grid gap-6 lg:grid-cols-12">
                <div class="overflow-hidden rounded-2xl border border-sandstone bg-alabaster shadow-sm lg:col-span-8">
                    <div class="flex flex-wrap items-center justify-between gap-2 border-b border-sandstone px-6 py-4">
                        <div>
                            <h2 class="font-serif text-xl font-semibold text-obsidian">Restaurant Tables Master Directory ({{ $restaurantTables->count() }})</h2>
                            <p class="text-xs text-obsidian/65">Create, edit, activate/pause, or delete physical restaurant tables used in Table Booking &amp; Steward POS.</p>
                        </div>
                        @if($editingRestaurantTableId)
                            <button type="button" wire:click="resetRestaurantTableForm" class="rounded-xl border border-sandstone bg-white px-3 py-1.5 text-xs font-semibold text-obsidian hover:bg-linen">
                                Cancel Edit / + New Table
                            </button>
                        @endif
                    </div>
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-sandstone text-left text-xs">
                            <thead class="bg-linen text-[10px] font-semibold uppercase tracking-wider text-obsidian/65">
                                <tr>
                                    <th data-serial-col class="w-14 px-4 py-3 font-mono">S.No.</th>
                                    <th class="px-4 py-3">Table Code</th>
                                    <th class="px-4 py-3">Table Name &amp; Property</th>
                                    <th class="px-4 py-3">Seating Zone</th>
                                    <th class="px-4 py-3 text-right">Capacity</th>
                                    <th class="px-4 py-3 text-right">Min Spend</th>
                                    <th class="px-4 py-3 text-right">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-sandstone/70">
                                @forelse($restaurantTables as $rt)
                                    @php
                                        $poolBlocked = $rt->seating_zone === 'poolside_cabana' && $rt->property && ! $rt->property->hasSwimmingPool();
                                    @endphp
                                    <tr wire:key="master-tbl-{{ $rt->id }}" class="hover:bg-stone-warm/30">
                                        <td data-serial-cell class="px-4 py-3 font-mono font-bold text-obsidian/65">{{ $loop->iteration }}</td>
                                        <td class="px-4 py-3 font-mono font-semibold text-obsidian">{{ $rt->table_code }}</td>
                                        <td class="px-4 py-3 font-semibold text-obsidian">
                                            {{ $rt->name }}
                                            <span class="block text-[10px] font-normal text-obsidian/55">{{ $rt->property?->code }} — {{ $rt->property?->name }}</span>
                                        </td>
                                        <td class="px-4 py-3">
                                            <span class="rounded-lg bg-linen px-2 py-0.5 text-[10px] font-semibold uppercase text-obsidian/80">{{ str_replace('_', ' ', $rt->seating_zone) }}</span>
                                            @if($poolBlocked)
                                                <span class="mt-0.5 block text-[10px] font-semibold text-amber-burnt">Hidden (Pool Disabled)</span>
                                            @endif
                                        </td>
                                        <td class="px-4 py-3 text-right font-mono font-bold">{{ $rt->capacity }} pax</td>
                                        <td class="px-4 py-3 text-right font-mono">₹{{ number_format((float) $rt->min_spend, 0) }}</td>
                                        <td class="px-4 py-3 text-right">
                                            <div class="inline-flex flex-wrap items-center justify-end gap-1">
                                                <button type="button" wire:click="toggleRestaurantTableActive({{ $rt->id }})" class="rounded-lg px-2 py-1 text-[10px] font-semibold {{ $rt->is_active ? 'bg-emerald-deep/10 text-emerald-deep' : 'bg-stone-warm text-obsidian/65' }}">
                                                    {{ $rt->is_active ? 'Active' : 'Paused' }}
                                                </button>
                                                <button type="button" wire:click="editRestaurantTable({{ $rt->id }})" class="rounded-lg bg-indigo-500/10 px-2.5 py-1 text-[10px] font-semibold text-indigo-800 hover:bg-indigo-500/20">Edit</button>
                                                <button type="button" wire:click="deleteRestaurantTable({{ $rt->id }})" wire:confirm="Delete physical restaurant table {{ $rt->table_code }} ({{ $rt->name }})?" class="rounded-lg bg-rose-500/10 px-2.5 py-1 text-[10px] font-semibold text-rose-700 hover:bg-rose-500/20">Delete</button>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr><td colspan="7" class="px-6 py-8 text-center text-obsidian/60">No physical restaurant tables registered yet.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="h-fit rounded-2xl border border-sandstone bg-alabaster p-5 shadow-sm lg:col-span-4">
                    <h2 class="font-serif text-xl font-semibold text-obsidian">
                        {{ $editingRestaurantTableId ? 'Edit Restaurant Table' : 'Create Restaurant Table' }}
                    </h2>
                    <p class="mt-1 text-xs text-obsidian/65">Configure table number, seating zone, capacity, and minimum spend.</p>

                    <form wire:submit="saveRestaurantTable" class="mt-4 space-y-3 text-xs">
                        <div>
                            <label class="mb-1 block font-semibold text-obsidian/75">Property *</label>
                            <select wire:model.live="masterTablePropertyId" class="w-full rounded-xl border border-sandstone bg-linen px-3 py-2">
                                @foreach($properties as $prop)
                                    <option value="{{ $prop->id }}">{{ $prop->code }} — {{ $prop->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="grid grid-cols-2 gap-2.5">
                            <div>
                                <label class="mb-1 block font-semibold text-obsidian/75">Table Code *</label>
                                <input type="text" wire:model="masterTableCode" placeholder="MUK-T04" class="w-full rounded-xl border border-sandstone bg-linen px-3 py-2 font-mono uppercase">
                                @error('masterTableCode') <span class="text-[11px] text-rose-600">{{ $message }}</span> @enderror
                            </div>
                            <div>
                                <label class="mb-1 block font-semibold text-obsidian/75">Capacity (Covers) *</label>
                                <input type="number" min="1" max="40" wire:model="masterTableCapacity" class="w-full rounded-xl border border-sandstone bg-linen px-3 py-2 font-mono">
                            </div>
                        </div>
                        <div>
                            <label class="mb-1 block font-semibold text-obsidian/75">Table Name / Label *</label>
                            <input type="text" wire:model="masterTableName" placeholder="Courtyard Garden 4-Seater" class="w-full rounded-xl border border-sandstone bg-linen px-3 py-2">
                            @error('masterTableName') <span class="text-[11px] text-rose-600">{{ $message }}</span> @enderror
                        </div>
                        <div class="grid grid-cols-2 gap-2.5">
                            <div>
                                <label class="mb-1 block font-semibold text-obsidian/75">Seating Zone *</label>
                                <select wire:model="masterTableZone" class="w-full rounded-xl border border-sandstone bg-linen px-3 py-2">
                                    @foreach($seatingZones as $zk => $zl)
                                        <option value="{{ $zk }}">{{ $zl }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div>
                                <label class="mb-1 block font-semibold text-obsidian/75">Min Spend (₹)</label>
                                <input type="number" min="0" step="50" wire:model="masterTableMinSpend" class="w-full rounded-xl border border-sandstone bg-linen px-3 py-2 font-mono">
                            </div>
                        </div>
                        <label class="flex items-center gap-2 font-semibold text-obsidian">
                            <input type="checkbox" wire:model="masterTableActive" class="rounded text-emerald-deep">
                            <span>Table Active &amp; Bookable</span>
                        </label>
                        <button type="submit" class="w-full rounded-xl bg-obsidian px-4 py-2.5 font-bold uppercase tracking-wider text-alabaster hover:bg-brass hover:text-obsidian">
                            {{ $editingRestaurantTableId ? 'Save Table Changes' : '+ Add Restaurant Table' }}
                        </button>
                    </form>
                </div>
            </div>

            <div class="overflow-hidden rounded-2xl border border-sandstone bg-alabaster shadow-sm">
                <div class="border-b border-sandstone px-6 py-4">
                    <h2 class="font-serif text-xl font-semibold text-obsidian">Standalone &amp; In-House Restaurant Table Reservations</h2>
                </div>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-sandstone text-left text-xs">
                        <thead class="bg-linen text-[10px] font-semibold uppercase tracking-wider text-obsidian/65">
                            <tr>
                                <th data-serial-col class="w-14 px-4 py-3 font-mono">S.No.</th>
                                <th class="px-4 py-3">Code</th>
                                <th class="px-4 py-3">Guest &amp; Occasion</th>
                                <th class="px-4 py-3">Date &amp; Slot</th>
                                <th class="px-4 py-3">Seating Zone / Table</th>
                                <th class="px-4 py-3 text-right">Party</th>
                                <th class="px-4 py-3 text-right">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-sandstone/70">
                            @forelse($tableBookings as $tb)
                                <tr wire:key="tbl-row-{{ $tb->id }}">
                                    <td data-serial-cell class="px-4 py-3 font-mono font-bold text-obsidian/65">{{ $loop->iteration }}</td>
                                    <td class="px-4 py-3 font-mono font-semibold text-obsidian">{{ $tb->booking_code }}<span class="block text-[10px] text-obsidian/55">{{ $tb->property?->code }}</span></td>
                                    <td class="px-4 py-3 font-semibold text-obsidian">{{ $tb->guest_name }}<span class="block text-[10px] font-normal text-obsidian/60">{{ $tb->guest_phone }} {{ $tb->occasion ? '· '.$tb->occasion : '' }}</span></td>
                                    <td class="px-4 py-3 font-mono">{{ $tb->reservation_date?->toDateString() }} · {{ $tb->time_slot }}</td>
                                    <td class="px-4 py-3">{{ $tb->table?->name ?? ucfirst(str_replace('_', ' ', $tb->seating_zone)) }}</td>
                                    <td class="px-4 py-3 text-right font-mono font-bold">{{ $tb->party_size }}</td>
                                    <td class="px-4 py-3 text-right">
                                        <div class="inline-flex flex-wrap items-center justify-end gap-1">
                                            <span class="rounded-full bg-linen px-2 py-0.5 text-[10px] font-bold uppercase">{{ $tb->status }}</span>
                                            @if($tb->status === 'confirmed')
                                                <button type="button" wire:click="updateTableStatus({{ $tb->id }}, 'seated')" class="rounded-lg bg-emerald-deep px-2.5 py-1 text-[10px] font-semibold text-alabaster">Seat</button>
                                            @elseif($tb->status === 'seated')
                                                <button type="button" wire:click="updateTableStatus({{ $tb->id }}, 'completed')" class="rounded-lg bg-obsidian px-2.5 py-1 text-[10px] font-semibold text-alabaster">Complete</button>
                                            @endif
                                            @if($isAdminOnly)
                                                <button type="button" wire:click="openAdminModal('table', {{ $tb->id }}, 'view')" class="rounded-lg border border-sandstone bg-white px-2 py-1 text-[10px] font-semibold">View</button>
                                                <button type="button" wire:click="openAdminModal('table', {{ $tb->id }}, 'edit')" class="rounded-lg bg-indigo-500/10 px-2 py-1 text-[10px] font-semibold text-indigo-800">Edit</button>
                                                <button type="button" wire:click="deleteAdminEntity('table', {{ $tb->id }})" wire:confirm="Delete table booking {{ $tb->booking_code }}?" class="rounded-lg bg-rose-500/10 px-2 py-1 text-[10px] font-semibold text-rose-700">Delete</button>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="7" class="px-6 py-8 text-center text-obsidian/60">No table bookings found.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

        @elseif($activeTab === 'activities')
            {{-- Per-Property Swimming Pool Architecture Control --}}
            <div class="rounded-2xl border border-sandstone bg-alabaster p-5 shadow-sm">
                <div class="flex flex-col justify-between gap-2 sm:flex-row sm:items-center">
                    <div>
                        <p class="text-[10px] font-bold uppercase tracking-[0.2em] text-brass">Per-Property Swimming Pool Architecture</p>
                        <h2 class="font-serif text-lg font-semibold text-obsidian">Enable or Disable Swimming Pool Section by Property</h2>
                        <p class="text-xs text-obsidian/65">If a property does not have a swimming pool, disable it below to hide all Poolside Delivery, Cabana Seating, POS Pool Tab &amp; Pool Passes for that property.</p>
                    </div>
                </div>
                <div class="mt-3.5 grid gap-3 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach($properties as $prop)
                        <div class="flex items-center justify-between gap-3 rounded-2xl border border-sandstone bg-linen/80 px-4 py-3 text-xs">
                            <div class="min-w-0">
                                <p class="truncate font-semibold text-obsidian">{{ $prop->code }} — {{ $prop->name }}</p>
                                <p class="text-[11px] font-semibold {{ $prop->hasSwimmingPool() ? 'text-emerald-deep' : 'text-amber-burnt' }}">
                                    {{ $prop->hasSwimmingPool() ? '🏊 Pool Section Active' : '🚫 Pool Section Disabled' }}
                                </p>
                            </div>
                            <button
                                type="button"
                                wire:click="togglePropertySwimmingPool({{ $prop->id }})"
                                class="shrink-0 rounded-xl px-3 py-1.5 text-[11px] font-bold transition {{ $prop->hasSwimmingPool() ? 'border border-sandstone bg-white text-obsidian hover:bg-rose-50 hover:text-rose-700' : 'bg-emerald-deep text-alabaster hover:bg-obsidian' }}"
                            >
                                {{ $prop->hasSwimmingPool() ? 'Disable Pool' : 'Enable Pool' }}
                            </button>
                        </div>
                    @endforeach
                </div>
            </div>

            {{-- Property Activities Master (Create, Edit, Delete & Serial-Numbered Directory) --}}
            <div class="grid gap-6 lg:grid-cols-12">
                <div class="overflow-hidden rounded-2xl border border-sandstone bg-alabaster shadow-sm lg:col-span-8">
                    <div class="flex flex-wrap items-center justify-between gap-2 border-b border-sandstone px-6 py-4">
                        <div>
                            <h2 class="font-serif text-xl font-semibold text-obsidian">Activities &amp; Experiences Master ({{ $allPropertyActivities->count() }})</h2>
                            <p class="text-xs text-obsidian/65">Create, edit, or delete property experiences (Wellness Spa, Co-Work Pass, Swimming Pool, Heritage Walk, Yoga, etc.).</p>
                        </div>
                        @if($editingActivityMasterId)
                            <button type="button" wire:click="resetActivityMasterForm" class="rounded-xl border border-sandstone bg-white px-3 py-1.5 text-xs font-semibold text-obsidian hover:bg-linen">
                                Cancel Edit / + New Activity
                            </button>
                        @endif
                    </div>
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-sandstone text-left text-xs">
                            <thead class="bg-linen text-[10px] font-semibold uppercase tracking-wider text-obsidian/65">
                                <tr>
                                    <th data-serial-col class="w-14 px-4 py-3 font-mono">S.No.</th>
                                    <th class="px-4 py-3">Activity &amp; Zone</th>
                                    <th class="px-4 py-3">Property · Type</th>
                                    <th class="px-4 py-3">Slots &amp; Cap</th>
                                    <th class="px-4 py-3 text-right">Visitor / Guest ₹</th>
                                    <th class="px-4 py-3 text-right">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-sandstone/70">
                                @forelse($allPropertyActivities as $mAct)
                                    @php
                                        $actPoolHidden = $mAct->activity_type === 'swimming_pool' && $mAct->property && ! $mAct->property->hasSwimmingPool();
                                    @endphp
                                    <tr wire:key="master-act-{{ $mAct->id }}" class="hover:bg-stone-warm/30">
                                        <td data-serial-cell class="px-4 py-3 font-mono font-bold text-obsidian/65">{{ $loop->iteration }}</td>
                                        <td class="px-4 py-3">
                                            <p class="font-semibold text-obsidian">{{ $mAct->name }}</p>
                                            <p class="text-[10px] text-brass">{{ $mAct->code }} · {{ $mAct->zone_label }}</p>
                                            @if($actPoolHidden)
                                                <span class="mt-0.5 inline-block rounded bg-amber-burnt/15 px-1.5 py-0.5 text-[9px] font-bold uppercase text-amber-burnt">Hidden (Property Pool Disabled)</span>
                                            @endif
                                        </td>
                                        <td class="px-4 py-3">
                                            <span class="font-mono font-semibold text-obsidian">{{ $mAct->property?->code }}</span>
                                            <span class="block text-[10px] uppercase text-obsidian/60">{{ str_replace('_', ' ', $mAct->activity_type) }}</span>
                                        </td>
                                        <td class="px-4 py-3 font-mono text-[11px]">
                                            {{ count($mAct->slot_times_json ?? []) }} slots · {{ $mAct->capacity_per_slot }} pax
                                            <span class="block text-[10px] text-obsidian/55">{{ $mAct->duration_minutes }}m · {{ $mAct->operating_hours }}</span>
                                        </td>
                                        <td class="px-4 py-3 text-right font-mono">
                                            <span class="font-bold text-obsidian">₹{{ number_format((float) $mAct->price_per_person, 0) }}</span>
                                            <span class="block text-[10px] text-emerald-deep">Stay: {{ $mAct->checked_in_guest_price <= 0 ? 'FREE' : '₹'.number_format((float) $mAct->checked_in_guest_price, 0) }}</span>
                                        </td>
                                        <td class="px-4 py-3 text-right">
                                            <div class="inline-flex flex-wrap items-center justify-end gap-1">
                                                <button type="button" wire:click="togglePropertyActivityMaster({{ $mAct->id }})" class="rounded-lg px-2 py-1 text-[10px] font-semibold {{ $mAct->is_active ? 'bg-emerald-deep/10 text-emerald-deep' : 'bg-stone-warm text-obsidian/65' }}">
                                                    {{ $mAct->is_active ? 'Active' : 'Paused' }}
                                                </button>
                                                <button type="button" wire:click="editPropertyActivityMaster({{ $mAct->id }})" class="rounded-lg bg-indigo-500/10 px-2.5 py-1 text-[10px] font-semibold text-indigo-800 hover:bg-indigo-500/20">Edit</button>
                                                <button type="button" wire:click="deletePropertyActivityMaster({{ $mAct->id }})" wire:confirm="Delete activity '{{ $mAct->name }}'?" class="rounded-lg bg-rose-500/10 px-2.5 py-1 text-[10px] font-semibold text-rose-700 hover:bg-rose-500/20">Delete</button>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr><td colspan="6" class="px-6 py-8 text-center text-obsidian/60">No property activities configured yet.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="h-fit rounded-2xl border border-sandstone bg-alabaster p-5 shadow-sm lg:col-span-4">
                    <h2 class="font-serif text-xl font-semibold text-obsidian">
                        {{ $editingActivityMasterId ? 'Edit Property Activity' : 'Create Property Activity' }}
                    </h2>
                    <p class="mt-1 text-xs text-obsidian/65">Publish bookable wellness, heritage, co-work, or swimming pool slots.</p>

                    <form wire:submit="savePropertyActivityMaster" class="mt-4 space-y-2.5 text-xs">
                        <div class="grid grid-cols-2 gap-2.5">
                            <div>
                                <label class="mb-1 block font-semibold text-obsidian/75">Property *</label>
                                <select wire:model.live="masterActPropertyId" class="w-full rounded-xl border border-sandstone bg-linen px-3 py-2">
                                    @foreach($properties as $prop)
                                        <option value="{{ $prop->id }}">{{ $prop->code }} — {{ $prop->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div>
                                <label class="mb-1 block font-semibold text-obsidian/75">Activity Type *</label>
                                <select wire:model="masterActType" class="w-full rounded-xl border border-sandstone bg-linen px-3 py-2">
                                    <option value="wellness_spa">Wellness &amp; Spa</option>
                                    <option value="swimming_pool">Swimming Pool</option>
                                    <option value="coworking_pass">Co-Working Pass</option>
                                    <option value="heritage_tour">Heritage Walk / Tour</option>
                                    <option value="yoga_fitness">Yoga &amp; Fitness</option>
                                    <option value="cultural_evening">Cultural / Music Evening</option>
                                </select>
                            </div>
                        </div>
                        <div>
                            <label class="mb-1 block font-semibold text-obsidian/75">Activity Title *</label>
                            <input type="text" wire:model="masterActName" placeholder="Sunrise Courtyard Yoga & Herbal Tea" class="w-full rounded-xl border border-sandstone bg-linen px-3 py-2">
                            @error('masterActName') <span class="text-[11px] text-rose-600">{{ $message }}</span> @enderror
                        </div>
                        <div class="grid grid-cols-2 gap-2.5">
                            <input type="text" wire:model="masterActCode" placeholder="Code (auto if blank)" class="rounded-xl border border-sandstone bg-linen px-3 py-2 font-mono uppercase">
                            <input type="text" wire:model="masterActZone" placeholder="Zone / Spot Label" class="rounded-xl border border-sandstone bg-linen px-3 py-2">
                        </div>
                        <div class="grid grid-cols-3 gap-2">
                            <div>
                                <label class="mb-0.5 block text-[10px] font-semibold text-obsidian/65">Visitor ₹ *</label>
                                <input type="number" min="0" step="10" wire:model="masterActVisitorPrice" class="w-full rounded-xl border border-sandstone bg-linen px-2.5 py-2 font-mono">
                            </div>
                            <div>
                                <label class="mb-0.5 block text-[10px] font-semibold text-obsidian/65">Resident ₹ *</label>
                                <input type="number" min="0" step="10" wire:model="masterActResidentPrice" class="w-full rounded-xl border border-sandstone bg-linen px-2.5 py-2 font-mono">
                            </div>
                            <div>
                                <label class="mb-0.5 block text-[10px] font-semibold text-obsidian/65">GST %</label>
                                <input type="number" min="0" max="28" wire:model="masterActTaxRate" class="w-full rounded-xl border border-sandstone bg-linen px-2.5 py-2 font-mono">
                            </div>
                        </div>
                        <div class="grid grid-cols-3 gap-2">
                            <div>
                                <label class="mb-0.5 block text-[10px] font-semibold text-obsidian/65">Duration (m)</label>
                                <input type="number" min="10" max="720" wire:model="masterActDuration" class="w-full rounded-xl border border-sandstone bg-linen px-2.5 py-2 font-mono">
                            </div>
                            <div>
                                <label class="mb-0.5 block text-[10px] font-semibold text-obsidian/65">Cap / Slot</label>
                                <input type="number" min="1" max="200" wire:model="masterActCapacity" class="w-full rounded-xl border border-sandstone bg-linen px-2.5 py-2 font-mono">
                            </div>
                            <div>
                                <label class="mb-0.5 block text-[10px] font-semibold text-obsidian/65">Hours</label>
                                <input type="text" wire:model="masterActHours" class="w-full rounded-xl border border-sandstone bg-linen px-2.5 py-2">
                            </div>
                        </div>
                        <div>
                            <label class="mb-0.5 block text-[10px] font-semibold text-obsidian/65">Time Slots (comma-separated)</label>
                            <input type="text" wire:model="masterActSlotsCsv" placeholder="07:00 AM, 10:30 AM, 04:30 PM, 06:30 PM" class="w-full rounded-xl border border-sandstone bg-linen px-3 py-2 font-mono text-[11px]">
                        </div>
                        <textarea rows="2" wire:model="masterActDescription" placeholder="Experience highlights & inclusions..." class="w-full rounded-xl border border-sandstone bg-linen px-3 py-2"></textarea>
                        <div class="flex flex-wrap gap-4 pt-1">
                            <label class="flex items-center gap-1.5 font-semibold text-obsidian">
                                <input type="checkbox" wire:model="masterActActive" class="rounded text-emerald-deep"> Active
                            </label>
                            <label class="flex items-center gap-1.5 font-semibold text-obsidian">
                                <input type="checkbox" wire:model="masterActFeatured" class="rounded text-emerald-deep"> Featured
                            </label>
                        </div>
                        <button type="submit" class="w-full rounded-xl bg-obsidian px-4 py-2.5 font-bold uppercase tracking-wider text-alabaster hover:bg-brass hover:text-obsidian">
                            {{ $editingActivityMasterId ? 'Save Activity Changes' : '+ Create Activity' }}
                        </button>
                    </form>
                </div>
            </div>

            <div class="grid gap-6 lg:grid-cols-12">
                <div class="overflow-hidden rounded-2xl border border-sandstone bg-alabaster shadow-sm lg:col-span-8">
                    <div class="border-b border-sandstone px-6 py-4">
                        <h2 class="font-serif text-xl font-semibold text-obsidian">Swimming Pool &amp; Sanctuary Activity Passes</h2>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-sandstone text-left text-xs">
                            <thead class="bg-linen text-[10px] font-semibold uppercase tracking-wider text-obsidian/65">
                                <tr>
                                    <th data-serial-col class="w-14 px-4 py-3 font-mono">S.No.</th>
                                    <th class="px-4 py-3">Pass #</th>
                                    <th class="px-4 py-3">Activity &amp; Zone</th>
                                    <th class="px-4 py-3">Guest</th>
                                    <th class="px-4 py-3">Slot</th>
                                    <th class="px-4 py-3 text-right">Amount</th>
                                    <th class="px-4 py-3 text-right">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-sandstone/70">
                                @forelse($activityBookings as $ab)
                                    <tr wire:key="act-row-{{ $ab->id }}">
                                        <td data-serial-cell class="px-4 py-3 font-mono font-bold text-obsidian/65">{{ $loop->iteration }}</td>
                                        <td class="px-4 py-3 font-mono font-semibold text-obsidian">{{ $ab->pass_number }}<span class="block text-[10px] text-obsidian/55">{{ $ab->property?->code }}</span></td>
                                        <td class="px-4 py-3 font-semibold text-obsidian">{{ $ab->activity?->name }}<span class="block text-[10px] font-normal text-brass">{{ $ab->zone_spot_label }}</span></td>
                                        <td class="px-4 py-3">{{ $ab->guest_name }} ({{ $ab->participants }}p)</td>
                                        <td class="px-4 py-3 font-mono">{{ $ab->activity_date?->toDateString() }} · {{ $ab->time_slot }}</td>
                                        <td class="px-4 py-3 text-right font-mono font-semibold">₹{{ number_format($ab->total_amount, 0) }}</td>
                                        <td class="px-4 py-3 text-right">
                                            <div class="inline-flex flex-wrap items-center justify-end gap-1">
                                                <span class="rounded-full bg-linen px-2 py-0.5 text-[10px] font-bold uppercase">{{ $ab->status }}</span>
                                                @if($ab->status === 'confirmed')
                                                    <button type="button" wire:click="updateActivityPassStatus({{ $ab->id }}, 'checked_in')" class="rounded-lg bg-emerald-deep px-2.5 py-1 text-[10px] font-semibold text-alabaster">Check-In</button>
                                                @endif
                                                @if($isAdminOnly)
                                                    <button type="button" wire:click="openAdminModal('activity_pass', {{ $ab->id }}, 'view')" class="rounded-lg border border-sandstone bg-white px-2 py-1 text-[10px] font-semibold">View</button>
                                                    <button type="button" wire:click="openAdminModal('activity_pass', {{ $ab->id }}, 'edit')" class="rounded-lg bg-indigo-500/10 px-2 py-1 text-[10px] font-semibold text-indigo-800">Edit</button>
                                                    <button type="button" wire:click="deleteAdminEntity('activity_pass', {{ $ab->id }})" wire:confirm="Delete pass {{ $ab->pass_number }}?" class="rounded-lg bg-rose-500/10 px-2 py-1 text-[10px] font-semibold text-rose-700">Delete</button>
                                                @endif
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr><td colspan="7" class="px-6 py-8 text-center text-obsidian/60">No activity passes issued yet.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="h-fit rounded-2xl border border-sandstone bg-alabaster p-5 shadow-sm lg:col-span-4">
                    <h2 class="font-serif text-xl font-semibold text-obsidian">Issue Pool / Activity Pass</h2>
                    <form wire:submit="bookStaffActivityPass" class="mt-4 space-y-3 text-xs">
                        <div>
                            <label class="mb-1 block font-semibold text-obsidian/75">Activity / Swimming Pool</label>
                            <select wire:model="actId" class="w-full rounded-xl border border-sandstone bg-linen px-3 py-2">
                                @foreach($activities as $act)
                                    <option value="{{ $act->id }}">{{ $act->property?->code }} — {{ $act->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="mb-1 block font-semibold text-obsidian/75">Checked-In / Confirmed Stay (Optional)</label>
                            <select wire:model="actStayBookingId" class="w-full rounded-xl border border-sandstone bg-linen px-3 py-2">
                                <option value="">External Day Visitor</option>
                                @foreach($activeStays as $st)
                                    <option value="{{ $st->id }}">{{ $st->booking_number }} · {{ $st->guest?->full_name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="grid grid-cols-2 gap-2.5">
                            <input type="date" wire:model="actDate" class="rounded-xl border border-sandstone bg-linen px-3 py-2 font-mono">
                            <input type="text" wire:model="actSlot" placeholder="04:30 PM" class="rounded-xl border border-sandstone bg-linen px-3 py-2 font-mono">
                        </div>
                        <div class="grid grid-cols-2 gap-2.5">
                            <input type="number" min="1" max="20" wire:model="actParticipants" class="rounded-xl border border-sandstone bg-linen px-3 py-2 font-mono" placeholder="Guests">
                            <select wire:model="actPaymentMode" class="rounded-xl border border-sandstone bg-linen px-3 py-2">
                                <option value="post_to_folio">Post to Room Folio</option>
                                <option value="upi">UPI Paid</option>
                                <option value="pay_at_desk">Pay at Desk</option>
                            </select>
                        </div>
                        <div class="grid grid-cols-2 gap-2.5">
                            <input type="text" wire:model="actGuestName" placeholder="Guest Name (if walk-in)" class="rounded-xl border border-sandstone bg-linen px-3 py-2">
                            <input type="text" wire:model="actGuestPhone" placeholder="Phone" class="rounded-xl border border-sandstone bg-linen px-3 py-2 font-mono">
                        </div>
                        <button type="submit" class="w-full rounded-xl bg-emerald-deep px-4 py-2.5 font-bold uppercase tracking-wider text-alabaster hover:bg-obsidian">Issue Activity Pass ✓</button>
                    </form>
                </div>
            </div>

        @elseif($activeTab === 'reports' && $report)
            @php $mk = $report['kpis']; @endphp
            <div class="flex flex-wrap items-center justify-between gap-3">
                <div class="flex flex-wrap items-center gap-2 text-xs">
                    <input type="date" wire:model.live="fromDate" class="rounded-xl border border-sandstone bg-alabaster px-3 py-2 font-mono">
                    <span>to</span>
                    <input type="date" wire:model.live="toDate" class="rounded-xl border border-sandstone bg-alabaster px-3 py-2 font-mono">
                </div>
                <button type="button" wire:click="exportModuleReportCsv" class="rounded-xl bg-obsidian px-4 py-2 text-xs font-semibold text-alabaster hover:bg-brass hover:text-obsidian">
                    Export Module Detailed CSV ↓
                </button>
            </div>

            <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-5">
                <div class="rounded-2xl border border-sandstone bg-alabaster p-4">
                    <span class="text-[10px] font-semibold uppercase tracking-wider text-obsidian/55">Module Combined Gross</span>
                    <p class="mt-1 font-mono text-2xl font-bold text-obsidian">₹{{ number_format($mk['combined_module_revenue'], 0) }}</p>
                    <span class="text-[10px] text-obsidian/60">GST Collected ₹{{ number_format($mk['combined_module_tax'], 0) }}</span>
                </div>
                <div class="rounded-2xl border border-sandstone bg-alabaster p-4">
                    <span class="text-[10px] font-semibold uppercase tracking-wider text-obsidian/55">F&amp;B Revenue ({{ $mk['orders_count'] }})</span>
                    <p class="mt-1 font-mono text-2xl font-bold text-emerald-deep">₹{{ number_format($mk['fnb_revenue'], 0) }}</p>
                    <span class="text-[10px] text-obsidian/60">Folio-Posted ₹{{ number_format($mk['folio_posted_fnb'], 0) }}</span>
                </div>
                <div class="rounded-2xl border border-sandstone bg-alabaster p-4">
                    <span class="text-[10px] font-semibold uppercase tracking-wider text-obsidian/55">Room / Poolside Delivery</span>
                    <p class="mt-1 font-mono text-xl font-bold text-obsidian">₹{{ number_format($mk['room_pod_delivery_revenue'] + $mk['pool_activity_delivery_revenue'], 0) }}</p>
                    <span class="text-[10px] text-obsidian/60">Pool/Act: ₹{{ number_format($mk['pool_activity_delivery_revenue'], 0) }}</span>
                </div>
                <div class="rounded-2xl border border-sandstone bg-alabaster p-4">
                    <span class="text-[10px] font-semibold uppercase tracking-wider text-obsidian/55">Table Reservations</span>
                    <p class="mt-1 font-mono text-2xl font-bold text-obsidian">{{ $mk['table_bookings_count'] }}</p>
                    <span class="text-[10px] text-obsidian/60">{{ $mk['table_covers'] }} total dining covers</span>
                </div>
                <div class="rounded-2xl border border-sandstone bg-obsidian p-4 text-alabaster">
                    <span class="text-[10px] font-semibold uppercase tracking-wider text-brass-light">Pool &amp; Activities ({{ $mk['activity_passes_count'] }})</span>
                    <p class="mt-1 font-mono text-2xl font-bold">₹{{ number_format($mk['activity_revenue'], 0) }}</p>
                    <span class="text-[10px] text-alabaster/65">{{ $mk['activity_participants'] }} guests hosted</span>
                </div>
            </div>

            <div class="grid gap-6 lg:grid-cols-2">
                <div class="rounded-2xl border border-sandstone bg-alabaster p-5 shadow-sm">
                    <h2 class="font-serif text-lg font-semibold text-obsidian">Revenue by Dining &amp; Delivery Zone</h2>
                    <div class="mt-3 space-y-2 text-xs">
                        @forelse($report['zone_breakdown'] as $zb)
                            <div class="flex items-center justify-between rounded-xl bg-linen px-3.5 py-2.5">
                                <div>
                                    <p class="font-semibold text-obsidian">{{ $zb['label'] }}</p>
                                    <p class="text-[10px] text-obsidian/60">{{ $zb['orders_count'] }} order(s) · {{ $zb['folio_count'] }} Folio-posted</p>
                                </div>
                                <span class="font-mono font-bold text-emerald-deep">₹{{ number_format($zb['revenue'], 2) }}</span>
                            </div>
                        @empty
                            <p class="text-obsidian/60">No zone orders recorded in date window.</p>
                        @endforelse
                    </div>
                </div>

                <div class="rounded-2xl border border-sandstone bg-alabaster p-5 shadow-sm">
                    <h2 class="font-serif text-lg font-semibold text-obsidian">Swimming Pool &amp; Activity Utilization</h2>
                    <div class="mt-3 space-y-2 text-xs">
                        @forelse($report['activity_utilization'] as $au)
                            <div class="flex items-center justify-between rounded-xl bg-linen px-3.5 py-2.5">
                                <div>
                                    <p class="font-semibold text-obsidian">{{ $au['activity_name'] }}</p>
                                    <p class="text-[10px] text-obsidian/60">{{ $au['property_code'] }} · {{ $au['bookings_count'] }} passes · {{ $au['participants'] }} guests</p>
                                </div>
                                <span class="font-mono font-bold text-obsidian">₹{{ number_format($au['revenue'], 2) }}</span>
                            </div>
                        @empty
                            <p class="text-obsidian/60">No activity bookings in date window.</p>
                        @endforelse
                    </div>
                </div>
            </div>
        @endif

        {{-- Admin-Only View / Edit Modal for Orders, Dishes, Categories, Tables & Activity Passes --}}
        @if($showAdminModal && $isAdminOnly)
            <div wire:key="dining-admin-modal" data-modal-root="true" class="fixed inset-0 z-[85] flex items-center justify-center bg-midnight/65 p-4 backdrop-blur-sm">
                <div wire:key="dining-admin-modal-card" class="max-h-[92vh] w-full max-w-xl overflow-y-auto rounded-3xl border border-sandstone bg-alabaster p-6 shadow-2xl">
                    <div class="flex items-start justify-between gap-4 border-b border-sandstone pb-4">
                        <div>
                            <span class="rounded-full bg-brass/20 px-3 py-1 text-[10px] font-bold uppercase tracking-widest text-obsidian">
                                Admin {{ strtoupper($modalMode) }} · {{ strtoupper(str_replace('_', ' ', $modalEntity)) }}
                            </span>
                            <h3 class="mt-2 font-serif text-2xl font-semibold text-obsidian">{{ $editFieldOne }}</h3>
                        </div>
                        <button type="button" wire:click="closeAdminModal" class="rounded-xl border border-sandstone px-3 py-1.5 text-xs font-semibold hover:bg-linen">✕</button>
                    </div>

                    @if(! empty($modalSnapshot['Image']))
                        <div class="mt-4 overflow-hidden rounded-2xl border border-sandstone bg-obsidian">
                            <img src="{{ $modalSnapshot['Image'] }}" alt="{{ $editFieldOne }}" class="h-44 w-full object-cover">
                        </div>
                    @endif

                    <div class="mt-4 space-y-2 rounded-2xl border border-sandstone bg-linen p-4 text-xs">
                        @foreach($modalSnapshot as $k => $v)
                            @if($k !== 'Image')
                                <div class="flex items-start justify-between gap-4 border-b border-sandstone/40 pb-1.5 last:border-0 last:pb-0">
                                    <span class="font-semibold text-obsidian/65">{{ $k }}</span>
                                    <span class="text-right font-mono font-semibold text-obsidian">{{ $v }}</span>
                                </div>
                            @endif
                        @endforeach
                    </div>

                    @if($modalMode === 'edit')
                        <form wire:submit="saveAdminModal" class="mt-4 space-y-3 border-t border-sandstone pt-4 text-xs">
                            @if($modalEntity === 'dish')
                                <div class="grid grid-cols-2 gap-2.5">
                                    <div>
                                        <label class="mb-1 block font-semibold">Dish Name *</label>
                                        <input type="text" wire:model="editFieldOne" class="w-full rounded-xl border border-sandstone bg-white px-3 py-2">
                                    </div>
                                    <div>
                                        <label class="mb-1 block font-semibold">Category</label>
                                        <select wire:model="editCategoryField" class="w-full rounded-xl border border-sandstone bg-white px-3 py-2">
                                            @foreach($categories as $c)
                                                <option value="{{ $c->id }}">{{ $c->name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="grid grid-cols-3 gap-2.5">
                                    <div>
                                        <label class="mb-1 block font-semibold">Dietary</label>
                                        <select wire:model="editFieldTwo" class="w-full rounded-xl border border-sandstone bg-white px-3 py-2">
                                            <option value="veg">Pure Veg</option>
                                            <option value="non_veg">Non-Veg</option>
                                            <option value="egg">Eggetarian</option>
                                            <option value="vegan">Vegan</option>
                                            <option value="jain">Jain</option>
                                        </select>
                                    </div>
                                    <div>
                                        <label class="mb-1 block font-semibold">Base Price ₹</label>
                                        <input type="number" step="1" wire:model="editPriceField" class="w-full rounded-xl border border-sandstone bg-white px-3 py-2 font-mono">
                                    </div>
                                    <div>
                                        <label class="mb-1 block font-semibold">GST %</label>
                                        <input type="number" step="1" wire:model="editTaxField" class="w-full rounded-xl border border-sandstone bg-white px-3 py-2 font-mono">
                                    </div>
                                </div>
                                <div>
                                    <label class="mb-1 block font-semibold">Variants (Name:Price, comma separated)</label>
                                    <input type="text" wire:model="editVariantsSpec" placeholder="Tawa Roti:30, Butter Roti:40, Ghee Roti:50" class="w-full rounded-xl border border-sandstone bg-white px-3 py-2 font-mono text-[11px]">
                                </div>
                                <div>
                                    <label class="mb-1 block font-semibold">Stuffings / Add-Ons (Name:Extra₹, comma separated)</label>
                                    <input type="text" wire:model="editAddonsSpec" placeholder="Extra Cheese:20, Paneer Stuffing:35" class="w-full rounded-xl border border-sandstone bg-white px-3 py-2 font-mono text-[11px]">
                                </div>
                                <div>
                                    <label class="mb-1 block font-semibold">Replace Dish Image (Optional)</label>
                                    <input wire:key="dining-dish-photo-upload-input" type="file" wire:model="editPhotoUpload" accept="image/*" class="w-full text-[11px]">
                                </div>
                                <label class="flex items-center gap-2 font-semibold"><input type="checkbox" wire:model="editActiveFlag"> Dish Available on Menu</label>
                            @elseif($modalEntity === 'category')
                                <div class="grid grid-cols-2 gap-2.5">
                                    <div>
                                        <label class="mb-1 block font-semibold">Category Name *</label>
                                        <input type="text" wire:model="editFieldOne" class="w-full rounded-xl border border-sandstone bg-white px-3 py-2">
                                    </div>
                                    <div>
                                        <label class="mb-1 block font-semibold">Sort Order</label>
                                        <input type="number" wire:model="editPriceField" class="w-full rounded-xl border border-sandstone bg-white px-3 py-2 font-mono">
                                    </div>
                                </div>
                                <div class="grid grid-cols-2 gap-2.5">
                                    <input type="text" wire:model="editFieldTwo" placeholder="Meal Period" class="rounded-xl border border-sandstone bg-white px-3 py-2">
                                    <input type="text" wire:model="editFieldThree" placeholder="Timings" class="rounded-xl border border-sandstone bg-white px-3 py-2">
                                </div>
                                <div>
                                    <label class="mb-1 block font-semibold">Category Photo (Optional)</label>
                                    <input wire:key="dining-category-photo-upload-input" type="file" wire:model="editPhotoUpload" accept="image/*" class="w-full text-[11px]">
                                </div>
                                <label class="flex items-center gap-2 font-semibold"><input type="checkbox" wire:model="editActiveFlag"> Category Active</label>
                            @else
                                <div class="grid grid-cols-2 gap-2.5">
                                    <div>
                                        <label class="mb-1 block font-semibold">Guest Name</label>
                                        <input type="text" wire:model="editFieldOne" class="w-full rounded-xl border border-sandstone bg-white px-3 py-2">
                                    </div>
                                    <div>
                                        <label class="mb-1 block font-semibold">{{ $modalEntity === 'order' ? 'Delivery Location' : 'Time Slot' }}</label>
                                        <input type="text" wire:model="editFieldTwo" class="w-full rounded-xl border border-sandstone bg-white px-3 py-2">
                                    </div>
                                </div>
                                <div class="grid grid-cols-2 gap-2.5">
                                    <div>
                                        <label class="mb-1 block font-semibold">{{ $modalEntity === 'order' ? 'Steward' : 'Guests / Party' }}</label>
                                        <input type="text" wire:model="editFieldThree" class="w-full rounded-xl border border-sandstone bg-white px-3 py-2">
                                    </div>
                                    <div>
                                        <label class="mb-1 block font-semibold">Status</label>
                                        <input type="text" wire:model="editStatusField" class="w-full rounded-xl border border-sandstone bg-white px-3 py-2 font-mono">
                                    </div>
                                </div>
                            @endif

                            <div>
                                <label class="mb-1 block font-semibold">Notes / Description</label>
                                <textarea rows="2" wire:model="editNotesField" class="w-full rounded-xl border border-sandstone bg-white px-3 py-2"></textarea>
                            </div>

                            <div class="flex items-center justify-between pt-2">
                                <button type="button" wire:click="deleteAdminEntity('{{ $modalEntity }}', {{ $modalId }})" wire:confirm="Delete this record permanently?" class="rounded-xl bg-rose-500/15 px-4 py-2 font-semibold text-rose-700">Delete</button>
                                <div class="flex gap-2">
                                    <button type="button" wire:click="closeAdminModal" class="rounded-xl border border-sandstone px-4 py-2 font-semibold">Cancel</button>
                                    <button type="submit" class="rounded-xl bg-obsidian px-5 py-2 font-semibold text-alabaster hover:bg-brass hover:text-obsidian">Save Changes</button>
                                </div>
                            </div>
                        </form>
                    @else
                        <div class="mt-4 flex items-center justify-between border-t border-sandstone pt-4 text-xs">
                            <button type="button" wire:click="openAdminModal('{{ $modalEntity }}', {{ $modalId }}, 'edit')" class="rounded-xl bg-indigo-600 px-4 py-2 font-semibold text-white">Switch to Edit</button>
                            <button type="button" wire:click="closeAdminModal" class="rounded-xl border border-sandstone px-4 py-2 font-semibold">Close</button>
                        </div>
                    @endif
                </div>
            </div>
        @endif
    @endif
</div>
