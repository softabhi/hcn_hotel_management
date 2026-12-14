<div class="space-y-6">
    <div class="flex flex-col justify-between gap-4 border-b border-sandstone pb-5 lg:flex-row lg:items-end">
        <div>
            <p class="text-[11px] font-semibold uppercase tracking-[0.22em] text-brass">Modular DLT SMS &amp; Official WhatsApp BSP Suite</p>
            <h1 class="mt-1 font-serif text-3xl font-semibold text-obsidian">SMS &amp; WhatsApp Multi-Provider Hub</h1>
            <p class="mt-1 text-sm text-obsidian/70">Configure MSG91, Fast2SMS, Textlocal, Kaleyra, 2Factor, Meta Cloud API, Interakt, WATI, AiSensy, Gupshup &amp; Twilio. Also linked directly inside Settings.</p>
        </div>
        <div class="flex gap-2">
            @foreach(['all' => 'All 15 Providers', 'sms' => 'SMS Gateways (8)', 'whatsapp' => 'WhatsApp BSPs (7)'] as $ck => $cl)
                <button type="button" wire:click="$set('channelFilter', '{{ $ck }}')" class="rounded-xl px-3.5 py-2 text-xs font-bold {{ $channelFilter === $ck ? 'bg-obsidian text-alabaster' : 'border border-sandstone bg-alabaster text-obsidian' }}">{{ $cl }}</button>
            @endforeach
        </div>
    </div>

    @if($flashMessage)
        <div class="rounded-2xl border border-emerald-deep/25 bg-emerald-deep/10 px-4 py-3 text-sm font-medium text-emerald-deep">{{ $flashMessage }}</div>
    @endif

    <div class="grid gap-6 lg:grid-cols-12">
        <div class="space-y-6 lg:col-span-7">
            <div class="overflow-hidden rounded-3xl border border-sandstone bg-alabaster shadow-sm">
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-xs">
                        <thead class="border-b border-sandstone bg-linen/80 text-[10px] font-bold uppercase tracking-wider text-obsidian/65">
                            <tr>
                                <th class="px-4 py-3">S.No.</th>
                                <th class="px-4 py-3">Channel &amp; Provider</th>
                                <th class="px-4 py-3">Mode</th>
                                <th class="px-4 py-3">Status</th>
                                <th class="px-4 py-3 text-right">Action</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-sandstone/60">
                            @foreach($configs as $idx => $cfg)
                                <tr class="hover:bg-linen/40 {{ $editing?->id === $cfg->id ? 'bg-linen/70' : '' }}">
                                    <td class="px-4 py-3 font-mono font-bold text-obsidian/65">{{ $idx + 1 }}</td>
                                    <td class="px-4 py-3">
                                        <div class="flex items-center gap-1.5">
                                            <span class="rounded px-1.5 py-0.5 font-mono text-[9px] font-bold uppercase {{ $cfg->channel === 'whatsapp' ? 'bg-emerald-deep/15 text-emerald-deep' : 'bg-indigo-500/15 text-indigo-800' }}">{{ $cfg->channel }}</span>
                                            <span class="font-semibold text-obsidian">{{ $cfg->display_name }}</span>
                                            @if($cfg->is_default)
                                                <span class="rounded bg-brass/25 px-1.5 py-0.5 text-[9px] font-bold uppercase">Primary</span>
                                            @endif
                                        </div>
                                        <div class="mt-0.5 text-[10px] text-obsidian/60">{{ $cfg->subtitle }}</div>
                                    </td>
                                    <td class="px-4 py-3 font-mono text-[11px] uppercase">{{ $cfg->mode }}</td>
                                    <td class="px-4 py-3">
                                        <button type="button" wire:click="toggleProvider({{ $cfg->id }})" class="rounded-full px-2.5 py-0.5 text-[10px] font-bold uppercase {{ $cfg->is_enabled ? 'bg-emerald-deep/15 text-emerald-deep' : 'bg-stone-warm text-obsidian/60' }}">
                                            {{ $cfg->is_enabled ? 'Enabled' : 'Disabled' }}
                                        </button>
                                    </td>
                                    <td class="px-4 py-3 text-right">
                                        <button type="button" wire:click="selectProvider({{ $cfg->id }})" class="rounded-lg bg-obsidian px-3 py-1.5 text-[10px] font-bold uppercase text-alabaster hover:bg-brass hover:text-obsidian">Configure</button>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            {{-- Dispatch Logs --}}
            <div class="overflow-hidden rounded-3xl border border-sandstone bg-alabaster shadow-sm">
                <div class="border-b border-sandstone px-5 py-3.5">
                    <h2 class="font-serif text-lg font-semibold text-obsidian">SMS &amp; WhatsApp Delivery Logs</h2>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-xs">
                        <thead class="border-b border-sandstone bg-linen/80 text-[10px] font-bold uppercase tracking-wider text-obsidian/65">
                            <tr>
                                <th class="px-4 py-3">S.No.</th>
                                <th class="px-4 py-3">Ref &amp; Provider</th>
                                <th class="px-4 py-3">Recipient</th>
                                <th class="px-4 py-3">Status</th>
                                <th class="px-4 py-3 text-right">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-sandstone/60">
                            @forelse($logs as $idx => $lg)
                                <tr class="hover:bg-linen/40">
                                    <td class="px-4 py-3 font-mono font-bold text-obsidian/65">{{ $idx + 1 }}</td>
                                    <td class="px-4 py-3">
                                        <div class="font-mono font-bold text-obsidian">{{ $lg->dispatch_ref }}</div>
                                        <div class="text-[10px] uppercase text-obsidian/60">{{ $lg->channel }} · {{ $lg->provider_code }}</div>
                                    </td>
                                    <td class="px-4 py-3 font-mono">{{ $lg->recipient_phone }}</td>
                                    <td class="px-4 py-3">
                                        <span class="rounded-full px-2.5 py-0.5 text-[10px] font-bold uppercase {{ str_starts_with($lg->status, 'sent') ? 'bg-emerald-deep/15 text-emerald-deep' : 'bg-amber-500/15 text-amber-800' }}">{{ $lg->status }}</span>
                                    </td>
                                    <td class="px-4 py-3 text-right">
                                        <div class="inline-flex gap-1.5">
                                            @if($lg->click_to_chat_url)
                                                <a href="{{ $lg->click_to_chat_url }}" target="_blank" class="rounded-lg border border-emerald-deep/40 px-2 py-1 text-[10px] font-semibold text-emerald-deep">wa.me ↗</a>
                                            @endif
                                            @if($isAdminOnly)
                                                <button type="button" wire:click="openLogModal({{ $lg->id }}, 'view')" class="rounded-lg border border-sandstone bg-white px-2 py-1 text-[10px] font-semibold">View</button>
                                                <button type="button" wire:click="openLogModal({{ $lg->id }}, 'edit')" class="rounded-lg border border-indigo-300 bg-indigo-50 px-2 py-1 text-[10px] font-semibold text-indigo-800">Edit</button>
                                                <button type="button" wire:click="deleteLog({{ $lg->id }})" wire:confirm="Delete log?" class="rounded-lg border border-rose-300 bg-rose-50 px-2 py-1 text-[10px] font-semibold text-rose-700">Delete</button>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="5" class="p-6 text-center text-obsidian/60">No SMS/WhatsApp dispatches yet.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="space-y-5 lg:col-span-5">
            @if($editing)
                <form wire:submit="saveProviderConfig" class="space-y-3.5 rounded-3xl border border-indigo-500/25 bg-alabaster p-6 text-xs shadow-sm">
                    <div class="border-b border-sandstone pb-3">
                        <p class="text-[10px] font-bold uppercase tracking-[0.2em] text-aurora-indigo">Provider API Credentials</p>
                        <h2 class="mt-0.5 font-serif text-xl font-semibold text-obsidian">{{ $editing->display_name }}</h2>
                    </div>

                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="mb-1 block font-semibold">Driver Mode</label>
                            <select wire:model="providerMode" class="w-full rounded-xl border border-sandstone bg-white px-3 py-2 font-semibold">
                                <option value="sandbox">Sandbox Mode</option>
                                <option value="live">Live Production API</option>
                            </select>
                        </div>
                        @if($editing->channel === 'sms')
                            <div>
                                <label class="mb-1 block font-semibold">6-Char Sender ID</label>
                                <input type="text" wire:model="senderId" placeholder="HCNHTL" class="w-full rounded-xl border border-sandstone bg-white px-3 py-2 font-mono uppercase">
                            </div>
                        @endif
                    </div>

                    @if($editing->channel === 'sms')
                        <div>
                            <label class="mb-1 block font-semibold">TRAI DLT Principal Entity ID (PEID)</label>
                            <input type="text" wire:model="dltEntityId" placeholder="120115900000XXXXXXX" class="w-full rounded-xl border border-sandstone bg-white px-3 py-2 font-mono">
                        </div>
                    @endif

                    @foreach(($editing->credential_fields_json ?? []) as $fKey => $fLabel)
                        <div>
                            <label class="mb-1 block font-semibold">{{ $fLabel }}</label>
                            <input
                                type="{{ str_contains($fKey, 'token') || str_contains($fKey, 'key') || str_contains($fKey, 'password') ? 'password' : 'text' }}"
                                wire:model="credentialInputs.{{ $fKey }}"
                                placeholder="Enter {{ $fLabel }}"
                                class="w-full rounded-xl border border-sandstone bg-white px-3 py-2 font-mono"
                            >
                        </div>
                    @endforeach

                    <div class="flex flex-wrap gap-4 rounded-xl bg-linen p-3">
                        <label class="flex items-center gap-2 font-semibold"><input type="checkbox" wire:model="providerEnabled"> <span>Enable Provider</span></label>
                        <label class="flex items-center gap-2 font-semibold"><input type="checkbox" wire:model="providerDefault"> <span>Default for {{ strtoupper($editing->channel) }}</span></label>
                    </div>

                    <button type="submit" class="btn-aurora w-full rounded-xl py-3 font-bold uppercase tracking-wider">Save &amp; Enable {{ $editing->display_name }}</button>
                </form>
            @endif

            <form wire:submit="sendTestDispatch" class="space-y-3 rounded-3xl border border-sandstone bg-alabaster p-5 text-xs shadow-sm">
                <h3 class="font-serif text-lg font-semibold text-obsidian">Send Live / Sandbox Test SMS or WhatsApp</h3>
                <div class="grid grid-cols-2 gap-2.5">
                    <select wire:model="testChannel" class="rounded-xl border border-sandstone bg-linen px-3 py-2 font-semibold">
                        <option value="whatsapp">WhatsApp</option>
                        <option value="sms">DLT SMS</option>
                    </select>
                    <input type="text" wire:model="testRecipient" placeholder="+919830040018" class="rounded-xl border border-sandstone bg-linen px-3 py-2 font-mono">
                </div>
                <textarea rows="2" wire:model="testMessage" class="w-full rounded-xl border border-sandstone bg-linen px-3 py-2"></textarea>
                <button type="submit" class="w-full rounded-xl bg-emerald-deep py-2.5 font-bold uppercase tracking-wider text-alabaster">Send Test Message →</button>
            </form>
        </div>
    </div>

    @if($logModalMode && $isAdminOnly)
        <div wire:key="sms-log-modal" data-modal-root="true" class="fixed inset-0 z-50 flex items-center justify-center bg-black/60 p-4 backdrop-blur-sm">
            <div wire:key="sms-log-modal-card" class="w-full max-w-md rounded-3xl border border-sandstone bg-alabaster p-6 shadow-2xl">
                <div class="flex items-center justify-between border-b border-sandstone pb-3">
                    <h3 class="font-serif text-xl font-semibold text-obsidian">{{ ucfirst($logModalMode) }} Dispatch Log</h3>
                    <button type="button" wire:click="closeLogModal" class="rounded-lg px-2 py-1 text-sm hover:bg-linen">✕</button>
                </div>
                @if($logModalMode === 'view')
                    <dl class="mt-4 space-y-2 text-xs">
                        @foreach($logForm as $k => $v)
                            <div class="border-b border-sandstone/40 py-1.5">
                                <dt class="font-semibold uppercase text-obsidian/60">{{ str_replace('_', ' ', $k) }}</dt>
                                <dd class="mt-0.5 font-mono text-obsidian">{{ $v }}</dd>
                            </div>
                        @endforeach
                    </dl>
                @else
                    <form wire:submit="saveLogModal" class="mt-4 space-y-3 text-xs">
                        <input type="text" wire:model="logForm.recipient_phone" class="w-full rounded-xl border border-sandstone bg-white px-3 py-2 font-mono">
                        <input type="text" wire:model="logForm.status" class="w-full rounded-xl border border-sandstone bg-white px-3 py-2 font-mono">
                        <textarea rows="3" wire:model="logForm.message_body" class="w-full rounded-xl border border-sandstone bg-white px-3 py-2"></textarea>
                        <div class="flex justify-end gap-2 pt-2">
                            <button type="button" wire:click="closeLogModal" class="rounded-xl border border-sandstone px-4 py-2 font-semibold">Cancel</button>
                            <button type="submit" class="rounded-xl bg-emerald-deep px-4 py-2 font-bold text-alabaster">Save</button>
                        </div>
                    </form>
                @endif
            </div>
        </div>
    @endif
</div>
