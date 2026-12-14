@php
    $brand = app(\App\Services\ThemeManagerService::class)->getTheme()['brand'] ?? [];
    $brandTitle = $brand['brand_title'] ?? 'BookingHai';
    $defaultLogo = file_exists(public_path('images/logo_without_name_light.png'))
        ? asset('images/logo_without_name_light.png')
        : asset('images/logo_without_name_light.PNG');
    $logoUrl = $gatepass->property?->displayLogoUrl() ?: (!empty($brand['logo_url']) ? $brand['logo_url'] : $defaultLogo);
@endphp
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Security Gatepass {{ $gatepass->gatepass_number }} | {{ $brandTitle }}</title>
    <style>
        @page { size: A4 portrait; margin: 12mm; }
        * { box-sizing: border-box; -webkit-print-color-adjust: exact !important; print-color-adjust: exact !important; }
        body { font-family: system-ui, -apple-system, sans-serif; background: #f5f2eb; color: #0f172a; margin: 0; padding: 28px; }
        .slip { max-width: 700px; margin: 0 auto; background: #fff; border: 2px solid #0f172a; border-radius: 16px; padding: 28px; }
        .hdr { display: flex; justify-content: space-between; align-items: flex-start; gap: 16px; border-bottom: 2px dashed #94a3b8; padding-bottom: 16px; }
        .hdr-left { display: flex; align-items: center; gap: 14px; }
        .logo { height: 48px; width: 48px; object-fit: contain; border-radius: 12px; border: 1px solid #cbd5e1; padding: 4px; background: #fff; }
        .badge { display: inline-block; background: #0f172a; color: #ffb84d; padding: 4px 11px; border-radius: 999px; font-size: 10.5px; font-weight: 800; text-transform: uppercase; letter-spacing: 0.12em; }
        .grid { display: grid; grid-template-columns: 1fr 1fr; gap: 12px; margin-top: 18px; font-size: 13px; }
        .box { background: #f8fafc; border: 1px solid #cbd5e1; border-radius: 10px; padding: 12px; break-inside: avoid; }
        .sigs { display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 16px; margin-top: 36px; text-align: center; font-size: 12px; break-inside: avoid; }
        .sig-line { border-top: 1px solid #0f172a; padding-top: 6px; margin-top: 32px; font-weight: 600; }
        @media print {
            html, body { background: #fff !important; padding: 0 !important; margin: 0 !important; }
            .slip { max-width: 100% !important; border: 2px solid #0f172a; border-radius: 12px; padding: 20px; }
            .no-print { display: none !important; }
        }
    </style>
</head>
<body>
    <div class="slip">
        <div class="no-print" style="margin-bottom: 16px; display: flex; justify-content: space-between; align-items: center;">
            <button type="button" onclick="window.close(); setTimeout(function(){ if (!window.closed && window.history.length > 1) window.history.back(); }, 120);" style="background:#475569;color:#fff;border:0;padding:8px 14px;border-radius:8px;cursor:pointer;font-weight:700;font-size:12px;">← Back / Close</button>
            <button type="button" onclick="window.print()" style="background:#0052CC;color:#fff;border:0;padding:9px 18px;border-radius:8px;cursor:pointer;font-weight:700;font-size:12px;">🖨 Print / Save Gatepass Slip</button>
        </div>
        <div class="hdr">
            <div class="hdr-left">
                @if($logoUrl)
                    <img src="{{ $logoUrl }}" alt="{{ $brandTitle }}" class="logo">
                @endif
                <div>
                    <span class="badge">{{ str_replace('_', ' ', $gatepass->pass_type) }}</span>
                    <h1 style="margin: 8px 0 2px; font-size: 21px;">{{ $gatepass->property?->name ?? $brandTitle }}</h1>
                    <div style="font-size: 12px; color: #475569;">{{ $gatepass->property?->address_line_1 }}, {{ $gatepass->property?->city }}</div>
                </div>
            </div>
            <div style="text-align: right; font-family: monospace;">
                <div style="font-size: 18px; font-weight: 800;">{{ $gatepass->gatepass_number }}</div>
                <div style="font-size: 12px; margin-top: 4px;">Issued: {{ $gatepass->issued_at?->format('d M Y, h:i A') }}</div>
                <div style="font-size: 12px; font-weight: 700; color: {{ $gatepass->is_returnable ? '#b45309' : '#0f5132' }};">
                    {{ $gatepass->is_returnable ? 'RETURNABLE PASS' : 'AUTHORIZED CLEARANCE' }}
                </div>
            </div>
        </div>

        <div class="grid">
            <div class="box"><strong>Bearer / Person:</strong><br>{{ $gatepass->person_name }} ({{ $gatepass->person_phone ?: 'N/A' }})</div>
            <div class="box"><strong>Company / Booking Ref:</strong><br>{{ $gatepass->company_or_vendor ?: ($gatepass->stayBooking?->booking_number ?? 'Direct Walk-In') }}</div>
            <div class="box"><strong>Vehicle Number:</strong><br>{{ $gatepass->vehicle_number ?: 'Pedestrian / Hand-Carry' }}</div>
            <div class="box"><strong>Quantity / Status:</strong><br>{{ $gatepass->quantity_count }} unit(s) · {{ strtoupper($gatepass->status) }}</div>
        </div>

        <div class="box" style="margin-top: 14px; font-size: 13px;">
            <strong>Authorized Items / Luggage Description:</strong>
            <p style="margin: 6px 0 0;">{{ $gatepass->items_summary }}</p>
            @if($gatepass->purpose)
                <p style="margin: 6px 0 0; color: #555;"><strong>Purpose:</strong> {{ $gatepass->purpose }}</p>
            @endif
        </div>

        <div class="sigs">
            <div><div class="sig-line">Bearer Signature</div></div>
            <div><div class="sig-line">{{ $gatepass->authorized_by_name ?: 'Duty Manager' }}</div></div>
            <div><div class="sig-line">{{ $gatepass->security_guard_name ?: 'Main Gate Security' }}</div></div>
        </div>
    </div>
</body>
</html>
