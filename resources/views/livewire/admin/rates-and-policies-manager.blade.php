<div class="space-y-8">
    <div class="flex flex-col justify-between gap-4 border-b border-sandstone pb-5 sm:flex-row sm:items-end">
        <div>
            <p class="text-[11px] font-semibold uppercase tracking-[0.22em] text-brass">Dynamic Pricing & Compliance</p>
            <h1 class="mt-1 font-serif text-3xl font-semibold text-obsidian">Rate Plans, Seasonal Rules, Coupons & GST</h1>
            <p class="mt-1 text-sm text-obsidian/70">Configure meal plans, festive/weekend tariffs, promo codes, and database-driven GST tax slabs.</p>
        </div>

        <select wire:model.live="propertyId" class="rounded-xl border border-sandstone bg-alabaster px-3.5 py-2 text-xs font-semibold text-obsidian focus:border-brass focus:outline-none">
            @foreach($properties as $prop)
                <option value="{{ $prop->id }}">{{ $prop->code }} — {{ $prop->name }}</option>
            @endforeach
        </select>
    </div>

    @if($flashMessage)
        <div class="rounded-2xl border border-emerald-deep/25 bg-emerald-deep/10 px-4 py-3 text-sm font-medium text-emerald-deep">{{ $flashMessage }}</div>
    @endif

    <div class="grid gap-8 lg:grid-cols-12">
        {{-- Left Column: Lists --}}
        <div class="space-y-6 lg:col-span-7">
            <div class="rounded-2xl border border-sandstone bg-alabaster p-5 shadow-sm">
                <h2 class="font-serif text-lg font-semibold text-obsidian">Active Rate Plans ({{ $ratePlans->count() }})</h2>
                <div class="mt-3 space-y-2.5 text-xs" data-js-list data-page-size="5" data-pager-key="rates-plans">
                    @forelse($ratePlans as $rp)
                        <div class="flex items-center justify-between rounded-xl border border-sandstone/80 bg-linen px-4 py-3">
                            <div>
                                <p class="font-semibold text-obsidian">{{ $rp->name }} <span class="ml-1 font-mono text-[11px] text-brass">({{ $rp->code }})</span></p>
                                <p class="text-obsidian/65">Meal: {{ strtoupper($rp->meal_plan) }} · Deposit: {{ $rp->deposit_percentage }}%</p>
                            </div>
                            <span class="font-mono font-semibold text-obsidian">
                                {{ $rp->adjustment_value >= 0 ? '+' : '' }}{{ $rp->adjustment_value }}{{ $rp->adjustment_type === 'percentage' ? '%' : '₹' }}
                            </span>
                        </div>
                    @empty
                        <p class="text-obsidian/60">No custom rate plans configured for this property.</p>
                    @endforelse
                </div>
            </div>

            <div class="rounded-2xl border border-sandstone bg-alabaster p-5 shadow-sm">
                <h2 class="font-serif text-lg font-semibold text-obsidian">Seasonal Overrides & Blackouts ({{ $seasonalRates->count() }})</h2>
                <div class="mt-3 space-y-2.5 text-xs" data-js-list data-page-size="5" data-pager-key="rates-seasons">
                    @forelse($seasonalRates as $sr)
                        <div class="flex items-center justify-between rounded-xl border border-sandstone/80 bg-linen px-4 py-3">
                            <div>
                                <p class="font-semibold text-obsidian">{{ $sr->name }}</p>
                                <p class="font-mono text-[11px] text-obsidian/65">
                                    {{ $sr->start_date->format('d M') }} → {{ $sr->end_date->format('d M Y') }} · {{ $sr->roomType?->name ?? 'All Categories' }}
                                </p>
                            </div>
                            <span class="rounded-lg px-2.5 py-1 font-mono text-[11px] font-semibold {{ $sr->is_closed ? 'bg-amber-burnt/15 text-amber-burnt' : 'bg-stone-warm text-obsidian' }}">
                                {{ $sr->is_closed ? 'CLOSED (STOP SELL)' : "{$sr->override_type}: {$sr->override_value}" }}
                            </span>
                        </div>
                    @empty
                        <p class="text-obsidian/60">No seasonal overrides active.</p>
                    @endforelse
                </div>
            </div>

            <div class="rounded-2xl border border-sandstone bg-alabaster p-5 shadow-sm">
                <h2 class="font-serif text-lg font-semibold text-obsidian">Promo Coupons & Cancellation Policies</h2>
                <div class="mt-3 space-y-2 text-xs" data-js-list data-page-size="5" data-pager-key="rates-coupons">
                    @foreach($coupons as $cp)
                        <div class="flex items-center justify-between rounded-xl border border-sandstone/80 bg-linen px-4 py-2.5">
                            <div>
                                <span class="font-mono font-bold text-obsidian">{{ $cp->code }}</span>
                                <span class="ml-2 text-obsidian/70">{{ $cp->title }} ({{ $cp->discount_value }}{{ $cp->discount_type === 'percentage' ? '%' : '₹' }} off, min ₹{{ $cp->min_booking_amount }})</span>
                            </div>
                            <button type="button" wire:click="toggleCoupon({{ $cp->id }})" class="rounded-lg border border-sandstone px-2.5 py-1 font-semibold {{ $cp->is_active ? 'text-emerald-deep' : 'text-amber-burnt' }}">
                                {{ $cp->is_active ? 'Active' : 'Paused' }}
                            </button>
                        </div>
                    @endforeach
                </div>
                <div class="mt-4 border-t border-sandstone/60 pt-3">
                    <p class="text-[11px] font-semibold uppercase tracking-wider text-obsidian/55">Cancellation Policies</p>
                    <div class="mt-2 space-y-1.5 text-xs">
                        @foreach($policies as $pol)
                            <p class="text-obsidian/80"><strong>{{ $pol->name }}</strong> — Free cancellation up to {{ $pol->free_cancellation_hours }}h prior; {{ $pol->penalty_type }} ({{ $pol->penalty_value }}).</p>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>

        {{-- Right Column: Forms + GST Slabs --}}
        <div class="space-y-6 lg:col-span-5">
            <div class="rounded-2xl border border-sandstone bg-alabaster p-5 shadow-sm">
                <h3 class="font-serif text-lg font-semibold text-obsidian">Configurable India GST Tariff Slabs</h3>
                <p class="mt-1 text-[11px] text-obsidian/65">Updates apply dynamically to quotes, CGST/SGST vs IGST calculation, and tax invoices.</p>
                <form wire:submit="saveTaxProfile" class="mt-3 space-y-3 text-xs">
                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="mb-1 block text-obsidian/70">Exempt Max Tariff (₹)</label>
                            <input type="number" wire:model="tier1Max" class="w-full rounded-xl border border-sandstone bg-linen px-3 py-2 font-mono">
                        </div>
                        <div>
                            <label class="mb-1 block text-obsidian/70">Tier 1 GST %</label>
                            <input type="number" step="0.5" wire:model="tier1Rate" class="w-full rounded-xl border border-sandstone bg-linen px-3 py-2 font-mono">
                        </div>
                        <div>
                            <label class="mb-1 block text-obsidian/70">Mid Slab Max (₹)</label>
                            <input type="number" wire:model="tier2Max" class="w-full rounded-xl border border-sandstone bg-linen px-3 py-2 font-mono">
                        </div>
                        <div>
                            <label class="mb-1 block text-obsidian/70">Mid Slab GST %</label>
                            <input type="number" step="0.5" wire:model="tier2Rate" class="w-full rounded-xl border border-sandstone bg-linen px-3 py-2 font-mono">
                        </div>
                    </div>
                    <div>
                        <label class="mb-1 block text-obsidian/70">Luxury Slab GST % (Above ₹{{ $tier2Max }})</label>
                        <input type="number" step="0.5" wire:model="tier3Rate" class="w-full rounded-xl border border-sandstone bg-linen px-3 py-2 font-mono">
                    </div>
                    <button type="submit" class="w-full rounded-xl bg-obsidian px-4 py-2.5 font-semibold text-alabaster hover:bg-brass hover:text-obsidian">
                        Save GST Slabs
                    </button>
                </form>
            </div>

            <div class="rounded-2xl border border-sandstone bg-alabaster p-5 shadow-sm">
                <h3 class="font-serif text-lg font-semibold text-obsidian">Add Rate Plan</h3>
                <form wire:submit="createRatePlan" class="mt-3 space-y-3 text-xs">
                    <div class="grid grid-cols-2 gap-3">
                        <input type="text" wire:model="rpCode" placeholder="Code (e.g. CP)" class="rounded-xl border border-sandstone bg-linen px-3 py-2 font-mono uppercase">
                        <select wire:model="rpMealPlan" class="rounded-xl border border-sandstone bg-linen px-3 py-2">
                            <option value="room_only">Room Only (EP)</option>
                            <option value="cp">Breakfast Included (CP)</option>
                            <option value="map">Half Board (MAP)</option>
                        </select>
                    </div>
                    <input type="text" wire:model="rpName" placeholder="Plan Name (e.g. Bed & Bengali Breakfast)" class="w-full rounded-xl border border-sandstone bg-linen px-3 py-2">
                    <div class="grid grid-cols-3 gap-2">
                        <select wire:model="rpAdjType" class="rounded-xl border border-sandstone bg-linen px-2 py-2">
                            <option value="percentage">% Adj</option>
                            <option value="fixed">₹ Fixed</option>
                        </select>
                        <input type="number" step="1" wire:model="rpAdjValue" placeholder="Adj Value" class="rounded-xl border border-sandstone bg-linen px-2.5 py-2 font-mono">
                        <input type="number" step="5" wire:model="rpDepositPct" placeholder="Deposit %" class="rounded-xl border border-sandstone bg-linen px-2.5 py-2 font-mono">
                    </div>
                    <button type="submit" class="w-full rounded-xl border border-obsidian px-4 py-2 font-semibold text-obsidian hover:bg-obsidian hover:text-alabaster">
                        Create Rate Plan
                    </button>
                </form>
            </div>

            <div class="rounded-2xl border border-sandstone bg-alabaster p-5 shadow-sm">
                <h3 class="font-serif text-lg font-semibold text-obsidian">Add Seasonal Rule / Stop-Sell</h3>
                <form wire:submit="createSeasonalRate" class="mt-3 space-y-3 text-xs">
                    <input type="text" wire:model="srName" placeholder="Season Name (e.g. Durga Puja Peak)" class="w-full rounded-xl border border-sandstone bg-linen px-3 py-2">
                    <select wire:model="srRoomTypeId" class="w-full rounded-xl border border-sandstone bg-linen px-3 py-2">
                        <option value="">All Categories at {{ $property?->code }}</option>
                        @foreach($roomTypes as $rt)
                            <option value="{{ $rt->id }}">{{ $rt->name }}</option>
                        @endforeach
                    </select>
                    <div class="grid grid-cols-2 gap-3">
                        <input type="date" wire:model="srStart" class="rounded-xl border border-sandstone bg-linen px-3 py-2 font-mono">
                        <input type="date" wire:model="srEnd" class="rounded-xl border border-sandstone bg-linen px-3 py-2 font-mono">
                    </div>
                    <div class="grid grid-cols-2 gap-3">
                        <select wire:model="srType" class="rounded-xl border border-sandstone bg-linen px-3 py-2">
                            <option value="percentage">% Markup/Discount</option>
                            <option value="fixed_rate">Fixed Rate ₹</option>
                            <option value="fixed_delta">Fixed +/- ₹</option>
                        </select>
                        <input type="number" step="1" wire:model="srValue" class="rounded-xl border border-sandstone bg-linen px-3 py-2 font-mono">
                    </div>
                    <label class="flex items-center gap-2 text-obsidian/80">
                        <input type="checkbox" wire:model="srClosed">
                        <span>Close Category to Bookings (Stop-Sell)</span>
                    </label>
                    <button type="submit" class="w-full rounded-xl border border-obsidian px-4 py-2 font-semibold text-obsidian hover:bg-obsidian hover:text-alabaster">
                        Save Seasonal Rule
                    </button>
                </form>
            </div>

            <div class="rounded-2xl border border-sandstone bg-alabaster p-5 shadow-sm">
                <h3 class="font-serif text-lg font-semibold text-obsidian">Create Promo Coupon</h3>
                <form wire:submit="createCoupon" class="mt-3 space-y-3 text-xs">
                    <div class="grid grid-cols-2 gap-3">
                        <input type="text" wire:model="cpCode" placeholder="Code (e.g. FEST20)" class="rounded-xl border border-sandstone bg-linen px-3 py-2 font-mono uppercase">
                        <input type="text" wire:model="cpTitle" placeholder="Promo Title" class="rounded-xl border border-sandstone bg-linen px-3 py-2">
                    </div>
                    <div class="grid grid-cols-3 gap-2">
                        <select wire:model="cpType" class="rounded-xl border border-sandstone bg-linen px-2 py-2">
                            <option value="percentage">% Off</option>
                            <option value="fixed">₹ Flat Off</option>
                        </select>
                        <input type="number" step="1" wire:model="cpValue" placeholder="Value" class="rounded-xl border border-sandstone bg-linen px-2.5 py-2 font-mono">
                        <input type="number" step="100" wire:model="cpMinBooking" placeholder="Min ₹" class="rounded-xl border border-sandstone bg-linen px-2.5 py-2 font-mono">
                    </div>
                    <button type="submit" class="w-full rounded-xl bg-obsidian px-4 py-2 font-semibold text-alabaster hover:bg-brass hover:text-obsidian">
                        Launch Coupon
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
