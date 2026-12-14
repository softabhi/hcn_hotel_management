<div class="space-y-8">
    <div class="border-b border-sandstone pb-5">
        <p class="text-[11px] font-semibold uppercase tracking-[0.22em] text-brass">RBAC & Property Access</p>
        <h1 class="mt-1 font-serif text-3xl font-semibold text-obsidian">Staff Directory, Avatars & Role Assignments</h1>
        <p class="mt-1 text-sm text-obsidian/70">Every staff member is strictly bound to assigned properties, profile avatars, and role permissions at database and Livewire gates.</p>
    </div>

    @if($flashMessage)
        <div class="rounded-2xl border border-emerald-deep/25 bg-emerald-deep/10 px-4 py-3 text-sm font-medium text-emerald-deep">
            {{ $flashMessage }}
        </div>
    @endif

    <div class="grid gap-8 lg:grid-cols-12">
        {{-- Active Assignments Table --}}
        <div class="overflow-hidden rounded-2xl border border-sandstone bg-alabaster shadow-sm lg:col-span-7">
            <div class="border-b border-sandstone px-5 py-4">
                <h2 class="font-serif text-lg font-semibold text-obsidian">Active & Historical Property Assignments</h2>
            </div>
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-sandstone text-left text-xs" data-page-size="10" data-pager-key="staff-assignments-tbl">
                    <thead class="bg-linen text-[11px] font-semibold uppercase tracking-wider text-obsidian/65">
                        <tr>
                            <th class="px-3 py-3" data-serial-col>S.No.</th>
                            <th class="px-4 py-3">Staff Member</th>
                            <th class="px-3 py-3">Role</th>
                            <th class="px-3 py-3">Property Scope</th>
                            <th class="px-3 py-3">Status</th>
                            <th class="px-4 py-3 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-sandstone/70">
                        @forelse($assignments as $idx => $assignment)
                            @php
                                $staffUser = $assignment->user;
                                $staffAvatar = $staffUser?->resolvedAvatarUrl();
                            @endphp
                            <tr class="hover:bg-stone-warm/40">
                                <td class="px-3 py-3 font-mono text-[11px] text-obsidian/65" data-serial-cell>{{ $idx + 1 }}</td>
                                <td class="px-4 py-3">
                                    <div class="flex items-center gap-3">
                                        @if($staffAvatar)
                                            <img src="{{ $staffAvatar }}" alt="{{ $staffUser?->name }}" class="h-9 w-9 shrink-0 rounded-xl object-cover shadow-xs ring-1 ring-sandstone">
                                        @else
                                            <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-gradient-to-br from-emerald-deep via-aurora-indigo to-brass font-serif text-xs font-bold text-white shadow-xs">
                                                {{ $staffUser?->initials() ?? 'S' }}
                                            </span>
                                        @endif
                                        <div class="min-w-0">
                                            <p class="font-semibold text-obsidian">{{ $staffUser?->name }}</p>
                                            <p class="truncate font-mono text-[11px] text-obsidian/60">{{ $staffUser?->email }}</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-3 py-3">
                                    <span class="rounded-lg bg-stone-warm px-2.5 py-1 font-semibold text-obsidian">{{ $assignment->role?->name }}</span>
                                </td>
                                <td class="px-3 py-3">
                                    @if($assignment->property)
                                        <span class="font-mono font-semibold text-obsidian">{{ $assignment->property->code }}</span>
                                        <span class="block text-[11px] text-obsidian/65">{{ $assignment->property->name }}</span>
                                    @else
                                        <span class="rounded-lg bg-obsidian px-2 py-0.5 text-[10px] font-semibold uppercase tracking-wider text-brass-light">All Properties (Global)</span>
                                    @endif
                                </td>
                                <td class="px-3 py-3">
                                    <span class="rounded-full px-2.5 py-0.5 text-[11px] font-semibold {{ $assignment->is_active ? 'bg-emerald-deep/10 text-emerald-deep' : 'bg-amber-burnt/10 text-amber-burnt' }}">
                                        {{ $assignment->is_active ? 'Active' : 'Suspended' }}
                                    </span>
                                </td>
                                <td class="px-4 py-3 text-right">
                                    <div class="inline-flex flex-wrap justify-end gap-1.5">
                                        <button type="button" wire:click="openEditStaffModal({{ $assignment->id }})" class="rounded-lg border border-emerald-deep/30 bg-emerald-deep/10 px-2.5 py-1 font-semibold text-emerald-deep hover:bg-emerald-deep hover:text-white">
                                            Edit
                                        </button>
                                        <button type="button" wire:click="toggleAssignment({{ $assignment->id }})" class="rounded-lg border border-sandstone px-2.5 py-1 font-semibold text-obsidian hover:bg-stone-warm">
                                            {{ $assignment->is_active ? 'Suspend' : 'Enable' }}
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr data-empty-placeholder>
                                <td colspan="6" class="px-4 py-6 text-center text-obsidian/60">No assignments found inside your property scope.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Create Staff Form --}}
        <div class="rounded-2xl border border-sandstone bg-alabaster p-6 shadow-sm lg:col-span-5">
            <h2 class="font-serif text-xl font-semibold text-obsidian">Add & Assign Staff Account</h2>
            <p class="mt-1 text-xs text-obsidian/65">Super Admin roles require organization-owner authority; property managers can onboard front desk, chef, steward, guard, housekeeping, and maintenance team members.</p>

            <form wire:submit="createStaffMember" class="mt-5 space-y-4">
                <div>
                    <label class="mb-1 block text-xs font-semibold text-obsidian/75">Profile Photo (Optional Upload or URL)</label>
                    <div class="grid gap-2 sm:grid-cols-2">
                        <input type="file" wire:model="avatarUpload" accept="image/*" class="w-full rounded-xl border border-sandstone bg-linen px-3 py-1.5 text-[11px]">
                        <input type="text" wire:model="avatarUrl" placeholder="Or image URL..." class="w-full rounded-xl border border-sandstone bg-linen px-3 py-1.5 text-[11px]">
                    </div>
                    @error('avatarUpload') <span class="text-xs text-amber-burnt">{{ $message }}</span> @enderror
                </div>

                <div>
                    <label class="mb-1 block text-xs font-semibold text-obsidian/75">Full Name *</label>
                    <input type="text" wire:model="name" class="w-full rounded-xl border border-sandstone bg-linen px-3 py-2 text-sm focus:border-brass focus:outline-none">
                    @error('name') <span class="text-xs text-amber-burnt">{{ $message }}</span> @enderror
                </div>

                <div>
                    <label class="mb-1 block text-xs font-semibold text-obsidian/75">Work Email *</label>
                    <input type="email" wire:model="email" class="w-full rounded-xl border border-sandstone bg-linen px-3 py-2 text-sm focus:border-brass focus:outline-none">
                    @error('email') <span class="text-xs text-amber-burnt">{{ $message }}</span> @enderror
                </div>

                <div class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <label class="mb-1 block text-xs font-semibold text-obsidian/75">Phone</label>
                        <input type="text" wire:model="phone" class="w-full rounded-xl border border-sandstone bg-linen px-3 py-2 font-mono text-sm focus:border-brass focus:outline-none">
                    </div>
                    <div>
                        <label class="mb-1 block text-xs font-semibold text-obsidian/75">Initial Password *</label>
                        <input type="text" wire:model="password" class="w-full rounded-xl border border-sandstone bg-linen px-3 py-2 font-mono text-sm focus:border-brass focus:outline-none">
                        @error('password') <span class="text-xs text-amber-burnt">{{ $message }}</span> @enderror
                    </div>
                </div>

                <div>
                    <label class="mb-1 block text-xs font-semibold text-obsidian/75">Assigned Role *</label>
                    <select wire:model="roleId" class="w-full rounded-xl border border-sandstone bg-linen px-3 py-2 text-sm focus:border-brass focus:outline-none">
                        @foreach($roles as $role)
                            <option value="{{ $role->id }}">{{ $role->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <label class="mb-1 block text-xs font-semibold text-obsidian/75">Target Property</label>
                        <select wire:model="propertyId" class="w-full rounded-xl border border-sandstone bg-linen px-3 py-2 text-sm focus:border-brass focus:outline-none">
                            @if(auth()->user()->hasGlobalPropertyScope())
                                <option value="">Global / All Properties</option>
                            @endif
                            @foreach($properties as $prop)
                                <option value="{{ $prop->id }}">{{ $prop->code }} — {{ $prop->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="mb-1 block text-xs font-semibold text-obsidian/75">Effective From</label>
                        <input type="date" wire:model="effectiveFrom" class="w-full rounded-xl border border-sandstone bg-linen px-3 py-2 font-mono text-sm focus:border-brass focus:outline-none">
                    </div>
                </div>

                <button type="submit" class="w-full rounded-xl bg-obsidian px-4 py-3 text-sm font-semibold text-alabaster transition hover:bg-brass hover:text-obsidian">
                    Provision Staff Account
                </button>
            </form>
        </div>
    </div>

    {{-- Edit Staff & Profile Photo Modal --}}
    @if($showEditStaffModal)
        <div wire:key="staff-edit-modal" data-modal-root="true" class="fixed inset-0 z-50 flex items-center justify-center overflow-y-auto bg-midnight/75 p-4 backdrop-blur-sm">
            <div wire:key="staff-edit-modal-card" class="my-8 w-full max-w-xl overflow-hidden rounded-3xl border border-sandstone bg-white shadow-2xl">
                <div class="flex items-center justify-between border-b border-sandstone bg-linen px-6 py-4">
                    <div>
                        <p class="text-[10px] font-bold uppercase tracking-[0.22em] text-brass">Staff Identity & Role Scope</p>
                        <h3 class="font-serif text-2xl font-semibold text-obsidian">Edit {{ $editStaffName }}</h3>
                    </div>
                    <button type="button" wire:click="closeEditStaffModal" class="rounded-xl border border-sandstone bg-white px-3 py-1.5 text-xs font-semibold text-obsidian hover:bg-stone-warm">
                        Close ✕
                    </button>
                </div>

                <form wire:submit="saveEditedStaffMember" class="space-y-4 p-6 text-xs">
                    <div class="flex flex-col gap-4 rounded-2xl border border-sandstone bg-linen/60 p-4 sm:flex-row sm:items-center">
                        <div class="shrink-0">
                            @if($editStaffAvatarUpload)
                                <img src="{{ $editStaffAvatarUpload->temporaryUrl() }}" alt="Preview" class="h-16 w-16 rounded-2xl object-cover shadow-sm ring-2 ring-emerald-deep/40">
                            @elseif($editStaffAvatarUrl !== '')
                                <img src="{{ $editStaffAvatarUrl }}" alt="{{ $editStaffName }}" class="h-16 w-16 rounded-2xl object-cover shadow-sm ring-1 ring-sandstone">
                            @else
                                <span class="flex h-16 w-16 items-center justify-center rounded-2xl bg-gradient-to-br from-emerald-deep via-aurora-indigo to-brass font-serif text-lg font-bold text-white">
                                    {{ mb_strtoupper(mb_substr($editStaffName ?: 'S', 0, 1)) }}
                                </span>
                            @endif
                        </div>
                        <div class="min-w-0 flex-1 space-y-2">
                            <label class="block font-semibold text-obsidian">Profile Photo (Upload or Image URL)</label>
                            <input wire:key="staff-modal-avatar-upload-input" type="file" wire:model="editStaffAvatarUpload" accept="image/*" class="w-full rounded-xl border border-sandstone bg-white px-3 py-1.5 text-[11px]">
                            <input wire:key="staff-modal-avatar-url-input" type="text" wire:model="editStaffAvatarUrl" placeholder="Or paste image URL..." class="w-full rounded-xl border border-sandstone bg-white px-3 py-1.5 text-[11px]">
                            @if($editStaffAvatarUrl !== '' || $editStaffAvatarUpload)
                                <button type="button" wire:click="removeEditedStaffAvatar" class="text-[11px] font-semibold text-rose-600 hover:underline">Clear Photo</button>
                            @endif
                        </div>
                    </div>

                    <div class="grid gap-4 sm:grid-cols-2">
                        <div>
                            <label class="mb-1 block font-semibold text-obsidian/75">Full Name *</label>
                            <input type="text" wire:model="editStaffName" required class="w-full rounded-xl border border-sandstone bg-linen px-3 py-2 text-sm">
                            @error('editStaffName') <span class="text-amber-burnt">{{ $message }}</span> @enderror
                        </div>
                        <div>
                            <label class="mb-1 block font-semibold text-obsidian/75">Work Email *</label>
                            <input type="email" wire:model="editStaffEmail" required class="w-full rounded-xl border border-sandstone bg-linen px-3 py-2 text-sm">
                            @error('editStaffEmail') <span class="text-amber-burnt">{{ $message }}</span> @enderror
                        </div>
                    </div>

                    <div class="grid gap-4 sm:grid-cols-2">
                        <div>
                            <label class="mb-1 block font-semibold text-obsidian/75">Phone</label>
                            <input type="text" wire:model="editStaffPhone" class="w-full rounded-xl border border-sandstone bg-linen px-3 py-2 font-mono text-sm">
                        </div>
                        <div>
                            <label class="mb-1 block font-semibold text-obsidian/75">Reset Password (Optional)</label>
                            <input type="password" wire:model="editStaffPassword" placeholder="Leave blank to keep unchanged" class="w-full rounded-xl border border-sandstone bg-linen px-3 py-2 text-sm">
                            @error('editStaffPassword') <span class="text-amber-burnt">{{ $message }}</span> @enderror
                        </div>
                    </div>

                    <div class="grid gap-4 sm:grid-cols-2">
                        <div>
                            <label class="mb-1 block font-semibold text-obsidian/75">Role *</label>
                            <select wire:model="editStaffRoleId" class="w-full rounded-xl border border-sandstone bg-linen px-3 py-2 text-sm">
                                @foreach($roles as $role)
                                    <option value="{{ $role->id }}">{{ $role->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="mb-1 block font-semibold text-obsidian/75">Property Scope</label>
                            <select wire:model="editStaffPropertyId" class="w-full rounded-xl border border-sandstone bg-linen px-3 py-2 text-sm">
                                @if(auth()->user()->hasGlobalPropertyScope())
                                    <option value="">Global / All Properties</option>
                                @endif
                                @foreach($properties as $prop)
                                    <option value="{{ $prop->id }}">{{ $prop->code }} — {{ $prop->name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="flex justify-end gap-3 border-t border-sandstone pt-4">
                        <button type="button" wire:click="closeEditStaffModal" class="rounded-xl border border-sandstone px-4 py-2 font-semibold text-obsidian hover:bg-stone-warm">Cancel</button>
                        <button type="submit" class="rounded-xl bg-obsidian px-5 py-2 font-semibold text-alabaster hover:bg-emerald-deep">Save Staff Profile</button>
                    </div>
                </form>
            </div>
        </div>
    @endif
</div>
