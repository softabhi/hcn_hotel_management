@php
    $brand = app(\App\Services\ThemeManagerService::class)->getTheme()['brand'] ?? [];
    $brandTitle = $brand['brand_title'] ?? 'BookingHai';
    $defaultLogo = file_exists(public_path('images/logo_without_name_light.png'))
        ? asset('images/logo_without_name_light.png')
        : asset('images/logo_without_name_light.PNG');
    $logoUrl = $payroll->property?->displayLogoUrl() ?: (!empty($brand['logo_url']) ? $brand['logo_url'] : $defaultLogo);
@endphp
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Salary Payslip {{ $payroll->payroll_number }} | {{ $brandTitle }}</title>
    <style>
        @page { size: A4 portrait; margin: 12mm; }
        * { box-sizing: border-box; -webkit-print-color-adjust: exact !important; print-color-adjust: exact !important; }
        body { font-family: system-ui, -apple-system, sans-serif; background: #f5f2eb; color: #0f172a; margin: 0; padding: 28px; }
        .sheet { max-width: 780px; margin: 0 auto; background: #fff; border: 2px solid #0f172a; border-radius: 16px; padding: 28px; }
        .hdr { display: flex; justify-content: space-between; align-items: flex-start; gap: 16px; border-bottom: 2px solid #0f172a; padding-bottom: 16px; }
        .hdr-left { display: flex; align-items: center; gap: 14px; }
        .logo { height: 48px; width: 48px; object-fit: contain; border-radius: 12px; border: 1px solid #cbd5e1; padding: 4px; background: #fff; }
        table { width: 100%; border-collapse: collapse; margin-top: 16px; font-size: 12.5px; }
        th, td { border: 1px solid #dfd7c2; padding: 8px 11px; text-align: left; }
        th { background: #f7f4ec; font-size: 10.5px; text-transform: uppercase; letter-spacing: 0.08em; color: #334155; }
        .net-box { margin-top: 20px; background: #0f172a; color: #fff; border-radius: 12px; padding: 16px 20px; display: flex; justify-content: space-between; align-items: center; break-inside: avoid; }
        .sigs { display: grid; grid-template-columns: 1fr 1fr; gap: 40px; margin-top: 38px; font-size: 12px; text-align: center; break-inside: avoid; }
        .sig-line { border-top: 1px solid #334155; padding-top: 6px; font-weight: 600; color: #334155; }
        @media print {
            html, body { background: #fff !important; padding: 0 !important; margin: 0 !important; }
            .sheet { max-width: 100% !important; border: 1.5px solid #0f172a; border-radius: 10px; padding: 18px; }
            .no-print { display: none !important; }
        }
    </style>
</head>
<body>
    <div class="sheet">
        <div class="no-print" style="margin-bottom: 16px; display: flex; justify-content: space-between; align-items: center;">
            <button type="button" onclick="window.close(); setTimeout(function(){ if (!window.closed && window.history.length > 1) window.history.back(); }, 120);" style="background:#475569;color:#fff;border:0;padding:8px 14px;border-radius:8px;cursor:pointer;font-weight:700;font-size:12px;">← Back / Close</button>
            <button type="button" onclick="window.print()" style="background:#0052CC;color:#fff;border:0;padding:9px 18px;border-radius:8px;cursor:pointer;font-weight:700;font-size:12px;">🖨 Print / Save Official Payslip PDF</button>
        </div>
        <div class="hdr">
            <div class="hdr-left">
                @if($logoUrl)
                    <img src="{{ $logoUrl }}" alt="{{ $brandTitle }}" class="logo">
                @endif
                <div>
                    <h1 style="margin: 0; font-size: 20px;">{{ $payroll->property?->organization?->legal_name ?? $brandTitle }}</h1>
                    <div style="font-size: 12px; color: #475569; margin-top: 3px;">{{ $payroll->property?->name ?? 'Corporate Headquarters, Kolkata' }}</div>
                </div>
            </div>
            <div style="text-align: right; font-family: monospace;">
                <div style="font-size: 16px; font-weight: 800;">PAYSLIP · {{ $payroll->salary_month }}</div>
                <div style="font-size: 12px; margin-top: 4px;">Ref: {{ $payroll->payroll_number }}</div>
                <div style="font-size: 12px; font-weight: 700; color: {{ $payroll->payment_status === 'paid' ? '#0f5132' : '#b45309' }};">{{ strtoupper($payroll->payment_status) }}</div>
            </div>
        </div>

        <table>
            <tr>
                <th>Employee Name &amp; Code</th>
                <td><strong>{{ $employee?->full_name }}</strong> ({{ $employee?->employee_code }})</td>
                <th>Department &amp; Role</th>
                <td>{{ $employee?->department }} · {{ $employee?->designation }}</td>
            </tr>
            <tr>
                <th>Bank &amp; IFSC</th>
                <td>{{ $employee?->bank_name ?: 'Bank Transfer' }} · {{ $employee?->bank_account_number }} ({{ $employee?->bank_ifsc }})</td>
                <th>Attendance Summary</th>
                <td>Present: {{ $payroll->present_days }} / {{ $payroll->working_days }} · Paid Leave: {{ $payroll->paid_leave_days }} · LOP: {{ $payroll->lop_days }}</td>
            </tr>
        </table>

        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px;">
            <table>
                <thead><tr><th>Earnings</th><th style="text-align:right;">Amount (₹)</th></tr></thead>
                <tbody>
                    <tr><td>Basic Salary</td><td style="text-align:right;font-family:monospace;">{{ number_format((float) $payroll->basic_earned, 2) }}</td></tr>
                    <tr><td>House Rent Allowance (HRA)</td><td style="text-align:right;font-family:monospace;">{{ number_format((float) $payroll->hra_earned, 2) }}</td></tr>
                    <tr><td>Special Hospitality Allowance</td><td style="text-align:right;font-family:monospace;">{{ number_format((float) $payroll->allowances_earned, 2) }}</td></tr>
                    <tr><td>Overtime Pay ({{ $payroll->overtime_hours }} hrs)</td><td style="text-align:right;font-family:monospace;">{{ number_format((float) $payroll->overtime_pay, 2) }}</td></tr>
                    <tr><td>Incentive / Bonus</td><td style="text-align:right;font-family:monospace;">{{ number_format((float) $payroll->bonus_amount, 2) }}</td></tr>
                    <tr style="font-weight:700;background:#faf8f4;"><td>Gross Earnings</td><td style="text-align:right;font-family:monospace;">₹{{ number_format((float) $payroll->gross_earnings, 2) }}</td></tr>
                </tbody>
            </table>

            <table>
                <thead><tr><th>Statutory &amp; LOP Deductions</th><th style="text-align:right;">Amount (₹)</th></tr></thead>
                <tbody>
                    <tr><td>Provident Fund (EPF)</td><td style="text-align:right;font-family:monospace;">{{ number_format((float) $payroll->pf_deduction, 2) }}</td></tr>
                    <tr><td>ESIC Contribution</td><td style="text-align:right;font-family:monospace;">{{ number_format((float) $payroll->esi_deduction, 2) }}</td></tr>
                    <tr><td>WB Professional Tax (PT)</td><td style="text-align:right;font-family:monospace;">{{ number_format((float) $payroll->pt_deduction, 2) }}</td></tr>
                    <tr><td>Loss of Pay ({{ $payroll->lop_days }} days)</td><td style="text-align:right;font-family:monospace;">{{ number_format((float) $payroll->lop_deduction, 2) }}</td></tr>
                    <tr><td>Other Recovery</td><td style="text-align:right;font-family:monospace;">{{ number_format((float) $payroll->other_deduction, 2) }}</td></tr>
                    <tr style="font-weight:700;background:#faf8f4;"><td>Total Deductions</td><td style="text-align:right;font-family:monospace;">₹{{ number_format((float) $payroll->total_deductions, 2) }}</td></tr>
                </tbody>
            </table>
        </div>

        <div class="net-box">
            <div>
                <div style="font-size: 11px; text-transform: uppercase; letter-spacing: 0.14em; color: #f6d592;">Net Take-Home Salary Payable</div>
                <div style="font-size: 12px; color: #ccc; margin-top: 2px;">Disbursement Mode: {{ strtoupper(str_replace('_', '/', $payroll->payment_mode)) }} {{ $payroll->transaction_ref ? '· UTR: '.$payroll->transaction_ref : '' }}</div>
            </div>
            <div style="font-family: monospace; font-size: 26px; font-weight: 800; color: #f6d592;">
                ₹{{ number_format((float) $payroll->net_payable, 2) }}
            </div>
        </div>

        <div class="sigs">
            <div><div class="sig-line">Employee Acknowledgement</div></div>
            <div><div class="sig-line">Authorized HR / Accounts Signatory</div></div>
        </div>
    </div>
</body>
</html>
