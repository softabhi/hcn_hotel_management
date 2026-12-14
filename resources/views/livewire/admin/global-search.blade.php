<div class="relative w-full max-w-md" x-data="{ open: false }" @click.outside="open = false">
    <div class="relative">
        <span class="pointer-events-none absolute inset-y-0 left-3.5 flex items-center text-obsidian/45">⌕</span>
        <input
            type="search"
            wire:model.live.debounce.250ms="query"
            @focus="open = true"
            @input="open = true"
            placeholder="Search booking #, guest name, phone, invoice, property..."
            class="w-full rounded-xl border border-sandstone bg-linen py-2 pl-9 pr-4 text-xs text-obsidian placeholder:text-obsidian/45 focus:border-brass focus:bg-alabaster focus:outline-none"
        >
    </div>

    @if(strlen(trim($query)) >= 2)
        <div
            x-show="open"
            x-cloak
            class="absolute left-0 right-0 z-50 mt-2 max-h-96 overflow-y-auto rounded-2xl border border-sandstone bg-alabaster p-3 shadow-2xl"
        >
            @if(! $hasResults)
                <p class="px-2 py-3 text-xs text-obsidian/60">No matching records within your authorized property scope.</p>
            @else
                @if($bookings->isNotEmpty())
                    <div class="mb-2">
                        <p class="px-2 pb-1 text-[10px] font-semibold uppercase tracking-[0.18em] text-obsidian/50">Bookings</p>
                        @foreach($bookings as $b)
                            <a href="{{ route('admin.bookings.show', $b) }}" wire:navigate @click="open = false" class="flex items-center justify-between rounded-xl px-2.5 py-2 text-xs hover:bg-stone-warm">
                                <div>
                                    <span class="font-mono font-semibold text-obsidian">{{ $b->booking_number }}</span>
                                    <span class="ml-2 text-obsidian/75">{{ $b->guest?->full_name }}</span>
                                </div>
                                <span class="rounded-md bg-linen px-2 py-0.5 font-mono text-[10px] text-obsidian/70">{{ $b->property?->code }}</span>
                            </a>
                        @endforeach
                    </div>
                @endif

                @if($guests->isNotEmpty())
                    <div class="mb-2 border-t border-sandstone/60 pt-2">
                        <p class="px-2 pb-1 text-[10px] font-semibold uppercase tracking-[0.18em] text-obsidian/50">Guests</p>
                        @foreach($guests as $g)
                            <a href="{{ route('admin.guests') }}?search={{ urlencode($g->full_name) }}" wire:navigate @click="open = false" class="flex items-center justify-between rounded-xl px-2.5 py-2 text-xs hover:bg-stone-warm">
                                <span class="font-medium text-obsidian">{{ $g->full_name }}</span>
                                <span class="font-mono text-[11px] text-obsidian/60">{{ $g->phone }}</span>
                            </a>
                        @endforeach
                    </div>
                @endif

                @if($invoices->isNotEmpty())
                    <div class="mb-2 border-t border-sandstone/60 pt-2">
                        <p class="px-2 pb-1 text-[10px] font-semibold uppercase tracking-[0.18em] text-obsidian/50">Invoices</p>
                        @foreach($invoices as $inv)
                            <a href="{{ route('documents.invoice', $inv->public_token) }}" target="_blank" @click="open = false" class="flex items-center justify-between rounded-xl px-2.5 py-2 text-xs hover:bg-stone-warm">
                                <span class="font-mono font-semibold text-obsidian">{{ $inv->invoice_number }}</span>
                                <span class="font-mono text-[11px] text-emerald-deep">₹{{ number_format($inv->grand_total, 2) }}</span>
                            </a>
                        @endforeach
                    </div>
                @endif

                @if($properties->isNotEmpty())
                    <div class="border-t border-sandstone/60 pt-2">
                        <p class="px-2 pb-1 text-[10px] font-semibold uppercase tracking-[0.18em] text-obsidian/50">Properties</p>
                        @foreach($properties as $prop)
                            <a href="{{ route('admin.properties') }}" wire:navigate @click="open = false" class="flex items-center justify-between rounded-xl px-2.5 py-2 text-xs hover:bg-stone-warm">
                                <span class="font-medium text-obsidian">{{ $prop->name }}</span>
                                <span class="font-mono text-[10px] text-obsidian/60">{{ $prop->code }}</span>
                            </a>
                        @endforeach
                    </div>
                @endif
            @endif
        </div>
    @endif
</div>
