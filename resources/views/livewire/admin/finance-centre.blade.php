<div class="space-y-8">
    <div class="flex flex-col justify-between gap-4 border-b border-sandstone pb-5 sm:flex-row sm:items-end">
        <div>
            <p class="text-[11px] font-semibold uppercase tracking-[0.22em] text-brass">GST Invoices, Credit Notes, Expenses & Shifts</p>
            <h1 class="mt-1 font-serif text-3xl font-semibold text-obsidian">Finance & Cash Ledger Centre</h1>
            <p class="mt-1 text-sm text-obsidian/70">Property-scoped GST invoices, receipts, credit notes, vendor expenses, and cash drawer reconciliations.</p>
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
    @if($errorMessage)
        <div class="rounded-2xl border border-amber-burnt/30 bg-amber-burnt/10 px-4 py-3 text-sm font-medium text-amber-burnt">{{ $errorMessage }}</div>
    @endif

    <div class="grid gap-8 lg:grid-cols-12">
        {{-- Left Column: Invoices, Payments & Expenses --}}
        <div class="space-y-6 lg:col-span-8">
            <div class="overflow-hidden rounded-2xl border border-sandstone bg-alabaster shadow-sm">
                <div class="border-b border-sandstone px-5 py-4">
                    <h2 class="font-serif text-lg font-semibold text-obsidian">Tax Invoices ({{ $invoices->count() }})</h2>
                </div>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-sandstone text-left text-xs">
                        <thead class="bg-linen text-[11px] font-semibold uppercase tracking-wider text-obsidian/60">
                            <tr>
                                <th data-serial-col class="w-12 px-4 py-3 font-mono">S.No.</th>
                                <th class="px-4 py-3">Invoice #</th>
                                <th class="px-4 py-3">Property / Booking</th>
                                <th class="px-4 py-3">Guest</th>
                                <th class="px-4 py-3 text-right">Tax</th>
                                <th class="px-4 py-3 text-right">Grand Total</th>
                                <th class="px-4 py-3 text-right">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-sandstone/70 font-mono">
                            @forelse($invoices as $inv)
                                <tr wire:key="fin-inv-{{ $inv->id }}">
                                    <td data-serial-cell class="px-4 py-3 font-bold text-obsidian/65">{{ $loop->iteration }}</td>
                                    <td class="px-4 py-3 font-semibold text-obsidian">
                                        {{ $inv->invoice_number }}
                                        @if($inv->discount_amount > 0)
                                            <span class="block font-sans text-[10px] font-semibold text-emerald-deep">
                                                {{ $inv->discountSummaryLabel() }} (-₹{{ number_format($inv->discount_amount, 2) }})
                                            </span>
                                        @endif
                                    </td>
                                    <td class="px-4 py-3">{{ $inv->property?->code }} · {{ $inv->booking?->booking_number }}</td>
                                    <td class="px-4 py-3 font-sans">{{ $inv->guest?->full_name }}</td>
                                    <td class="px-4 py-3 text-right">₹{{ number_format($inv->tax_total, 2) }}</td>
                                    <td class="px-4 py-3 text-right font-semibold text-obsidian">₹{{ number_format($inv->grand_total, 2) }}</td>
                                    <td class="px-4 py-3 text-right font-sans">
                                        <div class="inline-flex items-center gap-2">
                                            <a href="{{ route('documents.invoice', $inv->public_token) }}" target="_blank" class="font-semibold text-brass underline">View ↗</a>
                                            @if(auth()->user()?->isAdminOnly())
                                                <button
                                                    type="button"
                                                    wire:click="deleteInvoice({{ $inv->id }})"
                                                    wire:confirm="Permanently delete invoice {{ $inv->invoice_number }}?"
                                                    class="rounded-lg bg-rose-500/15 px-2 py-0.5 text-[11px] font-semibold text-rose-700 hover:bg-rose-600 hover:text-white"
                                                >
                                                    Delete
                                                </button>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="7" class="px-4 py-6 text-center font-sans text-obsidian/60">No invoices generated yet.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="overflow-hidden rounded-2xl border border-sandstone bg-alabaster shadow-sm">
                <div class="border-b border-sandstone px-5 py-4">
                    <h2 class="font-serif text-lg font-semibold text-obsidian">Property Expenses & Vendor Bills</h2>
                </div>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-sandstone text-left text-xs">
                        <thead class="bg-linen text-[11px] font-semibold uppercase tracking-wider text-obsidian/60">
                            <tr>
                                <th class="px-4 py-3">Date</th>
                                <th class="px-4 py-3">Property</th>
                                <th class="px-4 py-3">Title / Vendor</th>
                                <th class="px-4 py-3">Status</th>
                                <th class="px-4 py-3 text-right">Amount</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-sandstone/70">
                            @forelse($expenses as $exp)
                                <tr>
                                    <td class="px-4 py-3 font-mono">{{ $exp->expense_date->format('d M y') }}</td>
                                    <td class="px-4 py-3 font-mono">{{ $exp->property?->code }}</td>
                                    <td class="px-4 py-3">
                                        <span class="font-semibold text-obsidian">{{ $exp->title }}</span>
                                        <span class="block text-[11px] text-obsidian/60">{{ ucfirst($exp->category) }} · {{ $exp->vendor?->name ?? 'Direct' }}</span>
                                    </td>
                                    <td class="px-4 py-3 uppercase">{{ $exp->approval_status }}</td>
                                    <td class="px-4 py-3 text-right font-mono font-semibold">₹{{ number_format($exp->amount, 2) }}</td>
                                </tr>
                            @empty
                                <tr><td colspan="5" class="px-4 py-6 text-center text-obsidian/60">No property expenses logged.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        {{-- Right Column: Cash Shifts, Record Expense & Credit Note --}}
        <div class="space-y-6 lg:col-span-4">
            <div class="rounded-2xl border border-sandstone bg-alabaster p-5 shadow-sm">
                <h3 class="font-serif text-lg font-semibold text-obsidian">Cash Drawer Shifts</h3>
                <form wire:submit="openShift" class="mt-3 flex gap-2 text-xs">
                    <input type="number" step="100" wire:model="openingCash" placeholder="Opening Float ₹" class="w-full rounded-xl border border-sandstone bg-linen px-3 py-2 font-mono">
                    <button type="submit" class="shrink-0 rounded-xl bg-obsidian px-4 py-2 font-semibold text-alabaster hover:bg-brass hover:text-obsidian">Open Shift</button>
                </form>

                <div class="mt-4 space-y-2.5 text-xs" data-js-list data-page-size="5" data-pager-key="fin-shifts">
                    @foreach($shifts as $shift)
                        <div class="rounded-xl border border-sandstone/80 bg-linen p-3">
                            <div class="flex items-center justify-between">
                                <span class="font-mono font-semibold text-obsidian">{{ $shift->property?->code }} · {{ $shift->user?->name }}</span>
                                <span class="rounded px-2 py-0.5 text-[10px] font-semibold uppercase {{ $shift->status === 'open' ? 'bg-emerald-deep/15 text-emerald-deep' : 'bg-stone-warm text-obsidian/70' }}">{{ $shift->status }}</span>
                            </div>
                            <p class="mt-1 font-mono text-[11px] text-obsidian/65">Opening: ₹{{ number_format($shift->opening_cash, 2) }} @if($shift->status === 'closed') · Variance: ₹{{ number_format($shift->variance_amount, 2) }} @endif</p>
                            @if($shift->status === 'open')
                                <div class="mt-2 flex gap-2">
                                    <input type="number" step="50" wire:model="countedCash" placeholder="Counted Cash ₹" class="w-full rounded-lg border border-sandstone bg-alabaster px-2.5 py-1 font-mono text-xs">
                                    <button type="button" wire:click="closeActiveShift({{ $shift->id }})" class="rounded-lg border border-obsidian px-2.5 py-1 font-semibold hover:bg-obsidian hover:text-alabaster">Close</button>
                                </div>
                            @endif
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="rounded-2xl border border-sandstone bg-alabaster p-5 shadow-sm">
                <h3 class="font-serif text-lg font-semibold text-obsidian">Record Property Expense</h3>
                <form wire:submit="recordExpense" class="mt-3 space-y-3 text-xs">
                    <select wire:model="vendorId" class="w-full rounded-xl border border-sandstone bg-linen px-3 py-2">
                        <option value="">Select Vendor (optional)...</option>
                        @foreach($vendors as $v)
                            <option value="{{ $v->id }}">{{ $v->name }} ({{ $v->category }})</option>
                        @endforeach
                    </select>
                    <div class="grid grid-cols-2 gap-2">
                        <select wire:model="expCategory" class="rounded-xl border border-sandstone bg-linen px-2.5 py-2">
                            <option value="utilities">Utilities / CESC</option>
                            <option value="laundry">Laundry Vendor</option>
                            <option value="housekeeping">Housekeeping Supplies</option>
                            <option value="maintenance">Repairs & Maintenance</option>
                            <option value="staff_welfare">Staff Welfare</option>
                        </select>
                        <input type="date" wire:model="expDate" class="rounded-xl border border-sandstone bg-linen px-2.5 py-2 font-mono">
                    </div>
                    <input type="text" wire:model="expTitle" placeholder="Expense Title" class="w-full rounded-xl border border-sandstone bg-linen px-3 py-2">
                    <input type="number" step="10" wire:model="expAmount" placeholder="Amount ₹" class="w-full rounded-xl border border-sandstone bg-linen px-3 py-2 font-mono">
                    <button type="submit" class="w-full rounded-xl bg-obsidian px-4 py-2.5 font-semibold text-alabaster hover:bg-brass hover:text-obsidian">Post Expense</button>
                </form>
            </div>

            <div class="rounded-2xl border border-sandstone bg-alabaster p-5 shadow-sm">
                <h3 class="font-serif text-lg font-semibold text-obsidian">Issue Credit Note</h3>
                <form wire:submit="createCreditNote" class="mt-3 space-y-3 text-xs">
                    <select wire:model="creditInvoiceId" class="w-full rounded-xl border border-sandstone bg-linen px-3 py-2">
                        <option value="">Select Invoice...</option>
                        @foreach($invoices as $inv)
                            <option value="{{ $inv->id }}">{{ $inv->invoice_number }} (₹{{ number_format($inv->grand_total, 0) }})</option>
                        @endforeach
                    </select>
                    <input type="number" step="10" wire:model="creditAmount" placeholder="Credit Amount ₹" class="w-full rounded-xl border border-sandstone bg-linen px-3 py-2 font-mono">
                    <input type="text" wire:model="creditReason" class="w-full rounded-xl border border-sandstone bg-linen px-3 py-2">
                    <button type="submit" class="w-full rounded-xl border border-obsidian px-4 py-2 font-semibold text-obsidian hover:bg-obsidian hover:text-alabaster">Issue Credit Note</button>
                </form>
                @if($creditNotes->isNotEmpty())
                    <div class="mt-3 space-y-1.5 border-t border-sandstone/70 pt-3 font-mono text-[11px]" data-js-list data-page-size="5" data-pager-key="fin-cn">
                        @foreach($creditNotes as $cn)
                            <p class="flex justify-between"><span>{{ $cn->credit_note_number }} ({{ $cn->invoice?->invoice_number }})</span><span>₹{{ number_format($cn->amount, 2) }}</span></p>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
