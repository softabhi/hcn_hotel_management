@php
    $brand = app(\App\Services\ThemeManagerService::class)->getTheme()['brand'] ?? [];
    $brandTitle = $brand['brand_title'] ?? 'BookingHai';
    $defaultLogo = file_exists(public_path('images/logo_without_name_light.png'))
        ? asset('images/logo_without_name_light.png')
        : asset('images/logo_without_name_light.PNG');
    $logoUrl = $booking->property?->displayLogoUrl() ?: (!empty($brand['logo_url']) ? $brand['logo_url'] : $defaultLogo);
    $latestInvoice = $booking->invoices->sortByDesc('id')->first();
    $gstin = $booking->property?->gstin ?: $booking->property?->organization?->gstin;
    $discountLabel = $booking->discountSummaryLabel() ?? $latestInvoice?->discountSummaryLabel();
    $folioItems = $booking->folio?->items?->where('is_voided', false) ?? collect();
@endphp
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Thermal Bill {{ $latestInvoice?->invoice_number ?? $booking->booking_number }} | {{ $brandTitle }}</title>
    <style>
        @page { size: 80mm auto; margin: 0; }
        * { box-sizing: border-box; -webkit-print-color-adjust: exact !important; print-color-adjust: exact !important; }
        body {
            font-family: 'Courier New', Courier, monospace;
            background: #f4f1ea;
            color: #000;
            margin: 0;
            padding: 16px;
        }
        .receipt {
            width: 76mm;
            max-width: 302px;
            margin: 0 auto;
            background: #fff;
            padding: 14px 10px;
            border: 1px dashed #888;
            font-size: 11.5px;
            line-height: 1.42;
            word-break: break-word;
        }
        .center { text-align: center; }
        .right { text-align: right; }
        .bold { font-weight: 700; }
        .divider { border-top: 1px dashed #111; margin: 7px 0; }
        .row { display: flex; justify-content: space-between; align-items: flex-start; gap: 6px; }
        .row > span:last-child { text-align: right; white-space: nowrap; flex-shrink: 0; }
        .logo { max-height: 44px; max-width: 140px; object-fit: contain; margin: 0 auto 6px; display: block; }
        .toolbar { width: 302px; margin: 0 auto 12px; display: flex; justify-content: space-between; gap: 8px; font-family: system-ui, sans-serif; }
        .btn { background: #0f172a; color: #fff; border: 0; border-radius: 9px; padding: 8px 13px; font-size: 12px; font-weight: 700; cursor: pointer; text-decoration: none; display: inline-flex; align-items: center; gap: 5px; }
        @media print {
            html, body { background: #fff !important; padding: 0 !important; margin: 0 !important; width: 80mm; }
            .toolbar { display: none !important; }
            .receipt { width: 76mm !important; max-width: 76mm !important; margin: 0 auto !important; border: none !important; padding: 3mm 2mm !important; }
        }
    </style>
</head>
<body>
    <div class="toolbar">
        <a href="{{ route('admin.bookings.show', $booking) }}" class="btn" style="background:#555;">← Back</a>
        <button type="button" onclick="window.print()" class="btn">🖨 Print 80mm Bill</button>
    </div>

    <div class="receipt">
        <div class="center">
            @if($logoUrl)
                <img src="{{ $logoUrl }}" alt="{{ $brandTitle }}" class="logo">
            @endif
            <div class="bold" style="font-size:14px;">{{ strtoupper($brandTitle) }}</div>
            <div class="bold">{{ $booking->property?->name }}</div>
            <div>{{ $booking->property?->address_line_1 }}, {{ $booking->property?->city }}</div>
            @if($booking->property?->contact_phone)
                <div>Tel: {{ $booking->property->contact_phone }}</div>
            @endif
            @if($gstin)
                <div class="bold">GSTIN: {{ $gstin }}</div>
            @endif
        </div>

        <div class="divider"></div>
        <div class="center bold">{{ $latestInvoice ? 'TAX INVOICE / FINAL BILL' : 'PROFORMA FOLIO BILL' }}</div>
        <div class="row"><span>Bill #:</span><span class="bold">{{ $latestInvoice?->invoice_number ?? $booking->folio?->folio_number }}</span></div>
        <div class="row"><span>Booking:</span><span>{{ $booking->booking_number }}</span></div>
        <div class="row"><span>Date:</span><span>{{ now()->timezone('Asia/Kolkata')->format('d-M-Y H:i') }}</span></div>
        <div class="row"><span>Guest:</span><span class="bold">{{ $booking->guest?->full_name }}</span></div>
        @if($booking->guest?->company_gstin)
            <div class="row"><span>Cust GSTIN:</span><span>{{ $booking->guest->company_gstin }}</span></div>
        @endif
        <div class="row"><span>Stay:</span><span>{{ $booking->check_in_date->format('d M') }} - {{ $booking->check_out_date->format('d M y') }} ({{ $booking->nights }}N)</span></div>
        <div class="row">
            <span>Unit(s):</span>
            <span>{{ $booking->items->map(fn ($i) => $i->assignedLabel())->implode(', ') }}</span>
        </div>

        <div class="divider"></div>
        <div class="row bold"><span>ITEM</span><span>AMOUNT</span></div>
        <div class="divider"></div>

        @foreach($folioItems as $fi)
            <div>
                <div>{{ $fi->description }}</div>
                <div class="row" style="font-size:11px; color:#333;">
                    <span>{{ number_format($fi->quantity, 0) }} x ₹{{ number_format($fi->unit_price, 2) }}{{ $fi->tax_rate > 0 ? ' (+'.number_format($fi->tax_rate, 1).'% GST)' : '' }}</span>
                    <span class="bold">₹{{ number_format($fi->total_amount, 2) }}</span>
                </div>
            </div>
        @endforeach

        <div class="divider"></div>
        <div class="row"><span>Taxable / Charges:</span><span>₹{{ number_format($booking->folio?->total_charges ?? $booking->subtotal_amount, 2) }}</span></div>
        <div class="row"><span>GST Total:</span><span>₹{{ number_format($booking->tax_amount, 2) }}</span></div>
        @if($booking->discount_amount > 0)
            <div class="row bold">
                <span>Discount:</span>
                <span>-₹{{ number_format($booking->discount_amount, 2) }}</span>
            </div>
            @if($discountLabel)
                <div style="font-size:11px;">* {{ $discountLabel }}</div>
            @endif
        @endif

        <div class="divider"></div>
        <div class="row bold" style="font-size:14px;">
            <span>GRAND TOTAL:</span>
            <span>₹{{ number_format($booking->total_amount, 2) }}</span>
        </div>
        @if($booking->advance_paid_amount > 0)
            <div class="row"><span>Advance Paid:</span><span>₹{{ number_format($booking->advance_paid_amount, 2) }}</span></div>
        @endif
        <div class="row"><span>Total Paid:</span><span>₹{{ number_format($booking->paid_amount, 2) }}</span></div>
        <div class="row bold"><span>BALANCE DUE:</span><span>₹{{ number_format($booking->balance_due, 2) }}</span></div>

        <div class="divider"></div>
        <div class="center" style="font-size:11px;">
            Thank you for choosing {{ $brandTitle }}!<br>
            Visit again · Powered by {{ $brandTitle }}
        </div>
    </div>
</body>
</html>
