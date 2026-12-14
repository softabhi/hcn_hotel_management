<div class="space-y-8">
    <div class="flex flex-col justify-between gap-4 border-b border-sandstone pb-5 sm:flex-row sm:items-end">
        <div>
            <p class="text-[11px] font-semibold uppercase tracking-[0.22em] text-brass">Rooms, Dormitory Pods &amp; Blocks</p>
            <h1 class="mt-1 font-serif text-3xl font-semibold text-obsidian">Property Inventory Master</h1>
            <p class="mt-1 text-sm text-obsidian/70">Configure rich room &amp; hostel pod categories, optional multi-photo galleries (synced to Website &amp; Flutter App), individual rooms/beds, maintenance blocks, and CSV bulk import/export.</p>
        </div>

        <div class="flex flex-wrap items-center gap-3">
            <select wire:model.live="propertyId" class="rounded-xl border border-sandstone bg-alabaster px-3.5 py-2 text-sm font-semibold text-obsidian focus:border-brass focus:outline-none">
                @foreach($properties as $prop)
                    <option value="{{ $prop->id }}">{{ $prop->code }} — {{ $prop->name }}</option>
                @endforeach
            </select>
            @if($property)
                <a href="{{ route('admin.inventory.export', $property) }}" class="rounded-xl border border-sandstone bg-alabaster px-4 py-2 text-xs font-semibold text-obsidian hover:bg-stone-warm">
                    Export CSV ↓
                </a>
            @endif
        </div>
    </div>

    @if($flashMessage)
        <div class="rounded-2xl border border-emerald-deep/25 bg-emerald-deep/10 px-4 py-3 text-sm font-medium text-emerald-deep">
            {{ $flashMessage }}
        </div>
    @endif
    @if($errorMessage)
        <div class="rounded-2xl border border-amber-burnt/30 bg-amber-burnt/10 px-4 py-3 text-sm font-medium text-amber-burnt">
            {{ $errorMessage }}
        </div>
    @endif

    @if(! empty($importErrors))
        <div class="rounded-2xl border border-amber-burnt/30 bg-amber-burnt/10 p-4 text-xs text-amber-burnt">
            <p class="font-semibold">CSV Import Warnings:</p>
            <ul class="mt-1 list-disc pl-5">
                @foreach($importErrors as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="grid gap-8 lg:grid-cols-12">
        {{-- Left Column: Room Categories, Physical Rooms & Dorm Beds, Active Blocks --}}
        <div class="space-y-6 lg:col-span-7">
            {{-- Room & Dorm Categories --}}
            <div class="rounded-2xl border border-sandstone bg-alabaster p-5 shadow-sm">
                <div class="flex items-center justify-between">
                    <h2 class="font-serif text-lg font-semibold text-obsidian">Room &amp; Dormitory Categories ({{ $roomTypes->count() }})</h2>
                    <span class="text-[11px] text-obsidian/55">Synced to Website &amp; Flutter</span>
                </div>
                <div class="mt-4 grid gap-3 sm:grid-cols-2" data-js-list data-page-size="6" data-pager-key="inv-room-types">
                    @forelse($roomTypes as $rt)
                        @php $rtImages = is_array($rt->images_json) ? array_filter($rt->images_json) : []; @endphp
                        <div class="flex flex-col justify-between rounded-xl border border-sandstone/80 bg-linen p-3.5" wire:key="cat-card-{{ $rt->id }}">
                            <div>
                                <div class="flex items-center justify-between gap-2">
                                    <div class="flex items-center gap-1.5">
                                        <span data-serial-badge class="rounded bg-obsidian/10 px-1.5 py-0.5 font-mono text-[10px] font-bold text-obsidian">#{{ $loop->iteration }}</span>
                                        <span class="font-mono text-xs font-semibold text-brass">{{ $rt->code }}</span>
                                    </div>
                                    <span class="rounded-md bg-alabaster px-2 py-0.5 text-[10px] font-semibold uppercase tracking-wider text-obsidian/70">{{ $rt->inventory_unit }} unit</span>
                                </div>
                                <p class="mt-1.5 font-serif text-base font-semibold text-obsidian">{{ $rt->name }}</p>
                                <p class="mt-0.5 font-mono text-xs text-obsidian/70">
                                    Base ₹{{ number_format($rt->base_rate, 0) }}
                                    @if($rt->weekend_rate) · Wknd ₹{{ number_format($rt->weekend_rate, 0) }} @endif
                                    · Max {{ $rt->max_adults }} Ad
                                </p>
                                <p class="mt-1 text-[11px] text-obsidian/60">
                                    {{ $rt->bed_configuration ?: 'Standard Bed' }}
                                    @if($rt->room_size_sqft) · {{ $rt->room_size_sqft }} sq.ft @endif
                                    @if($rt->view_type) · {{ $rt->view_type }} @endif
                                </p>

                                @if(! empty($rtImages))
                                    <div class="mt-2.5 flex items-center gap-1.5 overflow-x-auto pb-1">
                                        @foreach(array_slice($rtImages, 0, 4) as $img)
                                            <img src="{{ $img }}" alt="{{ $rt->name }}" class="h-11 w-16 shrink-0 rounded-lg border border-sandstone object-cover">
                                        @endforeach
                                        @if(count($rtImages) > 4)
                                            <span class="rounded-lg bg-obsidian/10 px-2 py-1 font-mono text-[10px] font-bold">+{{ count($rtImages) - 4 }}</span>
                                        @endif
                                    </div>
                                @endif
                            </div>

                            <div class="mt-3 flex flex-wrap items-center justify-between gap-1.5 border-t border-sandstone/50 pt-2.5 text-[10px]">
                                <span class="font-semibold {{ $rt->is_active ? 'text-emerald-deep' : 'text-amber-burnt' }}">
                                    {{ $rt->is_active ? '● Active' : '○ Hidden' }}
                                    @if(! empty($rtImages)) · {{ count($rtImages) }} photo(s) @endif
                                </span>
                                <div class="inline-flex items-center gap-1">
                                    <button type="button" wire:click="openItemModal('category', {{ $rt->id }}, 'view')" class="rounded-lg border border-sandstone bg-white px-2 py-1 font-semibold text-obsidian hover:bg-alabaster">View</button>
                                    @if($canManage)
                                        <button type="button" wire:click="openItemModal('category', {{ $rt->id }}, 'edit')" class="rounded-lg bg-indigo-500/10 px-2 py-1 font-semibold text-indigo-800 hover:bg-indigo-500/20">Edit</button>
                                    @endif
                                    @if($isAdminOnly)
                                        <button type="button" wire:click="deleteInventoryItem('category', {{ $rt->id }})" wire:confirm="Delete room category {{ $rt->name }}?" class="rounded-lg bg-rose-500/10 px-2 py-1 font-semibold text-rose-700 hover:bg-rose-500/20">Delete</button>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @empty
                        <p data-empty-placeholder class="text-xs text-obsidian/60">No room or dorm categories configured for this property yet.</p>
                    @endforelse
                </div>
            </div>

            {{-- Physical Rooms & Hostel Dorm Beds --}}
            <div class="overflow-hidden rounded-2xl border border-sandstone bg-alabaster shadow-sm">
                <div class="flex items-center justify-between border-b border-sandstone px-5 py-4">
                    <h2 class="font-serif text-lg font-semibold text-obsidian">Rooms &amp; Hostel Beds ({{ $rooms->count() }} Rooms / {{ $beds->count() }} Beds)</h2>
                </div>
                <div class="divide-y divide-sandstone/70" data-js-list data-page-size="6" data-pager-key="inv-rooms">
                    @forelse($rooms as $room)
                        @php $rmImages = is_array($room->images_json) ? array_filter($room->images_json) : []; @endphp
                        <div class="p-4" wire:key="room-row-{{ $room->id }}">
                            <div class="flex flex-wrap items-start justify-between gap-2">
                                <div>
                                    <div class="flex flex-wrap items-center gap-2">
                                        <span data-serial-badge class="rounded bg-obsidian/10 px-1.5 py-0.5 font-mono text-[10px] font-bold text-obsidian">#{{ $loop->iteration }}</span>
                                        <span class="font-mono text-sm font-bold text-obsidian">Room {{ $room->room_number }}</span>
                                        <span class="text-xs font-semibold text-brass">{{ $room->roomType?->name }}</span>
                                        @if($room->floor_label)
                                            <span class="rounded bg-linen px-2 py-0.5 text-[10px] text-obsidian/70">{{ $room->floor_label }}</span>
                                        @endif
                                    </div>
                                    <p class="mt-1 text-[11px] text-obsidian/60">
                                        {{ $room->bed_configuration ?: ($room->roomType?->bed_configuration ?: 'Standard Setup') }}
                                        @if($room->room_size_sqft) · {{ $room->room_size_sqft }} sq.ft @endif
                                        @if($room->view_type) · {{ $room->view_type }} @endif
                                        @if($room->notes) · Note: {{ $room->notes }} @endif
                                    </p>
                                </div>

                                <div class="flex flex-wrap items-center gap-1.5 text-[10px]">
                                    <span class="rounded-full bg-stone-warm px-2.5 py-0.5 font-semibold text-obsidian">{{ strtoupper($room->operational_status->value) }}</span>
                                    <span class="rounded-full bg-emerald-deep/10 px-2.5 py-0.5 font-semibold text-emerald-deep">HK: {{ strtoupper($room->housekeeping_status->value) }}</span>
                                    <button type="button" wire:click="openItemModal('room', {{ $room->id }}, 'view')" class="rounded-lg border border-sandstone bg-white px-2 py-1 font-semibold text-obsidian hover:bg-linen">View</button>
                                    @if($canManage)
                                        <button type="button" wire:click="openItemModal('room', {{ $room->id }}, 'edit')" class="rounded-lg bg-indigo-500/10 px-2 py-1 font-semibold text-indigo-800 hover:bg-indigo-500/20">Edit</button>
                                    @endif
                                    @if($isAdminOnly)
                                        <button type="button" wire:click="deleteInventoryItem('room', {{ $room->id }})" wire:confirm="Delete Room {{ $room->room_number }} and any attached dorm beds?" class="rounded-lg bg-rose-500/10 px-2 py-1 font-semibold text-rose-700 hover:bg-rose-500/20">Delete</button>
                                    @endif
                                </div>
                            </div>

                            @if(! empty($rmImages))
                                <div class="mt-2.5 flex items-center gap-2 overflow-x-auto pb-1">
                                    @foreach($rmImages as $rImg)
                                        <img src="{{ $rImg }}" alt="Room {{ $room->room_number }}" class="h-12 w-18 shrink-0 rounded-lg border border-sandstone object-cover">
                                    @endforeach
                                </div>
                            @endif

                            @if($room->beds->isNotEmpty())
                                <div class="mt-3 space-y-1.5 rounded-xl border border-sandstone/60 bg-linen/75 p-2.5">
                                    <p class="text-[10px] font-bold uppercase tracking-wider text-obsidian/60">Dormitory Beds / Pods in Room {{ $room->room_number }} ({{ $room->beds->count() }})</p>
                                    <div class="grid gap-2 sm:grid-cols-2">
                                        @foreach($room->beds as $bed)
                                            @php $bImgs = is_array($bed->images_json) ? array_filter($bed->images_json) : []; @endphp
                                            <div class="flex items-center justify-between gap-2 rounded-lg border border-sandstone bg-alabaster px-2.5 py-1.5 text-[11px]" wire:key="bed-chip-{{ $bed->id }}">
                                                <div class="min-w-0">
                                                    <div class="flex items-center gap-1.5 font-mono">
                                                        <span class="text-[10px] text-obsidian/50">#{{ $loop->iteration }}</span>
                                                        <strong class="text-obsidian">{{ $bed->bed_code }}</strong>
                                                        <span class="text-[10px] text-obsidian/60">{{ str_replace('_', ' ', $bed->bed_type) }}</span>
                                                        @if(! empty($bImgs))
                                                            <span class="rounded bg-emerald-deep/10 px-1 text-[9px] font-bold text-emerald-deep">📷 {{ count($bImgs) }}</span>
                                                        @endif
                                                    </div>
                                                    <span class="text-[10px] text-obsidian/55">{{ strtoupper($bed->operational_status->value) }} · HK {{ strtoupper($bed->housekeeping_status->value) }}</span>
                                                </div>
                                                <div class="inline-flex shrink-0 items-center gap-1 text-[10px]">
                                                    <button type="button" wire:click="openItemModal('bed', {{ $bed->id }}, 'view')" class="rounded border border-sandstone bg-white px-1.5 py-0.5 font-semibold">View</button>
                                                    @if($canManage)
                                                        <button type="button" wire:click="openItemModal('bed', {{ $bed->id }}, 'edit')" class="rounded bg-indigo-500/10 px-1.5 py-0.5 font-semibold text-indigo-800">Edit</button>
                                                    @endif
                                                    @if($isAdminOnly)
                                                        <button type="button" wire:click="deleteInventoryItem('bed', {{ $bed->id }})" wire:confirm="Delete Dorm Bed {{ $bed->bed_code }}?" class="rounded bg-rose-500/10 px-1.5 py-0.5 font-semibold text-rose-700">Del</button>
                                                    @endif
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            @endif
                        </div>
                    @empty
                        <p data-empty-placeholder class="p-5 text-xs text-obsidian/60">No rooms or dorm units found.</p>
                    @endforelse
                </div>
            </div>

            {{-- Active Availability Blocks --}}
            <div class="rounded-2xl border border-sandstone bg-alabaster p-5 shadow-sm">
                <h2 class="font-serif text-lg font-semibold text-obsidian">Active Availability &amp; Owner Blocks</h2>
                <div class="mt-3 space-y-2.5" data-js-list data-page-size="5" data-pager-key="inv-blocks">
                    @forelse($blocks as $block)
                        <div class="flex items-center justify-between rounded-xl border border-sandstone bg-linen px-3.5 py-2.5 text-xs">
                            <div>
                                <p class="font-semibold text-obsidian">
                                    <span data-serial-badge class="mr-1 font-mono text-[10px] text-obsidian/60">#{{ $loop->iteration }}</span>
                                    {{ $block->bed ? "Bed {$block->bed->bed_code}" : ($block->room ? "Room {$block->room->room_number}" : 'Property-wide Block') }}
                                    · <span class="font-mono">{{ $block->start_date->format('d M') }} → {{ $block->end_date->format('d M Y') }}</span>
                                </p>
                                <p class="text-obsidian/65">{{ $block->reason }}</p>
                            </div>
                            <button type="button" wire:click="releaseBlock({{ $block->id }})" class="rounded-lg bg-obsidian px-3 py-1 font-semibold text-alabaster hover:bg-brass hover:text-obsidian">
                                Release
                            </button>
                        </div>
                    @empty
                        <p data-empty-placeholder class="text-xs text-obsidian/60">No active inventory blocks.</p>
                    @endforelse
                </div>
            </div>
        </div>

        {{-- Right Actions Column --}}
        <div class="space-y-6 lg:col-span-5">
            {{-- 1. Rich Create Room / Dorm Category + Optional Multi-Photo Upload --}}
            <div class="rounded-2xl border border-sandstone bg-alabaster p-5 shadow-sm">
                <h3 class="font-serif text-lg font-semibold text-obsidian">Create Room / Dorm Category</h3>
                <p class="mt-0.5 text-[11px] text-obsidian/60">Configure pricing, occupancy, amenities, and optional multiple photos.</p>
                <form wire:submit="createRoomType" class="mt-3 space-y-3 text-xs">
                    <div class="grid gap-2.5 sm:grid-cols-2">
                        <div>
                            <label class="mb-1 block text-[10px] font-bold uppercase text-obsidian/60">Code *</label>
                            <input type="text" wire:model="catCode" placeholder="DLX / POD-F" class="w-full rounded-xl border border-sandstone bg-linen px-3 py-2 font-mono uppercase focus:border-brass focus:outline-none">
                        </div>
                        <div>
                            <label class="mb-1 block text-[10px] font-bold uppercase text-obsidian/60">Inventory Unit *</label>
                            <select wire:model.live="catUnit" class="w-full rounded-xl border border-sandstone bg-linen px-3 py-2 focus:border-brass focus:outline-none">
                                <option value="room">Whole Room / Suite</option>
                                <option value="bed">Hostel Dorm Bed / Pod</option>
                            </select>
                        </div>
                    </div>

                    <div>
                        <label class="mb-1 block text-[10px] font-bold uppercase text-obsidian/60">Category Title *</label>
                        <input type="text" wire:model="catName" placeholder="e.g. Deluxe Courtyard King Suite" class="w-full rounded-xl border border-sandstone bg-linen px-3 py-2 focus:border-brass focus:outline-none">
                    </div>

                    <div class="grid gap-2.5 sm:grid-cols-3">
                        <div>
                            <label class="mb-1 block text-[10px] font-bold uppercase text-obsidian/60">Base Rate ₹ *</label>
                            <input type="number" step="50" wire:model="catBaseRate" class="w-full rounded-xl border border-sandstone bg-linen px-3 py-2 font-mono">
                        </div>
                        <div>
                            <label class="mb-1 block text-[10px] font-bold uppercase text-obsidian/60">Weekend ₹ (Opt)</label>
                            <input type="number" step="50" wire:model="catWeekendRate" placeholder="Auto" class="w-full rounded-xl border border-sandstone bg-linen px-3 py-2 font-mono">
                        </div>
                        <div>
                            <label class="mb-1 block text-[10px] font-bold uppercase text-obsidian/60">Extra Bed ₹</label>
                            <input type="number" step="50" wire:model="catExtraBedCharge" class="w-full rounded-xl border border-sandstone bg-linen px-3 py-2 font-mono">
                        </div>
                    </div>

                    <div class="grid gap-2.5 sm:grid-cols-3">
                        <div>
                            <label class="mb-1 block text-[10px] font-bold uppercase text-obsidian/60">Max Adults</label>
                            <input type="number" min="1" wire:model="catMaxAdults" class="w-full rounded-xl border border-sandstone bg-linen px-3 py-2 font-mono">
                        </div>
                        <div>
                            <label class="mb-1 block text-[10px] font-bold uppercase text-obsidian/60">Max Children</label>
                            <input type="number" min="0" wire:model="catMaxChildren" class="w-full rounded-xl border border-sandstone bg-linen px-3 py-2 font-mono">
                        </div>
                        <div>
                            <label class="mb-1 block text-[10px] font-bold uppercase text-obsidian/60">Size (sq.ft)</label>
                            <input type="number" min="40" wire:model="catSizeSqft" placeholder="320" class="w-full rounded-xl border border-sandstone bg-linen px-3 py-2 font-mono">
                        </div>
                    </div>

                    <div class="grid gap-2.5 sm:grid-cols-2">
                        <div>
                            <label class="mb-1 block text-[10px] font-bold uppercase text-obsidian/60">Bed Configuration</label>
                            <input type="text" wire:model="catBedConfig" placeholder="1 King Poster Bed / Twin" class="w-full rounded-xl border border-sandstone bg-linen px-3 py-2">
                        </div>
                        <div>
                            <label class="mb-1 block text-[10px] font-bold uppercase text-obsidian/60">View Type</label>
                            <input type="text" wire:model="catViewType" placeholder="Courtyard / Pool / Garden" class="w-full rounded-xl border border-sandstone bg-linen px-3 py-2">
                        </div>
                    </div>

                    <div class="grid gap-2.5 sm:grid-cols-2">
                        <div>
                            <label class="mb-1 block text-[10px] font-bold uppercase text-obsidian/60">Default Meal Plan</label>
                            <select wire:model="catMealPlan" class="w-full rounded-xl border border-sandstone bg-linen px-3 py-2">
                                <option value="room_only">EP · Room Only</option>
                                <option value="breakfast">CP · With Breakfast</option>
                                <option value="half_board">MAP · Breakfast + Dinner</option>
                                <option value="full_board">AP · All Meals</option>
                            </select>
                        </div>
                        @if($catUnit === 'bed')
                            <div>
                                <label class="mb-1 block text-[10px] font-bold uppercase text-obsidian/60">Dorm Gender Policy</label>
                                <select wire:model="catDormGender" class="w-full rounded-xl border border-sandstone bg-linen px-3 py-2">
                                    <option value="any">Mixed / Co-Ed</option>
                                    <option value="female_only">Female Only Dorm</option>
                                    <option value="male_only">Male Only Dorm</option>
                                </select>
                            </div>
                        @else
                            <div>
                                <label class="mb-1 block text-[10px] font-bold uppercase text-obsidian/60">Smoking Policy</label>
                                <select wire:model="catSmokingPolicy" class="w-full rounded-xl border border-sandstone bg-linen px-3 py-2">
                                    <option value="non_smoking">Non-Smoking</option>
                                    <option value="balcony_smoking">Balcony Smoking Allowed</option>
                                </select>
                            </div>
                        @endif
                    </div>

                    <div>
                        <label class="mb-1 block text-[10px] font-bold uppercase text-obsidian/60">Amenities (Comma-Separated)</label>
                        <input type="text" wire:model="catAmenitiesCsv" placeholder="WiFi, AC, Smart TV, Rain Shower, Locker" class="w-full rounded-xl border border-sandstone bg-linen px-3 py-2">
                    </div>

                    <textarea rows="2" wire:model="catShortDesc" placeholder="Short description shown on Website & Flutter App..." class="w-full rounded-xl border border-sandstone bg-linen px-3 py-2"></textarea>

                    <div class="rounded-xl border border-dashed border-brass/50 bg-linen/60 p-3">
                        <label class="block text-[10px] font-bold uppercase tracking-wider text-obsidian/75">Upload Multiple Category Photos (Optional)</label>
                        <input type="file" wire:model="catPhotos" multiple accept="image/*" class="mt-1.5 w-full text-[11px] text-obsidian">
                        <p class="mt-1 text-[10px] text-obsidian/55">Optional — select multiple JPG/PNG/WebP photos to showcase on Website &amp; Flutter App.</p>
                    </div>

                    <div class="flex flex-wrap gap-4">
                        <label class="flex items-center gap-1.5"><input type="checkbox" wire:model="catIsAccessible"> Wheelchair Accessible</label>
                        <label class="flex items-center gap-1.5"><input type="checkbox" wire:model="catIsFeatured"> Featured Category</label>
                    </div>

                    <button type="submit" class="w-full rounded-xl bg-obsidian px-4 py-2.5 text-xs font-semibold text-alabaster hover:bg-brass hover:text-obsidian">
                        + Create Room / Dorm Category
                    </button>
                </form>
            </div>

            {{-- 2. Rich Add Physical Room / Dorm Beds + Optional Multi-Photo Upload --}}
            <div class="rounded-2xl border border-sandstone bg-alabaster p-5 shadow-sm">
                <h3 class="font-serif text-lg font-semibold text-obsidian">Add Physical Room / Dormitory</h3>
                <form wire:submit="createRoomAndBeds" class="mt-3 space-y-3 text-xs">
                    <select wire:model="roomTypeId" class="w-full rounded-xl border border-sandstone bg-linen px-3 py-2 focus:border-brass focus:outline-none">
                        <option value="">Select Category *</option>
                        @foreach($roomTypes as $rt)
                            <option value="{{ $rt->id }}">{{ $rt->name }} ({{ $rt->inventory_unit }})</option>
                        @endforeach
                    </select>

                    <div class="grid gap-2.5 sm:grid-cols-2">
                        <input type="text" wire:model="roomNumber" placeholder="Room / Dorm # (e.g. 204 or DORM-M1) *" class="rounded-xl border border-sandstone bg-linen px-3 py-2 font-mono focus:border-brass focus:outline-none">
                        <input type="text" wire:model="roomFloorLabel" placeholder="Floor / Wing (e.g. 2nd Fl · East)" class="rounded-xl border border-sandstone bg-linen px-3 py-2">
                    </div>

                    <div class="grid gap-2.5 sm:grid-cols-3">
                        <input type="text" wire:model="roomBedConfig" placeholder="Bed Setup (Opt)" class="rounded-xl border border-sandstone bg-linen px-3 py-2">
                        <input type="number" wire:model="roomSizeSqft" placeholder="Sq.ft (Opt)" class="rounded-xl border border-sandstone bg-linen px-3 py-2 font-mono">
                        <input type="text" wire:model="roomViewType" placeholder="View (Opt)" class="rounded-xl border border-sandstone bg-linen px-3 py-2">
                    </div>

                    <input type="text" wire:model="bedCodesCsv" placeholder="If Dorm: Bed Codes CSV (e.g. D1-B1,D1-B2,D1-B3,D1-B4)" class="w-full rounded-xl border border-sandstone bg-linen px-3 py-2 font-mono">
                    <input type="text" wire:model="roomNotes" placeholder="Internal housekeeping / room notes (optional)" class="w-full rounded-xl border border-sandstone bg-linen px-3 py-2">

                    <div class="rounded-xl border border-dashed border-brass/50 bg-linen/60 p-3">
                        <label class="block text-[10px] font-bold uppercase tracking-wider text-obsidian/75">Upload Multiple Room Photos (Optional)</label>
                        <input type="file" wire:model="roomPhotos" multiple accept="image/*" class="mt-1.5 w-full text-[11px] text-obsidian">
                    </div>

                    <div class="flex flex-wrap gap-4">
                        <label class="flex items-center gap-1.5"><input type="checkbox" wire:model="roomIsAccessible"> Accessible</label>
                        <label class="flex items-center gap-1.5"><input type="checkbox" wire:model="roomIsSmoking"> Smoking Allowed</label>
                    </div>

                    <button type="submit" class="w-full rounded-xl bg-obsidian px-4 py-2.5 text-xs font-semibold text-alabaster hover:bg-brass hover:text-obsidian">
                        + Create Physical Room / Dorm
                    </button>
                </form>
            </div>

            {{-- 3. Add Individual Dorm Bed / Pod with Optional Multi-Photo Upload --}}
            <div class="rounded-2xl border border-sandstone bg-alabaster p-5 shadow-sm">
                <h3 class="font-serif text-lg font-semibold text-obsidian">Add Individual Hostel Bed / Pod</h3>
                <p class="mt-0.5 text-[11px] text-obsidian/60">Create a single bunk/capsule pod with pod features &amp; optional multiple photos.</p>
                <form wire:submit="createSingleBed" class="mt-3 space-y-3 text-xs">
                    <div class="grid gap-2.5 sm:grid-cols-2">
                        <select wire:model="singleBedRoomId" class="rounded-xl border border-sandstone bg-linen px-3 py-2">
                            <option value="">Select Dorm Room *</option>
                            @foreach($rooms as $r)
                                <option value="{{ $r->id }}">Room {{ $r->room_number }} ({{ $r->roomType?->name }})</option>
                            @endforeach
                        </select>
                        <input type="text" wire:model="singleBedCode" placeholder="Bed Code (e.g. D1-B5) *" class="rounded-xl border border-sandstone bg-linen px-3 py-2 font-mono uppercase">
                    </div>

                    <div class="grid gap-2.5 sm:grid-cols-3">
                        <select wire:model="singleBedType" class="rounded-xl border border-sandstone bg-linen px-3 py-2">
                            <option value="bunk_lower">Lower Bunk</option>
                            <option value="bunk_upper">Upper Bunk</option>
                            <option value="single_pod">Single Capsule</option>
                            <option value="queen_pod">Queen Pod</option>
                        </select>
                        <select wire:model="singleBedGender" class="rounded-xl border border-sandstone bg-linen px-3 py-2">
                            <option value="any">Co-Ed / Any</option>
                            <option value="female_only">Female Only</option>
                            <option value="male_only">Male Only</option>
                        </select>
                        <input type="number" step="50" wire:model="singleBedRateModifier" placeholder="Rate +/- ₹" class="rounded-xl border border-sandstone bg-linen px-3 py-2 font-mono">
                    </div>

                    <div class="flex flex-wrap gap-3 text-[11px]">
                        <label class="flex items-center gap-1"><input type="checkbox" wire:model="singleBedCurtain"> Privacy Curtain</label>
                        <label class="flex items-center gap-1"><input type="checkbox" wire:model="singleBedLocker"> Smart Locker</label>
                        <label class="flex items-center gap-1"><input type="checkbox" wire:model="singleBedLight"> Reading Lamp</label>
                    </div>

                    <input type="text" wire:model="singleBedNotes" placeholder="Pod notes (near window, extra socket...)" class="w-full rounded-xl border border-sandstone bg-linen px-3 py-2">

                    <div class="rounded-xl border border-dashed border-brass/50 bg-linen/60 p-3">
                        <label class="block text-[10px] font-bold uppercase tracking-wider text-obsidian/75">Upload Multiple Bed / Pod Photos (Optional)</label>
                        <input type="file" wire:model="bedPhotos" multiple accept="image/*" class="mt-1.5 w-full text-[11px] text-obsidian">
                    </div>

                    <button type="submit" class="w-full rounded-xl bg-emerald-deep px-4 py-2.5 text-xs font-semibold text-alabaster hover:bg-obsidian">
                        + Add Hostel Bed / Pod
                    </button>
                </form>
            </div>

            {{-- 4. Availability Block --}}
            <div class="rounded-2xl border border-sandstone bg-alabaster p-5 shadow-sm">
                <h3 class="font-serif text-lg font-semibold text-obsidian">Block Room / Bed Dates</h3>
                <form wire:submit="createBlock" class="mt-3 space-y-3">
                    <div class="grid gap-3 sm:grid-cols-2">
                        <select wire:model="blockRoomId" class="rounded-xl border border-sandstone bg-linen px-3 py-2 text-xs focus:border-brass focus:outline-none">
                            <option value="">Specific Room (optional)</option>
                            @foreach($rooms as $r)
                                <option value="{{ $r->id }}">Room {{ $r->room_number }}</option>
                            @endforeach
                        </select>
                        <select wire:model="blockBedId" class="rounded-xl border border-sandstone bg-linen px-3 py-2 text-xs focus:border-brass focus:outline-none">
                            <option value="">Specific Bed (optional)</option>
                            @foreach($beds as $b)
                                <option value="{{ $b->id }}">{{ $b->bed_code }} (Room {{ $b->room?->room_number }})</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="grid gap-3 sm:grid-cols-2">
                        <input type="date" wire:model="blockStart" class="rounded-xl border border-sandstone bg-linen px-3 py-2 font-mono text-xs focus:border-brass focus:outline-none">
                        <input type="date" wire:model="blockEnd" class="rounded-xl border border-sandstone bg-linen px-3 py-2 font-mono text-xs focus:border-brass focus:outline-none">
                    </div>
                    <input type="text" wire:model="blockReason" placeholder="Reason for block" class="w-full rounded-xl border border-sandstone bg-linen px-3 py-2 text-xs focus:border-brass focus:outline-none">
                    <button type="submit" class="w-full rounded-xl border border-obsidian px-4 py-2.5 text-xs font-semibold text-obsidian hover:bg-obsidian hover:text-alabaster">
                        Apply Availability Block
                    </button>
                </form>
            </div>

            {{-- 5. Bulk CSV Import --}}
            <div class="rounded-2xl border border-sandstone bg-alabaster p-5 shadow-sm">
                <h3 class="font-serif text-lg font-semibold text-obsidian">CSV Bulk Inventory Import</h3>
                <p class="mt-1 text-[11px] text-obsidian/65">Format columns: <code>room_type_code,room_number,bed_code</code> (export current property CSV as a template).</p>
                <form wire:submit="importCsv" class="mt-3 space-y-3">
                    <input type="file" wire:model="csvUpload" accept=".csv,.txt" class="w-full text-xs text-obsidian">
                    @error('csvUpload') <span class="text-xs text-amber-burnt">{{ $message }}</span> @enderror
                    <button type="submit" class="w-full rounded-xl border border-sandstone bg-linen px-4 py-2 text-xs font-semibold text-obsidian hover:border-obsidian">
                        Upload &amp; Import CSV
                    </button>
                </form>
            </div>
        </div>
    </div>

    {{-- View / Edit Category, Room, or Bed Modal (with Multi-Photo Gallery Manager) --}}
    @if($showModal)
        <div wire:key="inventory-item-modal" data-modal-root="true" class="fixed inset-0 z-[80] flex items-center justify-center bg-midnight/65 p-4 backdrop-blur-sm">
            <div wire:key="inventory-item-modal-card" class="max-h-[92vh] w-full max-w-2xl overflow-y-auto rounded-3xl border border-sandstone bg-alabaster p-6 shadow-2xl">
                <div class="flex items-start justify-between gap-4 border-b border-sandstone pb-4">
                    <div>
                        <span class="rounded-full bg-brass/20 px-3 py-1 text-[10px] font-bold uppercase tracking-widest text-obsidian">
                            {{ strtoupper($modalMode) }} {{ strtoupper($modalType) }}
                        </span>
                        <h3 class="mt-2 font-serif text-2xl font-semibold text-obsidian">{{ $editCode }} — {{ $editName }}</h3>
                    </div>
                    <button type="button" wire:click="closeModal" class="rounded-xl border border-sandstone px-3 py-1.5 text-xs font-semibold hover:bg-linen">✕</button>
                </div>

                @if(! empty($existingPhotos))
                    <div class="mt-4">
                        <p class="text-[10px] font-bold uppercase tracking-wider text-obsidian/60">Uploaded Gallery Photos ({{ count($existingPhotos) }})</p>
                        <div class="mt-2 grid grid-cols-3 gap-2.5 sm:grid-cols-4">
                            @foreach($existingPhotos as $idx => $url)
                                <div class="group relative overflow-hidden rounded-xl border border-sandstone bg-obsidian">
                                    <img src="{{ $url }}" alt="Gallery photo" class="aspect-[16/10] w-full object-cover">
                                    @if($modalMode === 'edit')
                                        <button type="button" wire:click="removeExistingPhoto({{ $idx }})" class="absolute right-1 top-1 rounded-md bg-rose-600 px-1.5 py-0.5 text-[10px] font-bold text-white shadow">✕</button>
                                    @endif
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif

                @if($modalMode === 'view')
                    <div class="mt-4 space-y-2 rounded-2xl border border-sandstone bg-linen p-4 text-xs">
                        @if($modalType === 'category')
                            <div class="flex justify-between"><span>Base Tariff</span><strong class="font-mono">₹{{ number_format($editBaseRate, 2) }}</strong></div>
                            <div class="flex justify-between"><span>Max Occupancy</span><strong>{{ $editMaxAdults }} Adults · {{ $editMaxChildren }} Children</strong></div>
                            <div class="flex justify-between"><span>Bed Configuration</span><strong>{{ $editBedConfig ?: 'Standard' }}</strong></div>
                            <div class="flex justify-between"><span>Size / View</span><strong>{{ $editSizeSqft ?: '—' }} sq.ft · {{ $editViewType ?: 'Standard' }}</strong></div>
                            <div class="flex justify-between"><span>Meal Plan</span><strong>{{ strtoupper(str_replace('_', ' ', $editMealPlan)) }}</strong></div>
                            <div class="flex justify-between"><span>Amenities</span><strong>{{ $editAmenitiesCsv ?: '—' }}</strong></div>
                            @if($editShortDesc)
                                <p class="border-t border-sandstone/50 pt-2 text-obsidian/75">{{ $editShortDesc }}</p>
                            @endif
                        @elseif($modalType === 'room')
                            <div class="flex justify-between"><span>Room Number</span><strong class="font-mono">{{ $editCode }}</strong></div>
                            <div class="flex justify-between"><span>Floor / Wing</span><strong>{{ $editFloorLabel ?: 'Main Wing' }}</strong></div>
                            <div class="flex justify-between"><span>Bed Setup · Size</span><strong>{{ $editBedConfig ?: 'Category Default' }} · {{ $editSizeSqft ?: '—' }} sq.ft</strong></div>
                            <div class="flex justify-between"><span>Operational / HK</span><strong>{{ strtoupper($editOpStatus) }} · {{ strtoupper($editHkStatus) }}</strong></div>
                            <div class="flex justify-between"><span>Notes</span><strong>{{ $editNotes ?: '—' }}</strong></div>
                        @else
                            <div class="flex justify-between"><span>Bed / Pod Code</span><strong class="font-mono">{{ $editCode }}</strong></div>
                            <div class="flex justify-between"><span>Bunk Type · Gender</span><strong>{{ str_replace('_', ' ', $editUnit) }} · {{ str_replace('_', ' ', $editGenderPolicy) }}</strong></div>
                            <div class="flex justify-between"><span>Rate Modifier</span><strong class="font-mono">₹{{ number_format($editRateModifier, 2) }}</strong></div>
                            <div class="flex justify-between"><span>Operational / HK</span><strong>{{ strtoupper($editOpStatus) }} · {{ strtoupper($editHkStatus) }}</strong></div>
                            <div class="flex justify-between"><span>Notes</span><strong>{{ $editNotes ?: '—' }}</strong></div>
                        @endif
                    </div>

                    <div class="mt-5 flex items-center justify-between border-t border-sandstone pt-4 text-xs">
                        <div class="flex gap-2">
                            @if($canManage)
                                <button type="button" wire:click="openItemModal('{{ $modalType }}', {{ $editingId }}, 'edit')" class="rounded-xl bg-indigo-600 px-4 py-2 font-semibold text-white">Switch to Edit</button>
                            @endif
                            @if($isAdminOnly)
                                <button type="button" wire:click="deleteInventoryItem('{{ $modalType }}', {{ $editingId }})" wire:confirm="Permanently delete this item?" class="rounded-xl bg-rose-500/15 px-4 py-2 font-semibold text-rose-700">Delete</button>
                            @endif
                        </div>
                        <button type="button" wire:click="closeModal" class="rounded-xl border border-sandstone px-4 py-2 font-semibold">Close</button>
                    </div>
                @else
                    <form wire:submit="saveModalChanges" class="mt-4 space-y-3 text-xs">
                        @if($modalType === 'category')
                            <div class="grid grid-cols-2 gap-3">
                                <div>
                                    <label class="mb-1 block font-semibold">Code *</label>
                                    <input type="text" wire:model="editCode" class="w-full rounded-xl border border-sandstone bg-white px-3 py-2 font-mono uppercase">
                                </div>
                                <div>
                                    <label class="mb-1 block font-semibold">Category Name *</label>
                                    <input type="text" wire:model="editName" class="w-full rounded-xl border border-sandstone bg-white px-3 py-2">
                                </div>
                            </div>
                            <div class="grid grid-cols-4 gap-2.5">
                                <div>
                                    <label class="mb-1 block font-semibold">Base ₹</label>
                                    <input type="number" step="50" wire:model="editBaseRate" class="w-full rounded-xl border border-sandstone bg-white px-3 py-2 font-mono">
                                </div>
                                <div>
                                    <label class="mb-1 block font-semibold">Weekend ₹</label>
                                    <input type="number" step="50" wire:model="editWeekendRate" class="w-full rounded-xl border border-sandstone bg-white px-3 py-2 font-mono">
                                </div>
                                <div>
                                    <label class="mb-1 block font-semibold">Extra Ad ₹</label>
                                    <input type="number" step="50" wire:model="editExtraAdult" class="w-full rounded-xl border border-sandstone bg-white px-3 py-2 font-mono">
                                </div>
                                <div>
                                    <label class="mb-1 block font-semibold">Extra Bed ₹</label>
                                    <input type="number" step="50" wire:model="editExtraBed" class="w-full rounded-xl border border-sandstone bg-white px-3 py-2 font-mono">
                                </div>
                            </div>
                            <div class="grid grid-cols-3 gap-2.5">
                                <div>
                                    <label class="mb-1 block font-semibold">Max Adults</label>
                                    <input type="number" min="1" wire:model="editMaxAdults" class="w-full rounded-xl border border-sandstone bg-white px-3 py-2 font-mono">
                                </div>
                                <div>
                                    <label class="mb-1 block font-semibold">Max Children</label>
                                    <input type="number" min="0" wire:model="editMaxChildren" class="w-full rounded-xl border border-sandstone bg-white px-3 py-2 font-mono">
                                </div>
                                <div>
                                    <label class="mb-1 block font-semibold">Size sq.ft</label>
                                    <input type="number" wire:model="editSizeSqft" class="w-full rounded-xl border border-sandstone bg-white px-3 py-2 font-mono">
                                </div>
                            </div>
                            <div class="grid grid-cols-3 gap-2.5">
                                <div>
                                    <label class="mb-1 block font-semibold">Bed Setup</label>
                                    <input type="text" wire:model="editBedConfig" class="w-full rounded-xl border border-sandstone bg-white px-3 py-2">
                                </div>
                                <div>
                                    <label class="mb-1 block font-semibold">View Type</label>
                                    <input type="text" wire:model="editViewType" class="w-full rounded-xl border border-sandstone bg-white px-3 py-2">
                                </div>
                                <div>
                                    <label class="mb-1 block font-semibold">Meal Plan</label>
                                    <select wire:model="editMealPlan" class="w-full rounded-xl border border-sandstone bg-white px-3 py-2">
                                        <option value="room_only">EP · Room Only</option>
                                        <option value="breakfast">CP · Breakfast</option>
                                        <option value="half_board">MAP · Half Board</option>
                                        <option value="full_board">AP · Full Board</option>
                                    </select>
                                </div>
                            </div>
                            <div>
                                <label class="mb-1 block font-semibold">Amenities CSV</label>
                                <input type="text" wire:model="editAmenitiesCsv" class="w-full rounded-xl border border-sandstone bg-white px-3 py-2">
                            </div>
                            <div>
                                <label class="mb-1 block font-semibold">Short Description</label>
                                <input type="text" wire:model="editShortDesc" class="w-full rounded-xl border border-sandstone bg-white px-3 py-2">
                            </div>
                            <div>
                                <label class="mb-1 block font-semibold">Full Description</label>
                                <textarea rows="2" wire:model="editNotes" class="w-full rounded-xl border border-sandstone bg-white px-3 py-2"></textarea>
                            </div>
                            <div class="flex gap-4">
                                <label class="flex items-center gap-1.5"><input type="checkbox" wire:model="editIsActive"> Active on Website &amp; App</label>
                                <label class="flex items-center gap-1.5"><input type="checkbox" wire:model="editIsAccessible"> Accessible</label>
                            </div>
                        @elseif($modalType === 'room')
                            <div class="grid grid-cols-2 gap-3">
                                <div>
                                    <label class="mb-1 block font-semibold">Room Number *</label>
                                    <input type="text" wire:model="editCode" class="w-full rounded-xl border border-sandstone bg-white px-3 py-2 font-mono">
                                </div>
                                <div>
                                    <label class="mb-1 block font-semibold">Floor / Wing</label>
                                    <input type="text" wire:model="editFloorLabel" class="w-full rounded-xl border border-sandstone bg-white px-3 py-2">
                                </div>
                            </div>
                            <div class="grid grid-cols-3 gap-2.5">
                                <input type="text" wire:model="editBedConfig" placeholder="Bed Config" class="rounded-xl border border-sandstone bg-white px-3 py-2">
                                <input type="number" wire:model="editSizeSqft" placeholder="Size sq.ft" class="rounded-xl border border-sandstone bg-white px-3 py-2 font-mono">
                                <input type="text" wire:model="editViewType" placeholder="View Type" class="rounded-xl border border-sandstone bg-white px-3 py-2">
                            </div>
                            <div class="grid grid-cols-2 gap-3">
                                <div>
                                    <label class="mb-1 block font-semibold">Operational Status</label>
                                    <select wire:model="editOpStatus" class="w-full rounded-xl border border-sandstone bg-white px-3 py-2">
                                        @foreach($unitStatuses as $us)
                                            <option value="{{ $us->value }}">{{ strtoupper($us->value) }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div>
                                    <label class="mb-1 block font-semibold">Housekeeping Status</label>
                                    <select wire:model="editHkStatus" class="w-full rounded-xl border border-sandstone bg-white px-3 py-2">
                                        @foreach($hkStatuses as $hs)
                                            <option value="{{ $hs->value }}">{{ strtoupper($hs->value) }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <textarea rows="2" wire:model="editNotes" placeholder="Room Notes" class="w-full rounded-xl border border-sandstone bg-white px-3 py-2"></textarea>
                        @else
                            <div class="grid grid-cols-3 gap-2.5">
                                <div>
                                    <label class="mb-1 block font-semibold">Bed Code *</label>
                                    <input type="text" wire:model="editCode" class="w-full rounded-xl border border-sandstone bg-white px-3 py-2 font-mono uppercase">
                                </div>
                                <div>
                                    <label class="mb-1 block font-semibold">Pod Type</label>
                                    <select wire:model="editUnit" class="w-full rounded-xl border border-sandstone bg-white px-3 py-2">
                                        <option value="bunk_lower">Lower Bunk</option>
                                        <option value="bunk_upper">Upper Bunk</option>
                                        <option value="single_pod">Single Pod</option>
                                        <option value="queen_pod">Queen Pod</option>
                                    </select>
                                </div>
                                <div>
                                    <label class="mb-1 block font-semibold">Rate Modifier ₹</label>
                                    <input type="number" step="50" wire:model="editRateModifier" class="w-full rounded-xl border border-sandstone bg-white px-3 py-2 font-mono">
                                </div>
                            </div>
                            <div class="grid grid-cols-3 gap-2.5">
                                <select wire:model="editGenderPolicy" class="rounded-xl border border-sandstone bg-white px-3 py-2">
                                    <option value="any">Co-Ed / Any</option>
                                    <option value="female_only">Female Only</option>
                                    <option value="male_only">Male Only</option>
                                </select>
                                <select wire:model="editOpStatus" class="rounded-xl border border-sandstone bg-white px-3 py-2">
                                    @foreach($unitStatuses as $us)
                                        <option value="{{ $us->value }}">{{ strtoupper($us->value) }}</option>
                                    @endforeach
                                </select>
                                <select wire:model="editHkStatus" class="rounded-xl border border-sandstone bg-white px-3 py-2">
                                    @foreach($hkStatuses as $hs)
                                        <option value="{{ $hs->value }}">{{ strtoupper($hs->value) }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <textarea rows="2" wire:model="editNotes" placeholder="Pod Notes" class="w-full rounded-xl border border-sandstone bg-white px-3 py-2"></textarea>
                        @endif

                        <div wire:key="inventory-modal-photos-box" class="rounded-xl border border-dashed border-brass/60 bg-linen p-3">
                            <label class="block text-[10px] font-bold uppercase tracking-wider text-obsidian/75">Add More Photos (Optional · Multiple Allowed)</label>
                            <input wire:key="inventory-modal-photo-input" type="file" wire:model="editNewPhotos" multiple accept="image/*" class="mt-1.5 w-full text-[11px] text-obsidian">
                        </div>

                        <div class="flex items-center justify-between border-t border-sandstone pt-4">
                            @if($isAdminOnly)
                                <button type="button" wire:click="deleteInventoryItem('{{ $modalType }}', {{ $editingId }})" wire:confirm="Permanently delete this item?" class="rounded-xl bg-rose-500/15 px-4 py-2 font-semibold text-rose-700">Delete</button>
                            @else
                                <span></span>
                            @endif
                            <div class="flex gap-2">
                                <button type="button" wire:click="closeModal" class="rounded-xl border border-sandstone px-4 py-2 font-semibold">Cancel</button>
                                <button type="submit" class="rounded-xl bg-obsidian px-5 py-2 font-semibold text-alabaster hover:bg-brass hover:text-obsidian">Save Changes</button>
                            </div>
                        </div>
                    </form>
                @endif
            </div>
        </div>
    @endif
</div>
