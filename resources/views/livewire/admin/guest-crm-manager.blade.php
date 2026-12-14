<div class="space-y-8">
    <div class="flex flex-col justify-between gap-4 border-b border-sandstone pb-5 lg:flex-row lg:items-end">
        <div>
            <p class="text-[11px] font-semibold uppercase tracking-[0.22em] text-brass">Customer Intelligence & De-Duplication</p>
            <h1 class="mt-1 font-serif text-3xl font-semibold text-obsidian">Guest CRM & Stay History</h1>
            <p class="mt-1 text-sm text-obsidian/70">Create, view, edit, and manage guest profiles with profile photos, corporate GSTINs, VIP flags, incident logs, and duplicate merges.</p>
        </div>

        <div class="flex flex-wrap items-center gap-2.5">
            <select wire:model.live="vipFilter" class="rounded-xl border border-sandstone bg-alabaster px-3 py-2 text-xs font-medium text-obsidian focus:border-brass focus:outline-none">
                <option value="all">All Statuses</option>
                <option value="vip">VIP Guests Only</option>
                <option value="standard">Standard Guests</option>
                <option value="blacklisted">Restricted / Flagged</option>
            </select>
            <input type="search" wire:model.live.debounce.250ms="search" placeholder="Search name, phone, email, GSTIN..." class="w-full rounded-xl border border-sandstone bg-alabaster px-4 py-2 text-xs focus:border-brass focus:outline-none sm:w-64">
            @if($canManageCrm)
                <button type="button" wire:click="openCreateGuestModal" class="inline-flex items-center gap-1.5 rounded-xl bg-obsidian px-4 py-2 text-xs font-semibold text-alabaster shadow-sm transition hover:bg-emerald-deep">
                    <span>+ Add New Guest</span>
                </button>
            @endif
        </div>
    </div>

    @if($flashMessage)
        <div class="rounded-2xl border border-emerald-deep/25 bg-emerald-deep/10 px-4 py-3 text-sm font-medium text-emerald-deep">{{ $flashMessage }}</div>
    @endif
    @if($errorMessage)
        <div class="rounded-2xl border border-amber-burnt/30 bg-amber-burnt/10 px-4 py-3 text-sm font-medium text-amber-burnt">{{ $errorMessage }}</div>
    @endif

    @if($duplicates->isNotEmpty())
        <div class="rounded-2xl border border-brass/50 bg-brass/10 p-5">
            <h2 class="font-serif text-lg font-semibold text-obsidian">Potential Duplicate Guest Profiles ({{ $duplicates->count() }})</h2>
            <p class="mt-1 text-xs text-obsidian/75">Matching normalized phone numbers or emails detected across stays. Merging preserves all bookings, documents, and consents cleanly.</p>
            <div class="mt-3 space-y-2.5" data-js-list data-page-size="5" data-pager-key="crm-dups">
                @foreach($duplicates as $group)
                    @php
                        $primary = $group['guests']->first();
                        $secondaries = $group['guests']->slice(1);
                    @endphp
                    @foreach($secondaries as $dup)
                        <div class="flex flex-wrap items-center justify-between gap-3 rounded-xl border border-sandstone bg-alabaster px-4 py-3 text-xs">
                            <div>
                                <span class="font-semibold text-obsidian">{{ $primary->full_name }} (#{{ $primary->id }})</span>
                                <span class="mx-2 text-brass">← merge duplicate ←</span>
                                <span class="font-semibold text-obsidian">{{ $dup->full_name }} (#{{ $dup->id }})</span>
                                <span class="ml-2 font-mono text-[11px] text-obsidian/60">({{ $group['key'] }})</span>
                            </div>
                            <button type="button" wire:click="mergePair({{ $primary->id }}, {{ $dup->id }})" class="rounded-lg bg-obsidian px-3.5 py-1.5 font-semibold text-alabaster hover:bg-brass hover:text-obsidian">
                                Merge Profiles
                            </button>
                        </div>
                    @endforeach
                @endforeach
            </div>
        </div>
    @endif

    <div class="grid gap-8 lg:grid-cols-12">
        <div class="overflow-hidden rounded-2xl border border-sandstone bg-alabaster shadow-sm lg:col-span-8">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-sandstone text-left text-xs" data-page-size="10" data-pager-key="crm-guests-table">
                    <thead class="bg-linen text-[11px] font-semibold uppercase tracking-wider text-obsidian/65">
                        <tr>
                            <th class="px-3 py-3" data-serial-col>S.No.</th>
                            <th class="px-4 py-3">Guest</th>
                            <th class="px-4 py-3">Contact</th>
                            <th class="px-3 py-3">Home Property</th>
                            <th class="px-3 py-3 text-right">Stays</th>
                            <th class="px-3 py-3 text-right">Flags</th>
                            <th class="px-4 py-3 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-sandstone/70">
                        @forelse($guests as $idx => $g)
                            @php
                                $photoUrl = $g->resolvedProfilePhotoUrl();
                            @endphp
                            <tr class="hover:bg-stone-warm/40">
                                <td class="px-3 py-3 font-mono text-[11px] text-obsidian/65" data-serial-cell>{{ $idx + 1 }}</td>
                                <td class="px-4 py-3">
                                    <div class="flex items-center gap-3">
                                        @if($photoUrl)
                                            <img src="{{ $photoUrl }}" alt="{{ $g->full_name }}" class="h-10 w-10 shrink-0 rounded-xl object-cover shadow-xs ring-1 ring-sandstone">
                                        @else
                                            <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-gradient-to-br from-emerald-deep via-aurora-indigo to-brass font-serif text-xs font-bold tracking-wider text-white shadow-xs">
                                                {{ $g->initials() }}
                                            </span>
                                        @endif
                                        <div class="min-w-0">
                                            <p class="font-semibold text-obsidian">
                                                {{ $g->full_name }}
                                                @if($g->vip_status === 'vip')
                                                    <span class="ml-1 rounded bg-brass/25 px-1.5 py-0.5 text-[10px] font-bold text-obsidian">VIP</span>
                                                @endif
                                                @if($g->vip_status === 'blacklisted')
                                                    <span class="ml-1 rounded bg-amber-burnt/20 px-1.5 py-0.5 text-[10px] font-bold text-amber-burnt">RESTRICTED</span>
                                                @endif
                                            </p>
                                            <p class="truncate text-[11px] text-obsidian/60">
                                                {{ collect([$g->city, $g->state])->filter()->implode(', ') ?: $g->nationality }}
                                                @if($g->company_gstin)
                                                    · <span class="font-mono text-[10px] text-aurora-indigo">{{ $g->company_gstin }}</span>
                                                @endif
                                            </p>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-4 py-3 font-mono text-[11px]">
                                    <span class="block text-obsidian">{{ $g->phone }}</span>
                                    <span class="text-obsidian/60">{{ $g->email ?: '—' }}</span>
                                </td>
                                <td class="px-3 py-3 font-mono text-obsidian/75">{{ $g->primaryProperty?->code ?? 'GROUP' }}</td>
                                <td class="px-3 py-3 text-right font-mono font-semibold">{{ $g->bookings_count }}</td>
                                <td class="px-3 py-3 text-right">
                                    @if($canManageCrm)
                                        <div class="inline-flex gap-1">
                                            <button type="button" wire:click="toggleVip({{ $g->id }})" class="rounded-lg border border-sandstone px-2 py-1 text-[11px] font-semibold hover:bg-stone-warm">
                                                {{ $g->vip_status === 'vip' ? 'Un-VIP' : 'VIP' }}
                                            </button>
                                            <button type="button" wire:click="toggleBlacklist({{ $g->id }})" class="rounded-lg border border-sandstone px-2 py-1 text-[11px] font-semibold hover:bg-stone-warm">
                                                {{ $g->vip_status === 'blacklisted' ? 'Allow' : 'Restrict' }}
                                            </button>
                                        </div>
                                    @else
                                        <span class="font-mono text-[11px] uppercase text-obsidian/60">{{ $g->vip_status }}</span>
                                    @endif
                                </td>
                                <td class="px-4 py-3 text-right">
                                    <div class="inline-flex flex-wrap justify-end gap-1.5">
                                        <button type="button" wire:click="viewGuest({{ $g->id }})" class="rounded-lg border border-sandstone bg-white px-2.5 py-1 text-[11px] font-semibold text-obsidian hover:border-aurora-indigo hover:text-aurora-indigo">
                                            View
                                        </button>
                                        @if($canManageCrm)
                                            <button type="button" wire:click="editGuest({{ $g->id }})" class="rounded-lg border border-emerald-deep/30 bg-emerald-deep/10 px-2.5 py-1 text-[11px] font-semibold text-emerald-deep hover:bg-emerald-deep hover:text-white">
                                                Edit
                                            </button>
                                        @endif
                                        @if($isAdminOnly)
                                            <button type="button" wire:click="deleteGuest({{ $g->id }})" wire:confirm="Permanently delete guest profile {{ $g->full_name }}?" class="rounded-lg border border-rose-300 bg-rose-50 px-2.5 py-1 text-[11px] font-semibold text-rose-700 hover:bg-rose-600 hover:text-white">
                                                Delete
                                            </button>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr data-empty-placeholder>
                                <td colspan="7" class="px-4 py-8 text-center text-obsidian/60">No guest profiles found in active property scope.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="space-y-6 lg:col-span-4">
            <div class="rounded-2xl border border-sandstone bg-alabaster p-5 shadow-sm">
                <h2 class="font-serif text-lg font-semibold text-obsidian">Log Guest Note / Incident</h2>
                <form wire:submit="addIncident" class="mt-3 space-y-3">
                    <select wire:model="incidentGuestId" class="w-full rounded-xl border border-sandstone bg-linen px-3 py-2 text-xs">
                        <option value="">Select guest...</option>
                        @foreach($guests as $g)
                            <option value="{{ $g->id }}">{{ $g->full_name }} ({{ $g->phone }})</option>
                        @endforeach
                    </select>
                    <select wire:model="incidentType" class="w-full rounded-xl border border-sandstone bg-linen px-3 py-2 text-xs">
                        <option value="note">Preference / Hospitality Note</option>
                        <option value="noise">Noise / Curfew Warning</option>
                        <option value="damage">Room Damage Report</option>
                        <option value="payment_issue">Payment Dispute</option>
                    </select>
                    <textarea wire:model="incidentSummary" rows="3" placeholder="Incident details..." class="w-full rounded-xl border border-sandstone bg-linen px-3 py-2 text-xs"></textarea>
                    <button type="submit" class="w-full rounded-xl bg-obsidian px-4 py-2.5 text-xs font-semibold text-alabaster hover:bg-brass hover:text-obsidian">
                        Save CRM Log
                    </button>
                </form>
            </div>

            <div class="rounded-2xl border border-sandstone bg-alabaster p-5 shadow-sm">
                <h2 class="font-serif text-lg font-semibold text-obsidian">Recent Incident Logs</h2>
                <div class="mt-3 space-y-2.5 text-xs" data-js-list data-page-size="5" data-pager-key="crm-incidents">
                    @forelse($incidents as $inc)
                        <div class="rounded-xl bg-linen p-3">
                            <p class="font-semibold text-obsidian">{{ $inc->guest?->full_name }} <span class="ml-1 font-mono text-[10px] text-obsidian/55">({{ strtoupper($inc->category) }})</span></p>
                            <p class="mt-1 text-obsidian/75">{{ $inc->description }}</p>
                        </div>
                    @empty
                        <p class="text-obsidian/60" data-empty-placeholder>No guest incident logs.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>

    {{-- Create / Edit / View Guest Profile Modal --}}
    @if($showGuestModal)
        <div wire:key="guest-crm-modal" data-modal-root="true" class="fixed inset-0 z-50 flex items-center justify-center overflow-y-auto bg-midnight/75 p-4 backdrop-blur-sm">
            <div wire:key="guest-crm-modal-card" class="my-8 w-full max-w-3xl overflow-hidden rounded-3xl border border-sandstone bg-white shadow-2xl">
                <div class="flex items-center justify-between border-b border-sandstone bg-linen px-6 py-4">
                    <div>
                        <p class="text-[10px] font-bold uppercase tracking-[0.22em] text-brass">
                            {{ $guestModalMode === 'create' ? 'New Guest Registration' : ($guestModalMode === 'view' ? 'Guest 360° Dossier' : 'Edit Guest Record') }}
                        </p>
                        <h3 class="font-serif text-2xl font-semibold text-obsidian">
                            {{ $guestModalMode === 'create' ? 'Create Guest CRM Profile' : $guestFullName }}
                        </h3>
                    </div>
                    <button type="button" wire:click="closeGuestModal" class="rounded-xl border border-sandstone bg-white px-3 py-1.5 text-xs font-semibold text-obsidian hover:bg-stone-warm">
                        Close ✕
                    </button>
                </div>

                @if($guestModalMode === 'view' && $viewingGuest)
                    <div class="max-h-[78vh] space-y-6 overflow-y-auto p-6 text-xs">
                        <div class="flex flex-col gap-5 rounded-2xl border border-sandstone bg-linen/60 p-5 sm:flex-row sm:items-center sm:justify-between">
                            <div class="flex items-center gap-4">
                                @if($viewingGuest->resolvedProfilePhotoUrl())
                                    <img src="{{ $viewingGuest->resolvedProfilePhotoUrl() }}" alt="{{ $viewingGuest->full_name }}" class="h-20 w-20 rounded-2xl object-cover shadow-md ring-2 ring-brass/40">
                                @else
                                    <span class="flex h-20 w-20 items-center justify-center rounded-2xl bg-gradient-to-br from-emerald-deep via-aurora-indigo to-brass font-serif text-2xl font-bold text-white shadow-md">
                                        {{ $viewingGuest->initials() }}
                                    </span>
                                @endif
                                <div>
                                    <div class="flex flex-wrap items-center gap-2">
                                        <h4 class="font-serif text-2xl font-semibold text-obsidian">{{ $viewingGuest->full_name }}</h4>
                                        <span class="rounded-full bg-obsidian px-2.5 py-0.5 text-[10px] font-bold uppercase text-brass-light">{{ $viewingGuest->vip_status }}</span>
                                    </div>
                                    <p class="mt-1 font-mono text-obsidian/75">{{ $viewingGuest->phone }} · {{ $viewingGuest->email ?: 'No email on file' }}</p>
                                    <p class="mt-1 text-obsidian/65">
                                        Home Property: <strong>{{ $viewingGuest->primaryProperty?->name ?? 'All Properties' }}</strong> ·
                                        Nationality: {{ $viewingGuest->nationality }}
                                        @if($viewingGuest->gender) · Gender: {{ ucfirst($viewingGuest->gender) }} @endif
                                    </p>
                                </div>
                            </div>
                            <div class="flex flex-wrap gap-2">
                                @if($canManageCrm)
                                    <button type="button" wire:click="editGuest({{ $viewingGuest->id }})" class="rounded-xl bg-obsidian px-4 py-2 font-semibold text-alabaster hover:bg-emerald-deep">
                                        Edit Profile
                                    </button>
                                @endif
                                @if($isAdminOnly)
                                    <button type="button" wire:click="deleteGuest({{ $viewingGuest->id }})" wire:confirm="Permanently delete {{ $viewingGuest->full_name }}?" class="rounded-xl border border-rose-300 bg-rose-50 px-4 py-2 font-semibold text-rose-700 hover:bg-rose-600 hover:text-white">
                                        Delete
                                    </button>
                                @endif
                            </div>
                        </div>

                        <div class="grid gap-4 sm:grid-cols-2">
                            <div class="rounded-2xl border border-sandstone p-4">
                                <p class="text-[10px] font-bold uppercase tracking-wider text-obsidian/55">Address & Location</p>
                                <p class="mt-1.5 font-medium text-obsidian">{{ $viewingGuest->address_line ?: '—' }}</p>
                                <p class="text-obsidian/70">{{ collect([$viewingGuest->city, $viewingGuest->state, $viewingGuest->country])->filter()->implode(', ') }}</p>
                            </div>
                            <div class="rounded-2xl border border-sandstone p-4">
                                <p class="text-[10px] font-bold uppercase tracking-wider text-obsidian/55">Corporate Billing & Notes</p>
                                <p class="mt-1.5 font-medium text-obsidian">{{ $viewingGuest->company_name ?: 'Personal Stay Profile' }}</p>
                                <p class="font-mono text-aurora-indigo">{{ $viewingGuest->company_gstin ? 'GSTIN: '.$viewingGuest->company_gstin : 'No GSTIN saved' }}</p>
                                @if($viewingGuest->notes)
                                    <p class="mt-2 rounded-lg bg-linen p-2 text-obsidian/75">{{ $viewingGuest->notes }}</p>
                                @endif
                            </div>
                        </div>

                        <div>
                            <h5 class="font-serif text-lg font-semibold text-obsidian">Recent Stays ({{ $viewingGuest->bookings->count() }})</h5>
                            <div class="mt-2 space-y-2">
                                @forelse($viewingGuest->bookings as $bk)
                                    <div class="flex flex-wrap items-center justify-between gap-2 rounded-xl border border-sandstone bg-linen/50 px-4 py-2.5">
                                        <div>
                                            <span class="font-mono font-bold text-aurora-indigo">{{ $bk->booking_number }}</span>
                                            <span class="ml-2 font-medium text-obsidian">{{ $bk->property?->name }}</span>
                                            <span class="ml-2 text-obsidian/60">{{ $bk->check_in_date?->format('d M Y') }} → {{ $bk->check_out_date?->format('d M Y') }}</span>
                                        </div>
                                        <div class="font-mono font-semibold text-obsidian">
                                            ₹{{ number_format((float) $bk->total_amount, 2) }} · {{ strtoupper($bk->status->value) }}
                                        </div>
                                    </div>
                                @empty
                                    <p class="text-obsidian/60">No reservations linked to this guest yet.</p>
                                @endforelse
                            </div>
                        </div>
                    </div>
                @else
                    <form wire:submit="saveGuest" class="max-h-[78vh] space-y-5 overflow-y-auto p-6 text-xs">
                        {{-- Profile Photo Upload & Preview --}}
                        <div class="flex flex-col gap-4 rounded-2xl border border-sandstone bg-linen/60 p-4 sm:flex-row sm:items-center">
                            <div class="shrink-0">
                                @if($guestPhotoUpload)
                                    <img src="{{ $guestPhotoUpload->temporaryUrl() }}" alt="Preview" class="h-16 w-16 rounded-2xl object-cover shadow-sm ring-2 ring-emerald-deep/40">
                                @elseif($guestPhotoUrl !== '')
                                    <img src="{{ $guestPhotoUrl }}" alt="Guest avatar" class="h-16 w-16 rounded-2xl object-cover shadow-sm ring-1 ring-sandstone">
                                @else
                                    <span class="flex h-16 w-16 items-center justify-center rounded-2xl bg-gradient-to-br from-emerald-deep via-aurora-indigo to-brass font-serif text-lg font-bold text-white">
                                        {{ mb_strtoupper(mb_substr($guestFullName ?: 'G', 0, 1)) }}
                                    </span>
                                @endif
                            </div>
                            <div class="min-w-0 flex-1 space-y-2">
                                <label class="block font-semibold text-obsidian">Guest Profile Photo (Optional Upload or Image URL)</label>
                                <div class="grid gap-2 sm:grid-cols-2">
                                    <input wire:key="guest-photo-upload-input" type="file" wire:model="guestPhotoUpload" accept="image/*" class="w-full rounded-xl border border-sandstone bg-white px-3 py-1.5 text-[11px]">
                                    <input wire:key="guest-photo-url-input" type="text" wire:model="guestPhotoUrl" placeholder="Or paste image URL (/storage/... or https://...)" class="w-full rounded-xl border border-sandstone bg-white px-3 py-1.5 text-[11px]">
                                </div>
                                @error('guestPhotoUpload') <span class="block text-amber-burnt">{{ $message }}</span> @enderror
                                @if($guestPhotoUrl !== '' || $guestPhotoUpload)
                                    <button type="button" wire:click="removeGuestPhoto" class="text-[11px] font-semibold text-rose-600 hover:underline">Remove Profile Photo</button>
                                @endif
                            </div>
                        </div>

                        <div class="grid gap-4 sm:grid-cols-3">
                            <div class="sm:col-span-2">
                                <label class="mb-1 block font-semibold text-obsidian/75">Full Name *</label>
                                <input type="text" wire:model="guestFullName" required placeholder="e.g. Dr. Indranil Mukherjee" class="w-full rounded-xl border border-sandstone bg-linen px-3 py-2 text-sm">
                                @error('guestFullName') <span class="text-amber-burnt">{{ $message }}</span> @enderror
                            </div>
                            <div>
                                <label class="mb-1 block font-semibold text-obsidian/75">Profile Status *</label>
                                <select wire:model="guestVipStatus" class="w-full rounded-xl border border-sandstone bg-linen px-3 py-2 text-sm">
                                    <option value="standard">Standard Guest</option>
                                    <option value="vip">VIP Guest</option>
                                    <option value="blacklisted">Restricted / Blacklisted</option>
                                </select>
                            </div>
                        </div>

                        <div class="grid gap-4 sm:grid-cols-3">
                            <div>
                                <label class="mb-1 block font-semibold text-obsidian/75">Mobile Phone *</label>
                                <input type="text" wire:model="guestPhone" required placeholder="+919830012345" class="w-full rounded-xl border border-sandstone bg-linen px-3 py-2 font-mono text-sm">
                                @error('guestPhone') <span class="text-amber-burnt">{{ $message }}</span> @enderror
                            </div>
                            <div>
                                <label class="mb-1 block font-semibold text-obsidian/75">Email Address</label>
                                <input type="email" wire:model="guestEmail" placeholder="guest@example.com" class="w-full rounded-xl border border-sandstone bg-linen px-3 py-2 text-sm">
                                @error('guestEmail') <span class="text-amber-burnt">{{ $message }}</span> @enderror
                            </div>
                            <div>
                                <label class="mb-1 block font-semibold text-obsidian/75">Home Property</label>
                                <select wire:model="guestPrimaryPropertyId" class="w-full rounded-xl border border-sandstone bg-linen px-3 py-2 text-sm">
                                    <option value="">Group / All Properties</option>
                                    @foreach($properties as $prop)
                                        <option value="{{ $prop->id }}">{{ $prop->code }} — {{ $prop->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div class="grid gap-4 sm:grid-cols-4">
                            <div>
                                <label class="mb-1 block font-semibold text-obsidian/75">Gender</label>
                                <select wire:model="guestGender" class="w-full rounded-xl border border-sandstone bg-linen px-3 py-2">
                                    <option value="">Prefer not to say</option>
                                    <option value="male">Male</option>
                                    <option value="female">Female</option>
                                    <option value="other">Other</option>
                                </select>
                            </div>
                            <div>
                                <label class="mb-1 block font-semibold text-obsidian/75">Date of Birth</label>
                                <input type="date" wire:model="guestDob" class="w-full rounded-xl border border-sandstone bg-linen px-3 py-2 font-mono">
                            </div>
                            <div>
                                <label class="mb-1 block font-semibold text-obsidian/75">Nationality</label>
                                <input type="text" wire:model="guestNationality" class="w-full rounded-xl border border-sandstone bg-linen px-3 py-2">
                            </div>
                            <div>
                                <label class="mb-1 block font-semibold text-obsidian/75">Country</label>
                                <input type="text" wire:model="guestCountry" class="w-full rounded-xl border border-sandstone bg-linen px-3 py-2">
                            </div>
                        </div>

                        <div class="grid gap-4 sm:grid-cols-3">
                            <div>
                                <label class="mb-1 block font-semibold text-obsidian/75">City</label>
                                <input type="text" wire:model="guestCity" class="w-full rounded-xl border border-sandstone bg-linen px-3 py-2">
                            </div>
                            <div>
                                <label class="mb-1 block font-semibold text-obsidian/75">State</label>
                                <input type="text" wire:model="guestState" class="w-full rounded-xl border border-sandstone bg-linen px-3 py-2">
                            </div>
                            <div>
                                <label class="mb-1 block font-semibold text-obsidian/75">Street Address</label>
                                <input type="text" wire:model="guestAddress" placeholder="House / Street / Landmark" class="w-full rounded-xl border border-sandstone bg-linen px-3 py-2">
                            </div>
                        </div>

                        <div class="grid gap-4 sm:grid-cols-2">
                            <div>
                                <label class="mb-1 block font-semibold text-obsidian/75">Corporate / Company Name</label>
                                <input type="text" wire:model="guestCompanyName" placeholder="Optional B2B billing entity" class="w-full rounded-xl border border-sandstone bg-linen px-3 py-2">
                            </div>
                            <div>
                                <label class="mb-1 block font-semibold text-obsidian/75">Corporate GSTIN</label>
                                <input type="text" wire:model="guestCompanyGstin" placeholder="19AABCH1234F1Z5" class="w-full rounded-xl border border-sandstone bg-linen px-3 py-2 font-mono uppercase">
                            </div>
                        </div>

                        <div>
                            <label class="mb-1 block font-semibold text-obsidian/75">Hospitality Preferences & Internal Notes</label>
                            <textarea wire:model="guestNotes" rows="2" placeholder="Dietary preferences, quiet floor, medical attendant notes..." class="w-full rounded-xl border border-sandstone bg-linen px-3 py-2"></textarea>
                        </div>

                        <div class="flex flex-wrap items-center justify-end gap-3 border-t border-sandstone pt-4">
                            <button type="button" wire:click="closeGuestModal" class="rounded-xl border border-sandstone px-5 py-2.5 font-semibold text-obsidian hover:bg-stone-warm">
                                Cancel
                            </button>
                            <button type="submit" class="rounded-xl bg-obsidian px-6 py-2.5 font-semibold text-alabaster shadow-sm transition hover:bg-emerald-deep">
                                {{ $editingGuestId ? 'Save Guest Changes' : 'Create Guest Profile' }}
                            </button>
                        </div>
                    </form>
                @endif
            </div>
        </div>
    @endif
</div>
