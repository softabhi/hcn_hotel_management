<div class="space-y-6">
    <div class="flex flex-col justify-between gap-4 border-b border-sandstone pb-5 lg:flex-row lg:items-end">
        <div>
            <p class="text-[11px] font-semibold uppercase tracking-[0.22em] text-brass">Modular Indian FinTech &amp; UPI Rails</p>
            <h1 class="mt-1 font-serif text-3xl font-semibold text-obsidian">Indian Payment Gateways &amp; Dynamic UPI Hub</h1>
            <p class="mt-1 text-sm text-obsidian/70">Configure API keys for Razorpay, PhonePe, Paytm, Cashfree, PayU, CCAvenue, Easebuzz &amp; Zero-MDR Dynamic UPI QR. Ready to work immediately in Sandbox or Live mode.</p>
        </div>
        <div class="flex gap-2">
            <button type="button" wire:click="$set('activeTab', 'gateways')" class="rounded-xl px-4 py-2 text-xs font-bold {{ $activeTab === 'gateways' ? 'bg-obsidian text-alabaster' : 'border border-sandstone bg-alabaster text-obsidian' }}">Gateways &amp; API Setup</button>
            <button type="button" wire:click="$set('activeTab', 'transactions')" class="rounded-xl px-4 py-2 text-xs font-bold {{ $activeTab === 'transactions' ? 'bg-obsidian text-alabaster' : 'border border-sandstone bg-alabaster text-obsidian' }}">Gateway Transactions &amp; UTR Log</button>
        </div>
    </div>

    @if($flashMessage)
        <div class="rounded-2xl border border-emerald-deep/25 bg-emerald-deep/10 px-4 py-3 text-sm font-medium text-emerald-deep">{{ $flashMessage }}</div>
    @endif
    @if($errorMessage)
        <div class="rounded-2xl border border-amber-burnt/30 bg-amber-burnt/10 px-4 py-3 text-sm font-medium text-amber-burnt">{{ $errorMessage }}</div>
    @endif

    @if($activeTab === 'gateways')
        <div class="grid gap-6 lg:grid-cols-12">
            {{-- Left: All 8 Indian Gateways Table --}}
            <div class="space-y-5 lg:col-span-7">
                <div class="overflow-hidden rounded-3xl border border-sandstone bg-alabaster shadow-sm">
                    <div class="border-b border-sandstone px-5 py-4">
                        <h2 class="font-serif text-lg font-semibold text-obsidian">Available Indian Payment Providers (8 Integrated)</h2>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full text-left text-xs">
                            <thead class="border-b border-sandstone bg-linen/80 text-[10px] font-bold uppercase tracking-wider text-obsidian/65">
                                <tr>
                                    <th class="px-4 py-3">S.No.</th>
                                    <th class="px-4 py-3">Provider &amp; Methods</th>
                                    <th class="px-4 py-3">Mode / Keys</th>
                                    <th class="px-4 py-3">Status</th>
                                    <th class="px-4 py-3 text-right">Setup</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-sandstone/60">
                                @foreach($configs as $idx => $cfg)
                                    <tr class="hover:bg-linen/40 {{ $editingConfig?->id === $cfg->id ? 'bg-linen/70' : '' }}">
                                        <td class="px-4 py-3 font-mono font-bold text-obsidian/65">{{ $idx + 1 }}</td>
                                        <td class="px-4 py-3">
                                            <div class="font-semibold text-obsidian">
                                                {{ $cfg->display_name }}
                                                @if($cfg->is_default)
                                                    <span class="ml-1 rounded bg-brass/25 px-1.5 py-0.5 text-[9px] font-bold uppercase text-obsidian">Default</span>
                                                @endif
                                            </div>
                                            <div class="text-[10px] text-obsidian/60">{{ $cfg->badge_label }}</div>
                                        </td>
                                        <td class="px-4 py-3 font-mono text-[11px]">
                                            <span class="uppercase font-bold {{ $cfg->mode === 'live' ? 'text-emerald-deep' : 'text-indigo-700' }}">{{ $cfg->mode }}</span>
                                            <span class="block text-[10px] text-obsidian/55">{{ $cfg->hasLiveCredentials() ? 'API Keys Saved ✓' : 'Sandbox Driver' }}</span>
                                        </td>
                                        <td class="px-4 py-3">
                                            <button type="button" wire:click="quickToggleGateway({{ $cfg->id }})" class="rounded-full px-2.5 py-0.5 text-[10px] font-bold uppercase {{ $cfg->is_enabled ? 'bg-emerald-deep/15 text-emerald-deep' : 'bg-stone-warm text-obsidian/60' }}">
                                                {{ $cfg->is_enabled ? 'Enabled' : 'Disabled' }}
                                            </button>
                                        </td>
                                        <td class="px-4 py-3 text-right">
                                            <button type="button" wire:click="selectGatewayForSetup({{ $cfg->id }})" class="rounded-lg bg-obsidian px-3 py-1.5 text-[10px] font-bold uppercase text-alabaster hover:bg-brass hover:text-obsidian">
                                                API Setup →
                                            </button>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>

                {{-- End-to-End Working Payment Tester --}}
                <form wire:submit="runTestPaymentFlow" class="rounded-3xl border border-sandstone bg-alabaster p-5 text-xs shadow-sm">
                    <p class="text-[10px] font-bold uppercase tracking-[0.2em] text-emerald-deep">Instant Verification Harness</p>
                    <h3 class="mt-0.5 font-serif text-lg font-semibold text-obsidian">Test Initiate &amp; Signature Capture</h3>
                    <div class="mt-3 grid gap-3 sm:grid-cols-4">
                        <select wire:model="testGatewayCode" class="rounded-xl border border-sandstone bg-linen px-3 py-2 font-semibold">
                            @foreach($configs->where('is_enabled', true) as $enCfg)
                                <option value="{{ $enCfg->gateway_code }}">{{ $enCfg->display_name }}</option>
                            @endforeach
                        </select>
                        <select wire:model="testRail" class="rounded-xl border border-sandstone bg-linen px-3 py-2">
                            @foreach($rails as $rk => $rl)
                                <option value="{{ $rk }}">{{ $rl }}</option>
                            @endforeach
                        </select>
                        <input type="number" wire:model="testAmount" placeholder="Amount ₹" class="rounded-xl border border-sandstone bg-linen px-3 py-2 font-mono">
                        <button type="submit" class="rounded-xl bg-emerald-deep px-4 py-2 font-bold uppercase tracking-wider text-alabaster hover:bg-obsidian">Run Test ₹ →</button>
                    </div>
                </form>
            </div>

            {{-- Right: Encrypted API Key Editor --}}
            <div class="lg:col-span-5">
                @if($editingConfig)
                    <form wire:submit="saveGatewayConfig" class="space-y-4 rounded-3xl border border-indigo-500/25 bg-alabaster p-6 text-xs shadow-sm">
                        <div class="flex items-start justify-between border-b border-sandstone pb-3">
                            <div>
                                <p class="text-[10px] font-bold uppercase tracking-[0.2em] text-aurora-indigo">Encrypted Vault Setup</p>
                                <h2 class="mt-0.5 font-serif text-xl font-semibold text-obsidian">{{ $editingConfig->display_name }}</h2>
                            </div>
                            <span class="rounded-lg bg-obsidian px-2.5 py-1 font-mono text-[10px] font-bold uppercase text-brass-light">{{ $editingConfig->gateway_code }}</span>
                        </div>

                        <div class="grid grid-cols-2 gap-3">
                            <div>
                                <label class="mb-1 block font-semibold">Environment Mode</label>
                                <select wire:model="configMode" class="w-full rounded-xl border border-sandstone bg-white px-3 py-2 font-semibold">
                                    <option value="sandbox">Sandbox / Test Mode</option>
                                    <option value="live">Live Production API</option>
                                </select>
                            </div>
                            <div>
                                <label class="mb-1 block font-semibold">Convenience Fee (%)</label>
                                <input type="number" step="0.01" wire:model="configFeePercent" class="w-full rounded-xl border border-sandstone bg-white px-3 py-2 font-mono">
                            </div>
                        </div>

                        @foreach(($editingConfig->credential_fields_json ?? []) as $fieldKey => $fieldLabel)
                            <div>
                                <label class="mb-1 block font-semibold text-obsidian/80">{{ $fieldLabel }}</label>
                                <input
                                    type="{{ str_contains($fieldKey, 'secret') || str_contains($fieldKey, 'salt') || str_contains($fieldKey, 'working') ? 'password' : 'text' }}"
                                    wire:model="credentialInputs.{{ $fieldKey }}"
                                    placeholder="Enter {{ $fieldLabel }}"
                                    class="w-full rounded-xl border border-sandstone bg-white px-3 py-2 font-mono text-xs"
                                >
                            </div>
                        @endforeach

                        <div>
                            <label class="mb-1 block font-semibold text-obsidian/80">Webhook Signing Secret</label>
                            <input type="text" wire:model="configWebhookSecret" class="w-full rounded-xl border border-sandstone bg-linen px-3 py-2 font-mono text-[11px]">
                            <p class="mt-1 font-mono text-[10px] text-obsidian/60">Webhook URL: {{ request()->getSchemeAndHttpHost() }}/api/v1/webhooks/payments/{{ $editingConfig->gateway_code }}</p>
                        </div>

                        <div class="flex flex-wrap gap-4 rounded-xl bg-linen p-3">
                            <label class="flex items-center gap-2 font-semibold">
                                <input type="checkbox" wire:model="configEnabled" class="rounded border-sandstone text-emerald-deep">
                                <span>Enable on Website &amp; Flutter App</span>
                            </label>
                            <label class="flex items-center gap-2 font-semibold">
                                <input type="checkbox" wire:model="configDefault" class="rounded border-sandstone text-emerald-deep">
                                <span>Set as Primary Gateway</span>
                            </label>
                        </div>

                        <button type="submit" class="btn-aurora w-full rounded-xl py-3 text-xs font-bold uppercase tracking-wider">
                            Save &amp; Activate {{ $editingConfig->display_name }}
                        </button>
                    </form>
                @endif
            </div>
        </div>
    @else
        <div class="overflow-hidden rounded-3xl border border-sandstone bg-alabaster shadow-sm">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead class="border-b border-sandstone bg-linen/80 text-[10px] font-bold uppercase tracking-wider text-obsidian/65">
                        <tr>
                            <th class="px-4 py-3">S.No.</th>
                            <th class="px-4 py-3">Tx Ref &amp; Gateway</th>
                            <th class="px-4 py-3">Rail &amp; UTR</th>
                            <th class="px-4 py-3">Payer / Booking</th>
                            <th class="px-4 py-3">Amount</th>
                            <th class="px-4 py-3">Status</th>
                            <th class="px-4 py-3 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-sandstone/60">
                        @forelse($transactions as $idx => $tx)
                            <tr class="hover:bg-linen/40">
                                <td class="px-4 py-3 font-mono font-bold text-obsidian/65">{{ $idx + 1 }}</td>
                                <td class="px-4 py-3">
                                    <div class="font-mono font-bold text-obsidian">{{ $tx->transaction_ref }}</div>
                                    <div class="text-[10px] uppercase text-obsidian/60">{{ $tx->gateway_code }} ({{ $tx->mode }})</div>
                                </td>
                                <td class="px-4 py-3 font-mono">
                                    <div>{{ str_replace('_', ' ', $tx->payment_rail) }}</div>
                                    <div class="text-[10px] text-obsidian/55">UTR: {{ $tx->utr_or_bank_ref ?: 'Pending' }}</div>
                                </td>
                                <td class="px-4 py-3">
                                    <div class="font-semibold">{{ $tx->payer_name ?: 'Guest' }}</div>
                                    <div class="font-mono text-[10px] text-obsidian/60">{{ $tx->booking?->booking_number ?? 'Standalone' }}</div>
                                </td>
                                <td class="px-4 py-3 font-mono font-bold text-obsidian">₹{{ number_format((float) $tx->amount, 2) }}</td>
                                <td class="px-4 py-3">
                                    <span class="rounded-full px-2.5 py-0.5 text-[10px] font-bold uppercase {{ $tx->status === 'captured' ? 'bg-emerald-deep/15 text-emerald-deep' : 'bg-amber-500/15 text-amber-800' }}">
                                        {{ $tx->status }}
                                    </span>
                                </td>
                                <td class="px-4 py-3 text-right">
                                    @if($isAdminOnly)
                                        <div class="inline-flex gap-1.5">
                                            <button type="button" wire:click="openTxModal({{ $tx->id }}, 'view')" class="rounded-lg border border-sandstone bg-white px-2 py-1 text-[10px] font-semibold">View</button>
                                            <button type="button" wire:click="openTxModal({{ $tx->id }}, 'edit')" class="rounded-lg border border-indigo-300 bg-indigo-50 px-2 py-1 text-[10px] font-semibold text-indigo-800">Edit</button>
                                            <button type="button" wire:click="deleteTx({{ $tx->id }})" wire:confirm="Delete transaction log?" class="rounded-lg border border-rose-300 bg-rose-50 px-2 py-1 text-[10px] font-semibold text-rose-700">Delete</button>
                                        </div>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="7" class="p-6 text-center text-obsidian/60">No gateway transactions recorded yet.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    @endif

    @if($txModalMode && $isAdminOnly)
        <div wire:key="pg-tx-modal" data-modal-root="true" class="fixed inset-0 z-50 flex items-center justify-center bg-black/60 p-4 backdrop-blur-sm">
            <div wire:key="pg-tx-modal-card" class="w-full max-w-md rounded-3xl border border-sandstone bg-alabaster p-6 shadow-2xl">
                <div class="flex items-center justify-between border-b border-sandstone pb-3">
                    <h3 class="font-serif text-xl font-semibold text-obsidian">{{ ucfirst($txModalMode) }} Gateway Transaction</h3>
                    <button type="button" wire:click="closeTxModal" class="rounded-lg px-2 py-1 text-sm hover:bg-linen">✕</button>
                </div>
                @if($txModalMode === 'view')
                    <dl class="mt-4 space-y-2 text-xs">
                        @foreach($txForm as $k => $v)
                            <div class="flex justify-between border-b border-sandstone/40 py-1.5">
                                <dt class="font-semibold uppercase text-obsidian/60">{{ str_replace('_', ' ', $k) }}</dt>
                                <dd class="font-mono font-semibold text-obsidian">{{ $v }}</dd>
                            </div>
                        @endforeach
                    </dl>
                @else
                    <form wire:submit="saveTxModal" class="mt-4 space-y-3 text-xs">
                        <div>
                            <label class="mb-1 block font-semibold">UTR / Bank Ref</label>
                            <input type="text" wire:model="txForm.utr_or_bank_ref" class="w-full rounded-xl border border-sandstone bg-white px-3 py-2 font-mono">
                        </div>
                        <div>
                            <label class="mb-1 block font-semibold">Payer Name</label>
                            <input type="text" wire:model="txForm.payer_name" class="w-full rounded-xl border border-sandstone bg-white px-3 py-2">
                        </div>
                        <div>
                            <label class="mb-1 block font-semibold">Status</label>
                            <select wire:model="txForm.status" class="w-full rounded-xl border border-sandstone bg-white px-3 py-2">
                                <option value="initiated">initiated</option>
                                <option value="captured">captured</option>
                                <option value="failed">failed</option>
                            </select>
                        </div>
                        <div class="flex justify-end gap-2 pt-2">
                            <button type="button" wire:click="closeTxModal" class="rounded-xl border border-sandstone px-4 py-2 font-semibold">Cancel</button>
                            <button type="submit" class="rounded-xl bg-emerald-deep px-4 py-2 font-bold text-alabaster">Save</button>
                        </div>
                    </form>
                @endif
            </div>
        </div>
    @endif
</div>
