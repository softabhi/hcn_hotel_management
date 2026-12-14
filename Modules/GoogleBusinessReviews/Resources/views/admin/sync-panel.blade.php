{{-- Google My Business Live Reviews Integration & Sync Panel (Provided by Modules/GoogleBusinessReviews) --}}
@php
    $syncState = $gmbSyncStatus ?? 'unconfigured';
    $liveApiReviewsCount = $gmbReviews->where('source_mode', 'live_google_api')->count();
    $sandboxReviewsCount = $gmbReviews->where('source_mode', '!=', 'live_google_api')->count();
    $hasValidSyncedFeed = $syncState === 'ok' && !empty($gmbLastSyncedAt);
@endphp
<div class="rounded-3xl border border-sandstone bg-alabaster p-6 shadow-sm">
    <div class="flex flex-wrap items-start justify-between gap-4 border-b border-sandstone pb-4">
        <div>
            <div class="flex flex-wrap items-center gap-2">
                <p class="text-[10px] font-semibold uppercase tracking-[0.22em] text-brass">Live Integration Config ·
                    Modules/GoogleBusinessReviews</p>
                @if ($syncState === 'error')
                    <span class="inline-flex items-center gap-1.5 rounded-full border border-rose-500/35 bg-rose-500/12 px-3 py-0.5 text-[10px] font-bold uppercase tracking-wider text-rose-700">
                        <span class="h-1.5 w-1.5 rounded-full bg-rose-600"></span>
                        Sync Failed · Invalid API / Place ID
                    </span>
                @elseif ($hasValidSyncedFeed)
                    <span class="inline-flex items-center gap-1.5 rounded-full border border-emerald-500/35 bg-emerald-500/12 px-3 py-0.5 text-[10px] font-bold uppercase tracking-wider text-emerald-800">
                        <span class="h-1.5 w-1.5 animate-pulse rounded-full bg-emerald-600"></span>
                        Verified Live API · Synced {{ $gmbLastSyncedAt->diffForHumans() }}
                    </span>
                @else
                    <span class="inline-flex items-center gap-1.5 rounded-full border border-amber-500/35 bg-amber-500/12 px-3 py-0.5 text-[10px] font-bold uppercase tracking-wider text-amber-800">
                        <span class="h-1.5 w-1.5 rounded-full bg-amber-600"></span>
                        Not Synced · Awaiting Valid API Key
                    </span>
                @endif
            </div>
            <h2 class="mt-1.5 font-serif text-2xl font-semibold text-obsidian">Google My Business / Places Live Review Sync
            </h2>
            <p class="mt-1 text-xs text-obsidian/70">Configure a valid Google Cloud Places API Key (<code class="font-mono">AIzaSy...</code>) and Place ID (<code class="font-mono">ChIJ...</code>) per Kolkata
                property to sync verified guest ratings on the Front Website and Flutter App.</p>
        </div>
        <div class="flex flex-wrap items-center gap-2">
            @if ($sandboxReviewsCount > 0)
                <button type="button" wire:click="clearSandboxGoogleReviews"
                    class="rounded-xl border border-rose-300 bg-rose-50 px-3.5 py-2.5 text-xs font-semibold text-rose-700 transition hover:bg-rose-600 hover:text-white">
                    Purge {{ $sandboxReviewsCount }} Demo Reviews
                </button>
            @endif
            <button type="button" wire:click="syncGoogleReviewsNow" wire:loading.attr="disabled"
                class="inline-flex items-center gap-2 rounded-xl bg-obsidian px-4 py-2.5 text-xs font-bold uppercase tracking-wider text-alabaster shadow-sm transition hover:bg-brass hover:text-obsidian disabled:opacity-60">
                <span wire:loading.remove wire:target="syncGoogleReviewsNow">↻ Test &amp; Sync Live Google Reviews</span>
                <span wire:loading wire:target="syncGoogleReviewsNow">Verifying Google API...</span>
            </button>
        </div>
    </div>

    @if ($syncState === 'error' && !empty($gmbSyncError))
        <div class="mt-4 flex items-start gap-3 rounded-2xl border border-rose-500/35 bg-rose-500/10 px-4 py-3 text-xs text-rose-800">
            <span class="mt-0.5 font-bold">⚠</span>
            <div>
                <p class="font-bold uppercase tracking-wider text-[10px] text-rose-900">Google Places API Connection Error (Not Synced)</p>
                <p class="mt-0.5 font-medium">{{ $gmbSyncError }}</p>
            </div>
        </div>
    @endif

    <form wire:submit="saveGoogleReviewsConfig" class="mt-5 space-y-5">
        <div class="grid gap-4 sm:grid-cols-3">
            <div class="sm:col-span-2">
                <label class="mb-1 block text-xs font-semibold text-obsidian/75">Google Places API Key (New v1 /
                    Legacy) *</label>
                <input type="text" wire:model="gmbApiKey"
                    placeholder="AIzaSy... (Google Cloud Places API Key)"
                    class="w-full rounded-xl border {{ $syncState === 'error' ? 'border-rose-400 bg-rose-50/40' : 'border-sandstone bg-linen' }} px-3.5 py-2 font-mono text-xs focus:border-brass focus:outline-none">
            </div>
            <div>
                <label class="mb-1 block text-xs font-semibold text-obsidian/75">Group Default Place ID</label>
                <input type="text" wire:model="gmbOrgPlaceId" placeholder="ChIJ..."
                    class="w-full rounded-xl border border-sandstone bg-linen px-3.5 py-2 font-mono text-xs focus:border-brass focus:outline-none">
            </div>
        </div>

        <div class="grid gap-4 sm:grid-cols-3">
            @foreach ($properties as $prop)
                <div>
                    <label class="mb-1 block text-xs font-semibold text-obsidian/75">{{ $prop->code }} Place
                        ID</label>
                    <input type="text" wire:model="gmbPropertyPlaceIds.{{ $prop->id }}"
                        placeholder="Google Place ID for {{ $prop->area }}"
                        class="w-full rounded-xl border border-sandstone bg-linen px-3.5 py-2 font-mono text-xs focus:border-brass focus:outline-none">
                </div>
            @endforeach
        </div>

        <div class="grid gap-4 sm:grid-cols-3">
            <div>
                <label class="mb-1 block text-xs font-semibold text-obsidian/75">Minimum Star Rating Filter</label>
                <select wire:model="gmbMinRating"
                    class="w-full rounded-xl border border-sandstone bg-linen px-3.5 py-2 text-xs focus:border-brass focus:outline-none">
                    <option value="5">5 ★ Only</option>
                    <option value="4">4 ★ &amp; 5 ★</option>
                    <option value="3">3 ★ &amp; Above</option>
                    <option value="1">All Reviews</option>
                </select>
            </div>
            <div>
                <label class="mb-1 block text-xs font-semibold text-obsidian/75">Max Reviews Showcase</label>
                <input type="number" min="1" max="30" wire:model="gmbMaxReviews"
                    class="w-full rounded-xl border border-sandstone bg-linen px-3.5 py-2 font-mono text-xs focus:border-brass focus:outline-none">
            </div>
            <div>
                <label class="mb-1 block text-xs font-semibold text-obsidian/75">Google Write-a-Review URL</label>
                <input type="url" wire:model="gmbWriteReviewUrl"
                    class="w-full rounded-xl border border-sandstone bg-linen px-3.5 py-2 text-xs focus:border-brass focus:outline-none">
            </div>
        </div>

        <button type="submit"
            class="rounded-xl border border-obsidian bg-alabaster px-4 py-2 text-xs font-semibold text-obsidian hover:bg-obsidian hover:text-alabaster">
            Save Google My Business Config
        </button>
    </form>

    {{-- Synced Reviews Moderation Table --}}
    <div class="mt-6 overflow-hidden rounded-2xl border border-sandstone">
        <div class="flex flex-wrap items-center justify-between gap-2 bg-linen px-4 py-3 text-xs font-semibold text-obsidian">
            <span>
                Verified Live Google Reviews ({{ $liveApiReviewsCount }})
                @if ($sandboxReviewsCount > 0)
                    <span class="ml-1 text-[11px] font-normal text-amber-800">· +{{ $sandboxReviewsCount }} unverified preview row(s)</span>
                @endif
            </span>
            <span class="rounded-full px-2.5 py-0.5 text-[10px] font-bold uppercase tracking-wider {{ $syncState === 'error' ? 'bg-rose-500/15 text-rose-700' : ($hasValidSyncedFeed && $gmbActive ? 'bg-emerald-500/15 text-emerald-800' : 'bg-stone-warm text-obsidian/70') }}">
                @if ($syncState === 'error')
                    Sync Error — Not Live
                @elseif (! $gmbActive)
                    Module Disabled
                @elseif ($hasValidSyncedFeed)
                    Live on Website &amp; App
                @else
                    Not Yet Synced with Valid API
                @endif
            </span>
        </div>
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-sandstone text-left text-xs">
                <thead class="bg-linen/60 text-[10px] font-semibold uppercase tracking-wider text-obsidian/65">
                    <tr>
                        <th class="px-4 py-2.5">Reviewer</th>
                        <th class="px-4 py-2.5">Location</th>
                        <th class="px-4 py-2.5">Rating</th>
                        <th class="px-4 py-2.5">Review Excerpt</th>
                        <th class="px-4 py-2.5">Source</th>
                        <th class="px-4 py-2.5 text-right">Showcase</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-sandstone/70">
                    @forelse($gmbReviews as $rev)
                        <tr>
                            <td class="px-4 py-2.5 font-semibold text-obsidian">
                                {{ $rev->author_name }}
                                <span
                                    class="block text-[10px] font-normal text-obsidian/55">{{ $rev->relative_time_description }}</span>
                            </td>
                            <td class="px-4 py-2.5 text-[11px] text-obsidian/75">{{ $rev->business_location_name }}</td>
                            <td class="px-4 py-2.5 font-mono font-bold text-amber-600">{{ $rev->rating }} ★</td>
                            <td class="px-4 py-2.5 max-w-md text-[11px] text-obsidian/80">
                                {{ \Illuminate\Support\Str::limit($rev->comment, 110) }}</td>
                            <td class="px-4 py-2.5 font-mono text-[10px]">
                                @if ($rev->source_mode === 'live_google_api')
                                    <span class="rounded-full bg-emerald-500/15 px-2 py-0.5 font-bold uppercase text-emerald-800">LIVE API</span>
                                @else
                                    <span class="rounded-full bg-amber-500/15 px-2 py-0.5 font-bold uppercase text-amber-800">DEMO (NOT SYNCED)</span>
                                @endif
                            </td>
                            <td class="px-4 py-2.5 text-right">
                                <button type="button" wire:click="toggleReviewVisibility({{ $rev->id }})"
                                    class="rounded-lg px-2.5 py-1 text-[10px] font-semibold {{ $rev->is_visible ? 'bg-emerald-deep/15 text-emerald-deep' : 'bg-stone-warm text-obsidian/60' }}">
                                    {{ $rev->is_visible ? 'Visible' : 'Hidden' }}
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-4 py-6 text-center text-obsidian/60">No reviews fetched yet.
                                Click "Sync Live Google Reviews Now".</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
