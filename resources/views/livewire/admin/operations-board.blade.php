<div class="space-y-8">
    <div class="flex flex-col justify-between gap-4 border-b border-sandstone pb-5 sm:flex-row sm:items-end">
        <div>
            <p class="text-[11px] font-semibold uppercase tracking-[0.22em] text-brass">Housekeeping, Maintenance & Assets</p>
            <h1 class="mt-1 font-serif text-3xl font-semibold text-obsidian">Operations & Maintenance Board</h1>
            <p class="mt-1 text-sm text-obsidian/70">Coordinate room/bed cleaning turnover, engineering tickets with OOO inventory locks, lost & found, and linen supplies.</p>
        </div>

        <select wire:model.live="propertyId" class="rounded-xl border border-sandstone bg-alabaster px-3.5 py-2 text-xs font-semibold text-obsidian">
            @foreach($properties as $prop)
                <option value="{{ $prop->id }}">{{ $prop->code }} — {{ $prop->name }}</option>
            @endforeach
        </select>
    </div>

    @if($flashMessage)
        <div class="rounded-2xl border border-emerald-deep/25 bg-emerald-deep/10 px-4 py-3 text-sm font-medium text-emerald-deep">{{ $flashMessage }}</div>
    @endif

    <div class="grid gap-8 lg:grid-cols-12">
        {{-- Left Column: HK Queue & Maintenance Tickets --}}
        <div class="space-y-6 lg:col-span-7">
            <div class="rounded-2xl border border-sandstone bg-alabaster p-5 shadow-sm">
                <h2 class="font-serif text-lg font-semibold text-obsidian">Housekeeping Turnover Queue ({{ $hkTasks->count() }})</h2>
                <div class="mt-4 space-y-2.5 text-xs" data-js-list data-page-size="6" data-pager-key="ops-hk">
                    @forelse($hkTasks as $task)
                        <div class="flex flex-wrap items-center justify-between gap-3 rounded-xl border border-sandstone/80 bg-linen px-4 py-3">
                            <div>
                                <div class="flex items-center gap-2">
                                    <span class="font-mono font-bold text-obsidian">{{ $task->property?->code }}</span>
                                    <span class="font-semibold text-obsidian">
                                        {{ $task->bed ? "Bed {$task->bed->bed_code} (Rm {$task->room?->room_number})" : "Room {$task->room?->room_number}" }}
                                    </span>
                                    <span class="rounded bg-stone-warm px-2 py-0.5 text-[10px] font-semibold uppercase">{{ str_replace('_', ' ', $task->task_type) }}</span>
                                </div>
                                <p class="mt-1 text-obsidian/65">{{ $task->notes ?: 'Turnover & sanitization checklist' }} · Status: <strong>{{ strtoupper($task->status) }}</strong></p>
                            </div>
                            <div class="flex gap-1.5">
                                @if($task->status === 'pending')
                                    <button type="button" wire:click="advanceHousekeeping({{ $task->id }}, 'in_progress')" class="rounded-lg border border-sandstone bg-alabaster px-2.5 py-1 font-semibold hover:border-obsidian">Start</button>
                                @endif
                                @if(in_array($task->status, ['pending', 'in_progress'], true))
                                    <button type="button" wire:click="advanceHousekeeping({{ $task->id }}, 'completed')" class="rounded-lg bg-emerald-deep px-2.5 py-1 font-semibold text-alabaster">Mark Clean</button>
                                @endif
                                @if($task->status === 'completed')
                                    <button type="button" wire:click="advanceHousekeeping({{ $task->id }}, 'inspected')" class="rounded-lg bg-obsidian px-2.5 py-1 font-semibold text-brass-light">Inspect ✓</button>
                                @endif
                            </div>
                        </div>
                    @empty
                        <p class="text-obsidian/60">No active housekeeping tasks.</p>
                    @endforelse
                </div>
            </div>

            <div class="rounded-2xl border border-sandstone bg-alabaster p-5 shadow-sm">
                <h2 class="font-serif text-lg font-semibold text-obsidian">Engineering & Maintenance Tickets ({{ $tickets->count() }})</h2>
                <div class="mt-4 space-y-2.5 text-xs" data-js-list data-page-size="6" data-pager-key="ops-tickets">
                    @forelse($tickets as $t)
                        <div class="flex flex-wrap items-center justify-between gap-3 rounded-xl border border-sandstone/80 bg-linen px-4 py-3">
                            <div>
                                <div class="flex items-center gap-2">
                                    <span class="font-mono font-bold text-obsidian">{{ $t->ticket_number }}</span>
                                    <span class="rounded px-2 py-0.5 text-[10px] font-semibold uppercase {{ $t->blocks_inventory ? 'bg-amber-burnt/15 text-amber-burnt' : 'bg-stone-warm text-obsidian' }}">
                                        {{ $t->blocks_inventory ? 'OOO BLOCKING' : strtoupper($t->severity) }}
                                    </span>
                                    <span class="font-mono text-[11px] text-obsidian/65">
                                        {{ $t->bed ? "Bed {$t->bed->bed_code}" : ($t->room ? "Room {$t->room->room_number}" : 'Common Area') }}
                                    </span>
                                </div>
                                <p class="mt-1 font-semibold text-obsidian">{{ $t->title }}</p>
                                <p class="text-obsidian/65">{{ $t->description }}</p>
                            </div>
                            @if($t->status !== 'resolved')
                                <button type="button" wire:click="resolveTicket({{ $t->id }})" class="rounded-lg bg-emerald-deep px-3 py-1.5 font-semibold text-alabaster hover:opacity-90">
                                    Resolve & Restore
                                </button>
                            @else
                                <span class="rounded-full bg-emerald-deep/10 px-2.5 py-1 text-[10px] font-semibold uppercase text-emerald-deep">Resolved</span>
                            @endif
                        </div>
                    @empty
                        <p class="text-obsidian/60">No maintenance tickets logged.</p>
                    @endforelse
                </div>
            </div>
        </div>

        {{-- Right Column: Raise Ticket, Lost & Found, Supplies --}}
        <div class="space-y-6 lg:col-span-5">
            <div class="rounded-2xl border border-sandstone bg-alabaster p-5 shadow-sm">
                <h3 class="font-serif text-lg font-semibold text-obsidian">Raise Maintenance Ticket (With Optional OOO Lock)</h3>
                <form wire:submit="createTicket" class="mt-3 space-y-3 text-xs">
                    <div class="grid grid-cols-2 gap-2">
                        <select wire:model="ticketRoomId" class="rounded-xl border border-sandstone bg-linen px-2.5 py-2">
                            <option value="">Room (optional)</option>
                            @foreach($rooms as $r)
                                <option value="{{ $r->id }}">Room {{ $r->room_number }}</option>
                            @endforeach
                        </select>
                        <select wire:model="ticketBedId" class="rounded-xl border border-sandstone bg-linen px-2.5 py-2">
                            <option value="">Hostel Bed (optional)</option>
                            @foreach($beds as $b)
                                <option value="{{ $b->id }}">{{ $b->bed_code }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="grid grid-cols-2 gap-2">
                        <select wire:model="ticketCategory" class="rounded-xl border border-sandstone bg-linen px-2.5 py-2">
                            <option value="plumbing">Plumbing</option>
                            <option value="electrical">Electrical</option>
                            <option value="hvac">AC / HVAC</option>
                            <option value="wifi">Wi-Fi / Router</option>
                            <option value="furniture">Furniture</option>
                        </select>
                        <select wire:model="ticketSeverity" class="rounded-xl border border-sandstone bg-linen px-2.5 py-2">
                            <option value="low">Low</option>
                            <option value="medium">Medium</option>
                            <option value="high">High</option>
                            <option value="critical">Critical</option>
                        </select>
                    </div>
                    <input type="text" wire:model="ticketTitle" placeholder="Issue summary" class="w-full rounded-xl border border-sandstone bg-linen px-3 py-2">
                    <textarea wire:model="ticketDescription" rows="2" placeholder="Describe issue..." class="w-full rounded-xl border border-sandstone bg-linen px-3 py-2"></textarea>
                    <label class="flex items-center gap-2 text-obsidian/80">
                        <input type="checkbox" wire:model="blocksInventory">
                        <span>Mark room/bed Out-of-Order (automatically blocks public & desk bookings)</span>
                    </label>
                    <div class="grid grid-cols-2 gap-2">
                        <input type="date" wire:model="oooFrom" class="rounded-xl border border-sandstone bg-linen px-2.5 py-2 font-mono">
                        <input type="date" wire:model="oooTo" class="rounded-xl border border-sandstone bg-linen px-2.5 py-2 font-mono">
                    </div>
                    <button type="submit" class="w-full rounded-xl bg-obsidian px-4 py-2.5 font-semibold text-alabaster hover:bg-brass hover:text-obsidian">Log Maintenance Ticket</button>
                </form>
            </div>

            <div class="rounded-2xl border border-sandstone bg-alabaster p-5 shadow-sm">
                <h3 class="font-serif text-lg font-semibold text-obsidian">Housekeeping Supplies Stock</h3>
                <div class="mt-3 space-y-2 text-xs" data-js-list data-page-size="6" data-pager-key="ops-supplies">
                    @forelse($supplies as $s)
                        <div class="flex items-center justify-between rounded-xl bg-linen px-3 py-2">
                            <div>
                                <span class="font-semibold text-obsidian">{{ $s->item_name }}</span>
                                <span class="ml-2 font-mono text-[11px] {{ $s->quantity_on_hand <= $s->reorder_level ? 'font-bold text-amber-burnt' : 'text-obsidian/65' }}">
                                    {{ $s->quantity_on_hand }} {{ $s->unit }}
                                </span>
                            </div>
                            <div class="flex gap-1">
                                <button type="button" wire:click="adjustSupply({{ $s->id }}, -1)" class="rounded border border-sandstone px-2 py-0.5 hover:bg-stone-warm">-</button>
                                <button type="button" wire:click="adjustSupply({{ $s->id }}, 5)" class="rounded border border-sandstone px-2 py-0.5 hover:bg-stone-warm">+5</button>
                            </div>
                        </div>
                    @empty
                        <p class="text-obsidian/60">No supplies tracked yet.</p>
                    @endforelse
                </div>
            </div>

            <div class="rounded-2xl border border-sandstone bg-alabaster p-5 shadow-sm">
                <h3 class="font-serif text-lg font-semibold text-obsidian">Lost & Found Registry</h3>
                <form wire:submit="logLostAndFound" class="mt-3 flex gap-2 text-xs">
                    <input type="text" wire:model="lfItemName" placeholder="Item found" class="w-full rounded-xl border border-sandstone bg-linen px-3 py-2">
                    <input type="text" wire:model="lfLocation" placeholder="Where?" class="w-28 rounded-xl border border-sandstone bg-linen px-2.5 py-2">
                    <button type="submit" class="shrink-0 rounded-xl bg-obsidian px-3 py-2 font-semibold text-alabaster">Log</button>
                </form>
                <div class="mt-3 space-y-1.5 text-xs" data-js-list data-page-size="5" data-pager-key="ops-lf">
                    @foreach($lostFound as $lf)
                        <p class="flex justify-between rounded-lg bg-linen px-3 py-2">
                            <span>{{ $lf->item_name }} ({{ $lf->found_location }})</span>
                            <span class="font-mono text-[10px] uppercase text-obsidian/65">{{ $lf->status }}</span>
                        </p>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</div>
