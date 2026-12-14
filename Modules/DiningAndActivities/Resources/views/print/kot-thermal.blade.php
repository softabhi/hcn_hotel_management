@php
    $brand = app(\App\Services\ThemeManagerService::class)->getTheme()['brand'] ?? [];
    $brandTitle = $brand['brand_title'] ?? 'BookingHai';
    $defaultLogo = file_exists(public_path('images/logo_without_name_light.png'))
        ? asset('images/logo_without_name_light.png')
        : asset('images/logo_without_name_light.PNG');
    $logoUrl = $kot->property?->displayLogoUrl() ?: (!empty($brand['logo_url']) ? $brand['logo_url'] : $defaultLogo);
@endphp
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>KOT {{ $kot->kot_number }} | {{ $brandTitle }}</title>
    <style>
        @page { size: 80mm auto; margin: 0; }
        * { box-sizing: border-box; -webkit-print-color-adjust: exact !important; print-color-adjust: exact !important; }
        body { font-family: 'Courier New', Courier, monospace; background: #f4f1ea; color: #000; margin: 0; padding: 16px; }
        .ticket { width: 76mm; max-width: 302px; margin: 0 auto; background: #fff; padding: 12px 10px; border: 1px dashed #333; font-size: 11.5px; line-height: 1.4; word-break: break-word; }
        .center { text-align: center; }
        .bold { font-weight: 700; }
        .divider { border-top: 1px dashed #000; margin: 7px 0; }
        .row { display: flex; justify-content: space-between; align-items: flex-start; gap: 6px; }
        .row > span:last-child { text-align: right; flex-shrink: 0; }
        .spot-box { border: 2px solid #000; background: #111; color: #fff; padding: 6px; text-align: center; font-size: 14px; font-weight: 800; margin: 6px 0; letter-spacing: 0.04em; }
        .logo { max-height: 36px; max-width: 120px; object-fit: contain; margin: 0 auto 4px; display: block; }
        .toolbar { width: 302px; margin: 0 auto 12px; display: flex; justify-content: space-between; gap: 8px; font-family: system-ui, sans-serif; }
        .btn { background: #0f172a; color: #fff; border: 0; border-radius: 9px; padding: 8px 13px; font-size: 12px; font-weight: 700; cursor: pointer; text-decoration: none; }
        @media print {
            html, body { background: #fff !important; padding: 0 !important; margin: 0 !important; width: 80mm; }
            .toolbar { display: none !important; }
            .ticket { width: 76mm !important; max-width: 76mm !important; margin: 0 auto !important; border: none !important; padding: 3mm 2mm !important; }
        }
    </style>
</head>
<body>
    <div class="toolbar">
        <button type="button" onclick="window.close(); setTimeout(function(){ if (!window.closed && window.history.length > 1) window.history.back(); }, 120);" class="btn" style="background:#475569;">← Back / Close</button>
        <button type="button" onclick="window.print()" class="btn">🖨 Print 80mm KOT</button>
    </div>

    <div class="ticket">
        <div class="center">
            @if($logoUrl)
                <img src="{{ $logoUrl }}" alt="{{ $brandTitle }}" class="logo">
            @endif
            <div class="bold" style="font-size:13px;">{{ strtoupper($brandTitle) }}</div>
            <div>{{ $kot->property?->code }} · KITCHEN ORDER TICKET</div>
            <div class="bold" style="margin-top:2px;">
                {{ $kot->kot_type === 'addon' ? '*** SUPPLEMENTARY ADD-ON KOT (BATCH #'.$kot->batch_no.') ***' : 'INITIAL KOT (BATCH #1)' }}
            </div>
        </div>

        <div class="spot-box">
            {{ strtoupper($kot->location_label) }}
        </div>

        <div class="row"><span>KOT #:</span><span class="bold">{{ $kot->kot_number }}</span></div>
        <div class="row"><span>Order #:</span><span>{{ $kot->order?->order_number }}</span></div>
        <div class="row"><span>Time:</span><span>{{ $kot->created_at?->timezone('Asia/Kolkata')->format('d-M H:i') }}</span></div>
        @if($kot->steward_name)
            <div class="row"><span>Steward:</span><span class="bold">{{ $kot->steward_name }}</span></div>
        @endif
        @if($kot->order?->stayBooking)
            <div class="row"><span>Stay Ref:</span><span>{{ $kot->order->stayBooking->booking_number }}</span></div>
        @endif

        <div class="divider"></div>
        <div class="row bold"><span>QTY  DISH / MODIFIERS</span><span>DIET</span></div>
        <div class="divider"></div>

        @foreach($kot->items as $item)
            <div style="margin-bottom:6px;">
                <div class="row bold" style="font-size:13px;">
                    <span>{{ $item->quantity }}x {{ $item->item_name }}</span>
                    <span>{{ strtoupper(substr((string) $item->dietary_type, 0, 3)) }}</span>
                </div>
                @if($item->notes)
                    <div style="font-size:11px;">   » Note: {{ $item->notes }}</div>
                @endif
            </div>
        @endforeach

        @if($kot->kitchen_notes)
            <div class="divider"></div>
            <div class="bold">KITCHEN INSTRUCTION:</div>
            <div>{{ $kot->kitchen_notes }}</div>
        @endif

        <div class="divider"></div>
        <div class="center" style="font-size:10px;">
            Printed #{{ $kot->printed_count }} · Status: {{ strtoupper($kot->status) }}
        </div>
    </div>
</body>
</html>
