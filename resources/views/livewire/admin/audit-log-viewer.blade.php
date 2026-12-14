<div class="space-y-8">
    <div class="flex flex-col justify-between gap-4 border-b border-sandstone pb-5 sm:flex-row sm:items-end">
        <div>
            <p class="text-[11px] font-semibold uppercase tracking-[0.22em] text-brass">Compliance & Accountability</p>
            <h1 class="mt-1 font-serif text-3xl font-semibold text-obsidian">Immutable Audit Log Stream</h1>
            <p class="mt-1 text-sm text-obsidian/70">Append-only audit trail recording bookings, check-ins, overrides, payments, refunds, KYC accesses, and role changes.</p>
        </div>

        <input type="search" wire:model.live.debounce.250ms="eventFilter" placeholder="Filter by event key (e.g. refund, booking, auth)..." class="w-full max-w-xs rounded-xl border border-sandstone bg-alabaster px-4 py-2 text-xs">
    </div>

    <div class="overflow-hidden rounded-2xl border border-sandstone bg-alabaster shadow-sm">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-sandstone text-left text-xs">
                <thead class="bg-linen text-[11px] font-semibold uppercase tracking-wider text-obsidian/65">
                    <tr>
                        <th class="px-4 py-3">Timestamp</th>
                        <th class="px-4 py-3">Event</th>
                        <th class="px-4 py-3">Actor</th>
                        <th class="px-4 py-3">Property</th>
                        <th class="px-4 py-3">Details</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-sandstone/70">
                    @forelse($logs as $log)
                        <tr class="hover:bg-stone-warm/35">
                            <td class="px-4 py-3 font-mono text-[11px] text-obsidian/70">{{ $log->created_at?->format('d M Y H:i:s') }}</td>
                            <td class="px-4 py-3 font-mono font-semibold text-obsidian">{{ $log->action }}</td>
                            <td class="px-4 py-3">{{ $log->actor?->name ?? 'Public / System' }}</td>
                            <td class="px-4 py-3 font-mono">{{ $log->property?->code ?? 'GROUP' }}</td>
                            <td class="px-4 py-3 font-mono text-[11px] text-obsidian/70">
                                {{ \Illuminate\Support\Str::limit(json_encode($log->after_json ?? $log->before_json ?? []), 110) }}
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="px-4 py-8 text-center text-obsidian/60">No audit entries matching current filter.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
