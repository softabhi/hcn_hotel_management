@php
    $brand = app(\App\Services\ThemeManagerService::class)->getTheme()['brand'] ?? [];
    $brandTitle = $brand['brand_title'] ?? 'BookingHai';
    $defaultLogo = file_exists(public_path('images/logo_without_name_light.png'))
        ? asset('images/logo_without_name_light.png')
        : asset('images/logo_without_name_light.PNG');
    $logoUrl = $invoice->property?->displayLogoUrl() ?: (!empty($brand['logo_url']) ? $brand['logo_url'] : $defaultLogo);
    $discountLabel = $invoice->discountSummaryLabel() ?? $invoice->booking?->discountSummaryLabel();
@endphp
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ strtoupper(str_replace('_', ' ', $invoice->document_type)) }} {{ $invoice->invoice_number }} | {{ $brandTitle }}</title>
    @vite(['resources/css/app.css'])
    <style>
        @page { size: A4 portrait; margin: 10mm; }
        * { -webkit-print-color-adjust: exact !important; print-color-adjust: exact !important; }
        @media print {
            html, body { background: #FFFFFF !important; padding: 0 !important; margin: 0 !important; }
            .invoice-sheet { max-width: 100% !important; width: 100% !important; border: none !important; box-shadow: none !important; padding: 0 !important; border-radius: 0 !important; }
            .no-print { display: none !important; }
            .overflow-x-auto { overflow: visible !important; }
            tr, .avoid-break { break-inside: avoid; page-break-inside: avoid; }
        }
    </style>
</head>
<body class="bg-stone-warm/60 p-4 text-obsidian sm:p-10">
    <div class="invoice-sheet mx-auto max-w-4xl rounded-2xl border border-sandstone bg-white p-6 shadow-xl sm:p-10">
        <div class="no-print mb-6 flex flex-wrap items-center justify-between gap-3 border-b border-sandstone pb-4">
            <div class="flex items-center gap-3">
                <button type="button" onclick="if (window.history.length > 1) { window.history.back(); } else { window.close(); }" class="rounded-full border border-sandstone bg-linen px-3.5 py-1.5 text-xs font-semibold text-obsidian hover:bg-stone-warm">
                    ← Back
                </button>
                <span class="text-xs font-semibold uppercase tracking-widest text-obsidian/60">{{ $brandTitle }} · Official Tax Invoice</span>
            </div>
            <div class="flex flex-wrap items-center gap-2">
                @if($invoice->booking && auth()->check())
                    <a href="{{ route('admin.bookings.print-thermal', $invoice->booking) }}" class="rounded-full border border-obsidian px-4 py-2 text-xs font-semibold uppercase tracking-widest text-obsidian hover:bg-linen">
                        80mm Thermal Bill ↗
                    </a>
                @endif
                <button type="button" onclick="window.print()" class="rounded-full bg-obsidian px-5 py-2 text-xs font-semibold uppercase tracking-widest text-alabaster shadow-sm hover:bg-emerald-deep">
                    🖨 Print / Save A4 PDF
                </button>
            </div>
        </div>

        <div class="flex flex-col justify-between gap-6 border-b border-sandstone pb-8 sm:flex-row">
            <div class="flex items-start gap-4">
                @if($logoUrl)
                    <img src="{{ $logoUrl }}" alt="{{ $brandTitle }} logo" class="h-14 w-14 shrink-0 rounded-2xl border border-sandstone bg-white p-1.5 object-contain">
                @endif
                <div>
                    <p class="text-xs font-semibold uppercase tracking-[0.22em] text-brass">{{ $brandTitle }} · {{ strtoupper(str_replace('_', ' ', $invoice->document_type)) }}</p>
                    <h1 class="mt-1 font-serif text-3xl font-bold">{{ $invoice->property?->name }}</h1>
                    <p class="mt-1 text-xs text-obsidian/70">{{ $invoice->snapshot_legal_json['legal_entity'] ?? $invoice->property?->organization?->legal_name }}</p>
                    <p class="text-xs text-obsidian/70">{{ $invoice->snapshot_legal_json['address'] ?? $invoice->property?->address_line_1 }}</p>
                    @if(!empty($invoice->snapshot_legal_json['gstin']))
                        <p class="mt-1 font-mono text-xs font-semibold">GSTIN: {{ $invoice->snapshot_legal_json['gstin'] }}</p>
                    @endif
                </div>
            </div>
            <div class="text-left sm:text-right">
                <div class="font-mono text-lg font-bold text-obsidian">{{ $invoice->invoice_number }}</div>
                <div class="mt-1 text-xs text-obsidian/70">Issue Date: <strong>{{ $invoice->issue_date->format('d M Y') }}</strong></div>
                <div class="text-xs text-obsidian/70">Booking Ref: <strong class="font-mono">{{ $invoice->booking?->booking_number }}</strong></div>
                <div class="text-xs text-obsidian/70">Financial Year: <strong>{{ $invoice->financial_year }}</strong></div>
                <div class="mt-2 inline-block rounded-full bg-emerald-deep/10 px-3 py-1 text-[11px] font-semibold uppercase text-emerald-deep">
                    Status: {{ str_replace('_', ' ', $invoice->status) }}
                </div>
            </div>
        </div>

        <div class="grid gap-6 border-b border-sandstone py-6 sm:grid-cols-2">
            <div>
                <h2 class="text-[11px] font-semibold uppercase tracking-widest text-obsidian/55">Billed To</h2>
                <div class="mt-1.5 text-sm font-semibold">{{ $invoice->billing_name }}</div>
                @if($invoice->billing_gstin)
                    <div class="font-mono text-xs text-obsidian/80">GSTIN: {{ $invoice->billing_gstin }}</div>
                @endif
                <div class="text-xs text-obsidian/70">{{ $invoice->billing_address ?: 'Guest Address on File' }}</div>
                <div class="mt-1 text-xs text-obsidian/70">Place of Supply: {{ $invoice->place_of_supply }}</div>
            </div>
            <div class="sm:text-right">
                <h2 class="text-[11px] font-semibold uppercase tracking-widest text-obsidian/55">Stay Details</h2>
                <div class="mt-1.5 text-xs text-obsidian/80">Check-in: <strong>{{ $invoice->booking?->check_in_date?->format('d M Y') }}</strong></div>
                <div class="text-xs text-obsidian/80">Check-out: <strong>{{ $invoice->booking?->check_out_date?->format('d M Y') }}</strong></div>
                <div class="text-xs text-obsidian/80">Nights: <strong>{{ $invoice->booking?->nights }}</strong></div>
            </div>
        </div>

        <div class="mt-6 overflow-x-auto">
            <table data-no-paginate="true" class="w-full text-left text-xs sm:text-sm">
                <thead>
                    <tr class="border-b border-sandstone text-[11px] uppercase tracking-wider text-obsidian/60">
                        <th class="py-3">Description</th>
                        <th class="py-3">SAC/HSN</th>
                        <th class="py-3 text-right">Qty</th>
                        <th class="py-3 text-right">Rate</th>
                        <th class="py-3 text-right">Tax %</th>
                        <th class="py-3 text-right">Tax</th>
                        <th class="py-3 text-right">Total</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-sandstone/60 tabular-nums">
                    @foreach($invoice->lines as $line)
                        <tr>
                            <td class="py-3 pr-4 font-medium">{{ $line->description }}</td>
                            <td class="py-3 font-mono text-xs">{{ $line->sac_hsn_code }}</td>
                            <td class="py-3 text-right">{{ number_format($line->quantity, 0) }}</td>
                            <td class="py-3 text-right">₹{{ number_format($line->unit_price, 2) }}</td>
                            <td class="py-3 text-right">{{ number_format($line->tax_rate, 1) }}%</td>
                            <td class="py-3 text-right">₹{{ number_format($line->tax_amount, 2) }}</td>
                            <td class="py-3 text-right font-semibold">₹{{ number_format($line->line_total, 2) }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="mt-8 flex flex-col justify-between gap-8 border-t border-sandstone pt-6 sm:flex-row">
            <div class="max-w-md space-y-3 text-xs text-obsidian/65">
                @if($invoice->discount_amount > 0 && ($invoice->discount_comment || $invoice->booking?->discount_comment))
                    <div class="rounded-xl border border-emerald-deep/25 bg-emerald-deep/5 p-3 text-emerald-deep">
                        <p class="font-bold uppercase tracking-wider text-[10px]">Special Discount Note</p>
                        <p class="mt-0.5 font-medium">{{ $discountLabel }}</p>
                    </div>
                @endif
                @if($invoice->booking?->payments?->isNotEmpty())
                    <div class="rounded-xl border border-sandstone bg-linen/70 p-3">
                        <p class="text-[10px] font-bold uppercase tracking-wider text-obsidian/70">Payment Ledger &amp; Advance Receipts</p>
                        <div class="mt-1.5 space-y-1 font-mono text-[11px] text-obsidian/80">
                            @foreach($invoice->booking->payments as $pmt)
                                <div class="flex justify-between gap-3">
                                    <span>{{ $pmt->receipt?->receipt_number ?? $pmt->payment_reference }} ({{ strtoupper($pmt->method->value) }}{{ $pmt->is_advance ? ' · ADVANCE' : '' }})</span>
                                    <span>₹{{ number_format($pmt->amount, 2) }}</span>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif
                <div>
                    <p class="font-semibold uppercase tracking-wider text-obsidian/80">Terms &amp; Statutory Disclaimer</p>
                    <p class="mt-1.5 leading-relaxed">{{ $invoice->terms_text }}</p>
                    <p class="mt-2 italic">Note: Operational hospitality invoice generated by {{ $brandTitle }}; please retain for reimbursement or verified accounting audit.</p>
                </div>
            </div>
            <div class="w-full max-w-xs space-y-2 text-sm tabular-nums">
                <div class="flex justify-between text-obsidian/75">
                    <span>Taxable Value</span>
                    <span>₹{{ number_format($invoice->taxable_amount, 2) }}</span>
                </div>
                @if($invoice->cgst_amount > 0)
                    <div class="flex justify-between text-obsidian/75">
                        <span>CGST</span>
                        <span>₹{{ number_format($invoice->cgst_amount, 2) }}</span>
                    </div>
                    <div class="flex justify-between text-obsidian/75">
                        <span>SGST</span>
                        <span>₹{{ number_format($invoice->sgst_amount, 2) }}</span>
                    </div>
                @endif
                @if($invoice->igst_amount > 0)
                    <div class="flex justify-between text-obsidian/75">
                        <span>IGST</span>
                        <span>₹{{ number_format($invoice->igst_amount, 2) }}</span>
                    </div>
                @endif
                @if($invoice->discount_amount > 0)
                    <div class="flex justify-between font-medium text-emerald-deep">
                        <span>{{ $discountLabel ?: 'Discount' }}</span>
                        <span>-₹{{ number_format($invoice->discount_amount, 2) }}</span>
                    </div>
                @endif
                <div class="flex justify-between border-t border-sandstone pt-2 text-base font-bold text-obsidian">
                    <span>Invoice Total</span>
                    <span>₹{{ number_format($invoice->total_amount, 2) }}</span>
                </div>
                @if(($invoice->booking?->advance_paid_amount ?? 0) > 0)
                    <div class="flex justify-between text-xs text-emerald-deep">
                        <span>Advance Paid at Booking</span>
                        <span>₹{{ number_format($invoice->booking->advance_paid_amount, 2) }}</span>
                    </div>
                @endif
                <div class="flex justify-between text-emerald-deep">
                    <span>Total Paid / Credited</span>
                    <span>₹{{ number_format($invoice->paid_amount, 2) }}</span>
                </div>
                <div class="flex justify-between font-semibold text-rose-700">
                    <span>Balance Due</span>
                    <span>₹{{ number_format($invoice->due_amount, 2) }}</span>
                </div>
            </div>
        </div>

        <div class="avoid-break mt-8 flex flex-col items-start justify-between gap-6 border-t border-dashed border-sandstone pt-5 text-xs text-obsidian/70 sm:flex-row sm:items-end">
            <div>
                <p class="font-mono text-[10px] uppercase tracking-[0.18em] text-obsidian/55">Computer Generated GST Document · Printed {{ now()->timezone('Asia/Kolkata')->format('d M Y, h:i A') }} IST</p>
                <p class="mt-0.5 text-[11px] text-obsidian/65">Subject to Kolkata Jurisdiction · Thank you for choosing {{ $invoice->property?->name ?? $brandTitle }}.</p>
            </div>
            <div class="min-w-[200px] border-t border-obsidian/50 pt-1.5 text-left sm:text-right">
                <p class="font-semibold text-obsidian">For {{ $invoice->snapshot_legal_json['legal_entity'] ?? ($invoice->property?->name ?? $brandTitle) }}</p>
                <p class="text-[10px] uppercase tracking-widest text-obsidian/55">Authorized Signatory</p>
            </div>
        </div>
    </div>
</body>
</html>
