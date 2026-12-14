@php
    $brand = app(\App\Services\ThemeManagerService::class)->getTheme()['brand'] ?? [];
    $brandTitle = $brand['brand_title'] ?? 'BookingHai';
    $defaultLogo = file_exists(public_path('images/logo_without_name_light.png'))
        ? asset('images/logo_without_name_light.png')
        : asset('images/logo_without_name_light.PNG');
    $logoUrl = $order->property?->displayLogoUrl() ?: (!empty($brand['logo_url']) ? $brand['logo_url'] : $defaultLogo);
    $gstin = $order->property?->gstin ?: $order->property?->organization?->gstin;
    $discountLabel = $order->discountSummaryLabel();
@endphp
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>F&amp;B Bill {{ $order->bill_number ?? $order->order_number }} | {{ $brandTitle }}</title>
    <style>
        @page { size: 80mm auto; margin: 0; }
        * { box-sizing: border-box; -webkit-print-color-adjust: exact !important; print-color-adjust: exact !important; }
        body { font-family: 'Courier New', Courier, monospace; background: #f4f1ea; color: #000; margin: 0; padding: 16px; }
        .receipt { width: 76mm; max-width: 302px; margin: 0 auto; background: #fff; padding: 14px 10px; border: 1px dashed #666; font-size: 11.5px; line-height: 1.42; word-break: break-word; }
        .center { text-align: center; }
        .bold { font-weight: 700; }
        .divider { border-top: 1px dashed #111; margin: 7px 0; }
        .row { display: flex; justify-content: space-between; align-items: flex-start; gap: 6px; }
        .row > span:last-child { text-align: right; white-space: nowrap; flex-shrink: 0; }
        .logo { max-height: 42px; max-width: 140px; object-fit: contain; margin: 0 auto 5px; display: block; }
        .toolbar { width: 302px; margin: 0 auto 12px; display: flex; justify-content: space-between; gap: 8px; font-family: system-ui, sans-serif; }
        .btn { background: #0f172a; color: #fff; border: 0; border-radius: 9px; padding: 8px 13px; font-size: 12px; font-weight: 700; cursor: pointer; text-decoration: none; }
        @media print {
            html, body { background: #fff !important; padding: 0 !important; margin: 0 !important; width: 80mm; }
            .toolbar { display: none !important; }
            .receipt { width: 76mm !important; max-width: 76mm !important; margin: 0 auto !important; border: none !important; padding: 3mm 2mm !important; }
        }
    </style>
</head>
<body>
    <div class="toolbar">
        <button type="button" onclick="window.close(); setTimeout(function(){ if (!window.closed && window.history.length > 1) window.history.back(); }, 120);" class="btn" style="background:#475569;">← Back / Close</button>
        <button type="button" onclick="window.print()" class="btn">🖨 Print 80mm F&amp;B Bill</button>
    </div>

    <div class="receipt">
        <div class="center">
            @if($logoUrl)
                <img src="{{ $logoUrl }}" alt="{{ $brandTitle }}" class="logo">
            @endif
            <div class="bold" style="font-size:14px;">{{ strtoupper($brandTitle) }}</div>
            <div class="bold">{{ $order->property?->name }}</div>
            <div>{{ $order->property?->address_line_1 }}, {{ $order->property?->city }}</div>
            @if($gstin)
                <div class="bold">GSTIN: {{ $gstin }}</div>
            @endif
        </div>

        <div class="divider"></div>
        <div class="center bold">{{ $order->billed_at ? 'RESTAURANT & ROOM DINING TAX BILL' : 'RUNNING ORDER CHECK (PROFORMA)' }}</div>
        <div class="row"><span>Bill #:</span><span class="bold">{{ $order->bill_number ?? 'OPEN-TAB' }}</span></div>
        <div class="row"><span>Order #:</span><span>{{ $order->order_number }}</span></div>
        <div class="row"><span>Spot:</span><span class="bold">{{ $order->delivery_location_label }}</span></div>
        <div class="row"><span>Guest:</span><span>{{ $order->guest_name }}</span></div>
        @if($order->steward_name)
            <div class="row"><span>Steward:</span><span>{{ $order->steward_name }}</span></div>
        @endif
        @if($order->stayBooking)
            <div class="row"><span>Stay Folio:</span><span>{{ $order->stayBooking->booking_number }}</span></div>
        @endif
        <div class="row"><span>Date:</span><span>{{ ($order->billed_at ?? now())->timezone('Asia/Kolkata')->format('d-M-Y H:i') }}</span></div>
        <div class="row"><span>KOT Batches:</span><span>{{ max(1, $order->kots->count()) }}</span></div>

        <div class="divider"></div>
        <div class="row bold"><span>ITEM</span><span>TOTAL</span></div>
        <div class="divider"></div>

        @foreach($order->items as $line)
            <div style="margin-bottom:4px;">
                <div>{{ $line->item_name }}</div>
                <div class="row" style="font-size:11px;">
                    <span>{{ $line->quantity }} x ₹{{ number_format($line->unit_price, 2) }} (KOT#{{ $line->batch_no }})</span>
                    <span class="bold">₹{{ number_format($line->unit_price * $line->quantity, 2) }}</span>
                </div>
            </div>
        @endforeach

        <div class="divider"></div>
        <div class="row"><span>Food Subtotal:</span><span>₹{{ number_format($order->subtotal_amount, 2) }}</span></div>
        @if($order->discount_amount > 0)
            <div class="row bold"><span>Discount:</span><span>-₹{{ number_format($order->discount_amount, 2) }}</span></div>
            @if($discountLabel)
                <div style="font-size:11px;">* {{ $discountLabel }}</div>
            @endif
        @endif
        <div class="row"><span>CGST + SGST (F&amp;B):</span><span>₹{{ number_format($order->tax_amount, 2) }}</span></div>

        <div class="divider"></div>
        <div class="row bold" style="font-size:14px;">
            <span>NET PAYABLE:</span>
            <span>₹{{ number_format($order->total_amount, 2) }}</span>
        </div>
        <div class="row">
            <span>Settlement:</span>
            <span class="bold">{{ strtoupper(str_replace('_', ' ', $order->payment_mode)) }} ({{ strtoupper($order->payment_status) }})</span>
        </div>

        <div class="divider"></div>
        <div class="center" style="font-size:11px;">
            Thank you for dining at {{ $brandTitle }}!<br>
            SAC 996331 · Hospitality F&amp;B Receipt
        </div>
    </div>
</body>
</html>
