<div class="space-y-8">
    <div class="border-b border-sandstone pb-5">
        <p class="text-[11px] font-semibold uppercase tracking-[0.22em] text-brass">Account & Security</p>
        <h1 class="mt-1 font-serif text-3xl font-semibold text-obsidian">My Profile, Avatar & Two-Factor Security</h1>
        <p class="mt-1 text-sm text-obsidian/70">Upload your profile photo, update contact details, review property role assignments, and manage password & MFA credentials.</p>
    </div>

    @if($flashMessage)
        <div class="rounded-2xl border border-emerald-deep/25 bg-emerald-deep/10 px-4 py-3 text-sm font-medium text-emerald-deep">{{ $flashMessage }}</div>
    @endif
    @if($errorMessage)
        <div class="rounded-2xl border border-amber-burnt/30 bg-amber-burnt/10 px-4 py-3 text-sm font-medium text-amber-burnt">{{ $errorMessage }}</div>
    @endif

    <div class="grid gap-8 lg:grid-cols-12">
        <div class="space-y-6 lg:col-span-6">
            {{-- Profile Photo & Identity Form (Available to Every Role User) --}}
            <div class="rounded-2xl border border-sandstone bg-alabaster p-6 shadow-sm">
                <div class="flex flex-col gap-4 sm:flex-row sm:items-center">
                    @php $liveAvatar = $user->resolvedAvatarUrl(); @endphp
                    <div class="shrink-0">
                        @if($avatarUpload)
                            <img src="{{ $avatarUpload->temporaryUrl() }}" alt="Avatar preview" class="h-20 w-20 rounded-2xl object-cover shadow-md ring-2 ring-emerald-deep/40">
                        @elseif($liveAvatar)
                            <img src="{{ $liveAvatar }}" alt="{{ $user->name }}" class="h-20 w-20 rounded-2xl object-cover shadow-md ring-2 ring-brass/40">
                        @else
                            <span class="flex h-20 w-20 items-center justify-center rounded-2xl bg-gradient-to-br from-emerald-deep via-aurora-indigo to-brass font-serif text-2xl font-bold tracking-wider text-white shadow-md">
                                {{ $user->initials() }}
                            </span>
                        @endif
                    </div>
                    <div class="min-w-0">
                        <h2 class="font-serif text-xl font-semibold text-obsidian">{{ $user->name }}</h2>
                        <p class="font-mono text-xs text-obsidian/65">{{ $user->email }} · {{ $user->phone ?: 'No phone' }}</p>
                        <span class="mt-1.5 inline-flex rounded-full bg-obsidian px-2.5 py-0.5 font-mono text-[10px] font-semibold uppercase tracking-wider text-brass-light">
                            Role: {{ $user->primaryRoleSlug($user->current_property_id) ?? 'staff' }}
                        </span>
                    </div>
                </div>

                <form wire:submit="updateProfileDetails" class="mt-5 space-y-4 border-t border-sandstone/70 pt-5 text-xs">
                    <div class="grid gap-4 sm:grid-cols-2">
                        <div>
                            <label class="mb-1 block font-semibold text-obsidian/75">Display Name *</label>
                            <input type="text" wire:model="profileName" required class="w-full rounded-xl border border-sandstone bg-linen px-3 py-2 text-sm">
                            @error('profileName') <span class="text-amber-burnt">{{ $message }}</span> @enderror
                        </div>
                        <div>
                            <label class="mb-1 block font-semibold text-obsidian/75">Contact Phone</label>
                            <input type="text" wire:model="profilePhone" placeholder="+919830012345" class="w-full rounded-xl border border-sandstone bg-linen px-3 py-2 font-mono text-sm">
                            @error('profilePhone') <span class="text-amber-burnt">{{ $message }}</span> @enderror
                        </div>
                    </div>

                    <div>
                        <label class="mb-1 block font-semibold text-obsidian/75">Profile Photo (Upload Image or Paste URL)</label>
                        <div class="grid gap-2.5 sm:grid-cols-2">
                            <input type="file" wire:model="avatarUpload" accept="image/*" class="w-full rounded-xl border border-sandstone bg-linen px-3 py-2 text-[11px]">
                            <input type="text" wire:model="avatarUrlInput" placeholder="Or image URL (/storage/... or https://...)" class="w-full rounded-xl border border-sandstone bg-linen px-3 py-2 text-[11px]">
                        </div>
                        @error('avatarUpload') <span class="mt-1 block text-amber-burnt">{{ $message }}</span> @enderror
                    </div>

                    <div class="flex flex-wrap items-center justify-between gap-3">
                        @if($liveAvatar || $avatarUrlInput !== '')
                            <button type="button" wire:click="removeAvatar" class="rounded-xl border border-rose-300 bg-rose-50 px-3.5 py-2 font-semibold text-rose-700 hover:bg-rose-600 hover:text-white">
                                Remove Photo
                            </button>
                        @else
                            <span></span>
                        @endif
                        <button type="submit" class="rounded-xl bg-obsidian px-5 py-2.5 font-semibold text-alabaster transition hover:bg-emerald-deep">
                            Save Profile & Photo
                        </button>
                    </div>
                </form>

                <div class="mt-5 border-t border-sandstone/70 pt-4">
                    <p class="text-[11px] font-semibold uppercase tracking-wider text-obsidian/55">Authorized Property Assignments</p>
                    <div class="mt-3 space-y-2 text-xs">
                        @foreach($user->propertyAssignments as $assn)
                            <div class="flex flex-wrap items-center justify-between gap-2 rounded-xl bg-linen px-3.5 py-2.5">
                                <span class="font-semibold text-obsidian">{{ $assn->property ? "{$assn->property->code} — {$assn->property->name}" : 'All Properties (Global Organization)' }}</span>
                                <span class="rounded bg-obsidian px-2 py-0.5 font-mono text-[10px] text-brass-light">{{ $assn->role?->name }}</span>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>

            <div class="rounded-2xl border border-sandstone bg-alabaster p-6 shadow-sm">
                <h3 class="font-serif text-lg font-semibold text-obsidian">Multi-Factor Authentication (MFA)</h3>
                <p class="mt-1 text-xs text-obsidian/65">Current MFA security flag: <strong>{{ $user->mfa_enabled ? 'ENABLED' : 'OPTIONAL' }}</strong></p>
                <button type="button" wire:click="toggleMfa" class="mt-4 rounded-xl border border-obsidian px-4 py-2 text-xs font-semibold text-obsidian hover:bg-obsidian hover:text-alabaster">
                    {{ $user->mfa_enabled ? 'Disable MFA Enforcement' : 'Enable MFA Enforcement' }}
                </button>
            </div>
        </div>

        <div class="rounded-2xl border border-sandstone bg-alabaster p-6 shadow-sm lg:col-span-6">
            <h2 class="font-serif text-xl font-semibold text-obsidian">Change Password</h2>
            <form wire:submit="updatePassword" class="mt-4 space-y-4 text-xs">
                <div>
                    <label class="mb-1 block font-semibold text-obsidian/75">Current Password</label>
                    <input type="password" wire:model="currentPassword" class="w-full rounded-xl border border-sandstone bg-linen px-3 py-2">
                </div>
                <div>
                    <label class="mb-1 block font-semibold text-obsidian/75">New Password (min 8 chars)</label>
                    <input type="password" wire:model="newPassword" class="w-full rounded-xl border border-sandstone bg-linen px-3 py-2">
                    @error('newPassword') <span class="text-amber-burnt">{{ $message }}</span> @enderror
                </div>
                <div>
                    <label class="mb-1 block font-semibold text-obsidian/75">Confirm New Password</label>
                    <input type="password" wire:model="newPasswordConfirmation" class="w-full rounded-xl border border-sandstone bg-linen px-3 py-2">
                </div>
                <button type="submit" class="w-full rounded-xl bg-obsidian px-4 py-3 font-semibold text-alabaster hover:bg-brass hover:text-obsidian">
                    Update Credentials
                </button>
            </form>
        </div>
    </div>
</div>
